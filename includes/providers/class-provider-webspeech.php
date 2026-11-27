<?php
/**
 * Browser Web Speech Provider (Zero-config, client-side playback).
 */

defined( 'ABSPATH' ) || exit;

class AI_TTS_Player_Provider_WebSpeech implements AI_TTS_Player_Provider_Interface {

    public function get_id(): string {
        return 'webspeech';
    }

    public function get_label(): string {
        return __( 'Free Browser Voice (100% Free - No Setup Needed)', 'kudometrics-ai-text-to-speech' );
    }

    public function get_description(): string {
        return __( 'Reads your articles out loud directly in the visitor\'s web browser. Completely free forever, works instantly, and needs zero API keys or accounts!', 'kudometrics-ai-text-to-speech' );
    }

    public function creates_audio_file(): bool {
        return false;
    }

    public function get_voices(): array {
        return [
            'female' => __( 'Woman Voice (Natural Female)', 'kudometrics-ai-text-to-speech' ),
            'male'   => __( 'Man Voice (Natural Male)', 'kudometrics-ai-text-to-speech' ),
            'auto'   => __( 'Device Default Voice', 'kudometrics-ai-text-to-speech' ),
        ];
    }

    public function synthesize( string $text, string $voice = '', array $options = [] ): array {
        return [
            'success'    => true,
            'audio_data' => '',
            'duration'   => 0,
        ];
    }

    public function test_connection( array $params = [] ): array {
        return [
            'success' => true,
            'message' => __( 'Browser Web Speech is active and ready. No API keys required.', 'kudometrics-ai-text-to-speech' ),
        ];
    }
}