<?php
/**
 * Local WordPress Uploads Storage Engine.
 */

defined( 'ABSPATH' ) || exit;

class AI_TTS_Player_Storage_Local implements AI_TTS_Player_Storage_Interface {

    public function get_id(): string {
        return 'local';
    }

    public function get_label(): string {
        return __( 'WordPress Local Uploads (Recommended)', 'kudometrics-ai-text-to-speech' );
    }

    public static function get_upload_dir(): array {
        $upload_dir = wp_upload_dir();
        $base_dir   = trailingslashit( $upload_dir['basedir'] ) . 'ai-tts/';
        $base_url   = trailingslashit( $upload_dir['baseurl'] ) . 'ai-tts/';

        return [
            'path' => $base_dir,
            'url'  => $base_url,
        ];
    }

    public static function ensure_storage_dir(): bool {
        $info = self::get_upload_dir();
        if ( ! file_exists( $info['path'] ) ) {
            wp_mkdir_p( $info['path'] );
        }

        // Add index.php and .htaccess for security
        $index_file = $info['path'] . 'index.php';
        if ( ! file_exists( $index_file ) ) {
            @file_put_contents( $index_file, '<?php // Silence is golden.' );
        }

        return wp_is_writable( $info['path'] );
    }

    public function save( string $audio_data, string $filename, string $mime_type = 'audio/mpeg' ): array {
        self::ensure_storage_dir();
        $info = self::get_upload_dir();

        $filename = sanitize_file_name( $filename );
        $filepath = $info['path'] . $filename;
        $fileurl  = $info['url'] . $filename;

        // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents
        $written = @file_put_contents( $filepath, $audio_data );
        if ( false === $written ) {
            return [
                'success' => false,
                'error'   => __( 'Failed to write audio file to WordPress local uploads directory. Check folder permissions.', 'kudometrics-ai-text-to-speech' ),
            ];
        }

        return [
            'success' => true,
            'url'     => $fileurl,
            'path'    => $filepath,
        ];
    }

    public function delete( string $path ): bool {
        if ( file_exists( $path ) && is_file( $path ) ) {
            return wp_delete_file( $path );
        }
        return false;
    }

    public function test_connection(): array {
        $info = self::get_upload_dir();
        if ( self::ensure_storage_dir() && wp_is_writable( $info['path'] ) ) {
            return [
                'success' => true,
                /* translators: %s: Local audio directory path */
                'message' => sprintf( __( 'Local audio directory is writable (%s).', 'kudometrics-ai-text-to-speech' ), esc_html( $info['path'] ) ),
            ];
        }

        return [
            'success' => false,
            /* translators: %s: Local audio directory path */
            'message' => sprintf( __( 'Directory (%s) is not writable. Please check file permissions.', 'kudometrics-ai-text-to-speech' ), esc_html( $info['path'] ) ),
        ];
    }
}