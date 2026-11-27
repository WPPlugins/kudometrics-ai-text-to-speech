<?php
/**
 * Content Processor: Prepares article text for speech synthesis and content-change detection.
 */

defined( 'ABSPATH' ) || exit;

class AI_TTS_Player_Content_Processor {

    /**
     * Extracts and normalizes clean, spoken text from a post.
     *
     * @param int|WP_Post $post_id Post ID or object.
     * @return string Normalized spoken text.
     */
    public static function get_clean_text( $post_id ): string {
        $post = get_post( $post_id );
        if ( ! $post ) {
            return '';
        }

        $raw_content = $post->post_content;

        // Strip shortcodes first.
        $content = strip_shortcodes( $raw_content );

        // Strip audio player embed shortcodes/tags if present.
        $content = preg_replace( '/\[ai_tts_player.*?\]/is', '', $content );

        // Remove <script>, <style>, and <noscript> tags with contents.
        $content = preg_replace( '/<(script|style|noscript)[^>]*?>.*?<\/\\1>/is', '', $content );

        // Convert blockquotes and headers with appropriate pauses (periods).
        $content = preg_replace( '/<\/(h[1-6]|p|blockquote|li)>/i', "$0. ", $content );

        // Strip all remaining HTML tags.
        $content = wp_strip_all_tags( $content, true );

        // Decode HTML entities.
        $content = html_entity_decode( $content, ENT_QUOTES | ENT_HTML5, 'UTF-8' );

        // Normalize whitespace and punctuation.
        $content = preg_replace( '/\s+/', ' ', $content );
        $content = preg_replace( '/\s+([,\.!\?;:])/', '$1', $content );
        $content = preg_replace( '/\.(\s*\.)+/', '.', $content );
        $content = trim( $content );

        // Prepend post title if configured.
        $title = html_entity_decode( get_the_title( $post_id ), ENT_QUOTES | ENT_HTML5, 'UTF-8' );
        if ( ! empty( $title ) ) {
            $content = $title . '. ' . $content;
        }

        /**
         * Filter final processed speech text before sending to providers.
         *
         * @param string  $content Processed text.
         * @param WP_Post $post    Original WP_Post object.
         */
        return (string) apply_filters( 'ai_tts_player_text', $content, $post );
    }

    /**
     * Calculates a content hash used to detect whether post content has changed.
     *
     * @param string $text Processed text.
     * @return string MD5 hash.
     */
    public static function get_content_hash( string $text ): string {
        return md5( $text );
    }
}