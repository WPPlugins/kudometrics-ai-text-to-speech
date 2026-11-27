<?php
/**
 * Post Meta Manager for AI TTS Player.
 */

defined( 'ABSPATH' ) || exit;

class AI_TTS_Player_Post_Meta {

    const META_AUDIO_URL          = '_ai_tts_audio_url';
    const META_AUDIO_DURATION     = '_ai_tts_audio_duration';
    const META_AUDIO_PROVIDER     = '_ai_tts_audio_provider';
    const META_AUDIO_VOICE        = '_ai_tts_audio_voice';
    const META_CONTENT_HASH       = '_ai_tts_content_hash';
    const META_GENERATION_STATUS  = '_ai_tts_generation_status';
    const META_LAST_GENERATED     = '_ai_tts_last_generated';
    const META_ERROR_MESSAGE      = '_ai_tts_error_message';
    const META_STORAGE_PATH       = '_ai_tts_storage_path';

    public static function get_audio_url( int $post_id ): string {
        return (string) get_post_meta( $post_id, self::META_AUDIO_URL, true );
    }

    public static function get_duration( int $post_id ): int {
        return (int) get_post_meta( $post_id, self::META_AUDIO_DURATION, true );
    }

    public static function get_provider( int $post_id ): string {
        return (string) get_post_meta( $post_id, self::META_AUDIO_PROVIDER, true );
    }

    public static function get_voice( int $post_id ): string {
        return (string) get_post_meta( $post_id, self::META_AUDIO_VOICE, true );
    }

    public static function get_content_hash( int $post_id ): string {
        return (string) get_post_meta( $post_id, self::META_CONTENT_HASH, true );
    }

    public static function get_storage_path( int $post_id ): string {
        return (string) get_post_meta( $post_id, self::META_STORAGE_PATH, true );
    }

    public static function get_error( int $post_id ): string {
        return (string) get_post_meta( $post_id, self::META_ERROR_MESSAGE, true );
    }

    public static function get_last_generated( int $post_id ): string {
        return (string) get_post_meta( $post_id, self::META_LAST_GENERATED, true );
    }

    /**
     * Compute current status (ready, outdated, processing, failed, not_generated).
     */
    public static function get_status( int $post_id ): string {
        $status = (string) get_post_meta( $post_id, self::META_GENERATION_STATUS, true );
        $url    = self::get_audio_url( $post_id );

        if ( $status === 'processing' ) {
            return 'processing';
        }

        if ( empty( $url ) ) {
            return ! empty( self::get_error( $post_id ) ) ? 'failed' : 'not_generated';
        }

        // Compare current content hash with stored hash.
        $stored_hash  = self::get_content_hash( $post_id );
        $current_text = AI_TTS_Player_Content_Processor::get_clean_text( $post_id );
        $current_hash = AI_TTS_Player_Content_Processor::get_content_hash( $current_text );

        if ( ! empty( $stored_hash ) && $stored_hash !== $current_hash ) {
            return 'outdated';
        }

        return 'ready';
    }

    public static function save_success( int $post_id, string $url, int $duration, string $provider, string $voice, string $hash, string $storage_path = '' ): void {
        update_post_meta( $post_id, self::META_AUDIO_URL, esc_url_raw( $url ) );
        update_post_meta( $post_id, self::META_AUDIO_DURATION, $duration );
        update_post_meta( $post_id, self::META_AUDIO_PROVIDER, sanitize_text_field( $provider ) );
        update_post_meta( $post_id, self::META_AUDIO_VOICE, sanitize_text_field( $voice ) );
        update_post_meta( $post_id, self::META_CONTENT_HASH, sanitize_text_field( $hash ) );
        update_post_meta( $post_id, self::META_GENERATION_STATUS, 'ready' );
        update_post_meta( $post_id, self::META_LAST_GENERATED, current_time( 'mysql' ) );
        update_post_meta( $post_id, self::META_STORAGE_PATH, sanitize_text_field( $storage_path ) );
        delete_post_meta( $post_id, self::META_ERROR_MESSAGE );
    }

    public static function save_failed( int $post_id, string $error_message ): void {
        update_post_meta( $post_id, self::META_GENERATION_STATUS, 'failed' );
        update_post_meta( $post_id, self::META_ERROR_MESSAGE, sanitize_text_field( $error_message ) );
    }

    public static function set_status( int $post_id, string $status ): void {
        update_post_meta( $post_id, self::META_GENERATION_STATUS, sanitize_key( $status ) );
    }

    public static function delete_data( int $post_id ): void {
        delete_post_meta( $post_id, self::META_AUDIO_URL );
        delete_post_meta( $post_id, self::META_AUDIO_DURATION );
        delete_post_meta( $post_id, self::META_AUDIO_PROVIDER );
        delete_post_meta( $post_id, self::META_AUDIO_VOICE );
        delete_post_meta( $post_id, self::META_CONTENT_HASH );
        delete_post_meta( $post_id, self::META_GENERATION_STATUS );
        delete_post_meta( $post_id, self::META_LAST_GENERATED );
        delete_post_meta( $post_id, self::META_ERROR_MESSAGE );
        delete_post_meta( $post_id, self::META_STORAGE_PATH );
    }
}