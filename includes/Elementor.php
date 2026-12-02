<?php

namespace MagicElements;

use Elementor\Plugin;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Load elementor class
 */ 
class Load_Elementor
{
    /**
     * Init elementor class
     *
     * @since 1.0.0
     * @return null
     */
    public function __construct()
    {
        add_action('elementor/elements/categories_registered', [$this, 'register_category']);
        add_action('elementor/widgets/widgets_registered', [$this, 'register_widgets']);
        add_action('elementor/editor/after_enqueue_scripts', [$this, 'custom_elementor_scripts']);
        add_action('wp_enqueue_scripts', [$this, 'style_register'], 1);
        add_action('admin_init', [$this, 'maybe_enable_new_widgets']);
    }

    /**
     * One-time enable newly added widgets in saved option.
     */
    public function maybe_enable_new_widgets()
    {
        $seed_key = 'magic_elements_widgets_seed_v2';
        if (get_option($seed_key)) {
            return;
        }

        $enabled = get_option('magic_elements_enabled_widgets', []);
        if (!is_array($enabled)) {
            $enabled = [];
        }

        $new_widgets = ['magicnav'];
        $changed     = false;

        foreach ($new_widgets as $widget_key) {
            if (!in_array($widget_key, $enabled, true)) {
                $enabled[] = $widget_key;
                $changed   = true;
            }
        }

        if ($changed) {
            update_option('magic_elements_enabled_widgets', $enabled);
        }

        update_option($seed_key, 1);
    }


    /**
     * custom_elementor_scripts
     * 
     * @since 1.0.0
     */
    public function custom_elementor_scripts()
    {
        $scripts     = $this->get_scripts();

        foreach ($scripts as $handle => $script) {
            $deps    = isset($script['deps']) ? $script['deps'] : false;
            $version = isset($script['version']) ? $script['version'] : MAGIC_ELEMENTS_VERSION;
            wp_register_script($handle, $script['src'], $deps, $version, true);
            wp_enqueue_script($handle);
        }
    }

    /**
     * Register elementor category
     *
     * @param object $elementor
     *
     * @since 1.0.0
     * @return object
     */
    public function register_category($elementor)
    {
        $elementor->add_category(
            'magicelements-widgets',
            [
                'title' =>  esc_html__('Magic Elements', 'magic-elements'),
                'icon'  => 'eicon-font',
            ]
        );

        return $elementor;
    }

    /**
     * Register elementor widgets
     *
     * @since 1.0.0
     * @return void
     */
    public function register_widgets()
    {
       
       $enabled_widgets = get_option('magic_elements_enabled_widgets', array());
       
       $widgets = (array) self::includeWidgetsFiles();
       
       foreach ($widgets as $widget) {
           $widget_key = strtolower(str_replace('_', '', $widget));
           if (!empty($enabled_widgets) && in_array($widget_key, $enabled_widgets)) {
               $widget_class = "\\MagicElements\\Elementor\\$widget";
               \Elementor\Plugin::instance()->widgets_manager->register(new $widget_class());
           }
       }
    }

    /**
     * Widget Scripts
     *
     * @since 1.0.0
     * @return array
     */
    public static function getWidgetScript()
    {
        return [];
    }

