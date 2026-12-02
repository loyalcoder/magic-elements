<?php

/**
 * Plugin Name:       Magic Elements
 * Plugin URI:        https://magic-elements.loyalcoders.com
 * Description:       Magic Elements is a comprehensive extension for Elementor, providing advanced features, custom widgets, and templates to enhance your page-building experience. Perfect for users seeking seamless design customization with ease.
 * Version:           1.0.8
 * Author:            loyalcoders
 * Author URI:        https://loyalcoders.com
 * Requires at least: 5.0
 * Tested up to:      7.1
 * Requires Plugins:  elementor
 * Requires PHP:      7.0
 * Text Domain:       magic-elements
 * Domain Path:       /languages/
 *
 * Copyright:         © 2025 loyalcoders.
 * License:           GNU General Public License v3.0
 * License URI:       https://www.gnu.org/licenses/gpl-3.0.html
 */


if (!defined('ABSPATH')) {
    exit;
}

require_once __DIR__ . '/vendor/autoload.php';

/**
 * Main plugin class
 */
final class Magic_Elements
{
    /**
     * Plugin version
     * 
     * @var string
     */
    const version = '1.0.8';

    /**
     * contractor
     */
    private function __construct()
    {
        $this->define_constants();

        register_activation_hook(__FILE__, [$this, 'activate']);
        add_action('plugins_loaded', [$this, 'init_plugin']);
    }

    /**
     * Initialize singleton instance
     *
     * @return \Magic_Elements
     */
    public static function init()
    {
        static $instance = false;

        if (!$instance) {
            $instance = new self();
        }

        return $instance;
    }

    /**
     * Define constants
     *
     * @return void
     */
    public function define_constants()
    {
        define('MAGIC_ELEMENTS_VERSION', self::version);
        define('MAGIC_ELEMENTS_FILE', __FILE__);
        define('MAGIC_ELEMENTS_PATH', __DIR__);
        define('MAGIC_ELEMENTS_URL', plugins_url('', MAGIC_ELEMENTS_FILE));
        define('MAGIC_ELEMENTS_ASSETS', MAGIC_ELEMENTS_URL . '/assets');
        define('MAGIC_ELEMENTS_DIR_PATH', plugin_dir_path(__FILE__));
        define('MAGIC_ELEMENTS_ELEMENTOR', MAGIC_ELEMENTS_DIR_PATH . 'includes/Elementor/');
    }

    /**
     * Plugin information
     *
     * @return void
     */
    public function activate()
    {
        $installer = new MagicElements\Installer();

        $installer->run();
    }

    /**
     * Load plugin files
     *
     * @return void
     */
    public function init_plugin()
    {
        $this->migrate_youtube_feed();

        new MagicElements\Assets();
        new MagicElements\Load_Elementor();
        new MagicElements\Frontend\Nav_Menu_V2_Ajax();
        new MagicElements\Frontend\Auth();
        new MagicElements\MBuilder\Ctp();
        $builder_frontend = new MagicElements\MBuilder\Mbuilder_Frontend();
        $builder_frontend->init();
        $this->ensure_nav_menu_v2_enabled();
        if (is_admin()) {
            new MagicElements\Admin();
            new MagicElements\YouTube\Settings();
        }
    }

    /**
     * Ensure Nav Menu V2 is enabled for existing installs.
     *
     * @return void
     */
    private function ensure_nav_menu_v2_enabled()
    {
        $enabled_widgets = get_option('magic_elements_enabled_widgets', false);

        $legacy_seed_widgets = ['magicnav', 'navmenuv2', 'youtubefeed'];
        $saved_widget_keys   = is_array($enabled_widgets) ? array_values(array_unique($enabled_widgets)) : [];
        $sorted_legacy_seed  = $legacy_seed_widgets;
        sort($saved_widget_keys);
        sort($sorted_legacy_seed);

        // Older releases created this option with only Nav Menu V2 enabled on
        // fresh installs. Later migrations added YouTube Feed and Magic Nav to
        // that seed. Expand those known generated defaults so imported Elementor
        // templates do not lose their widgets; preserve deliberate selections.
        if (
            false === $enabled_widgets
            || !is_array($enabled_widgets)
            || ['navmenuv2'] === array_values($enabled_widgets)
            || $saved_widget_keys === $sorted_legacy_seed
        ) {
            $enabled_widgets = MagicElements\Load_Elementor::defaultWidgets();
        }

        if (!in_array('navmenuv2', $enabled_widgets, true)) {
            $enabled_widgets[] = 'navmenuv2';
        }

        update_option('magic_elements_enabled_widgets', array_values(array_unique($enabled_widgets)));
    }

    /**
     * Migrate data from the former standalone YouTube feed plugin.
     *
     * @return void
     */
    private function migrate_youtube_feed()
    {
        if (get_option('magic_elements_youtube_integrated')) {
            return;
        }

        $legacy_settings = get_option('myf_settings', false);

        if (
            false === get_option(MagicElements\YouTube\Settings::OPTION_NAME, false)
            && is_array($legacy_settings)
        ) {
            update_option(MagicElements\YouTube\Settings::OPTION_NAME, $legacy_settings);
        }

        $enabled_widgets = get_option('magic_elements_enabled_widgets', false);

        if (false === $enabled_widgets || !is_array($enabled_widgets)) {
            $enabled_widgets = MagicElements\Load_Elementor::defaultWidgets();
        }

        if (!in_array('youtubefeed', $enabled_widgets, true)) {
            $enabled_widgets[] = 'youtubefeed';
            update_option('magic_elements_enabled_widgets', $enabled_widgets);
        }

        update_option('magic_elements_youtube_integrated', MAGIC_ELEMENTS_VERSION);
    }
}

/**
 * Initialize main plugin
 *
 * @return \Magic_Elements
 */
if(!function_exists('magicelements'))
{
    function magicelements()
    {
        return Magic_Elements::init();
    }
}
if(function_exists('magicelements')){
    magicelements();
}
