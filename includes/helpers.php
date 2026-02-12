<?php
/**
 * WP S3 Media Helper
 *
 * @category WordPress
 * @package  WP_S3_Media
 * @author   Gopi C <imgopi2002@gmail.com>
 * @license  GPL-2.0+ https://www.gnu.org/licenses/old-licenses/gpl-2.0.html
 * @link     https://github.com/imgopi2002/wp-s3-media
 * @since    1.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Check if offloading is enabled
 * 
 * @return bool
 */
function isEnabled()
{
    $opt = WP_S3_Media_Settings::get();
    return !empty($opt['enabled']);
}

/**
 * Build S3 object key (keeps year/month structure)
 * 
 * @param string $file_path attachment URL.
 * 
 * @return bool
 */
function buildKey($file_path)
{
    $uploads = wp_upload_dir();
    $relative = ltrim(str_replace($uploads['basedir'], '', $file_path), '/');
    return 'uploads/' . $relative;
}

/**
 * Save S3 URL in attachment meta
 * 
 * @param int    $attachment_id attachment id.
 * @param string $url           attachment URL.
 * 
 * @return array
 */
function saveMeta($attachment_id, $url)
{
    if (!$attachment_id || !$url) {
        return;
    }
    update_post_meta($attachment_id, '_wp_s3_url', esc_url_raw($url));
}

/**
 * Get S3 URL from attachment meta
 * 
 * @param int $attachment_id attachment id.
 * 
 * @return array
 */
function getUrl($attachment_id)
{
    return get_post_meta($attachment_id, '_wp_s3_url', true);
}

/**
 * Delete local file safely
 * 
 * @param string $path attachment path.
 * 
 * @return array
 */
function deleteLocal($path)
{
    if (file_exists($path)) {
        @unlink($path);
    }
}