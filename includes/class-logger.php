<?php
/**
 * Safe logger for AI TTS Player.
 */

defined( 'ABSPATH' ) || exit;

class AI_TTS_Player_Logger {

    public static function is_enabled(): bool {
        return (bool) get_option( 'ai_tts_player_debug_logging', false );
    }

    public static function log( string $message, string $level = 'info' ): void {
        if ( ! self::is_enabled() ) {
            return;
        }

        // Sanitize out sensitive credentials (API keys, secrets, auth headers)
        $clean_msg = preg_replace( '/(Bearer\s+)[A-Za-z0-9_\-\.]{8,}/i', '$1[REDACTED]', $message );
        $clean_msg = preg_replace( '/(key|secret|token|password)=["\']?[A-Za-z0-9_\-\.]{8,}["\']?/i', '$1=[REDACTED]', $clean_msg );

        $formatted = sprintf( '[AI TTS Player][%s][%s] %s', strtoupper( $level ), gmdate( 'Y-m-d H:i:s' ), $clean_msg );
        // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log
        error_log( $formatted );
    }
}