    /**
     * Lily scripts
     *
     * @return array
     */
    public function get_scripts()
    {
        return [
            'emkit-post-tab' => [
                'src'     => MAGIC_ELEMENTS_ASSETS . '/dist/post_tab.js',
                'version' => filemtime(MAGIC_ELEMENTS_PATH . '/assets/dist/post_tab.js'),
            ],
            'emkit-pricingtable' => [
                'src'     => MAGIC_ELEMENTS_ASSETS . '/dist/pricingtable.js',
                'version' => filemtime(MAGIC_ELEMENTS_PATH . '/assets/dist/pricingtable.js'),
            ],
            'emkit-image-accordion-script' => [
                'src'     => MAGIC_ELEMENTS_ASSETS . '/dist/image_accordion.js',
                'version' => filemtime(MAGIC_ELEMENTS_PATH . '/assets/dist/image_accordion.js'),
            ],
            'emkit-card' => [
                'src'     => MAGIC_ELEMENTS_ASSETS . '/dist/card.js',
                'version' => filemtime(MAGIC_ELEMENTS_PATH . '/assets/dist/card.js'),
            ],
            'emkit-counter' => [
                'src'     => MAGIC_ELEMENTS_ASSETS . '/dist/counter.js',
                'version' => filemtime(MAGIC_ELEMENTS_PATH . '/assets/dist/counter.js'),
                'deps'    => ['jquery']
            ],
            'emkit-accordion' => [
                'src'     => MAGIC_ELEMENTS_ASSETS . '/dist/accordion.js',
                'version' => filemtime(MAGIC_ELEMENTS_PATH . '/assets/dist/accordion.js'),
                'deps'    => ['jquery']
            ],
            'emkit-tab' => [
                'src'     => MAGIC_ELEMENTS_ASSETS . '/dist/tab.js',
                'version' => filemtime(MAGIC_ELEMENTS_PATH . '/assets/dist/tab.js'),
                'deps'    => ['jquery']
            ],
            'emkit-info-box' => [
                'src'     => MAGIC_ELEMENTS_ASSETS . '/dist/info_box.js',
                'version' => filemtime(MAGIC_ELEMENTS_PATH . '/assets/dist/info_box.js'),
                'deps'    => ['jquery']
            ],
            'emkit-light-box' => [
                'src'     => MAGIC_ELEMENTS_ASSETS . '/dist/light_box.js',
                'version' => filemtime(MAGIC_ELEMENTS_PATH . '/assets/dist/light_box.js'),
                'deps'    => ['jquery']
            ],
            'emkit-news-ticker' => [
                'src'     => MAGIC_ELEMENTS_ASSETS . '/dist/news_ticker.js',
                'version' => filemtime(MAGIC_ELEMENTS_PATH . '/assets/dist/news_ticker.js'),
                'deps'    => ['jquery']
            ],
            'slick' => [
                'src'     => MAGIC_ELEMENTS_ASSETS . '/vendors/slick/slick.min.js',
                'version' => filemtime(MAGIC_ELEMENTS_PATH . '/assets/vendors/slick/slick.min.js'),
            ],
                'emkit-review' => [
                'src'     => MAGIC_ELEMENTS_ASSETS . '/dist/review.js',
                'version' => filemtime(MAGIC_ELEMENTS_PATH . '/assets/dist/review.js'),
                'deps'    => ['jquery']
            ],
            'emkit-image-compare' => [
                'src'     => MAGIC_ELEMENTS_ASSETS . '/dist/image_compare.js',
                'version' => filemtime(MAGIC_ELEMENTS_PATH . '/assets/dist/image_compare.js'),
                'deps'    => ['jquery']
            ],
            'emkit-timeline' => [
                'src'     => MAGIC_ELEMENTS_ASSETS . '/dist/timeline.js',
                'version' => filemtime(MAGIC_ELEMENTS_PATH . '/assets/dist/timeline.js'),
                'deps'    => ['jquery']
            ],
            'emkit-multi-step' => [
                'src'     => MAGIC_ELEMENTS_ASSETS . '/dist/multi_step.js',
                'version' => filemtime(MAGIC_ELEMENTS_PATH . '/assets/dist/multi_step.js'),
                'deps'    => ['jquery']
            ],
            'emkit-progress-bar' => [
                'src'     => MAGIC_ELEMENTS_ASSETS . '/dist/progress_bar.js',
                'version' => filemtime(MAGIC_ELEMENTS_PATH . '/assets/dist/progress_bar.js'),
                'deps'    => ['jquery'],
            ],
            'emkit-timeline' => [
                'src'     => MAGIC_ELEMENTS_ASSETS . '/dist/timeline.js',
                'version' => filemtime(MAGIC_ELEMENTS_PATH . '/assets/dist/timeline.js'),
                'deps'    => ['jquery']
            ],
            'emkit-nav-menu' => [
                'src'     => MAGIC_ELEMENTS_ASSETS . '/dist/nav_menu.js',
                'version' => filemtime(MAGIC_ELEMENTS_PATH . '/assets/dist/nav_menu.js'),
                'deps'    => ['jquery', 'elementor-frontend']
            ],
            'emkit-magic-nav' => [
                'src'     => MAGIC_ELEMENTS_ASSETS . '/dist/magic_nav.js',
                'version' => file_exists(MAGIC_ELEMENTS_PATH . '/assets/dist/magic_nav.js') ? filemtime(MAGIC_ELEMENTS_PATH . '/assets/dist/magic_nav.js') : MAGIC_ELEMENTS_VERSION,
                'deps'    => ['jquery', 'elementor-frontend']
            ],
            'emkit-hero-slider' => [
                'src'     => MAGIC_ELEMENTS_ASSETS . '/dist/hero_slider.js',
                'version' => filemtime(MAGIC_ELEMENTS_PATH . '/assets/dist/hero_slider.js'),
                'deps'    => ['jquery', 'slick']
            ],
            'emkit-nav-menu-v2' => [
                'src'     => MAGIC_ELEMENTS_ASSETS . '/dist/nav_menu_v2.js',
                'version' => file_exists(MAGIC_ELEMENTS_PATH . '/assets/dist/nav_menu_v2.js')
                    ? filemtime(MAGIC_ELEMENTS_PATH . '/assets/dist/nav_menu_v2.js')
                    : MAGIC_ELEMENTS_VERSION,
                'deps'    => ['jquery']
            ],
            'emkit-image-slider' => [
                'src'     => MAGIC_ELEMENTS_ASSETS . '/dist/image_slider.js',
                'version' => filemtime(MAGIC_ELEMENTS_PATH . '/assets/dist/image_slider.js'),
                'deps'    => ['jquery', 'slick']
            ],
            'magic-elements-youtube-feed' => [
                'src'     => MAGIC_ELEMENTS_ASSETS . '/js/youtube-feed.js',
                'version' => filemtime(MAGIC_ELEMENTS_PATH . '/assets/js/youtube-feed.js'),
            ],
        
        ];
    }
    /**
     * CHH Elementor styles
     *
     * @since 1.0.0
     * @return array
     */
    public function getStyles()
    {
        return [

            'emkit-button' => [
                'src'     => MAGIC_ELEMENTS_ASSETS . '/dist/button.css',
                'version' => filemtime(MAGIC_ELEMENTS_PATH . '/assets/dist/button.css'),
            ],
            'emkit-multiple-button' => [
                'src'     => MAGIC_ELEMENTS_ASSETS . '/dist/multiple_button.css',
                'version' => filemtime(MAGIC_ELEMENTS_PATH . '/assets/dist/multiple_button.css'),
            ],
            'emk-pricingtable' => [
                'src'     => MAGIC_ELEMENTS_ASSETS . '/dist/pricingtable.css',
                'version' => filemtime(MAGIC_ELEMENTS_PATH . '/assets/dist/pricingtable.css'),
            ],
            'emk-card' => [
                'src'     => MAGIC_ELEMENTS_ASSETS . '/dist/card.css',
                'version' => filemtime(MAGIC_ELEMENTS_PATH . '/assets/dist/card.css'),
            ],
            'emkit-image-accordion' => [
                'src'     => MAGIC_ELEMENTS_ASSETS . '/dist/image_accordion.css',
                'version' => filemtime(MAGIC_ELEMENTS_PATH . '/assets/dist/image_accordion.css'),
            ],
            'emkit-flipcard' => [
                'src'     => MAGIC_ELEMENTS_ASSETS . '/dist/flipcard.css',
                'version' => filemtime(MAGIC_ELEMENTS_PATH . '/assets/dist/flipcard.css'),
            ],
            'emk-post-tab' => [
                'src'     => MAGIC_ELEMENTS_ASSETS . '/dist/post_tab.css',
                'version' => filemtime(MAGIC_ELEMENTS_PATH . '/assets/dist/post_tab.css'),
            ],
            'emk-category_list' => [
                'src'     => MAGIC_ELEMENTS_ASSETS . '/dist/category_list.css',
                'version' => filemtime(MAGIC_ELEMENTS_PATH . '/assets/dist/category_list.css'),
            ],
            'emkit-accordion' => [
                'src'     => MAGIC_ELEMENTS_ASSETS . '/dist/accordion.css',
                'version' => filemtime(MAGIC_ELEMENTS_PATH . '/assets/dist/accordion.css'),
            ],
            'emkit-team' => [
                'src'     => MAGIC_ELEMENTS_ASSETS . '/dist/team.css',
                'version' => filemtime(MAGIC_ELEMENTS_PATH . '/assets/dist/team.css'),
            ],
            'emk-tab' => [
                'src'     => MAGIC_ELEMENTS_ASSETS . '/dist/tab.css',
                'version' => filemtime(MAGIC_ELEMENTS_PATH . '/assets/dist/tab.css'),
            ],
            'emk-post-list' => [
                'src'     => MAGIC_ELEMENTS_ASSETS . '/dist/post_list.css',
                'version' => filemtime(MAGIC_ELEMENTS_PATH . '/assets/dist/post_list.css'),
            ],
            'emk-page-list' => [
                'src'     => MAGIC_ELEMENTS_ASSETS . '/dist/page_list.css',
                'version' => filemtime(MAGIC_ELEMENTS_PATH . '/assets/dist/page_list.css'),
            ],
            'emk-icon-box' => [
                'src'     => MAGIC_ELEMENTS_ASSETS . '/dist/icon_box.css',
                'version' => filemtime(MAGIC_ELEMENTS_PATH . '/assets/dist/icon_box.css'),
            ],
            'emk-info-box' => [
                'src'     => MAGIC_ELEMENTS_ASSETS . '/dist/info_box.css',
                'version' => filemtime(MAGIC_ELEMENTS_PATH . '/assets/dist/info_box.css'),
            ],
            'emk-feature-list' => [
                'src'     => MAGIC_ELEMENTS_ASSETS . '/dist/feature_list.css',
                'version' => filemtime(MAGIC_ELEMENTS_PATH . '/assets/dist/feature_list.css'),
            ],
            'emk-light-box' => [
                'src'     => MAGIC_ELEMENTS_ASSETS . '/dist/light_box.css',
                'version' => filemtime(MAGIC_ELEMENTS_PATH . '/assets/dist/light_box.css'),
            ],
            'emk-news-ticker' => [
                'src'     => MAGIC_ELEMENTS_ASSETS . '/dist/news_ticker.css',
                'version' => filemtime(MAGIC_ELEMENTS_PATH . '/assets/dist/news_ticker.css'),
            ],
            'slick' => [
                'src'     => MAGIC_ELEMENTS_ASSETS . '/vendors/slick/slick.css',
                'version' => filemtime(MAGIC_ELEMENTS_PATH . '/assets/vendors/slick/slick.css'),
            ],
            'slick-theme' => [
                'src'     => MAGIC_ELEMENTS_ASSETS . '/vendors/slick/slick-theme.css',
                'version' => filemtime(MAGIC_ELEMENTS_PATH . '/assets/vendors/slick/slick-theme.css'),
            ],
                'emk-review' => [
                'src'     => MAGIC_ELEMENTS_ASSETS . '/dist/review.css',
                'version' => filemtime(MAGIC_ELEMENTS_PATH . '/assets/dist/review.css'),
            ],
            'emk-image-compare' => [
                'src'     => MAGIC_ELEMENTS_ASSETS . '/dist/image_compare.css',
                'version' => filemtime(MAGIC_ELEMENTS_PATH . '/assets/dist/image_compare.css'),
            ],
            'emk-timeline' => [
                'src'     => MAGIC_ELEMENTS_ASSETS . '/dist/timeline.css',
                'version' => filemtime(MAGIC_ELEMENTS_PATH . '/assets/dist/timeline.css'),
            ],
            'emk-multi-step' => [
                'src'     => MAGIC_ELEMENTS_ASSETS . '/dist/multi_step.css',
                'version' => filemtime(MAGIC_ELEMENTS_PATH . '/assets/dist/multi_step.css'),
            ],
            'emk-progress-bar' => [
                'src'     => MAGIC_ELEMENTS_ASSETS . '/dist/progress_bar.css',
                'version' => filemtime(MAGIC_ELEMENTS_PATH . '/assets/dist/progress_bar.css'),
            ],
            'emk-timeline' => [
                'src'     => MAGIC_ELEMENTS_ASSETS . '/dist/timeline.css',
                'version' => filemtime(MAGIC_ELEMENTS_PATH . '/assets/dist/timeline.css'),
            ],
            'emk-nav-menu' => [
                'src'     => MAGIC_ELEMENTS_ASSETS . '/dist/nav_menu.css',
                'version' => filemtime(MAGIC_ELEMENTS_PATH . '/assets/dist/nav_menu.css'),
            ],
            'emk-nav-menu-v2' => [
                'src'     => MAGIC_ELEMENTS_ASSETS . '/dist/nav_menu_v2.css',
                'version' => file_exists(MAGIC_ELEMENTS_PATH . '/assets/dist/nav_menu_v2.css')
                    ? filemtime(MAGIC_ELEMENTS_PATH . '/assets/dist/nav_menu_v2.css')
                    : MAGIC_ELEMENTS_VERSION,
            ],
            'emk-magic-nav' => [
                'src'     => MAGIC_ELEMENTS_ASSETS . '/dist/magic_nav.css',
                'version' => file_exists(MAGIC_ELEMENTS_PATH . '/assets/dist/magic_nav.css') ? filemtime(MAGIC_ELEMENTS_PATH . '/assets/dist/magic_nav.css') : MAGIC_ELEMENTS_VERSION,
            ],
            'emk-hero-slider' => [
                'src'     => MAGIC_ELEMENTS_ASSETS . '/dist/hero_slider.css',
                'version' => file_exists(MAGIC_ELEMENTS_PATH . '/assets/dist/hero_slider.css') ? filemtime(MAGIC_ELEMENTS_PATH . '/assets/dist/hero_slider.css') : MAGIC_ELEMENTS_VERSION,
            ],
            'emk-image-slider' => [
                'src'     => MAGIC_ELEMENTS_ASSETS . '/dist/image_slider.css',
                'version' => filemtime(MAGIC_ELEMENTS_PATH . '/assets/dist/image_slider.css'),
            ],
            'magic-elements-youtube-feed' => [
                'src'     => MAGIC_ELEMENTS_ASSETS . '/css/youtube-feed.css',
                'version' => filemtime(MAGIC_ELEMENTS_PATH . '/assets/css/youtube-feed.css'),
            ],
        ];
    }

