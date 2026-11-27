<?php
/**
 * Uninstaller for AI Text to Speech & Audio Player for WordPress.
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

// Check if administrator opted into deleting data on uninstall.
$ai_tts_remove_data = (bool) get_option( 'ai_tts_player_remove_data_on_uninstall', false );

if ( $ai_tts_remove_data ) {
    // Delete all options.
    $ai_tts_options = [
        'ai_tts_player_tts_provider',
        'ai_tts_player_post_types',
        'ai_tts_player_auto_generate_publish',
        'ai_tts_player_player_position',
        'ai_tts_player_player_theme',
        'ai_tts_player_player_size',
        'ai_tts_player_player_title',
        'ai_tts_player_show_speed_controls',
        'ai_tts_player_show_volume_controls',
        'ai_tts_player_webspeech_voice',
        'ai_tts_player_storage_engine',
        'ai_tts_player_openai_api_key',
        'ai_tts_player_openai_model',
        'ai_tts_player_openai_voice',
        'ai_tts_player_openai_speed',
        'ai_tts_player_elevenlabs_api_key',
        'ai_tts_player_elevenlabs_model',
        'ai_tts_player_elevenlabs_voice',
        'ai_tts_player_ollama_endpoint',
        'ai_tts_player_ollama_model',
        'ai_tts_player_ollama_voice',
        'ai_tts_player_ollama_timeout',
        'ai_tts_player_s3_bucket',
        'ai_tts_player_s3_region',
        'ai_tts_player_s3_access_key',
        'ai_tts_player_s3_secret_key',
        'ai_tts_player_s3_public_url',
        'ai_tts_player_r2_account_id',
        'ai_tts_player_r2_bucket',
        'ai_tts_player_r2_access_key',
        'ai_tts_player_r2_secret_key',
        'ai_tts_player_r2_public_url',
        'ai_tts_player_debug_logging',
        'ai_tts_player_remove_data_on_uninstall',
    ];

    foreach ( $ai_tts_options as $ai_tts_opt ) {
        delete_option( $ai_tts_opt );
    }

    // Delete post meta.
    global $wpdb;
    // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
    $wpdb->query( "DELETE FROM {$wpdb->postmeta} WHERE meta_key LIKE '_ai_tts_%'" );

    // Delete cached voice transients.
    delete_transient( 'ai_tts_elevenlabs_voices' );
}