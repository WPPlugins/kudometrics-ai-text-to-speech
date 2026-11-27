<?php
/**
 * Admin Manager: Settings pages, AJAX endpoints, and Classic/Gutenberg metaboxes.
 */

defined( 'ABSPATH' ) || exit;

class AI_TTS_Player_Admin {

    public static function init(): void {
        add_action( 'admin_menu', [ __CLASS__, 'register_admin_menu' ] );
        add_action( 'admin_init', [ __CLASS__, 'save_settings' ] );
        add_action( 'add_meta_boxes', [ __CLASS__, 'register_meta_boxes' ] );
        add_action( 'admin_head', [ __CLASS__, 'suppress_external_admin_notices' ] );
        add_action( 'in_admin_header', [ __CLASS__, 'suppress_external_admin_notices' ], 1 );

        // AJAX handlers
        add_action( 'wp_ajax_ai_tts_test_connection', [ __CLASS__, 'ajax_test_connection' ] );
        add_action( 'wp_ajax_ai_tts_generate_audio', [ __CLASS__, 'ajax_generate_audio' ] );
        add_action( 'wp_ajax_ai_tts_delete_audio', [ __CLASS__, 'ajax_delete_audio' ] );
        add_action( 'wp_ajax_ai_tts_get_post_status', [ __CLASS__, 'ajax_get_post_status' ] );
    }

    public static function suppress_external_admin_notices(): void {
        $screen = get_current_screen();
        if ( ! $screen || ( false === strpos( $screen->id, 'ai-tts' ) && false === strpos( $screen->id, 'kudometrics' ) ) ) {
            return;
        }

        remove_all_actions( 'admin_notices' );
        remove_all_actions( 'all_admin_notices' );
        remove_all_actions( 'user_admin_notices' );
        remove_all_actions( 'network_admin_notices' );
    }

    public static function register_admin_menu(): void {
        add_options_page(
            __( 'KudoMetrics AI Text to Speech', 'kudometrics-ai-text-to-speech' ),
            __( 'AI Text to Speech', 'kudometrics-ai-text-to-speech' ),
            'manage_options',
            'ai-tts-player',
            [ __CLASS__, 'render_settings_page' ]
        );
    }

    public static function render_settings_page(): void {
        if ( ! current_user_can( 'manage_options' ) ) {
            wp_die( esc_html__( 'You do not have sufficient permissions to access this page.', 'kudometrics-ai-text-to-speech' ) );
        }

        require_once AI_TTS_PLAYER_PATH . 'admin/views/settings-page.php';
    }

    public static function save_settings(): void {
        if ( ! isset( $_POST['ai_tts_save_settings_nonce'] ) ) {
            return;
        }

        if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ai_tts_save_settings_nonce'] ) ), 'ai_tts_save_settings' ) ) {
            add_settings_error( 'ai_tts_player', 'nonce_error', __( 'Security check failed. Please refresh and try again.', 'kudometrics-ai-text-to-speech' ), 'error' );
            return;
        }

        if ( ! current_user_can( 'manage_options' ) ) {
            add_settings_error( 'ai_tts_player', 'perm_error', __( 'Insufficient permissions.', 'kudometrics-ai-text-to-speech' ), 'error' );
            return;
        }

        // Provider & General
        $allowed_providers = array_keys( AI_TTS_Player_Provider_Registry::get_all() );
        $provider = isset( $_POST['tts_provider'] ) ? sanitize_key( wp_unslash( $_POST['tts_provider'] ) ) : 'webspeech';
        if ( in_array( $provider, $allowed_providers, true ) ) {
            AI_TTS_Player_Settings::set( 'tts_provider', $provider );
        }

        $post_types = isset( $_POST['post_types'] ) ? array_map( 'sanitize_key', (array) wp_unslash( $_POST['post_types'] ) ) : [ 'post' ];
        AI_TTS_Player_Settings::set( 'post_types', $post_types );

        AI_TTS_Player_Settings::set( 'auto_generate_publish', ! empty( $_POST['auto_generate_publish'] ) ? 1 : 0 );

