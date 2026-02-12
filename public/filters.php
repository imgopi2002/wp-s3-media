<?php
/**
 * Public filters for WP S3 Media plugin.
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
 * Replace attachment URL with S3 URL on frontend
 * (extra safety layer)
 */
add_filter(
    'wp_get_attachment_url',
    function ($url, $post_id) {

        if (is_admin()) {
            return $url;
        }

        $s3_url = get_post_meta($post_id, '_wp_s3_url', true);

        if (!$s3_url) {
            return $url;
        }

        return apply_filters('wp_s3_media_public_url', $s3_url, $post_id);

    },
    20, 2
);

/**
 * Filter for image srcset URLs (important!)
 */
add_filter(
    'wp_calculate_image_srcset',
    function ($sources, $size_array, $image_src, $image_meta, $attachment_id) {

        $s3_url = get_post_meta($attachment_id, '_wp_s3_url', true);
        if (!$s3_url) {
            return $sources;
        }

        foreach ($sources as &$source) {
            $source['url'] = apply_filters(
                'wp_s3_media_public_url',
                $source['url'],
                $attachment_id
            );
        }

        return $sources;

    },
    20, 5
);