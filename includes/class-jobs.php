<?php
/**
 * Background & Lifecycle Jobs for AI TTS Player.
 */

defined( 'ABSPATH' ) || exit;

class AI_TTS_Player_Jobs {

    public static function init(): void {
        add_action( 'transition_post_status', [ __CLASS__, 'handle_post_transition' ], 10, 3 );
    }

    /**
     * Auto-generate speech on publish if enabled.
     *
     * @param string  $new_status
     * @param string  $old_status
     * @param WP_Post $post
     */
    public static function handle_post_transition( string $new_status, string $old_status, WP_Post $post ): void {
        if ( $new_status !== 'publish' || $old_status === 'publish' ) {
            return;
        }

        // Check if auto generate on publish is enabled
        $auto_gen = (bool) AI_TTS_Player_Settings::get( 'auto_generate_publish', false );
        if ( ! $auto_gen ) {
            return;
        }

        // Check supported post types
        $allowed_types = (array) AI_TTS_Player_Settings::get( 'post_types', [ 'post' ] );
        if ( ! in_array( $post->post_type, $allowed_types, true ) ) {
            return;
        }

        // Run speech generation
        AI_TTS_Player_Generator::generate_for_post( $post->ID );
    }
}
AI_TTS_Player_Jobs::init();