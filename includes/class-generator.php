<?php
/**
 * Speech Generator Orchestrator.
 */

defined( 'ABSPATH' ) || exit;

class AI_TTS_Player_Generator {

    /**
     * Generate speech for a given post.
     *
     * @param int  $post_id Post ID.
     * @param bool $force   Whether to force regeneration even if current.
     * @return array{success:bool, message?:string, audio_url?:string, error?:string, error_code?:string}
     */
    public static function generate_for_post( int $post_id, bool $force = false ): array {
        $post = get_post( $post_id );
        if ( ! $post ) {
            return [
                'success' => false,
                'error'   => __( 'Invalid post ID.', 'kudometrics-ai-text-to-speech' ),
            ];
        }

        // Duplicate request lock (60 seconds expiration)
        $lock_key = 'ai_tts_lock_' . $post_id;
        if ( ! $force && get_transient( $lock_key ) ) {
            return [
                'success' => false,
                'error'   => __( 'Speech generation is already in progress for this post.', 'kudometrics-ai-text-to-speech' ),
            ];
        }
        set_transient( $lock_key, 1, 60 );
        AI_TTS_Player_Post_Meta::set_status( $post_id, 'processing' );

        $clean_text = AI_TTS_Player_Content_Processor::get_clean_text( $post_id );
        if ( empty( $clean_text ) ) {
            delete_transient( $lock_key );
            AI_TTS_Player_Post_Meta::save_failed( $post_id, __( 'Post content is empty. Nothing to synthesize.', 'kudometrics-ai-text-to-speech' ) );
            return [
                'success' => false,
                'error'   => __( 'Post content is empty. Nothing to synthesize.', 'kudometrics-ai-text-to-speech' ),
            ];
        }

        $content_hash = AI_TTS_Player_Content_Processor::get_content_hash( $clean_text );
        $provider     = AI_TTS_Player_Provider_Registry::get_active();

        // If Web Speech provider is selected, no server-side audio is generated
        if ( ! $provider->creates_audio_file() ) {
            delete_transient( $lock_key );
            AI_TTS_Player_Post_Meta::save_success( $post_id, 'webspeech://client', 0, $provider->get_id(), 'browser_default', $content_hash, '' );
            return [
                'success'   => true,
                'message'   => __( 'Browser Web Speech mode active. Audio is synthesized dynamically on client browsers.', 'kudometrics-ai-text-to-speech' ),
                'audio_url' => 'webspeech://client',
            ];
        }

        // Synthesize audio
        AI_TTS_Player_Logger::log( sprintf( 'Starting speech generation for post %d using provider %s', $post_id, $provider->get_id() ) );
        $synth_res = $provider->synthesize( $clean_text );

        if ( ! $synth_res['success'] || empty( $synth_res['audio_data'] ) ) {
            delete_transient( $lock_key );
            $err_msg = $synth_res['error'] ?? __( 'Speech synthesis failed.', 'kudometrics-ai-text-to-speech' );
            AI_TTS_Player_Post_Meta::save_failed( $post_id, $err_msg );
            return [
                'success'    => false,
                'error'      => $err_msg,
                'error_code' => $synth_res['error_code'] ?? 'generation_failed',
            ];
        }

        // Save audio to active storage
        $storage  = AI_TTS_Player_Storage_Registry::get_active();
        $filename = sprintf( 'post-%d-%s.mp3', $post_id, substr( $content_hash, 0, 8 ) );

        // If old storage path existed, clean it up
        $old_path = AI_TTS_Player_Post_Meta::get_storage_path( $post_id );
        if ( ! empty( $old_path ) ) {
            $storage->delete( $old_path );
        }

        $save_res = $storage->save( $synth_res['audio_data'], $filename, 'audio/mpeg' );
        delete_transient( $lock_key );

        if ( ! $save_res['success'] || empty( $save_res['url'] ) ) {
            $err_msg = $save_res['error'] ?? __( 'Failed to save audio file to storage.', 'kudometrics-ai-text-to-speech' );
            AI_TTS_Player_Post_Meta::save_failed( $post_id, $err_msg );
            return [
                'success'    => false,
                'error'      => $err_msg,
                'error_code' => 'storage_failed',
            ];
        }

        $voice = (string) AI_TTS_Player_Settings::get( $provider->get_id() . '_voice', 'default' );
        AI_TTS_Player_Post_Meta::save_success(
            $post_id,
            $save_res['url'],
            $synth_res['duration'] ?? 0,
            $provider->get_id(),
            $voice,
            $content_hash,
            $save_res['path'] ?? ''
        );

        AI_TTS_Player_Logger::log( sprintf( 'Successfully generated audio for post %d: %s', $post_id, $save_res['url'] ) );

        return [
            'success'   => true,
            'audio_url' => $save_res['url'],
            'duration'  => $synth_res['duration'] ?? 0,
            'message'   => __( 'Audio generated successfully!', 'kudometrics-ai-text-to-speech' ),
        ];
    }
}