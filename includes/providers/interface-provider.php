<?php
/**
 * TTS Provider Interface.
 */

defined( 'ABSPATH' ) || exit;

interface AI_TTS_Player_Provider_Interface {

    public function get_id(): string;
    public function get_label(): string;
    public function get_description(): string;
    public function creates_audio_file(): bool;
    public function get_voices(): array;
    public function synthesize( string $text, string $voice = '', array $options = [] ): array;
    public function test_connection( array $params = [] ): array;
}