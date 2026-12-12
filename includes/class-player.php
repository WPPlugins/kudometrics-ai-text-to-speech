<?php
/**
 * Frontend Player Component & Shortcode Handler.
 */

defined( 'ABSPATH' ) || exit;

class AI_TTS_Player_Player {

    public static function init(): void {
        add_filter( 'the_content', [ __CLASS__, 'filter_content' ], 20 );
        add_shortcode( 'kudometrics_player', [ __CLASS__, 'render_shortcode' ] );
        add_shortcode( 'ai_tts_player', [ __CLASS__, 'render_shortcode' ] );
    }

    /**
     * Automatically inject player before or after post content.
     */
    public static function filter_content( string $content ): string {
        if ( ! is_singular() || ! in_the_loop() || ! is_main_query() ) {
            return $content;
        }

        $post_id = get_the_ID();
        if ( ! $post_id ) {
            return $content;
        }

        $allowed_types = (array) AI_TTS_Player_Settings::get( 'post_types', [ 'post' ] );
        if ( ! in_array( get_post_type( $post_id ), $allowed_types, true ) ) {
            return $content;
        }

        $position = (string) AI_TTS_Player_Settings::get( 'player_position', 'before_content' );
        if ( $position === 'manual' ) {
            return $content;
        }

        $player_html = self::render_player( $post_id );
        if ( empty( $player_html ) ) {
            return $content;
        }

        if ( $position === 'after_content' ) {
            return $content . $player_html;
        }

        return $player_html . $content;
    }

    /**
     * Render player via shortcode [ai_tts_player].
     */
    public static function render_shortcode( $atts = [] ): string {
        $post_id = get_the_ID();
        if ( ! empty( $atts['post_id'] ) ) {
            $post_id = absint( $atts['post_id'] );
        }

        if ( ! $post_id ) {
            return '';
        }

        return self::render_player( $post_id );
    }

