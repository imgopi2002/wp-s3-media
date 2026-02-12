<?php
/**
 * WP S3 Media Client Class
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

use Aws\S3\S3Client;

/**
 * Handles media AWS s3 bucket credentials for WP S3 Media plugin.
 *
 * @category Media
 * @package  WP_S3_Media
 * @author   Gopi C <imgopi2002@gmail.com>
 * @license  GPL-2.0+ https://www.gnu.org/licenses/old-licenses/gpl-2.0.html
 * @link     https://github.com/imgopi2002/wp-s3-media
 */
class WP_S3_Media_S3_Client
{

    /**
     * Get AWS s3 bucket credentials
     * 
     * @return bool
     */
    public static function getClient()
    {

        if (!class_exists('Aws\\S3\\S3Client')) {
            return null;
        }

        $opt = WP_S3_Media_Settings::get();

        if (empty($opt['access_key']) 
            || empty($opt['secret_key']) 
            || empty($opt['bucket'])
        ) {
            error_log('WP S3 Media: Missing S3 credentials.');
            return null;
        }

        return new S3Client(
            [
                'version' => 'latest',
                'region'  => $opt['region'],
                'credentials' => [
                    'key'    => $opt['access_key'],
                    'secret' => $opt['secret_key'],
                ],
            ]
        );
    }
}