<?php
/**
 * Classic Editor Post Meta Box View.
 */

defined( 'ABSPATH' ) || exit;

$ai_tts_post_id       = $post->ID;
$ai_tts_status        = AI_TTS_Player_Post_Meta::get_status( $ai_tts_post_id );
$ai_tts_audio_url     = AI_TTS_Player_Post_Meta::get_audio_url( $ai_tts_post_id );
$ai_tts_provider      = AI_TTS_Player_Post_Meta::get_provider( $ai_tts_post_id ) ?: (string) AI_TTS_Player_Settings::get( 'tts_provider', 'webspeech' );
$ai_tts_last_gen      = AI_TTS_Player_Post_Meta::get_last_generated( $ai_tts_post_id );
$ai_tts_error_msg     = AI_TTS_Player_Post_Meta::get_error( $ai_tts_post_id );

$ai_tts_status_labels = [
    'not_generated' => __( 'Not Generated', 'kudometrics-ai-text-to-speech' ),
    'processing'    => __( 'Processing...', 'kudometrics-ai-text-to-speech' ),
    'ready'         => __( 'Ready / Current', 'kudometrics-ai-text-to-speech' ),
    'outdated'      => __( 'Outdated (Post modified)', 'kudometrics-ai-text-to-speech' ),
    'failed'        => __( 'Generation Failed', 'kudometrics-ai-text-to-speech' ),
];
?>
<div class="ai-tts-metabox-wrap" data-post-id="<?php echo esc_attr( $ai_tts_post_id ); ?>">
    <div class="ai-tts-mb-status-line">
        <strong><?php esc_html_e( 'Status:', 'kudometrics-ai-text-to-speech' ); ?></strong>
        <span class="ai-tts-badge ai-tts-badge-<?php echo esc_attr( $ai_tts_status ); ?>">
            <?php echo esc_html( $ai_tts_status_labels[ $ai_tts_status ] ?? ucfirst( $ai_tts_status ) ); ?>
        </span>
    </div>

    <?php if ( ! empty( $ai_tts_last_gen ) ) : ?>
        <p class="description">
            <?php
            /* translators: %s: Date and time when the audio was last generated */
            printf( esc_html__( 'Last generated: %s', 'kudometrics-ai-text-to-speech' ), esc_html( $ai_tts_last_gen ) );
            ?>
        </p>
    <?php endif; ?>

    <?php if ( $ai_tts_status === 'failed' && ! empty( $ai_tts_error_msg ) ) : ?>
        <div class="notice notice-error inline" style="margin: 8px 0; padding: 6px 10px;">
            <p><?php echo esc_html( $ai_tts_error_msg ); ?></p>
        </div>
    <?php endif; ?>

    <?php if ( ! empty( $ai_tts_audio_url ) && $ai_tts_audio_url !== 'webspeech://client' ) : ?>
        <div class="ai-tts-mb-preview" style="margin: 10px 0;">
            <audio controls src="<?php echo esc_url( $ai_tts_audio_url ); ?>" style="width: 100%; height: 32px;"></audio>
        </div>
    <?php endif; ?>

    <div class="ai-tts-mb-actions" style="margin-top: 12px; display: flex; gap: 8px; flex-wrap: wrap;">
        <button type="button" class="button button-primary ai-tts-generate-btn" data-post-id="<?php echo esc_attr( $ai_tts_post_id ); ?>">
            <?php echo ( ! empty( $ai_tts_audio_url ) ? esc_html__( 'Regenerate Audio', 'kudometrics-ai-text-to-speech' ) : esc_html__( 'Generate Audio', 'kudometrics-ai-text-to-speech' ) ); ?>
        </button>

        <?php if ( ! empty( $ai_tts_audio_url ) ) : ?>
            <button type="button" class="button button-link-delete ai-tts-delete-btn" data-post-id="<?php echo esc_attr( $ai_tts_post_id ); ?>">
                <?php esc_html_e( 'Delete Audio', 'kudometrics-ai-text-to-speech' ); ?>
            </button>
        <?php endif; ?>
    </div>

    <p class="description" style="margin-top: 10px;">
        <?php
        /* translators: %s: Active Text-to-Speech provider name */
        printf( esc_html__( 'Active provider: %s', 'kudometrics-ai-text-to-speech' ), '<strong>' . esc_html( ucfirst( $ai_tts_provider ) ) . '</strong>' );
        ?>
    </p>
</div>