        $allowed_pos = [ 'before_content', 'after_content', 'manual' ];
        $pos = isset( $_POST['player_position'] ) ? sanitize_key( wp_unslash( $_POST['player_position'] ) ) : 'before_content';
        if ( in_array( $pos, $allowed_pos, true ) ) {
            AI_TTS_Player_Settings::set( 'player_position', $pos );
        }

        $allowed_themes = [ 'default', 'dark', 'compact', 'card', 'custom' ];
        $theme = isset( $_POST['player_theme'] ) ? sanitize_key( wp_unslash( $_POST['player_theme'] ) ) : 'default';
        if ( in_array( $theme, $allowed_themes, true ) ) {
            AI_TTS_Player_Settings::set( 'player_theme', $theme );
        }

        // Custom theme colors
        if ( isset( $_POST['player_accent_color'] ) ) {
            AI_TTS_Player_Settings::set( 'player_accent_color', sanitize_hex_color( wp_unslash( $_POST['player_accent_color'] ) ) ?: '#2563eb' );
        }
        if ( isset( $_POST['player_bg_color'] ) ) {
            AI_TTS_Player_Settings::set( 'player_bg_color', sanitize_hex_color( wp_unslash( $_POST['player_bg_color'] ) ) ?: '#0f172a' );
        }
        if ( isset( $_POST['player_text_color'] ) ) {
            AI_TTS_Player_Settings::set( 'player_text_color', sanitize_hex_color( wp_unslash( $_POST['player_text_color'] ) ) ?: '#ffffff' );
        }
        if ( isset( $_POST['player_track_color'] ) ) {
            AI_TTS_Player_Settings::set( 'player_track_color', sanitize_hex_color( wp_unslash( $_POST['player_track_color'] ) ) ?: '#334155' );
        }
        if ( isset( $_POST['player_border_color'] ) ) {
            AI_TTS_Player_Settings::set( 'player_border_color', sanitize_hex_color( wp_unslash( $_POST['player_border_color'] ) ) ?: '#1e293b' );
        }

        $allowed_sizes = [ 'standard', 'small', 'large', 'button_only' ];
        $size = isset( $_POST['player_size'] ) ? sanitize_key( wp_unslash( $_POST['player_size'] ) ) : 'standard';
        if ( in_array( $size, $allowed_sizes, true ) ) {
            AI_TTS_Player_Settings::set( 'player_size', $size );
        }

        // Size & Dimensions
        if ( isset( $_POST['player_max_width'] ) ) {
            AI_TTS_Player_Settings::set( 'player_max_width', sanitize_text_field( wp_unslash( $_POST['player_max_width'] ) ) );
        }
        if ( isset( $_POST['player_border_radius'] ) ) {
            AI_TTS_Player_Settings::set( 'player_border_radius', sanitize_text_field( wp_unslash( $_POST['player_border_radius'] ) ) );
        }
        if ( isset( $_POST['player_alignment'] ) ) {
            $allowed_align = [ 'center', 'left', 'right' ];
            $align = sanitize_key( wp_unslash( $_POST['player_alignment'] ) );
            if ( in_array( $align, $allowed_align, true ) ) {
                AI_TTS_Player_Settings::set( 'player_alignment', $align );
            }
        }

        AI_TTS_Player_Settings::set( 'player_title', sanitize_text_field( wp_unslash( $_POST['player_title'] ?? '' ) ) );
        AI_TTS_Player_Settings::set( 'show_speed_controls', ! empty( $_POST['show_speed_controls'] ) ? 1 : 0 );
        AI_TTS_Player_Settings::set( 'show_volume_controls', ! empty( $_POST['show_volume_controls'] ) ? 1 : 0 );

        // Browser Web Speech settings
        if ( isset( $_POST['webspeech_voice'] ) ) {
            AI_TTS_Player_Settings::set( 'webspeech_voice', sanitize_key( wp_unslash( $_POST['webspeech_voice'] ) ) );
        }

        // Storage Engine (dynamically populated from active registry)
        $allowed_storage = array_keys( AI_TTS_Player_Storage_Registry::get_all() );
        $storage = isset( $_POST['storage_engine'] ) ? sanitize_key( wp_unslash( $_POST['storage_engine'] ) ) : 'local';
        if ( in_array( $storage, $allowed_storage, true ) ) {
            AI_TTS_Player_Settings::set( 'storage_engine', $storage );
        }

