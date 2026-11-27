<?php
/**
 * Settings configuration and defaults for AI TTS Player.
 */

defined( 'ABSPATH' ) || exit;

class AI_TTS_Player_Settings {

    const OPTION_PREFIX = 'ai_tts_player_';

    public static function get_defaults(): array {
        return [
            'tts_provider'               => 'webspeech',
            'post_types'                 => [ 'post' ],
            'auto_generate_publish'      => 0,
            'player_position'            => 'before_content',
            'player_theme'               => 'default',
            'player_accent_color'        => '#2563eb',
            'player_bg_color'            => '#0f172a',
            'player_text_color'          => '#ffffff',
            'player_track_color'         => '#334155',
            'player_border_color'        => '#1e293b',
            'player_size'                => 'standard',
            'player_max_width'           => '100%',
            'player_border_radius'       => '12px',
            'player_alignment'           => 'center',
            'player_title'               => __( 'Listen to this article', 'kudometrics-ai-text-to-speech' ),
            'show_speed_controls'        => 1,
            'show_volume_controls'       => 1,
            'storage_engine'             => 'local',

            // Browser Web Speech
            'webspeech_voice'            => 'female',

            // OpenAI BYOK
            'openai_api_key'             => '',
            'openai_model'               => 'tts-1',
            'openai_voice'               => 'alloy',
            'openai_speed'               => '1.0',

            // ElevenLabs BYOK
            'elevenlabs_api_key'         => '',
            'elevenlabs_model'           => 'eleven_multilingual_v2',
            'elevenlabs_voice'           => '21m00Tcm4TlvDq8ikWAM', // Rachel default

            // Ollama Self-Hosted
            'ollama_endpoint'            => 'http://localhost:11434',
            'ollama_model'               => 'llama3',
            'ollama_voice'               => 'default',
            'ollama_timeout'             => 60,

            // S3 Storage
            's3_bucket'                  => '',
            's3_region'                  => 'us-east-1',
            's3_access_key'              => '',
            's3_secret_key'              => '',
            's3_public_url'              => '',

            // Cloudflare R2 Storage
            'r2_account_id'              => '',
            'r2_bucket'                  => '',
            'r2_access_key'              => '',
            'r2_secret_key'              => '',
            'r2_public_url'              => '',

            // Advanced
            'debug_logging'              => 0,
            'remove_data_on_uninstall'   => 0,
        ];
    }

    public static function set_defaults(): void {
        foreach ( self::get_defaults() as $key => $default_val ) {
            $opt_name = self::OPTION_PREFIX . $key;
            if ( false === get_option( $opt_name ) ) {
                add_option( $opt_name, $default_val );
            }
        }
    }

    public static function get( string $key, $default = null ) {
        $defaults = self::get_defaults();
        $fallback = $default !== null ? $default : ( $defaults[ $key ] ?? '' );
        return get_option( self::OPTION_PREFIX . $key, $fallback );
    }

    public static function set( string $key, $value ): bool {
        return update_option( self::OPTION_PREFIX . $key, $value );
    }
}