    /**
     * Widget list
     *
     * @since 1.0.0
     * @return array
     */
    public static function getWidgetList()
    {
        return [
            'Image',
            'Button',
            'Pricing_Table',
            'Team',
            'Text_Editor',
            'Image_Accordion',
            'Flip_Card',
            'Heading',
            'Post_Category_Tab',
            'Accordion',
            'Counter',
            'Category_List',
            'Card',
            'Tab',
            'Post',
            'Image_Compare',
            'Light_Box',
            'Post_List',
            'Page_List',
            'Multiple_Button',
            'Icon_Box',
            'Info_Box',
            'Feature_list',
            'Review',
            'Timeline',
            'Progress_Bar',
            'Multi_Step',
            'Nav_Menu',
            'Nav_Menu_V2',
            'Magic_Nav',
            'Hero_Slider',
            'YouTube_Feed',
            'Image_Slider',
        
        ];
    }
    public static function defaultWidgets()
    {
        return [
            'image',
            'button',
            'pricingtable',
            'team',
            'texteditor',
            'imageaccordion',
            'flipcard',
            'heading',
            'postcategorytab',
            'accordion',
            'counter',
            'categorylist',
            'card',
            'tab',
            'post',
            'imagecompare',
            'lightbox',
            'postlist',
            'pagelist',
            'multiplebutton',
            'iconbox',
            'infobox',
            'featurelist',
            'review',
            'timeline',
            'progressbar',
            'multistep',
            'newsticker',
            'navmenu',
            'navmenuv2',
            'magicnav',
            'heroslider',
            'youtubefeed',
            'imageslider',
        
        ];
    }
    /**
     * Widget files
     *
     * @since 1.0.0
     * @return void
     */
    public function includeWidgetsFiles()
    {
        $scripts     = $this->get_scripts();
        $widget_list = $this->getWidgetList();

        if (!count($widget_list)) {
            return [];
        }

        foreach ($widget_list as $handle => $widget) {
            $file = MAGIC_ELEMENTS_ELEMENTOR . $widget . '.php';
            if (file_exists($file)) {
                require_once $file;
            }
        }

        foreach ($scripts as $handle => $script) {
            $deps    = isset($script['deps']) ? $script['deps'] : false;
            $version = isset($script['version']) ? $script['version'] : MAGIC_ELEMENTS_VERSION;
            wp_register_script($handle, $script['src'], $deps, $version, true);
        }

        return $widget_list;
    }
    public function style_register () {
        $styles  = $this->getStyles();
         foreach ($styles as $handle => $style) {
            $deps = isset($style['deps']) ? $style['deps'] : false;
            $version = isset($style['version']) ? $style['version'] : MAGIC_ELEMENTS_VERSION;
            wp_register_style($handle, $style['src'], $deps, $version);
        }

        // Header nav CSS must be in <head>. Widget style_depends() enqueue too late (after header HTML).
        wp_enqueue_style('emk-nav-menu');
        wp_enqueue_style('emk-nav-menu-v2');
        wp_enqueue_style('emk-magic-nav');
    }
}