    /**
     * Renders the complete HTML audio player markup.
     */
    public static function render_player( int $post_id ): string {
        $provider_id = AI_TTS_Player_Settings::get( 'tts_provider', 'webspeech' );
        $audio_url   = AI_TTS_Player_Post_Meta::get_audio_url( $post_id );
        $title       = esc_html( (string) AI_TTS_Player_Settings::get( 'player_title', __( 'Listen to this article', 'kudometrics-ai-text-to-speech' ) ) );
        $theme       = esc_attr( (string) AI_TTS_Player_Settings::get( 'player_theme', 'default' ) );
        $size        = esc_attr( (string) AI_TTS_Player_Settings::get( 'player_size', 'standard' ) );
        $show_speed  = (bool) AI_TTS_Player_Settings::get( 'show_speed_controls', true );
        $show_volume = (bool) AI_TTS_Player_Settings::get( 'show_volume_controls', true );

        $is_webspeech = ( $provider_id === 'webspeech' || $audio_url === 'webspeech://client' );

        // If not webspeech and no audio generated yet, do not display broken player on frontend
        if ( ! $is_webspeech && empty( $audio_url ) ) {
            return '';
        }

        $player_id = 'ai-tts-player-' . $post_id;
        $data_mode = $is_webspeech ? 'webspeech' : 'audio';

        // Extract clean text for webspeech mode
        $speech_text = $is_webspeech ? esc_attr( AI_TTS_Player_Content_Processor::get_clean_text( $post_id ) ) : '';

        $custom_styles = [];
        if ( $theme === 'custom' ) {
            $accent = esc_attr( (string) AI_TTS_Player_Settings::get( 'player_accent_color', '#2563eb' ) );
            $bg     = esc_attr( (string) AI_TTS_Player_Settings::get( 'player_bg_color', '#0f172a' ) );
            $text_c = esc_attr( (string) AI_TTS_Player_Settings::get( 'player_text_color', '#ffffff' ) );
            $track  = esc_attr( (string) AI_TTS_Player_Settings::get( 'player_track_color', '#334155' ) );
            $border = esc_attr( (string) AI_TTS_Player_Settings::get( 'player_border_color', '#1e293b' ) );

            $custom_styles[] = "--ai-tts-accent: {$accent}";
            $custom_styles[] = "--ai-tts-bg: {$bg}";
            $custom_styles[] = "--ai-tts-text: {$text_c}";
            $custom_styles[] = "--ai-tts-track: {$track}";
            $custom_styles[] = "--ai-tts-border: {$border}";
        }

        $max_width = (string) AI_TTS_Player_Settings::get( 'player_max_width', '100%' );
        if ( ! empty( $max_width ) && $max_width !== '100%' ) {
            $custom_styles[] = "max-width: " . esc_attr( $max_width );
        } else {
            $custom_styles[] = "max-width: 100%";
        }
        $custom_styles[] = "width: 100%";

        $radius = (string) AI_TTS_Player_Settings::get( 'player_border_radius', '12px' );
        if ( ! empty( $radius ) && $radius !== '12px' ) {
            $custom_styles[] = "--ai-tts-radius: " . esc_attr( $radius );
        }

        $align = (string) AI_TTS_Player_Settings::get( 'player_alignment', 'center' );
        if ( $align === 'center' ) {
            $custom_styles[] = "margin-left: auto !important; margin-right: auto !important";
        } elseif ( $align === 'right' ) {
            $custom_styles[] = "margin-left: auto !important; margin-right: 0 !important";
        } else {
            $custom_styles[] = "margin-left: 0 !important; margin-right: auto !important";
        }

        $mobile_mode  = (string) AI_TTS_Player_Settings::get( 'mobile_view_mode', 'button_only' );
        $mobile_class = ( 'button_only' === $mobile_mode ) ? ' ai-tts-mobile-button-only' : '';

        $style_attr = ! empty( $custom_styles ) ? implode( '; ', $custom_styles ) : '';

        ob_start();
        ?>
        <div id="<?php echo esc_attr( $player_id ); ?>" 
             class="ai-tts-player-wrapper ai-tts-theme-<?php echo esc_attr( $theme ); ?> ai-tts-size-<?php echo esc_attr( $size ); ?> ai-tts-align-<?php echo esc_attr( $align ); ?><?php echo esc_attr( $mobile_class ); ?>"<?php if ( ! empty( $style_attr ) ) : ?> style="<?php echo esc_attr( $style_attr ); ?>"<?php endif; ?> 
             data-mode="<?php echo esc_attr( $data_mode ); ?>" 
             data-audio-url="<?php echo esc_url( $audio_url ); ?>"
             data-speech-text="<?php echo esc_attr( $speech_text ); ?>"
             data-speech-gender="<?php echo esc_attr( (string) AI_TTS_Player_Settings::get( 'webspeech_voice', 'female' ) ); ?>"
             role="region" 
             aria-label="<?php echo esc_attr( $title ); ?>">
            
            <div class="ai-tts-player-inner">
                <div class="ai-tts-header">
                    <button type="button" class="ai-tts-play-btn" aria-label="<?php esc_attr_e( 'Play audio narration', 'kudometrics-ai-text-to-speech' ); ?>">
                        <svg class="ai-tts-icon-play" viewBox="0 0 24 24" width="20" height="20" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>
                        <svg class="ai-tts-icon-pause" viewBox="0 0 24 24" width="20" height="20" fill="currentColor" aria-hidden="true" style="display:none;"><path d="M6 19h4V5H6v14zm8-14v14h4V5h-4z"/></svg>
                    </button>
                    <div class="ai-tts-title-wrap">
                        <span class="ai-tts-title"><?php echo esc_html( $title ); ?></span>
                    </div>
                </div>

                <div class="ai-tts-controls-bar">
                    <div class="ai-tts-progress-wrap">
                        <div class="ai-tts-progress-container">
                            <input type="range" class="ai-tts-seek-slider" min="0" max="100" value="0" aria-label="<?php esc_attr_e( 'Playback progress slider', 'kudometrics-ai-text-to-speech' ); ?>">
                        </div>
                        <div class="ai-tts-time-row">
                            <span class="ai-tts-current-time">0:00</span>
                            <span class="ai-tts-duration">0:00</span>
                        </div>
                    </div>

                    <?php if ( $show_volume ) : ?>
                    <div class="ai-tts-volume-wrap">
                        <button type="button" class="ai-tts-volume-btn" aria-label="<?php esc_attr_e( 'Mute / Unmute audio', 'kudometrics-ai-text-to-speech' ); ?>" title="<?php esc_attr_e( 'Volume / Mute', 'kudometrics-ai-text-to-speech' ); ?>">
                            <svg class="ai-tts-icon-vol-high" viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true"><path d="M3 9v6h4l5 5V4L7 9H3zm13.5 3c0-1.77-1.02-3.29-2.5-4.03v8.05c1.48-.73 2.5-2.25 2.5-4.02zM14 3.23v2.06c2.89.86 5 3.54 5 6.71s-2.11 5.85-5 6.71v2.06c4.01-.91 7-4.49 7-8.77s-2.99-7.86-7-8.77z"/></svg>
                            <svg class="ai-tts-icon-vol-low" viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true" style="display:none;"><path d="M3 9v6h4l5 5V4L7 9H3zm13.5 3c0-1.77-1.02-3.29-2.5-4.03v8.05c1.48-.73 2.5-2.25 2.5-4.02z"/></svg>
                            <svg class="ai-tts-icon-vol-mute" viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true" style="display:none;"><path d="M16.5 12c0-1.77-1.02-3.29-2.5-4.03v2.21l2.45 2.45c.03-.2.05-.41.05-.63zm2.5 0c0 .94-.2 1.82-.54 2.64l1.51 1.51C20.63 14.91 21 13.5 21 12c0-4.28-2.99-7.86-7-8.77v2.06c2.89.86 5 3.54 5 6.71zM4.27 3L3 4.27 7.73 9H3v6h4l5 5v-6.73l4.25 4.25c-.67.52-1.42.93-2.25 1.18v2.06c1.38-.31 2.63-.95 3.69-1.81L19.73 21 21 19.73l-9-9L4.27 3zM12 4L9.91 6.09 12 8.18V4z"/></svg>
                        </button>
                        <div class="ai-tts-volume-stepped" role="slider" aria-label="<?php esc_attr_e( 'Volume level', 'kudometrics-ai-text-to-speech' ); ?>" aria-valuemin="0" aria-valuemax="100" aria-valuenow="100">
                            <button type="button" class="ai-tts-vol-minus" aria-label="<?php esc_attr_e( 'Decrease volume', 'kudometrics-ai-text-to-speech' ); ?>" title="<?php esc_attr_e( 'Decrease volume', 'kudometrics-ai-text-to-speech' ); ?>">&minus;</button>
                            <div class="ai-tts-vol-bars" title="<?php esc_attr_e( 'Adjust volume', 'kudometrics-ai-text-to-speech' ); ?>">
                                <span class="ai-tts-vol-bar active" data-level="0.2"></span>
                                <span class="ai-tts-vol-bar active" data-level="0.4"></span>
                                <span class="ai-tts-vol-bar active" data-level="0.6"></span>
                                <span class="ai-tts-vol-bar active" data-level="0.8"></span>
                                <span class="ai-tts-vol-bar active" data-level="1.0"></span>
                            </div>
                            <button type="button" class="ai-tts-vol-plus" aria-label="<?php esc_attr_e( 'Increase volume', 'kudometrics-ai-text-to-speech' ); ?>" title="<?php esc_attr_e( 'Increase volume', 'kudometrics-ai-text-to-speech' ); ?>">&#43;</button>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php if ( $show_speed ) : ?>
                    <div class="ai-tts-speed-selector">
                        <button type="button" class="ai-tts-speed-btn" aria-label="<?php esc_attr_e( 'Select playback speed', 'kudometrics-ai-text-to-speech' ); ?>">1x</button>
                        <div class="ai-tts-speed-dropdown" style="display:none;">
                            <button type="button" data-speed="0.75">0.75x</button>
                            <button type="button" data-speed="1.0" class="active">1.0x</button>
                            <button type="button" data-speed="1.25">1.25x</button>
                            <button type="button" data-speed="1.5">1.5x</button>
                            <button type="button" data-speed="2.0">2.0x</button>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>

                <?php if ( ! $is_webspeech ) : ?>
                <audio class="ai-tts-native-audio" src="<?php echo esc_url( $audio_url ); ?>" preload="none"></audio>
                <?php endif; ?>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }
}
AI_TTS_Player_Player::init();