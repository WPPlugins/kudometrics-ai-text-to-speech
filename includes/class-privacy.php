<?php
/**
 * Privacy policy declarations for AI TTS Player.
 */

defined( 'ABSPATH' ) || exit;

class AI_TTS_Player_Privacy {

    public static function init(): void {
        add_action( 'admin_init', [ __CLASS__, 'add_privacy_policy_content' ] );
    }

    public static function add_privacy_policy_content(): void {
        if ( ! function_exists( 'wp_add_privacy_policy_content' ) ) {
            return;
        }

        $content = sprintf(
            '<h2>%s</h2>' .
            '<p>%s</p>' .
            '<h3>%s</h3>' .
            '<p>%s</p>' .
            '<h3>%s</h3>' .
            '<p>%s</p>' .
            '<h3>%s</h3>' .
            '<p>%s</p>',
            esc_html__( 'AI Text to Speech & Audio Player', 'kudometrics-ai-text-to-speech' ),
            esc_html__( 'This plugin enables audio narration for website articles. Depending on site configuration, speech synthesis is handled in one of the following ways:', 'kudometrics-ai-text-to-speech' ),
            esc_html__( 'Browser Web Speech', 'kudometrics-ai-text-to-speech' ),
            esc_html__( 'When using Browser Web Speech mode, article text is synthesized directly by the visitor\'s web browser. No audio file is generated or stored on our server, and no post content is sent to third-party TTS services.', 'kudometrics-ai-text-to-speech' ),
            esc_html__( 'Cloud Speech Services (OpenAI / ElevenLabs)', 'kudometrics-ai-text-to-speech' ),
            esc_html__( 'When configured with site administrator API credentials, published article text is sent directly to OpenAI or ElevenLabs for audio synthesis. No visitor personal data is transmitted.', 'kudometrics-ai-text-to-speech' ),
            esc_html__( 'Self-Hosted Ollama', 'kudometrics-ai-text-to-speech' ),
            esc_html__( 'When configured with a self-hosted Ollama server, article text is processed by the administrator-controlled Ollama instance. No external third-party service receives the text.', 'kudometrics-ai-text-to-speech' )
        );

        wp_add_privacy_policy_content(
            __( 'AI Text to Speech Player', 'kudometrics-ai-text-to-speech' ),
            wp_kses_post( wpautop( $content, false ) )
        );
    }
}
AI_TTS_Player_Privacy::init();