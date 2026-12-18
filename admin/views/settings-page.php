<?php
/**
 * Settings Page View for KudoMetrics AI Text to Speech (Free Version).
 * Clear, user-friendly descriptions and natural helpful guidance.
 */

defined( 'ABSPATH' ) || exit;

$ai_tts_current_provider = (string) AI_TTS_Player_Settings::get( 'tts_provider', 'webspeech' );
$ai_tts_current_storage  = (string) AI_TTS_Player_Settings::get( 'storage_engine', 'local' );
$ai_tts_post_types       = get_post_types( [ 'public' => true ], 'objects' );
$ai_tts_selected_types   = (array) AI_TTS_Player_Settings::get( 'post_types', [ 'post' ] );
?>
<div class="wrap ai-tts-admin-wrap">
    <h1 class="wp-heading-inline"><?php echo esc_html( get_admin_page_title() ); ?></h1>
    <hr class="wp-header-end">
    <p class="ai-tts-admin-subtitle" style="font-size: 14px; color: #50575e; margin: 4px 0 16px; line-height: 1.5;">
        <?php esc_html_e( 'Turn your written blog posts into audio so visitors can listen with one click. Listening keeps visitors on your website longer, helping more people discover and enjoy your articles.', 'kudometrics-ai-text-to-speech' ); ?>
    </p>
    <?php settings_errors( 'ai_tts_player' ); ?>

    <?php if ( defined( 'KUDOMETRICS_TTS_PRO_VERSION' ) ) : ?>
        <!-- Pro Active Notice Bar (Matching Pro Page UI Design) -->
        <div class="ai-tts-license-notice-bar" style="background: #ffffff; border: 1px solid #e2e8f0; border-left: 4px solid #2563eb; padding: 14px 20px; border-radius: 6px; margin: 16px 0 20px; display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap; box-shadow: 0 1px 3px rgba(0,0,0,0.04);">
            <div style="display: flex; align-items: center; gap: 14px;">
                <span class="dashicons dashicons-awards" style="color: #2563eb; font-size: 24px; width: 24px; height: 24px;"></span>
                <div>
                    <div style="font-weight: 600; color: #1e293b; font-size: 14px;"><?php esc_html_e( 'KudoMetrics AI Text to Speech Pro is Active', 'kudometrics-ai-text-to-speech' ); ?></div>
                    <div style="color: #64748b; font-size: 13px; margin-top: 2px;"><?php esc_html_e( 'All 6 Pro AI voice engines, cloud storage offloading, and 1-click bulk generation are unlocked.', 'kudometrics-ai-text-to-speech' ); ?></div>
                </div>
            </div>
            <a href="<?php echo esc_url( admin_url( 'admin.php?page=ai-tts-player-pro' ) ); ?>" class="button button-primary" style="background: #2563eb; border-color: #2563eb; font-weight: 500; padding: 6px 18px; height: auto; font-size: 13px; border-radius: 4px; text-decoration: none;"><?php esc_html_e( 'Open Pro Settings ➔', 'kudometrics-ai-text-to-speech' ); ?></a>
        </div>
    <?php endif; ?>

    <?php
    $ai_tts_active_tab = 'general';
    // phpcs:disable WordPress.Security.NonceVerification.Missing, WordPress.Security.NonceVerification.Recommended
    if (
        isset( $_POST['ai_tts_active_tab'], $_POST['ai_tts_save_settings_nonce'] ) &&
        wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ai_tts_save_settings_nonce'] ) ), 'ai_tts_save_settings' )
    ) {
        $ai_tts_active_tab = sanitize_key( wp_unslash( $_POST['ai_tts_active_tab'] ) );
    } elseif ( isset( $_GET['tab'] ) ) {
        $ai_tts_active_tab = sanitize_key( wp_unslash( $_GET['tab'] ) );
    }
    // phpcs:enable WordPress.Security.NonceVerification.Missing, WordPress.Security.NonceVerification.Recommended
    ?>
    <div class="ai-tts-tabs-nav">
        <button type="button" class="nav-tab <?php echo $ai_tts_active_tab === 'general' ? 'nav-tab-active' : ''; ?>" data-tab="general">
            <span class="dashicons dashicons-admin-generic"></span>
            <?php esc_html_e( 'General', 'kudometrics-ai-text-to-speech' ); ?>
        </button>
        <button type="button" class="nav-tab <?php echo $ai_tts_active_tab === 'player' ? 'nav-tab-active' : ''; ?>" data-tab="player">
            <span class="dashicons dashicons-controls-volumeon"></span>
            <?php esc_html_e( 'Audio Player', 'kudometrics-ai-text-to-speech' ); ?>
        </button>
        <button type="button" class="nav-tab <?php echo $ai_tts_active_tab === 'storage' ? 'nav-tab-active' : ''; ?>" data-tab="storage">
            <span class="dashicons dashicons-database"></span>
            <?php esc_html_e( 'Audio Storage', 'kudometrics-ai-text-to-speech' ); ?>
        </button>
        <button type="button" class="nav-tab <?php echo $ai_tts_active_tab === 'advanced' ? 'nav-tab-active' : ''; ?>" data-tab="advanced">
            <span class="dashicons dashicons-shield"></span>
            <?php esc_html_e( 'Advanced & Privacy', 'kudometrics-ai-text-to-speech' ); ?>
        </button>
        <?php if ( ! defined( 'KUDOMETRICS_TTS_PRO_VERSION' ) ) : ?>
        <button type="button" class="nav-tab nav-tab-pro-upgrade <?php echo $ai_tts_active_tab === 'upgrade' ? 'nav-tab-active' : ''; ?>" data-tab="upgrade" style="background: #eff6ff; color: #2563eb; border-color: #bfdbfe; font-weight: 700;">
            <span class="dashicons dashicons-star-filled" style="color: #2563eb;"></span>
            <?php esc_html_e( 'Upgrade to Pro', 'kudometrics-ai-text-to-speech' ); ?>
        </button>
        <?php endif; ?>
        <?php do_action( 'kudometrics_tts_settings_tabs_nav' ); ?>
    </div>

    <form method="post" action="" class="ai-tts-settings-form">
        <input type="hidden" name="ai_tts_active_tab" id="ai_tts_active_tab" value="<?php echo esc_attr( $ai_tts_active_tab ); ?>">
        <?php wp_nonce_field( 'ai_tts_save_settings', 'ai_tts_save_settings_nonce' ); ?>

        <!-- TAB 1: GENERAL -->
        <div class="ai-tts-tab-content <?php echo $ai_tts_active_tab === 'general' ? 'active' : ''; ?>" id="tab-general">
            <h2><?php esc_html_e( 'Choose Voice & Where Audio Appears', 'kudometrics-ai-text-to-speech' ); ?></h2>
            <table class="form-table">
                <tr>
                    <th scope="row"><label><?php esc_html_e( 'Voice Reader', 'kudometrics-ai-text-to-speech' ); ?></label></th>
                    <td>
                        <div class="ai-tts-static-box">
                            <span class="dashicons dashicons-microphone"></span>
                            <span class="ai-tts-static-title"><?php esc_html_e( 'Free Browser Voice (100% Free - No Setup Needed)', 'kudometrics-ai-text-to-speech' ); ?></span>
                            <span class="ai-tts-badge-active"><?php esc_html_e( 'Active', 'kudometrics-ai-text-to-speech' ); ?></span>
                            <input type="hidden" name="tts_provider" id="tts_provider" value="webspeech">
                        </div>
                        <p class="description"><?php esc_html_e( 'Reads articles out loud directly in your visitor\'s phone or computer browser. 100% Free forever with zero API keys or signups.', 'kudometrics-ai-text-to-speech' ); ?></p>
                    </td>
                </tr>

                <tr>
                    <th scope="row"><label for="webspeech_voice"><?php esc_html_e( 'Voice Gender', 'kudometrics-ai-text-to-speech' ); ?></label></th>
                    <td>
                        <select name="webspeech_voice" id="webspeech_voice">
                            <option value="female" <?php selected( AI_TTS_Player_Settings::get( 'webspeech_voice', 'female' ), 'female' ); ?>><?php esc_html_e( 'Woman Voice (Natural Female)', 'kudometrics-ai-text-to-speech' ); ?></option>
                            <option value="male" <?php selected( AI_TTS_Player_Settings::get( 'webspeech_voice', 'female' ), 'male' ); ?>><?php esc_html_e( 'Man Voice (Natural Male)', 'kudometrics-ai-text-to-speech' ); ?></option>
                            <option value="auto" <?php selected( AI_TTS_Player_Settings::get( 'webspeech_voice', 'female' ), 'auto' ); ?>><?php esc_html_e( 'Device Default Voice', 'kudometrics-ai-text-to-speech' ); ?></option>
                        </select>
                        <p class="description"><?php esc_html_e( 'Choose whether articles are read with a female or male voice by default.', 'kudometrics-ai-text-to-speech' ); ?></p>
                    </td>
                </tr>

                <tr>
                    <th scope="row"><?php esc_html_e( 'Test Voice', 'kudometrics-ai-text-to-speech' ); ?></th>
                    <td>
                        <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
                            <button type="button" class="button button-secondary ai-tts-test-btn" data-target="webspeech"><?php esc_html_e( 'Test Voice Now', 'kudometrics-ai-text-to-speech' ); ?></button>
                            <span class="ai-tts-test-result"></span>
                        </div>
                    </td>
                </tr>

                <?php do_action( 'kudometrics_tts_render_provider_configs', $ai_tts_current_provider ); ?>

                <tr>
                    <th scope="row"><?php esc_html_e( 'Show Audio Player On', 'kudometrics-ai-text-to-speech' ); ?></th>
                    <td>
                        <div class="ai-tts-checkbox-group">
                            <?php foreach ( $ai_tts_post_types as $ai_tts_pt ) : ?>
                                <label class="ai-tts-checkbox-label">
                                    <input type="checkbox" name="post_types[]" value="<?php echo esc_attr( $ai_tts_pt->name ); ?>" <?php checked( in_array( $ai_tts_pt->name, $ai_tts_selected_types, true ) ); ?>>
                                    <span><?php echo esc_html( $ai_tts_pt->label ); ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                        <p class="description"><?php esc_html_e( 'Check the boxes where you want your visitors to see the audio player.', 'kudometrics-ai-text-to-speech' ); ?></p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><?php esc_html_e( 'Automatic Audio on Publish', 'kudometrics-ai-text-to-speech' ); ?></th>
                    <td>
                        <label class="ai-tts-checkbox-label">
                            <input type="checkbox" name="auto_generate_publish" value="1" <?php checked( AI_TTS_Player_Settings::get( 'auto_generate_publish' ) ); ?>>
                            <span><?php esc_html_e( 'Automatically make audio ready when you publish a new article', 'kudometrics-ai-text-to-speech' ); ?></span>
                        </label>
                        <p class="description"><?php esc_html_e( 'Saves you time! When you post a new article, the audio player will be ready instantly for your readers.', 'kudometrics-ai-text-to-speech' ); ?></p>
                    </td>
                </tr>
            </table>
        </div>

        <!-- TAB 2: PLAYER -->
        <div class="ai-tts-tab-content <?php echo $ai_tts_active_tab === 'player' ? 'active' : ''; ?>" id="tab-player">
            <h2><?php esc_html_e( 'Audio Player Look & Style', 'kudometrics-ai-text-to-speech' ); ?></h2>
            <table class="form-table">
                <tr>
                    <th><label for="player_title"><?php esc_html_e( 'Player Title / Header', 'kudometrics-ai-text-to-speech' ); ?></label></th>
                    <td>
                        <input type="text" name="player_title" id="player_title" value="<?php echo esc_attr( AI_TTS_Player_Settings::get( 'player_title', 'Listen to this article' ) ); ?>" class="regular-text">
                        <p class="description"><?php esc_html_e( 'Tip: A clear title like "Listen to this article" invites more visitors to press play and listen!', 'kudometrics-ai-text-to-speech' ); ?></p>
                    </td>
                </tr>
                <tr>
                    <th><label for="player_position"><?php esc_html_e( 'Player Position', 'kudometrics-ai-text-to-speech' ); ?></label></th>
                    <td>
                        <select name="player_position" id="player_position">
                            <option value="before_content" <?php selected( AI_TTS_Player_Settings::get( 'player_position' ), 'before_content' ); ?>><?php esc_html_e( 'Above Article Content (Recommended)', 'kudometrics-ai-text-to-speech' ); ?></option>
                            <option value="after_content" <?php selected( AI_TTS_Player_Settings::get( 'player_position' ), 'after_content' ); ?>><?php esc_html_e( 'Below Article Content', 'kudometrics-ai-text-to-speech' ); ?></option>
                            <option value="manual" <?php selected( AI_TTS_Player_Settings::get( 'player_position' ), 'manual' ); ?>><?php esc_html_e( 'Manual (Shortcode [ai_tts_player])', 'kudometrics-ai-text-to-speech' ); ?></option>
                        </select>
                        <p class="description"><?php esc_html_e( 'Putting the player at the top of your post makes it easy for visitors to find and listen right away.', 'kudometrics-ai-text-to-speech' ); ?></p>
                    </td>
                </tr>
                <tr>
                    <th><label for="player_theme"><?php esc_html_e( 'Visual Theme', 'kudometrics-ai-text-to-speech' ); ?></label></th>
                    <td>
                        <select name="player_theme" id="player_theme">
                            <option value="default" <?php selected( AI_TTS_Player_Settings::get( 'player_theme' ), 'default' ); ?>><?php esc_html_e( 'Clean White (Light Mode)', 'kudometrics-ai-text-to-speech' ); ?></option>
                            <option value="dark" <?php selected( AI_TTS_Player_Settings::get( 'player_theme' ), 'dark' ); ?>><?php esc_html_e( 'Dark Modern (Night Mode)', 'kudometrics-ai-text-to-speech' ); ?></option>
                            <option value="compact" <?php selected( AI_TTS_Player_Settings::get( 'player_theme' ), 'compact' ); ?>><?php esc_html_e( 'Compact Mini-Bar', 'kudometrics-ai-text-to-speech' ); ?></option>
                            <option value="card" <?php selected( AI_TTS_Player_Settings::get( 'player_theme' ), 'card' ); ?>><?php esc_html_e( 'Card with Soft Shadow', 'kudometrics-ai-text-to-speech' ); ?></option>
                            <option value="custom" <?php selected( AI_TTS_Player_Settings::get( 'player_theme' ), 'custom' ); ?>><?php esc_html_e( 'Custom Colors (Fully Customizable) ✨', 'kudometrics-ai-text-to-speech' ); ?></option>
                        </select>
                    </td>
                </tr>

                <!-- Custom Theme Colors Palette -->
                <tr id="ai-tts-custom-colors-row" style="<?php echo ( AI_TTS_Player_Settings::get( 'player_theme' ) === 'custom' ? '' : 'display:none;' ); ?>">
                    <th><label><?php esc_html_e( 'Custom Color Palette', 'kudometrics-ai-text-to-speech' ); ?></label></th>
                    <td>
                        <div style="display: grid; grid-template-columns: repeat(5, minmax(0, 1fr)); gap: 10px; width: 100%; max-width: 520px; background: #f8fafc; padding: 12px 14px; border: 1px solid #e2e8f0; border-radius: 8px; box-sizing: border-box;">
                            <div style="display: flex; flex-direction: column; gap: 4px; min-width: 0;">
                                <label style="font-weight: 600; font-size: 11px; color: #334155; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="<?php esc_attr_e( 'Accent / Brand', 'kudometrics-ai-text-to-speech' ); ?>"><?php esc_html_e( 'Accent / Brand', 'kudometrics-ai-text-to-speech' ); ?></label>
                                <div style="display: flex; align-items: center; gap: 5px;">
                                    <input type="color" name="player_accent_color" id="player_accent_color" value="<?php echo esc_attr( AI_TTS_Player_Settings::get( 'player_accent_color', '#2563eb' ) ); ?>" style="width: 30px; height: 26px; padding: 0; border: 1px solid #cbd5e1; border-radius: 4px; cursor: pointer; flex-shrink: 0;">
                                    <span class="ai-tts-color-hex" style="font-family: monospace; font-size: 10.5px; color: #475569; letter-spacing: -0.2px;"><?php echo esc_html( AI_TTS_Player_Settings::get( 'player_accent_color', '#2563eb' ) ); ?></span>
                                </div>
                                <small style="color: #64748b; font-size: 9.5px; line-height: 1.2;"><?php esc_html_e( 'Play & seek fill', 'kudometrics-ai-text-to-speech' ); ?></small>
                            </div>

                            <div style="display: flex; flex-direction: column; gap: 4px; min-width: 0;">
                                <label style="font-weight: 600; font-size: 11px; color: #334155; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="<?php esc_attr_e( 'Background', 'kudometrics-ai-text-to-speech' ); ?>"><?php esc_html_e( 'Background', 'kudometrics-ai-text-to-speech' ); ?></label>
                                <div style="display: flex; align-items: center; gap: 5px;">
                                    <input type="color" name="player_bg_color" id="player_bg_color" value="<?php echo esc_attr( AI_TTS_Player_Settings::get( 'player_bg_color', '#0f172a' ) ); ?>" style="width: 30px; height: 26px; padding: 0; border: 1px solid #cbd5e1; border-radius: 4px; cursor: pointer; flex-shrink: 0;">
                                    <span class="ai-tts-color-hex" style="font-family: monospace; font-size: 10.5px; color: #475569; letter-spacing: -0.2px;"><?php echo esc_html( AI_TTS_Player_Settings::get( 'player_bg_color', '#0f172a' ) ); ?></span>
                                </div>
                                <small style="color: #64748b; font-size: 9.5px; line-height: 1.2;"><?php esc_html_e( 'Player box', 'kudometrics-ai-text-to-speech' ); ?></small>
                            </div>

                            <div style="display: flex; flex-direction: column; gap: 4px; min-width: 0;">
                                <label style="font-weight: 600; font-size: 11px; color: #334155; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="<?php esc_attr_e( 'Text & Title', 'kudometrics-ai-text-to-speech' ); ?>"><?php esc_html_e( 'Text & Title', 'kudometrics-ai-text-to-speech' ); ?></label>
                                <div style="display: flex; align-items: center; gap: 5px;">
                                    <input type="color" name="player_text_color" id="player_text_color" value="<?php echo esc_attr( AI_TTS_Player_Settings::get( 'player_text_color', '#ffffff' ) ); ?>" style="width: 30px; height: 26px; padding: 0; border: 1px solid #cbd5e1; border-radius: 4px; cursor: pointer; flex-shrink: 0;">
                                    <span class="ai-tts-color-hex" style="font-family: monospace; font-size: 10.5px; color: #475569; letter-spacing: -0.2px;"><?php echo esc_html( AI_TTS_Player_Settings::get( 'player_text_color', '#ffffff' ) ); ?></span>
                                </div>
                                <small style="color: #64748b; font-size: 9.5px; line-height: 1.2;"><?php esc_html_e( 'Titles & times', 'kudometrics-ai-text-to-speech' ); ?></small>
                            </div>

                            <div style="display: flex; flex-direction: column; gap: 4px; min-width: 0;">
                                <label style="font-weight: 600; font-size: 11px; color: #334155; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="<?php esc_attr_e( 'Slider Track', 'kudometrics-ai-text-to-speech' ); ?>"><?php esc_html_e( 'Slider Track', 'kudometrics-ai-text-to-speech' ); ?></label>
                                <div style="display: flex; align-items: center; gap: 5px;">
                                    <input type="color" name="player_track_color" id="player_track_color" value="<?php echo esc_attr( AI_TTS_Player_Settings::get( 'player_track_color', '#334155' ) ); ?>" style="width: 30px; height: 26px; padding: 0; border: 1px solid #cbd5e1; border-radius: 4px; cursor: pointer; flex-shrink: 0;">
                                    <span class="ai-tts-color-hex" style="font-family: monospace; font-size: 10.5px; color: #475569; letter-spacing: -0.2px;"><?php echo esc_html( AI_TTS_Player_Settings::get( 'player_track_color', '#334155' ) ); ?></span>
                                </div>
                                <small style="color: #64748b; font-size: 9.5px; line-height: 1.2;"><?php esc_html_e( 'Unplayed bar', 'kudometrics-ai-text-to-speech' ); ?></small>
                            </div>

                            <div style="display: flex; flex-direction: column; gap: 4px; min-width: 0;">
                                <label style="font-weight: 600; font-size: 11px; color: #334155; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="<?php esc_attr_e( 'Border', 'kudometrics-ai-text-to-speech' ); ?>"><?php esc_html_e( 'Border', 'kudometrics-ai-text-to-speech' ); ?></label>
                                <div style="display: flex; align-items: center; gap: 5px;">
                                    <input type="color" name="player_border_color" id="player_border_color" value="<?php echo esc_attr( AI_TTS_Player_Settings::get( 'player_border_color', '#1e293b' ) ); ?>" style="width: 30px; height: 26px; padding: 0; border: 1px solid #cbd5e1; border-radius: 4px; cursor: pointer; flex-shrink: 0;">
                                    <span class="ai-tts-color-hex" style="font-family: monospace; font-size: 10.5px; color: #475569; letter-spacing: -0.2px;"><?php echo esc_html( AI_TTS_Player_Settings::get( 'player_border_color', '#1e293b' ) ); ?></span>
                                </div>
                                <small style="color: #64748b; font-size: 9.5px; line-height: 1.2;"><?php esc_html_e( 'Player outline', 'kudometrics-ai-text-to-speech' ); ?></small>
                            </div>
                        </div>
                    </td>
                </tr>

                <tr>
                    <th><label for="player_size"><?php esc_html_e( 'Player Size & Preset', 'kudometrics-ai-text-to-speech' ); ?></label></th>
                    <td>
                        <select name="player_size" id="player_size">
                            <option value="standard" <?php selected( AI_TTS_Player_Settings::get( 'player_size', 'standard' ), 'standard' ); ?>><?php esc_html_e( 'Standard (Full Player - Recommended)', 'kudometrics-ai-text-to-speech' ); ?></option>
                            <option value="small" <?php selected( AI_TTS_Player_Settings::get( 'player_size' ), 'small' ); ?>><?php esc_html_e( 'Small (Compact Slim Bar)', 'kudometrics-ai-text-to-speech' ); ?></option>
                            <option value="large" <?php selected( AI_TTS_Player_Settings::get( 'player_size' ), 'large' ); ?>><?php esc_html_e( 'Large (Prominent Player)', 'kudometrics-ai-text-to-speech' ); ?></option>
                            <option value="button_only" <?php selected( AI_TTS_Player_Settings::get( 'player_size' ), 'button_only' ); ?>><?php esc_html_e( 'Play Button Only (Minimalist Pill)', 'kudometrics-ai-text-to-speech' ); ?></option>
                        </select>
                    </td>
                </tr>

                <tr>
                    <th><label for="mobile_view_mode"><?php esc_html_e( 'Mobile View Layout', 'kudometrics-ai-text-to-speech' ); ?></label></th>
                    <td>
                        <select name="mobile_view_mode" id="mobile_view_mode">
                            <option value="button_only" <?php selected( AI_TTS_Player_Settings::get( 'mobile_view_mode', 'button_only' ), 'button_only' ); ?>><?php esc_html_e( 'Play Button Only (Clean Pill - Recommended for Mobile)', 'kudometrics-ai-text-to-speech' ); ?></option>
                            <option value="full" <?php selected( AI_TTS_Player_Settings::get( 'mobile_view_mode', 'button_only' ), 'full' ); ?>><?php esc_html_e( 'Full Player (Same as Desktop)', 'kudometrics-ai-text-to-speech' ); ?></option>
                        </select>
                        <p class="description"><?php esc_html_e( 'Choose how the audio player appears on mobile devices (screens 768px and smaller).', 'kudometrics-ai-text-to-speech' ); ?></p>
                    </td>
                </tr>

                <tr>
                    <th><label for="player_max_width"><?php esc_html_e( 'Player Width (Max)', 'kudometrics-ai-text-to-speech' ); ?></label></th>
                    <td>
                        <select name="player_max_width" id="player_max_width">
                            <option value="100%" <?php selected( AI_TTS_Player_Settings::get( 'player_max_width', '100%' ), '100%' ); ?>><?php esc_html_e( '100% Full Width (Responsive - Default)', 'kudometrics-ai-text-to-speech' ); ?></option>
                            <option value="750px" <?php selected( AI_TTS_Player_Settings::get( 'player_max_width' ), '750px' ); ?>><?php esc_html_e( 'Wide (750px)', 'kudometrics-ai-text-to-speech' ); ?></option>
                            <option value="650px" <?php selected( AI_TTS_Player_Settings::get( 'player_max_width' ), '650px' ); ?>><?php esc_html_e( 'Medium (650px)', 'kudometrics-ai-text-to-speech' ); ?></option>
                            <option value="550px" <?php selected( AI_TTS_Player_Settings::get( 'player_max_width' ), '550px' ); ?>><?php esc_html_e( 'Compact (550px)', 'kudometrics-ai-text-to-speech' ); ?></option>
                            <option value="450px" <?php selected( AI_TTS_Player_Settings::get( 'player_max_width' ), '450px' ); ?>><?php esc_html_e( 'Small (450px)', 'kudometrics-ai-text-to-speech' ); ?></option>
                        </select>
                        <p class="description"><?php esc_html_e( 'Controls the maximum width of the player bar on desktop screens.', 'kudometrics-ai-text-to-speech' ); ?></p>
                    </td>
                </tr>

                <tr>
                    <th><label for="player_border_radius"><?php esc_html_e( 'Corner Roundness', 'kudometrics-ai-text-to-speech' ); ?></label></th>
                    <td>
                        <select name="player_border_radius" id="player_border_radius">
                            <option value="12px" <?php selected( AI_TTS_Player_Settings::get( 'player_border_radius', '12px' ), '12px' ); ?>><?php esc_html_e( 'Modern Rounded (12px - Default)', 'kudometrics-ai-text-to-speech' ); ?></option>
                            <option value="4px" <?php selected( AI_TTS_Player_Settings::get( 'player_border_radius' ), '4px' ); ?>><?php esc_html_e( 'Minimal Sharp (4px)', 'kudometrics-ai-text-to-speech' ); ?></option>
                            <option value="20px" <?php selected( AI_TTS_Player_Settings::get( 'player_border_radius' ), '20px' ); ?>><?php esc_html_e( 'Extra Rounded (20px)', 'kudometrics-ai-text-to-speech' ); ?></option>
                            <option value="9999px" <?php selected( AI_TTS_Player_Settings::get( 'player_border_radius' ), '9999px' ); ?>><?php esc_html_e( 'Full Pill / Capsule (9999px)', 'kudometrics-ai-text-to-speech' ); ?></option>
                            <option value="0px" <?php selected( AI_TTS_Player_Settings::get( 'player_border_radius' ), '0px' ); ?>><?php esc_html_e( 'Square / Flat (0px)', 'kudometrics-ai-text-to-speech' ); ?></option>
                        </select>
                    </td>
                </tr>

                <tr>
                    <th><label for="player_alignment"><?php esc_html_e( 'Player Alignment', 'kudometrics-ai-text-to-speech' ); ?></label></th>
                    <td>
                        <select name="player_alignment" id="player_alignment">
                            <option value="center" <?php selected( AI_TTS_Player_Settings::get( 'player_alignment', 'center' ), 'center' ); ?>><?php esc_html_e( 'Center', 'kudometrics-ai-text-to-speech' ); ?></option>
                            <option value="left" <?php selected( AI_TTS_Player_Settings::get( 'player_alignment' ), 'left' ); ?>><?php esc_html_e( 'Left', 'kudometrics-ai-text-to-speech' ); ?></option>
                            <option value="right" <?php selected( AI_TTS_Player_Settings::get( 'player_alignment' ), 'right' ); ?>><?php esc_html_e( 'Right', 'kudometrics-ai-text-to-speech' ); ?></option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <th><?php esc_html_e( 'Playback Speed Selector', 'kudometrics-ai-text-to-speech' ); ?></th>
                    <td>
                        <label>
                            <input type="checkbox" name="show_speed_controls" id="show_speed_controls" value="1" <?php checked( AI_TTS_Player_Settings::get( 'show_speed_controls' ) ); ?>>
                            <?php esc_html_e( 'Allow visitors to change listening speed (0.75x, 1x, 1.25x, 1.5x, 2x)', 'kudometrics-ai-text-to-speech' ); ?>
                        </label>
                        <p class="description"><?php esc_html_e( 'Many listeners love speeding up speech to 1.25x or 1.5x to finish articles faster!', 'kudometrics-ai-text-to-speech' ); ?></p>
                    </td>
                </tr>
                <tr>
                    <th><?php esc_html_e( 'Volume & Mute Control', 'kudometrics-ai-text-to-speech' ); ?></th>
                    <td>
                        <label>
                            <input type="checkbox" name="show_volume_controls" id="show_volume_controls" value="1" <?php checked( AI_TTS_Player_Settings::get( 'show_volume_controls', 1 ) ); ?>>
                            <?php esc_html_e( 'Show volume adjustment slider and mute button on player', 'kudometrics-ai-text-to-speech' ); ?>
                        </label>
                    </td>
                </tr>

                <!-- Live Player Preview Row -->
                <tr>
                    <th><label><?php esc_html_e( 'Live Player Preview', 'kudometrics-ai-text-to-speech' ); ?></label></th>
                    <td>
                        <div class="ai-tts-preview-wrapper" style="width: 100%; box-sizing: border-box;">
                            <div class="ai-tts-player-wrapper ai-tts-theme-<?php echo esc_attr( AI_TTS_Player_Settings::get( 'player_theme', 'default' ) ); ?> ai-tts-size-<?php echo esc_attr( AI_TTS_Player_Settings::get( 'player_size', 'standard' ) ); ?> ai-tts-align-<?php echo esc_attr( AI_TTS_Player_Settings::get( 'player_alignment', 'center' ) ); ?>" id="ai-tts-admin-preview-player" style="width: 100%; display: block;">
                                <div class="ai-tts-player-inner">
                                    <div class="ai-tts-header">
                                        <button type="button" class="ai-tts-play-btn" id="ai-tts-preview-play-btn" title="<?php esc_attr_e( 'Click to preview interactive play button', 'kudometrics-ai-text-to-speech' ); ?>">
                                            <svg viewBox="0 0 24 24" width="20" height="20" id="ai-tts-preview-svg-play"><path fill="currentColor" d="M8 5v14l11-7z"/></svg>
                                            <svg viewBox="0 0 24 24" width="20" height="20" id="ai-tts-preview-svg-pause" style="display:none;"><path fill="currentColor" d="M6 19h4V5H6v14zm8-14v14h4V5h-4z"/></svg>
                                        </button>
                                        <div class="ai-tts-title-wrap">
                                            <span class="ai-tts-title" id="ai-tts-preview-title"><?php echo esc_html( AI_TTS_Player_Settings::get( 'player_title', 'Listen to this article' ) ); ?></span>
                                        </div>
                                    </div>
                                    <div class="ai-tts-controls-bar">
                                        <div class="ai-tts-progress-wrap">
                                            <div class="ai-tts-progress-container">
                                                <input type="range" class="ai-tts-seek-slider" id="ai-tts-preview-seek" min="0" max="100" value="35">
                                            </div>
                                            <div class="ai-tts-time-row">
                                                <span class="ai-tts-current-time" id="ai-tts-preview-cur-time">1:18</span>
                                                <span class="ai-tts-duration">3:45</span>
                                            </div>
                                        </div>
                                        <div class="ai-tts-volume-wrap" id="ai-tts-preview-volume-wrap" style="<?php echo ( AI_TTS_Player_Settings::get( 'show_volume_controls', 1 ) ? '' : 'display:none;' ); ?>">
                                            <button type="button" class="ai-tts-volume-btn" id="ai-tts-preview-vol-btn" title="<?php esc_attr_e( 'Volume Mute Toggle', 'kudometrics-ai-text-to-speech' ); ?>">
                                                <svg class="ai-tts-icon-vol-high" viewBox="0 0 24 24" width="18" height="18" fill="currentColor" id="ai-tts-preview-vol-high"><path d="M3 9v6h4l5 5V4L7 9H3zm13.5 3c0-1.77-1.02-3.29-2.5-4.03v8.05c1.48-.73 2.5-2.25 2.5-4.02zM14 3.23v2.06c2.89.86 5 3.54 5 6.71s-2.11 5.85-5 6.71v2.06c4.01-.91 7-4.49 7-8.77s-2.99-7.86-7-8.77z"/></svg>
                                                <svg class="ai-tts-icon-vol-mute" viewBox="0 0 24 24" width="18" height="18" fill="currentColor" id="ai-tts-preview-vol-mute" style="display:none;"><path d="M16.5 12c0-1.77-1.02-3.29-2.5-4.03v2.21l2.45 2.45c.03-.2.05-.41.05-.63zm2.5 0c0 .94-.2 1.82-.54 2.64l1.51 1.51C20.63 14.91 21 13.5 21 12c0-4.28-2.99-7.86-7-8.77v2.06c2.89.86 5 3.54 5 6.71zM4.27 3L3 4.27 7.73 9H3v6h4l5 5v-6.73l4.25 4.25c-.67.52-1.42.93-2.25 1.18v2.06c1.38-.31 2.63-.95 3.69-1.81L19.73 21 21 19.73l-9-9L4.27 3zM12 4L9.91 6.09 12 8.18V4z"/></svg>
                                            </button>
                                            <div class="ai-tts-volume-stepped" id="ai-tts-preview-volume-stepped">
                                                <button type="button" class="ai-tts-vol-minus" id="ai-tts-preview-vol-minus">&minus;</button>
                                                <div class="ai-tts-vol-bars" id="ai-tts-preview-vol-bars">
                                                    <span class="ai-tts-vol-bar active" data-level="1"></span>
                                                    <span class="ai-tts-vol-bar active" data-level="2"></span>
                                                    <span class="ai-tts-vol-bar active" data-level="3"></span>
                                                    <span class="ai-tts-vol-bar active" data-level="4"></span>
                                                    <span class="ai-tts-vol-bar active" data-level="5"></span>
                                                </div>
                                                <button type="button" class="ai-tts-vol-plus" id="ai-tts-preview-vol-plus">&#43;</button>
                                            </div>
                                        </div>
                                        <div class="ai-tts-speed-selector" id="ai-tts-preview-speed-wrap" style="<?php echo ( AI_TTS_Player_Settings::get( 'show_speed_controls' ) ? '' : 'display:none;' ); ?>">
                                            <button type="button" class="ai-tts-speed-btn" id="ai-tts-preview-speed-btn">1x</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <p class="description" style="margin-top: 8px; font-style: italic; color: #64748b;">
                                <?php esc_html_e( '✨ Interactive live preview updates in real-time as you switch Themes, change Title, or toggle Volume and Speed controls above.', 'kudometrics-ai-text-to-speech' ); ?>
                            </p>
                        </div>
                    </td>
                </tr>
            </table>
        </div>

        <!-- TAB 3: STORAGE -->
        <div class="ai-tts-tab-content <?php echo $ai_tts_active_tab === 'storage' ? 'active' : ''; ?>" id="tab-storage">
            <h2><?php esc_html_e( 'Audio Storage Settings', 'kudometrics-ai-text-to-speech' ); ?></h2>
            <table class="form-table">
                <tr>
                    <th><label><?php esc_html_e( 'Storage Destination', 'kudometrics-ai-text-to-speech' ); ?></label></th>
                    <td>
                        <div class="ai-tts-static-box">
                            <span class="dashicons dashicons-database"></span>
                            <span class="ai-tts-static-title"><?php esc_html_e( 'WordPress Local Uploads (100% Free)', 'kudometrics-ai-text-to-speech' ); ?></span>
                            <span class="ai-tts-badge-active"><?php esc_html_e( 'Active', 'kudometrics-ai-text-to-speech' ); ?></span>
                            <input type="hidden" name="storage_engine" id="storage_engine" value="local">
                        </div>
                        <p class="description"><?php esc_html_e( 'Audio files are saved directly in your WordPress uploads folder. Zero extra fees, no external accounts needed.', 'kudometrics-ai-text-to-speech' ); ?></p>
                    </td>
                </tr>

                <tr>
                    <th><?php esc_html_e( 'Check Storage', 'kudometrics-ai-text-to-speech' ); ?></th>
                    <td>
                        <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
                            <button type="button" class="button button-secondary ai-tts-test-btn" data-target="local"><?php esc_html_e( 'Check Permissions', 'kudometrics-ai-text-to-speech' ); ?></button>
                            <span class="ai-tts-test-result"></span>
                        </div>
                    </td>
                </tr>

                <?php do_action( 'kudometrics_tts_render_storage_configs', $ai_tts_current_storage ); ?>
            </table>
        </div>

        <!-- TAB 4: ADVANCED -->
        <div class="ai-tts-tab-content <?php echo $ai_tts_active_tab === 'advanced' ? 'active' : ''; ?>" id="tab-advanced">
            <h2><?php esc_html_e( 'Safety, Privacy & Clean-Up', 'kudometrics-ai-text-to-speech' ); ?></h2>
            <table class="form-table">
                <tr>
                    <th><?php esc_html_e( 'Diagnostic Error Logging', 'kudometrics-ai-text-to-speech' ); ?></th>
                    <td>
                        <label>
                            <input type="checkbox" name="debug_logging" value="1" <?php checked( AI_TTS_Player_Settings::get( 'debug_logging' ) ); ?>>
                            <?php esc_html_e( 'Record error logs if something goes wrong (keeps your site safe by hiding any private info)', 'kudometrics-ai-text-to-speech' ); ?>
                        </label>
                    </td>
                </tr>
                <tr>
                    <th><?php esc_html_e( 'Clean Up on Uninstall', 'kudometrics-ai-text-to-speech' ); ?></th>
                    <td>
                        <label>
                            <input type="checkbox" name="remove_data_on_uninstall" value="1" <?php checked( AI_TTS_Player_Settings::get( 'remove_data_on_uninstall' ) ); ?>>
                            <?php esc_html_e( 'Completely delete all plugin settings and saved data if this plugin is deleted', 'kudometrics-ai-text-to-speech' ); ?>
                        </label>
                        <p class="description"><?php esc_html_e( 'Keeps your WordPress database clean and fast if you decide to remove the plugin in the future.', 'kudometrics-ai-text-to-speech' ); ?></p>
                    </td>
                </tr>
            </table>
        </div>

        <?php if ( ! defined( 'KUDOMETRICS_TTS_PRO_VERSION' ) ) : ?>
        <!-- TAB 5: UPGRADE TO PRO -->
        <div class="ai-tts-tab-content <?php echo $ai_tts_active_tab === 'upgrade' ? 'active' : ''; ?>" id="tab-upgrade">
            <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 24px; box-shadow: 0 1px 3px rgba(0,0,0,0.04); margin-bottom: 20px;">
                <div style="border-bottom: 1px solid #f1f5f9; padding-bottom: 16px; margin-bottom: 20px;">
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <span class="dashicons dashicons-superhero-alt" style="color: #2563eb; font-size: 26px; width: 26px; height: 26px;"></span>
                        <h2 style="margin: 0; font-size: 18px; color: #0f172a;"><?php esc_html_e( 'Supercharge Your Audio Experience with KudoMetrics Pro', 'kudometrics-ai-text-to-speech' ); ?></h2>
                    </div>
                    <p style="margin: 6px 0 0; color: #64748b; font-size: 13px;">
                        <?php esc_html_e( 'Unlock studio-quality neural voices, cloud storage offloading, 1-click bulk generation, and audience analytics.', 'kudometrics-ai-text-to-speech' ); ?>
                    </p>
                </div>

                <!-- Comparison Table -->
                <h3 style="font-size: 15px; color: #1e293b; margin: 0 0 12px;"><?php esc_html_e( 'Free vs Pro Comparison', 'kudometrics-ai-text-to-speech' ); ?></h3>
                <table class="widefat striped" style="border: 1px solid #e2e8f0; border-radius: 6px; overflow: hidden; margin-bottom: 24px;">
                    <thead>
                        <tr style="background: #f8fafc;">
                            <th style="padding: 10px 14px; font-weight: 700; color: #1e293b;"><?php esc_html_e( 'Feature', 'kudometrics-ai-text-to-speech' ); ?></th>
                            <th style="padding: 10px 14px; font-weight: 700; color: #1e293b; width: 200px;"><?php esc_html_e( 'Free Edition', 'kudometrics-ai-text-to-speech' ); ?></th>
                            <th style="padding: 10px 14px; font-weight: 700; color: #1e293b; width: 250px;"><?php esc_html_e( 'Pro Edition', 'kudometrics-ai-text-to-speech' ); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td style="padding: 10px 14px;"><strong><?php esc_html_e( 'Voice Engine & AI Providers', 'kudometrics-ai-text-to-speech' ); ?></strong><br><span style="color:#64748b; font-size:12px;"><?php esc_html_e( 'Lifelike neural audio voices', 'kudometrics-ai-text-to-speech' ); ?></span></td>
                            <td style="padding: 10px 14px; color: #1e293b; vertical-align: middle;">
                                <span class="dashicons dashicons-yes" style="color: #2563eb; font-weight: 700; vertical-align: middle; margin-right: 2px;"></span>
                                <span><?php esc_html_e( 'Browser Web Speech (Free)', 'kudometrics-ai-text-to-speech' ); ?></span>
                            </td>
                            <td style="padding: 10px 14px; color: #1e293b; vertical-align: middle;">
                                <span class="dashicons dashicons-yes" style="color: #2563eb; font-weight: 700; vertical-align: middle; margin-right: 2px;"></span>
                                <span><?php esc_html_e( 'OpenAI, ElevenLabs, Google Cloud, Azure, AWS Polly, Ollama', 'kudometrics-ai-text-to-speech' ); ?></span>
                            </td>
                        </tr>
                        <tr>
                            <td style="padding: 10px 14px;"><strong><?php esc_html_e( 'Multilingual & Regional Accents', 'kudometrics-ai-text-to-speech' ); ?></strong><br><span style="color:#64748b; font-size:12px;"><?php esc_html_e( 'Global language support for diverse audiences', 'kudometrics-ai-text-to-speech' ); ?></span></td>
                            <td style="padding: 10px 14px; color: #64748b; vertical-align: middle;">
                                <span class="dashicons dashicons-no-alt" style="color: #94a3b8; font-weight: 700; vertical-align: middle; margin-right: 2px;"></span>
                                <span><?php esc_html_e( 'Device default language only', 'kudometrics-ai-text-to-speech' ); ?></span>
                            </td>
                            <td style="padding: 10px 14px; color: #1e293b; vertical-align: middle;">
                                <span class="dashicons dashicons-yes" style="color: #2563eb; font-weight: 700; vertical-align: middle; margin-right: 2px;"></span>
                                <span><?php esc_html_e( '80+ International Languages & Regional Accents', 'kudometrics-ai-text-to-speech' ); ?></span>
                            </td>
                        </tr>
                        <tr>
                            <td style="padding: 10px 14px;"><strong><?php esc_html_e( 'Audio Storage Offloading', 'kudometrics-ai-text-to-speech' ); ?></strong><br><span style="color:#64748b; font-size:12px;"><?php esc_html_e( 'Prevents server disk storage bloat', 'kudometrics-ai-text-to-speech' ); ?></span></td>
                            <td style="padding: 10px 14px; color: #1e293b; vertical-align: middle;">
                                <span class="dashicons dashicons-yes" style="color: #2563eb; font-weight: 700; vertical-align: middle; margin-right: 2px;"></span>
                                <span><?php esc_html_e( 'Local WordPress Uploads', 'kudometrics-ai-text-to-speech' ); ?></span>
                            </td>
                            <td style="padding: 10px 14px; color: #1e293b; vertical-align: middle;">
                                <span class="dashicons dashicons-yes" style="color: #2563eb; font-weight: 700; vertical-align: middle; margin-right: 2px;"></span>
                                <span><?php esc_html_e( 'Local + Amazon S3 + Cloudflare R2', 'kudometrics-ai-text-to-speech' ); ?></span>
                            </td>
                        </tr>
                        <tr>
                            <td style="padding: 10px 14px;"><strong><?php esc_html_e( '1-Click Bulk Queue Generation', 'kudometrics-ai-text-to-speech' ); ?></strong><br><span style="color:#64748b; font-size:12px;"><?php esc_html_e( 'Convert entire archive of published posts', 'kudometrics-ai-text-to-speech' ); ?></span></td>
                            <td style="padding: 10px 14px; color: #64748b; vertical-align: middle;">
                                <span class="dashicons dashicons-no-alt" style="color: #94a3b8; font-weight: 700; vertical-align: middle; margin-right: 2px;"></span>
                                <span><?php esc_html_e( 'Manual (one by one)', 'kudometrics-ai-text-to-speech' ); ?></span>
                            </td>
                            <td style="padding: 10px 14px; color: #1e293b; vertical-align: middle;">
                                <span class="dashicons dashicons-yes" style="color: #2563eb; font-weight: 700; vertical-align: middle; margin-right: 2px;"></span>
                                <span><?php esc_html_e( '1-Click Automatic Queue with Progress Bar', 'kudometrics-ai-text-to-speech' ); ?></span>
                            </td>
                        </tr>
                        <tr>
                            <td style="padding: 10px 14px;"><strong><?php esc_html_e( 'Auto-Regenerate on Post Update', 'kudometrics-ai-text-to-speech' ); ?></strong><br><span style="color:#64748b; font-size:12px;"><?php esc_html_e( 'Synchronize audio when article copy changes', 'kudometrics-ai-text-to-speech' ); ?></span></td>
                            <td style="padding: 10px 14px; color: #64748b; vertical-align: middle;">
                                <span class="dashicons dashicons-no-alt" style="color: #94a3b8; font-weight: 700; vertical-align: middle; margin-right: 2px;"></span>
                                <span><?php esc_html_e( 'Not included', 'kudometrics-ai-text-to-speech' ); ?></span>
                            </td>
                            <td style="padding: 10px 14px; color: #1e293b; vertical-align: middle;">
                                <span class="dashicons dashicons-yes" style="color: #2563eb; font-weight: 700; vertical-align: middle; margin-right: 2px;"></span>
                                <span><?php esc_html_e( 'Automatic on Content Update', 'kudometrics-ai-text-to-speech' ); ?></span>
                            </td>
                        </tr>
                        <tr>
                            <td style="padding: 10px 14px;"><strong><?php esc_html_e( 'Audience Listening Analytics', 'kudometrics-ai-text-to-speech' ); ?></strong><br><span style="color:#64748b; font-size:12px;"><?php esc_html_e( 'Track audio listens & top-performing articles', 'kudometrics-ai-text-to-speech' ); ?></span></td>
                            <td style="padding: 10px 14px; color: #64748b; vertical-align: middle;">
                                <span class="dashicons dashicons-no-alt" style="color: #94a3b8; font-weight: 700; vertical-align: middle; margin-right: 2px;"></span>
                                <span><?php esc_html_e( 'Not included', 'kudometrics-ai-text-to-speech' ); ?></span>
                            </td>
                            <td style="padding: 10px 14px; color: #1e293b; vertical-align: middle;">
                                <span class="dashicons dashicons-yes" style="color: #2563eb; font-weight: 700; vertical-align: middle; margin-right: 2px;"></span>
                                <span><?php esc_html_e( 'Full Analytics Dashboard', 'kudometrics-ai-text-to-speech' ); ?></span>
                            </td>
                        </tr>
                        <tr>
                            <td style="padding: 10px 14px;"><strong><?php esc_html_e( 'Live Real-Time Player Preview', 'kudometrics-ai-text-to-speech' ); ?></strong><br><span style="color:#64748b; font-size:12px;"><?php esc_html_e( 'Interactive theme and design customizer', 'kudometrics-ai-text-to-speech' ); ?></span></td>
                            <td style="padding: 10px 14px; color: #1e293b; vertical-align: middle;">
                                <span class="dashicons dashicons-yes" style="color: #2563eb; font-weight: 700; vertical-align: middle; margin-right: 2px;"></span>
                                <span><?php esc_html_e( 'Standard preview', 'kudometrics-ai-text-to-speech' ); ?></span>
                            </td>
                            <td style="padding: 10px 14px; color: #1e293b; vertical-align: middle;">
                                <span class="dashicons dashicons-yes" style="color: #2563eb; font-weight: 700; vertical-align: middle; margin-right: 2px;"></span>
                                <span><?php esc_html_e( 'Interactive Real-Time Preview Sandbox', 'kudometrics-ai-text-to-speech' ); ?></span>
                            </td>
                        </tr>
                        <tr>
                            <td style="padding: 10px 14px;"><strong><?php esc_html_e( 'Support & Updates', 'kudometrics-ai-text-to-speech' ); ?></strong></td>
                            <td style="padding: 10px 14px; color: #1e293b; vertical-align: middle;">
                                <span class="dashicons dashicons-yes" style="color: #2563eb; font-weight: 700; vertical-align: middle; margin-right: 2px;"></span>
                                <span><?php esc_html_e( 'Community Forum', 'kudometrics-ai-text-to-speech' ); ?></span>
                            </td>
                            <td style="padding: 10px 14px; color: #1e293b; vertical-align: middle;">
                                <span class="dashicons dashicons-yes" style="color: #2563eb; font-weight: 700; vertical-align: middle; margin-right: 2px;"></span>
                                <span><?php esc_html_e( 'Priority 1-on-1 Support + 1-Click Auto Updates', 'kudometrics-ai-text-to-speech' ); ?></span>
                            </td>
                        </tr>
                    </tbody>
                </table>

                <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; padding: 18px; display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap;">
                    <div>
                        <strong style="color: #1e293b; font-size: 14px;"><?php esc_html_e( 'Ready to upgrade to KudoMetrics Pro?', 'kudometrics-ai-text-to-speech' ); ?></strong>
                        <p style="margin: 4px 0 0; color: #64748b; font-size: 12.5px;"><?php esc_html_e( 'Install the Pro add-on, activate your license key, and keep all your current settings intact.', 'kudometrics-ai-text-to-speech' ); ?></p>
                    </div>
                    <a href="<?php echo esc_url( 'https://kudometrics.com/wordpress-plugins/ai-text-to-speech' ); ?>" target="_blank" rel="noopener noreferrer" class="button button-primary" style="background: #2563eb; border-color: #2563eb; font-weight: 700; padding: 7px 22px; font-size: 13.5px; height: auto;">
                        <?php esc_html_e( 'Upgrade to Pro Now ➔', 'kudometrics-ai-text-to-speech' ); ?>
                    </a>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <?php do_action( 'kudometrics_tts_settings_tabs_content' ); ?>

        <div class="ai-tts-nav-buttons-bar">
            <button type="button" class="button button-secondary ai-tts-btn-prev is-hidden" style="display:none;">
                <span class="dashicons dashicons-arrow-left-alt" style="vertical-align: middle; margin-right: 4px; font-size: 17px; width: 17px; height: 17px; line-height: 1;"></span>
                <span class="btn-label"><?php esc_html_e( 'Previous Step', 'kudometrics-ai-text-to-speech' ); ?></span>
            </button>

            <button type="button" class="button button-secondary ai-tts-btn-next">
                <span class="btn-label"><?php esc_html_e( 'Next Step', 'kudometrics-ai-text-to-speech' ); ?></span>
                <span class="dashicons dashicons-arrow-right-alt" style="vertical-align: middle; margin-left: 4px; font-size: 17px; width: 17px; height: 17px; line-height: 1;"></span>
            </button>

            <button type="submit" name="submit" id="submit" class="button button-primary ai-tts-btn-save">
                <span class="dashicons dashicons-saved" style="vertical-align: middle; margin-right: 4px; font-size: 17px; width: 17px; height: 17px; line-height: 1;"></span>
                <span><?php esc_html_e( 'Save Changes', 'kudometrics-ai-text-to-speech' ); ?></span>
            </button>
        </div>
    </form>
</div>