        // OpenAI settings
        if ( isset( $_POST['openai_api_key'] ) ) {
            AI_TTS_Player_Settings::set( 'openai_api_key', sanitize_text_field( wp_unslash( $_POST['openai_api_key'] ) ) );
        }
        if ( isset( $_POST['openai_model'] ) ) {
            AI_TTS_Player_Settings::set( 'openai_model', sanitize_text_field( wp_unslash( $_POST['openai_model'] ) ) );
        }
        if ( isset( $_POST['openai_voice'] ) ) {
            AI_TTS_Player_Settings::set( 'openai_voice', sanitize_text_field( wp_unslash( $_POST['openai_voice'] ) ) );
        }
        if ( isset( $_POST['openai_speed'] ) ) {
            AI_TTS_Player_Settings::set( 'openai_speed', sanitize_text_field( wp_unslash( $_POST['openai_speed'] ) ) );
        }

        // ElevenLabs settings
        if ( isset( $_POST['elevenlabs_api_key'] ) ) {
            AI_TTS_Player_Settings::set( 'elevenlabs_api_key', sanitize_text_field( wp_unslash( $_POST['elevenlabs_api_key'] ) ) );
        }
        if ( isset( $_POST['elevenlabs_model'] ) ) {
            AI_TTS_Player_Settings::set( 'elevenlabs_model', sanitize_text_field( wp_unslash( $_POST['elevenlabs_model'] ) ) );
        }
        if ( isset( $_POST['elevenlabs_voice'] ) ) {
            AI_TTS_Player_Settings::set( 'elevenlabs_voice', sanitize_text_field( wp_unslash( $_POST['elevenlabs_voice'] ) ) );
        }

        // Ollama settings
        if ( isset( $_POST['ollama_endpoint'] ) ) {
            AI_TTS_Player_Settings::set( 'ollama_endpoint', esc_url_raw( wp_unslash( $_POST['ollama_endpoint'] ) ) );
        }
        if ( isset( $_POST['ollama_model'] ) ) {
            AI_TTS_Player_Settings::set( 'ollama_model', sanitize_text_field( wp_unslash( $_POST['ollama_model'] ) ) );
        }
        if ( isset( $_POST['ollama_voice'] ) ) {
            AI_TTS_Player_Settings::set( 'ollama_voice', sanitize_text_field( wp_unslash( $_POST['ollama_voice'] ) ) );
        }
        if ( isset( $_POST['ollama_timeout'] ) ) {
            AI_TTS_Player_Settings::set( 'ollama_timeout', absint( $_POST['ollama_timeout'] ) );
        }

        // Fire action hook for Pro add-on or extensions to process extra settings (sanitized data)
        $sanitized_post = map_deep( wp_unslash( $_POST ), 'sanitize_text_field' );
        do_action( 'kudometrics_tts_save_extra_settings', $sanitized_post );

        // Advanced
        AI_TTS_Player_Settings::set( 'debug_logging', ! empty( $_POST['debug_logging'] ) ? 1 : 0 );
        AI_TTS_Player_Settings::set( 'remove_data_on_uninstall', ! empty( $_POST['remove_data_on_uninstall'] ) ? 1 : 0 );

