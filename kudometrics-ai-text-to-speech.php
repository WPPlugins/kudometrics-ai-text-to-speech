<?php
/**
 * Plugin Name:       KudoMetrics AI Text to Speech
 * Plugin URI:        https://wordpress.org/plugins/kudometrics-ai-text-to-speech/
 * Description:       Convert posts and articles to speech using Browser Web Speech, with support for Pro features like OpenAI, ElevenLabs, and Ollama. Includes customizable audio player, local storage, and Gutenberg & Classic editor support.
 * Version:           1.0.1
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            KudoMetrics
 * Author URI:        https://kudometrics.com
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       kudometrics-ai-text-to-speech
 * Domain Path:       /languages
 */

defined( 'ABSPATH' ) || exit;

// If Pro version is active, Free should not load to avoid duplicate classes
if ( defined( 'KUDOMETRICS_TTS_PRO_VERSION' ) ) {
    return;
}

// Version and identity constants
if ( ! defined( 'KUDOMETRICS_TTS_VERSION' ) ) {
    define( 'KUDOMETRICS_TTS_VERSION', '1.0.1' );
    define( 'KUDOMETRICS_TTS_FILE', __FILE__ );
    define( 'KUDOMETRICS_TTS_PATH', plugin_dir_path( __FILE__ ) );
    define( 'KUDOMETRICS_TTS_URL', plugin_dir_url( __FILE__ ) );
    define( 'KUDOMETRICS_TTS_BASENAME', plugin_basename( __FILE__ ) );
}

// Backward-compatibility aliases
if ( ! defined( 'AI_TTS_PLAYER_VERSION' ) ) {
    define( 'AI_TTS_PLAYER_VERSION', KUDOMETRICS_TTS_VERSION );
    define( 'AI_TTS_PLAYER_FILE', KUDOMETRICS_TTS_FILE );
    define( 'AI_TTS_PLAYER_PATH', KUDOMETRICS_TTS_PATH );
    define( 'AI_TTS_PLAYER_URL', KUDOMETRICS_TTS_URL );
    define( 'AI_TTS_PLAYER_BASENAME', KUDOMETRICS_TTS_BASENAME );
}

/**
 * Autoload core plugin components.
 */
require_once KUDOMETRICS_TTS_PATH . 'includes/class-logger.php';
require_once KUDOMETRICS_TTS_PATH . 'includes/class-privacy.php';
require_once KUDOMETRICS_TTS_PATH . 'includes/class-content-processor.php';
require_once KUDOMETRICS_TTS_PATH . 'includes/class-post-meta.php';
require_once KUDOMETRICS_TTS_PATH . 'includes/class-settings.php';

require_once KUDOMETRICS_TTS_PATH . 'includes/providers/interface-provider.php';
require_once KUDOMETRICS_TTS_PATH . 'includes/providers/class-provider-registry.php';
require_once KUDOMETRICS_TTS_PATH . 'includes/providers/class-provider-webspeech.php';

require_once KUDOMETRICS_TTS_PATH . 'includes/storage/interface-storage.php';
require_once KUDOMETRICS_TTS_PATH . 'includes/storage/class-storage-registry.php';
require_once KUDOMETRICS_TTS_PATH . 'includes/storage/class-storage-local.php';

require_once KUDOMETRICS_TTS_PATH . 'includes/class-generator.php';
require_once KUDOMETRICS_TTS_PATH . 'includes/class-jobs.php';
require_once KUDOMETRICS_TTS_PATH . 'includes/class-player.php';
require_once KUDOMETRICS_TTS_PATH . 'includes/class-plugin.php';

if ( is_admin() || ( defined( 'DOING_AJAX' ) && DOING_AJAX ) || ( function_exists( 'wp_doing_ajax' ) && wp_doing_ajax() ) ) {
    require_once KUDOMETRICS_TTS_PATH . 'admin/class-admin.php';
}

/**
 * Plugin activation hook.
 */
function kudometrics_tts_activate() {
    if ( defined( 'KUDOMETRICS_TTS_PRO_VERSION' ) ) {
        return;
    }
    AI_TTS_Player_Storage_Local::ensure_storage_dir();
    AI_TTS_Player_Settings::set_defaults();
}
register_activation_hook( __FILE__, 'kudometrics_tts_activate' );

/**
 * Initialize the plugin.
 */
function kudometrics_tts_init() {
    AI_TTS_Player_Plugin::get_instance();
    // Allow Pro add-on and extensions to hook into core
    do_action( 'kudometrics_tts_loaded' );
}
add_action( 'plugins_loaded', 'kudometrics_tts_init', 9 );