<?php
/**
 * Plugin Name: WP S3 Media
 * Description: Upload WordPress media to Amazon S3 and serve directly from S3.
 * Text Domain: wp-s3-media
 * Version: 1.0.0
 * Author: Gopi C
 * Author URI: https://github.com/imgopi2002
 * License: GPLv2 or later
 *
 * @category WordPress
 * @package  WP_S3_Media
 * @author   Gopi C <imgopi2002@gmail.com>
 * @license  GPL-2.0+ https://www.gnu.org/licenses/old-licenses/gpl-2.0.html
 * @link     https://github.com/imgopi2002/wp-s3-media
 * @since    1.0.0
 */

if (!defined('ABSPATH')) exit;

define('WP_S3_MEDIA_PATH', plugin_dir_path(__FILE__));
define('WP_S3_MEDIA_URL', plugin_dir_url(__FILE__));

if (file_exists(WP_S3_MEDIA_PATH . 'vendor/autoload.php')) {
    include_once WP_S3_MEDIA_PATH . 'vendor/autoload.php';
} else {
    error_log('WP S3 Media: AWS SDK autoload not found.');
}

require_once WP_S3_MEDIA_PATH . 'includes/helpers.php';
require_once WP_S3_MEDIA_PATH . 'includes/class-settings.php';
require_once WP_S3_MEDIA_PATH . 'includes/class-s3-client.php';
require_once WP_S3_MEDIA_PATH . 'includes/class-media-handler.php';

WP_S3_Media_Settings::init();
WP_S3_Media_Handler::init();