<?php
/**
 * Provider Registry for AI TTS Player.
 */

defined( 'ABSPATH' ) || exit;

class AI_TTS_Player_Provider_Registry {

    /**
     * @var array<string, AI_TTS_Player_Provider_Interface>
     */
    private static $providers = [];

    public static function register( AI_TTS_Player_Provider_Interface $provider ): void {
        self::$providers[ $provider->get_id() ] = $provider;
    }

    public static function get( string $id ): ?AI_TTS_Player_Provider_Interface {
        self::init_defaults();
        return self::$providers[ $id ] ?? null;
    }

    /**
     * @return array<string, AI_TTS_Player_Provider_Interface>
     */
    public static function get_all(): array {
        self::init_defaults();
        return self::$providers;
    }

    public static function get_active(): AI_TTS_Player_Provider_Interface {
        self::init_defaults();
        $active_id = (string) AI_TTS_Player_Settings::get( 'tts_provider', 'webspeech' );
        return self::get( $active_id ) ?: self::$providers['webspeech'];
    }

    private static function init_defaults(): void {
        if ( ! isset( self::$providers['webspeech'] ) ) {
            self::register( new AI_TTS_Player_Provider_WebSpeech() );
            // Allow Pro add-on to register Cloud AI providers (OpenAI, ElevenLabs, Ollama, Google Cloud, Azure, Polly, etc.)
            do_action( 'kudometrics_tts_register_providers', __CLASS__ );
        }
    }
}