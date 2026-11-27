<?php
/**
 * Storage Registry for AI TTS Player.
 */

defined( 'ABSPATH' ) || exit;

class AI_TTS_Player_Storage_Registry {

    /**
     * @var array<string, AI_TTS_Player_Storage_Interface>
     */
    private static $storage_engines = [];

    public static function register( AI_TTS_Player_Storage_Interface $engine ): void {
        self::$storage_engines[ $engine->get_id() ] = $engine;
    }

    public static function get( string $id ): ?AI_TTS_Player_Storage_Interface {
        self::init_defaults();
        return self::$storage_engines[ $id ] ?? null;
    }

    /**
     * @return array<string, AI_TTS_Player_Storage_Interface>
     */
    public static function get_all(): array {
        self::init_defaults();
        return self::$storage_engines;
    }

    public static function get_active(): AI_TTS_Player_Storage_Interface {
        self::init_defaults();
        $active_id = (string) AI_TTS_Player_Settings::get( 'storage_engine', 'local' );
        return self::get( $active_id ) ?: self::$storage_engines['local'];
    }

    private static function init_defaults(): void {
        if ( ! isset( self::$storage_engines['local'] ) ) {
            self::register( new AI_TTS_Player_Storage_Local() );
            // Allow Pro add-on to register S3, R2, and custom storage engines
            do_action( 'kudometrics_tts_register_storage', __CLASS__ );
        }
    }
}