        add_settings_error( 'ai_tts_player', 'settings_saved', __( 'Settings saved successfully!', 'kudometrics-ai-text-to-speech' ), 'updated' );
    }

    public static function register_meta_boxes(): void {
        $allowed_types = (array) AI_TTS_Player_Settings::get( 'post_types', [ 'post' ] );
        foreach ( $allowed_types as $pt ) {
            add_meta_box(
                'ai_tts_player_metabox',
                __( 'AI Text to Speech & Audio Narration', 'kudometrics-ai-text-to-speech' ),
                [ __CLASS__, 'render_metabox' ],
                $pt,
                'side',
                'high'
            );
        }
    }

    public static function render_metabox( WP_Post $post ): void {
        require_once AI_TTS_PLAYER_PATH . 'admin/views/metabox-post.php';
    }

    /**
     * AJAX Test Connection.
     */
    public static function ajax_test_connection(): void {
        $raw_nonce = '';
        if ( isset( $_POST['nonce'] ) ) {
            $raw_nonce = sanitize_text_field( wp_unslash( $_POST['nonce'] ) );
        } elseif ( isset( $_POST['_ajax_nonce'] ) ) {
            $raw_nonce = sanitize_text_field( wp_unslash( $_POST['_ajax_nonce'] ) );
        } elseif ( isset( $_POST['ai_tts_save_settings_nonce'] ) ) {
            $raw_nonce = sanitize_text_field( wp_unslash( $_POST['ai_tts_save_settings_nonce'] ) );
        }

        if ( ! wp_verify_nonce( $raw_nonce, 'ai_tts_admin_nonce' ) && ! wp_verify_nonce( $raw_nonce, 'ai_tts_save_settings' ) ) {
            wp_send_json_error( [ 'message' => __( 'Security verification failed. Please refresh the page.', 'kudometrics-ai-text-to-speech' ) ] );
        }

        if ( ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error( [ 'message' => __( 'Unauthorized user.', 'kudometrics-ai-text-to-speech' ) ] );
        }

        $target = isset( $_POST['target'] ) ? sanitize_key( wp_unslash( $_POST['target'] ) ) : '';
        $params = [];
        if ( isset( $_POST['api_key'] ) ) {
            $params['api_key'] = sanitize_text_field( wp_unslash( $_POST['api_key'] ) );
        }
        if ( isset( $_POST['endpoint'] ) ) {
            $params['endpoint'] = esc_url_raw( wp_unslash( $_POST['endpoint'] ) );
        }
        if ( isset( $_POST['model'] ) ) {
            $params['model'] = sanitize_text_field( wp_unslash( $_POST['model'] ) );
        }

        try {
            if ( in_array( $target, [ 'openai', 'elevenlabs', 'ollama', 'webspeech' ], true ) ) {
                $provider = AI_TTS_Player_Provider_Registry::get( $target );
                if ( $provider ) {
                    $res = $provider->test_connection( $params );
                    if ( ! empty( $res['success'] ) ) {
                        wp_send_json_success( [ 'message' => $res['message'] ?? __( 'Connection verified successfully!', 'kudometrics-ai-text-to-speech' ) ] );
                    } else {
                        $err = $res['message'] ?? $res['error'] ?? __( 'Connection test failed.', 'kudometrics-ai-text-to-speech' );
                        wp_send_json_error( [ 'message' => $err ] );
                    }
                }
            }

            if ( in_array( $target, [ 'local', 's3', 'r2' ], true ) ) {
                $storage = AI_TTS_Player_Storage_Registry::get( $target );
                if ( $storage ) {
                    $res = $storage->test_connection();
                    if ( ! empty( $res['success'] ) ) {
                        wp_send_json_success( [ 'message' => $res['message'] ?? __( 'Storage connection verified!', 'kudometrics-ai-text-to-speech' ) ] );
                    } else {
                        $err = $res['message'] ?? $res['error'] ?? __( 'Storage connection test failed.', 'kudometrics-ai-text-to-speech' );
                        wp_send_json_error( [ 'message' => $err ] );
                    }
                }
            }
        } catch ( \Throwable $e ) {
            wp_send_json_error( [ 'message' => $e->getMessage() ] );
        }

        wp_send_json_error( [ 'message' => __( 'Unknown target for test connection.', 'kudometrics-ai-text-to-speech' ) ] );
    }

    /**
     * AJAX Audio Generation.
     */
    public static function ajax_generate_audio(): void {
        $raw_nonce = '';
        if ( isset( $_POST['nonce'] ) ) {
            $raw_nonce = sanitize_text_field( wp_unslash( $_POST['nonce'] ) );
        } elseif ( isset( $_POST['_ajax_nonce'] ) ) {
            $raw_nonce = sanitize_text_field( wp_unslash( $_POST['_ajax_nonce'] ) );
        } elseif ( isset( $_POST['ai_tts_save_settings_nonce'] ) ) {
            $raw_nonce = sanitize_text_field( wp_unslash( $_POST['ai_tts_save_settings_nonce'] ) );
        }

        if ( ! wp_verify_nonce( $raw_nonce, 'ai_tts_admin_nonce' ) && ! wp_verify_nonce( $raw_nonce, 'ai_tts_save_settings' ) ) {
            wp_send_json_error( [ 'message' => __( 'Security verification failed. Please refresh the page.', 'kudometrics-ai-text-to-speech' ) ] );
        }

        $post_id = isset( $_POST['post_id'] ) ? absint( wp_unslash( $_POST['post_id'] ) ) : 0;
        if ( ! $post_id || ! current_user_can( 'edit_post', $post_id ) ) {
            wp_send_json_error( [ 'message' => __( 'Permission denied or invalid post ID.', 'kudometrics-ai-text-to-speech' ) ] );
        }

        $res = AI_TTS_Player_Generator::generate_for_post( $post_id, true );
        if ( $res['success'] ) {
            wp_send_json_success( $res );
        } else {
            wp_send_json_error( $res );
        }
    }

    /**
     * AJAX Delete Audio.
     */
    public static function ajax_delete_audio(): void {
        $raw_nonce = '';
        if ( isset( $_POST['nonce'] ) ) {
            $raw_nonce = sanitize_text_field( wp_unslash( $_POST['nonce'] ) );
        } elseif ( isset( $_POST['_ajax_nonce'] ) ) {
            $raw_nonce = sanitize_text_field( wp_unslash( $_POST['_ajax_nonce'] ) );
        } elseif ( isset( $_POST['ai_tts_save_settings_nonce'] ) ) {
            $raw_nonce = sanitize_text_field( wp_unslash( $_POST['ai_tts_save_settings_nonce'] ) );
        }

        if ( ! wp_verify_nonce( $raw_nonce, 'ai_tts_admin_nonce' ) && ! wp_verify_nonce( $raw_nonce, 'ai_tts_save_settings' ) ) {
            wp_send_json_error( [ 'message' => __( 'Security verification failed. Please refresh the page.', 'kudometrics-ai-text-to-speech' ) ] );
        }

        $post_id = isset( $_POST['post_id'] ) ? absint( wp_unslash( $_POST['post_id'] ) ) : 0;
        if ( ! $post_id || ! current_user_can( 'edit_post', $post_id ) ) {
            wp_send_json_error( [ 'message' => __( 'Permission denied or invalid post ID.', 'kudometrics-ai-text-to-speech' ) ] );
        }

        $old_path = AI_TTS_Player_Post_Meta::get_storage_path( $post_id );
        if ( ! empty( $old_path ) ) {
            $storage = AI_TTS_Player_Storage_Registry::get_active();
            $storage->delete( $old_path );
        }

        AI_TTS_Player_Post_Meta::delete_data( $post_id );

        wp_send_json_success( [ 'message' => __( 'Audio deleted successfully.', 'kudometrics-ai-text-to-speech' ) ] );
    }

    /**
     * AJAX Get Post Status.
     */
    public static function ajax_get_post_status(): void {
        $raw_nonce = isset( $_REQUEST['nonce'] ) ? sanitize_text_field( wp_unslash( $_REQUEST['nonce'] ) ) : '';
        if ( ! wp_verify_nonce( $raw_nonce, 'ai_tts_admin_nonce' ) ) {
            wp_send_json_error( [ 'message' => __( 'Security verification failed.', 'kudometrics-ai-text-to-speech' ) ] );
        }

        $post_id = isset( $_GET['post_id'] ) ? absint( wp_unslash( $_GET['post_id'] ) ) : 0;
        if ( ! $post_id || ! current_user_can( 'edit_post', $post_id ) ) {
            wp_send_json_error( [ 'message' => __( 'Permission denied.', 'kudometrics-ai-text-to-speech' ) ] );
        }

        wp_send_json_success( [
            'status'         => AI_TTS_Player_Post_Meta::get_status( $post_id ),
            'audio_url'      => AI_TTS_Player_Post_Meta::get_audio_url( $post_id ),
            'duration'       => AI_TTS_Player_Post_Meta::get_duration( $post_id ),
            'provider'       => AI_TTS_Player_Post_Meta::get_provider( $post_id ),
            'voice'          => AI_TTS_Player_Post_Meta::get_voice( $post_id ),
            'last_generated' => AI_TTS_Player_Post_Meta::get_last_generated( $post_id ),
            'error'          => AI_TTS_Player_Post_Meta::get_error( $post_id ),
        ] );
    }
}
AI_TTS_Player_Admin::init();