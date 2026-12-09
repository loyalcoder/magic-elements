<?php

namespace MagicElements;

// Prevent direct access to the file
if (!defined('ABSPATH')) {
    exit;
}

class Installer
{
    /**
     * Run the installer to set up plugin version and database tables.
     *
     * @return void
     */
    public function run()
    {
        $this->add_version();
        $this->register_elementor_cpt_support();
        // Elementor may not be loaded during activation — regenerate CSS on next init.
        update_option( 'magic_elements_needs_builder_css_regen', '1' );
    }

    /**
     * Store the plugin installation time and version in the WordPress options table.
     *
     * @return void
     */
    public function add_version()
    {
        $installed = get_option('magicelements_installed');

        if (!$installed) {
            update_option('magicelements_installed', time());
        }

        update_option('magicelements_version', MAGIC_ELEMENTS_VERSION);
        // Defer the rewrite flush until the custom post type is registered on init.
        delete_option('magic_elements_rewrite_rules_version');
        delete_option('magic_elements_flush_rewrite');
    }

    /**
     * Ensure Elementor can edit Magic Builder templates.
     *
     * @return void
     */
    public function register_elementor_cpt_support()
    {
        $cpt_support = get_option('elementor_cpt_support', ['page', 'post']);

        if (!is_array($cpt_support)) {
            $cpt_support = ['page', 'post'];
        }

        if (!in_array('me_builder', $cpt_support, true)) {
            $cpt_support[] = 'me_builder';
            update_option('elementor_cpt_support', $cpt_support);
        }
    }
}
