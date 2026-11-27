<?php
/**
 * Main Plugin Orchestrator Singleton.
 */

defined( 'ABSPATH' ) || exit;

class AI_TTS_Player_Plugin {

    private static $instance = null;

    public static function get_instance(): self {
        if ( null === self::$instance ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        add_action( 'wp_enqueue_scripts', [ $this, 'enqueue_frontend_assets' ] );
        add_action( 'admin_enqueue_scripts', [ $this, 'enqueue_admin_assets' ] );
    }

    public function enqueue_frontend_assets(): void {
        wp_enqueue_style(
            'ai-tts-player-css',
            AI_TTS_PLAYER_URL . 'assets/css/player.css',
            [],
            AI_TTS_PLAYER_VERSION
        );

        wp_enqueue_script(
            'ai-tts-player-js',
            AI_TTS_PLAYER_URL . 'assets/js/player.js',
            [],
            AI_TTS_PLAYER_VERSION,
            true
        );

        wp_localize_script( 'ai-tts-player-js', 'aiTtsPlayerI18n', [
            'play'        => __( 'Play audio narration', 'kudometrics-ai-text-to-speech' ),
            'pause'       => __( 'Pause audio narration', 'kudometrics-ai-text-to-speech' ),
            'unsupported' => __( 'Your browser does not support Web Speech synthesis.', 'kudometrics-ai-text-to-speech' ),
        ] );
    }

    public function enqueue_admin_assets( string $hook ): void {
        // Load on settings page and post editing screens
        if ( strpos( $hook, 'ai-tts-player' ) !== false || in_array( $hook, [ 'post.php', 'post-new.php' ], true ) ) {
            wp_enqueue_style(
                'ai-tts-player-css',
                AI_TTS_PLAYER_URL . 'assets/css/player.css',
                [],
                AI_TTS_PLAYER_VERSION
            );

            $css_ver = file_exists( AI_TTS_PLAYER_PATH . 'assets/css/admin.css' ) ? filemtime( AI_TTS_PLAYER_PATH . 'assets/css/admin.css' ) : AI_TTS_PLAYER_VERSION;
            $js_ver  = file_exists( AI_TTS_PLAYER_PATH . 'assets/js/admin.js' ) ? filemtime( AI_TTS_PLAYER_PATH . 'assets/js/admin.js' ) : AI_TTS_PLAYER_VERSION;

            wp_enqueue_style(
                'ai-tts-admin-css',
                AI_TTS_PLAYER_URL . 'assets/css/admin.css',
                [ 'dashicons' ],
                $css_ver
            );

            wp_enqueue_script(
                'ai-tts-admin-js',
                AI_TTS_PLAYER_URL . 'assets/js/admin.js',
                [ 'jquery' ],
                $js_ver,
                true
            );

            wp_localize_script( 'ai-tts-admin-js', 'aiTtsAdmin', [
                'ajax_url' => admin_url( 'admin-ajax.php' ),
                'nonce'    => wp_create_nonce( 'ai_tts_admin_nonce' ),
                'i18n'     => [
                    'testing'      => __( 'Testing connection...', 'kudometrics-ai-text-to-speech' ),
                    'generating'   => __( 'Generating audio...', 'kudometrics-ai-text-to-speech' ),
                    'deleting'     => __( 'Deleting audio...', 'kudometrics-ai-text-to-speech' ),
                    'confirm_del'  => __( 'Are you sure you want to delete this generated audio?', 'kudometrics-ai-text-to-speech' ),
                ],
            ] );

            if ( in_array( $hook, [ 'post.php', 'post-new.php' ], true ) ) {
                wp_enqueue_script(
                    'ai-tts-editor-js',
                    AI_TTS_PLAYER_URL . 'assets/js/editor.js',
                    [ 'jquery', 'wp-plugins', 'wp-edit-post', 'wp-element', 'wp-components', 'wp-data' ],
                    AI_TTS_PLAYER_VERSION,
                    true
                );
            }
        }
    }
}