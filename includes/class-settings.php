<?php
/**
 * WP S3 Media Settings Class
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
 * Handles media settings for WP S3 Media plugin.
 *
 * @category Media
 * @package  WP_S3_Media
 * @author   Gopi C <imgopi2002@gmail.com>
 * @license  GPL-2.0+ https://www.gnu.org/licenses/old-licenses/gpl-2.0.html
 * @link     https://github.com/imgopi2002/wp-s3-media
 */
class WP_S3_Media_Settings
{

    const OPTION_KEY = 'wp_s3_media_settings';

    /**
     * Action of plugin menu's
     * 
     * @return bool
     */
    public static function init()
    {
        add_action('admin_menu', [__CLASS__, 'menu']);
        add_action('admin_init', [__CLASS__, 'register']);
    }

    /**
     * Register plugin menu's
     * 
     * @return bool
     */
    public static function menu()
    {
        add_options_page(
            'WP S3 Media',
            'WP S3 Media',
            'manage_options',
            'wp-s3-media',
            [__CLASS__, 'render']
        );
    }

    /**
     * Register plugin settings
     * 
     * @return bool
     */
    public static function register()
    {
        register_setting('wp_s3_media_group', self::OPTION_KEY);
    }

    /**
     * Get plugin settings
     * 
     * @return bool
     */
    public static function get()
    {
        return get_option(self::OPTION_KEY, []);
    }

    /**
     * Render plugin settings inputs
     * 
     * @return bool
     */
    public static function render()
    {
        $opt = self::get();
        $option_key = self::OPTION_KEY;
        ?>
        <div class="wrap">
            <h1>WP S3 Media Settings</h1>
            <form method="post" action="options.php">
                <?php settings_fields('wp_s3_media_group'); ?>
                <table class="form-table">
                    <?php
                    // Define fields to iterate and keep HTML clean
                    $fields = [
                        'access_key' => 'Access Key',
                        'secret_key' => 'Secret Key',
                        'region'     => 'Region',
                        'bucket'     => 'Bucket',
                    ];

                    foreach ($fields as $key => $label) :
                        $name  = "{$option_key}[{$key}]";
                        $val   = esc_attr($opt[$key] ?? '');
                        $type  = ($key === 'secret_key') ? 'password' : 'text';
                        $class = (in_array($key, ['access_key', 'secret_key']))
                                    ? 'regular-text' : '';
                        ?>
                        <tr>
                            <th><?php echo esc_html($label); ?></th>
                            <td>
                                <input type="<?php echo $type; ?>" 
                                       class="<?php echo $class; ?>" 
                                       name="<?php echo $name; ?>" 
                                       value="<?php echo $val; ?>">
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    
                    <tr>
                        <th>Enable Offload</th>
                        <td>
                            <input type="checkbox" 
                                   name="<?php echo $option_key; ?>[enabled]" 
                                   value="1" 
                                   <?php checked(!empty($opt['enabled'])); ?>>
                        </td>
                    </tr>
                </table>
                <?php submit_button(); ?>
            </form>
        </div>
        <?php
    }
}