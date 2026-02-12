<?php
/**
 * WP S3 Media Handler Class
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
 * Handles media offloading and URL filtering for WP S3 Media plugin.
 *
 * @category Media
 * @package  WP_S3_Media
 * @author   Gopi C <imgopi2002@gmail.com>
 * @license  GPL-2.0+ https://www.gnu.org/licenses/old-licenses/gpl-2.0.html
 * @link     https://github.com/imgopi2002/wp-s3-media
 */
class WP_S3_Media_Handler
{

    /**
     * Initializes the media handler by adding necessary filters.
     *
     * @return void
     */
    public static function init()
    {
        add_filter('wp_handle_upload', [__CLASS__, 'offload'], 20);
        add_filter('wp_get_attachment_url', [__CLASS__, 'filterUrl'], 10, 2);
    }

    /**
     * Offloads the uploaded media file to S3.
     *
     * @param array $upload The upload array, containing file info.
     *
     * @return array The modified upload array.
     */
    public static function offload($upload)
    {

        if (!isEnabled()) {
            return $upload;
        }

        if (!empty($upload['error'])) {
            return $upload;
        }
            
        $client = WP_S3_Media_S3_Client::getClient();

        if (!$client) {
            return $upload;
        }

        $opt = WP_S3_Media_Settings::get();
        $key = buildKey($upload['file']);

        try {
            $result = $client->putObject(
                [
                    'Bucket'     => $opt['bucket'],
                    'Key'        => $key,
                    'SourceFile' => $upload['file'],
                    'ACL'        => 'public-read',
                ]
            );

            $upload['url'] = $result['ObjectURL'];
            deleteLocal($upload['file']);

        } catch (Exception $e) {
            error_log('WP S3 Media Error: ' . $e->getMessage());
        }

        return $upload;
    }

    /**
     * Filters attachment URL and replaces with S3 URL if available.
     *
     * @param string $url     Original attachment URL.
     * @param int    $post_id Attachment post ID.
     * 
     * @return array Filtered attachment URL.
     */
    public static function filterUrl($url, $post_id)
    {
        $s3_url = getUrl($post_id);
        return $s3_url ?: $url;
    }
}