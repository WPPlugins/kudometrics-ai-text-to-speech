<?php
/**
 * Storage Interface for AI TTS Player.
 */

defined( 'ABSPATH' ) || exit;

interface AI_TTS_Player_Storage_Interface {

    /**
     * Storage ID (e.g., 'local', 's3', 'r2').
     */
    public function get_id(): string;

    /**
     * Human-readable label.
     */
    public function get_label(): string;

    /**
     * Save generated audio binary.
     *
     * @param string $audio_data Raw audio binary.
     * @param string $filename Target filename (e.g. 'post-123-speech.mp3').
     * @param string $mime_type MIME type (e.g. 'audio/mpeg').
     * @return array{success:bool, url?:string, path?:string, error?:string}
     */
    public function save( string $audio_data, string $filename, string $mime_type = 'audio/mpeg' ): array;

    /**
     * Delete an existing audio file.
     *
     * @param string $path File path or remote key.
     * @return bool True on success.
     */
    public function delete( string $path ): bool;

    /**
     * Test connection/write permissions for the storage engine.
     *
     * @return array{success:bool, message:string}
     */
    public function test_connection(): array;
}