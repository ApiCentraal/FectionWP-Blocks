<?php
/**
 * Bootstrap Gutenberg Blocks
 *
 * Registreert Bootstrap 5 blocks voor de Gutenberg editor.
 *
 * @package WP_Bootstrap_Starter
 * @since 0.2.0
 */

// Exit if accessed directly.
defined('ABSPATH') || exit;

/**
 * Bootstrap Blocks Class
 */
class FWP_Bootstrap_Blocks {

    /**
     * Instance
     */
    private static $instance = null;

    /**
     * Singleton
     */
    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Constructor
     */
    private function __construct() {
        add_action('init', array($this, 'register_blocks'));
        add_action('enqueue_block_editor_assets', array($this, 'enqueue_editor_assets'));
        add_action('wp_enqueue_scripts', array($this, 'enqueue_frontend_assets'));
    }

    /**
     * Registreer alle blocks
     */
    public function register_blocks() {
        // Example Block (renders theme example partials)
        register_block_type('fwp/example', array(
            'render_callback' => array($this, 'render_example_block'),
            'attributes'      => array(
                'name' => array('type' => 'string', 'default' => ''),
                'maxWidth' => array('type' => 'string', 'default' => ''),
                'width' => array('type' => 'string', 'default' => ''),
                'minHeight' => array('type' => 'string', 'default' => ''),
                'maxHeight' => array('type' => 'string', 'default' => ''),
                'fontSize' => array('type' => 'string', 'default' => ''),
                'className' => array('type' => 'string', 'default' => ''),
                'elementId' => array('type' => 'string', 'default' => ''),
            ),
        ));

        // Container Block
        register_block_type('fwp/container', array(
            'render_callback' => array($this, 'render_container_block'),
            'attributes'      => array(
                'fluid' => array(
                    'type'    => 'boolean',
                    'default' => false,
                ),
                'breakpoint' => array(
                    'type'    => 'string',
                    'default' => '',
                ),
                'className' => array(
                    'type'    => 'string',
                    'default' => '',
                ),
            ),
        ));

        // Row Block
        register_block_type('fwp/row', array(
            'render_callback' => array($this, 'render_row_block'),
            'attributes'      => array(
                'template' => array(
                    'type'    => 'string',
                    'default' => '1:1',
                ),
                'noGutters' => array(
                    'type'    => 'boolean',
                    'default' => false,
                ),
                'horizontalGutter' => array(
                    'type'    => 'string',
                    'default' => '',
                ),
                'verticalGutter' => array(
                    'type'    => 'string',
                    'default' => '',
                ),
                'verticalAlignment' => array(
                    'type'    => 'string',
                    'default' => '',
                ),
                'horizontalAlignment' => array(
                    'type'    => 'string',
                    'default' => '',
                ),
                'className' => array(
                    'type'    => 'string',
                    'default' => '',
                ),
            ),
        ));

        // Column Block
        register_block_type('fwp/column', array(
            'render_callback' => array($this, 'render_column_block'),
            'attributes'      => array(
                'sizeXs' => array('type' => 'string', 'default' => ''),
                'sizeSm' => array('type' => 'string', 'default' => ''),
                'sizeMd' => array('type' => 'string', 'default' => ''),
                'sizeLg' => array('type' => 'string', 'default' => ''),
                'sizeXl' => array('type' => 'string', 'default' => ''),
                'sizeXxl' => array('type' => 'string', 'default' => ''),
                'offsetXs' => array('type' => 'string', 'default' => ''),
                'offsetSm' => array('type' => 'string', 'default' => ''),
                'offsetMd' => array('type' => 'string', 'default' => ''),
                'offsetLg' => array('type' => 'string', 'default' => ''),
                'offsetXl' => array('type' => 'string', 'default' => ''),
                'offsetXxl' => array('type' => 'string', 'default' => ''),
                'order' => array('type' => 'string', 'default' => ''),
                'verticalAlignment' => array('type' => 'string', 'default' => ''),
                'className' => array('type' => 'string', 'default' => ''),
            ),
        ));

        // Button Block
        register_block_type('fwp/button', array(
            'render_callback' => array($this, 'render_button_block'),
            'attributes'      => array(
                'text' => array(
                    'type'    => 'string',
                    'default' => 'Button',
                ),
                'url' => array(
                    'type'    => 'string',
                    'default' => '#',
                ),
                'style' => array(
                    'type'    => 'string',
                    'default' => 'primary',
                ),
                'size' => array(
                    'type'    => 'string',
                    'default' => '',
                ),
                'outline' => array(
                    'type'    => 'boolean',
                    'default' => false,
                ),
                'block' => array(
                    'type'    => 'boolean',
                    'default' => false,
                ),
                'disabled' => array(
                    'type'    => 'boolean',
                    'default' => false,
                ),
                'newTab' => array(
                    'type'    => 'boolean',
                    'default' => false,
                ),
                'className' => array(
                    'type'    => 'string',
                    'default' => '',
                ),
            ),
        ));

        // Alert Block
        register_block_type('fwp/alert', array(
            'render_callback' => array($this, 'render_alert_block'),
            'attributes'      => array(
                'type' => array(
                    'type'    => 'string',
                    'default' => 'primary',
                ),
                'dismissible' => array(
                    'type'    => 'boolean',
                    'default' => false,
                ),
                'className' => array(
                    'type'    => 'string',
                    'default' => '',
                ),
            ),
        ));

        // Card Block
        register_block_type('fwp/card', array(
            'render_callback' => array($this, 'render_card_block'),
            'attributes'      => array(
                'headerText' => array(
                    'type'    => 'string',
                    'default' => '',
                ),
                'footerText' => array(
                    'type'    => 'string',
                    'default' => '',
                ),
                'imageUrl' => array(
                    'type'    => 'string',
                    'default' => '',
                ),
                'imagePosition' => array(
                    'type'    => 'string',
                    'default' => 'top',
                ),
                'className' => array(
                    'type'    => 'string',
                    'default' => '',
                ),
            ),
        ));
    }

    /**
     * Render Container Block
     */
    public function render_container_block($attributes, $content) {
        $classes = array();

        if (!empty($attributes['fluid'])) {
            $classes[] = 'container-fluid';
        } elseif (!empty($attributes['breakpoint'])) {
            $classes[] = 'container-' . esc_attr($attributes['breakpoint']);
        } else {
            $classes[] = 'container';
        }

        if (!empty($attributes['className'])) {
            $classes[] = esc_attr($attributes['className']);
        }

        $classes = apply_filters('fwp_container_block_classes', $classes, $attributes);

        return sprintf(
            '<div class="%s">%s</div>',
            esc_attr(implode(' ', $classes)),
            $content
        );
    }

    /**
     * Render Row Block
     */
    public function render_row_block($attributes, $content) {
        $classes = array('row');

        // Gutters
        if (!empty($attributes['noGutters'])) {
            $classes[] = 'g-0';
        } else {
            if (!empty($attributes['horizontalGutter'])) {
                $classes[] = 'gx-' . esc_attr($attributes['horizontalGutter']);
            }
            if (!empty($attributes['verticalGutter'])) {
                $classes[] = 'gy-' . esc_attr($attributes['verticalGutter']);
            }
        }

        // Vertical alignment
        if (!empty($attributes['verticalAlignment'])) {
            $classes[] = 'align-items-' . esc_attr($attributes['verticalAlignment']);
        }

        // Horizontal alignment
        if (!empty($attributes['horizontalAlignment'])) {
            $classes[] = 'justify-content-' . esc_attr($attributes['horizontalAlignment']);
        }

        if (!empty($attributes['className'])) {
            $classes[] = esc_attr($attributes['className']);
        }

        $classes = apply_filters('fwp_row_block_classes', $classes, $attributes);

        return sprintf(
            '<div class="%s">%s</div>',
            esc_attr(implode(' ', $classes)),
            $content
        );
    }

    /**
     * Render Column Block
     */
    public function render_column_block($attributes, $content) {
        $classes = array();

        // Column sizes per breakpoint
        $breakpoints = array('xs', 'sm', 'md', 'lg', 'xl', 'xxl');
        $has_size = false;

        foreach ($breakpoints as $bp) {
            $size_key = 'size' . ucfirst($bp);
            if (!empty($attributes[$size_key])) {
                $has_size = true;
                if ($bp === 'xs') {
                    $classes[] = 'col-' . esc_attr($attributes[$size_key]);
                } else {
                    $classes[] = 'col-' . $bp . '-' . esc_attr($attributes[$size_key]);
                }
            }
        }

        // Default col class if no sizes
        if (!$has_size) {
            $classes[] = 'col';
        }

        // Offsets
        foreach ($breakpoints as $bp) {
            $offset_key = 'offset' . ucfirst($bp);
            if (!empty($attributes[$offset_key])) {
                if ($bp === 'xs') {
                    $classes[] = 'offset-' . esc_attr($attributes[$offset_key]);
                } else {
                    $classes[] = 'offset-' . $bp . '-' . esc_attr($attributes[$offset_key]);
                }
            }
        }

        // Order
        if (!empty($attributes['order'])) {
            $classes[] = 'order-' . esc_attr($attributes['order']);
        }

        // Vertical alignment
        if (!empty($attributes['verticalAlignment'])) {
            $classes[] = 'align-self-' . esc_attr($attributes['verticalAlignment']);
        }

        if (!empty($attributes['className'])) {
            $classes[] = esc_attr($attributes['className']);
        }

        $classes = apply_filters('fwp_column_block_classes', $classes, $attributes);

        return sprintf(
            '<div class="%s">%s</div>',
            esc_attr(implode(' ', $classes)),
            $content
        );
    }

    /**
     * Render Button Block
     */
    public function render_button_block($attributes, $content) {
        $classes = array('btn');

        // Style
        $style = !empty($attributes['style']) ? $attributes['style'] : 'primary';
        if (!empty($attributes['outline'])) {
            $classes[] = 'btn-outline-' . esc_attr($style);
        } else {
            $classes[] = 'btn-' . esc_attr($style);
        }

        // Size
        if (!empty($attributes['size'])) {
            $classes[] = 'btn-' . esc_attr($attributes['size']);
        }

        // Block
        if (!empty($attributes['block'])) {
            $classes[] = 'd-block w-100';
        }

        if (!empty($attributes['className'])) {
            $classes[] = esc_attr($attributes['className']);
        }

        $classes = apply_filters('fwp_button_block_classes', $classes, $attributes);

        // Attributes
        $attrs = array(
            'class' => implode(' ', $classes),
            'href'  => esc_url($attributes['url']),
        );

        if (!empty($attributes['disabled'])) {
            $attrs['class'] .= ' disabled';
            $attrs['aria-disabled'] = 'true';
            $attrs['tabindex'] = '-1';
        }

        if (!empty($attributes['newTab'])) {
            $attrs['target'] = '_blank';
            $attrs['rel'] = 'noopener noreferrer';
        }

        $attr_string = '';
        foreach ($attrs as $key => $value) {
            $attr_string .= sprintf(' %s="%s"', esc_attr($key), esc_attr($value));
        }

        return sprintf(
            '<a%s>%s</a>',
            $attr_string,
            esc_html($attributes['text'])
        );
    }

    /**
     * Render Alert Block
     */
    public function render_alert_block($attributes, $content) {
        $classes = array('alert');
        $classes[] = 'alert-' . esc_attr($attributes['type']);

        if (!empty($attributes['dismissible'])) {
            $classes[] = 'alert-dismissible';
            $classes[] = 'fade';
            $classes[] = 'show';
        }

        if (!empty($attributes['className'])) {
            $classes[] = esc_attr($attributes['className']);
        }

        $classes = apply_filters('fwp_alert_block_classes', $classes, $attributes);

        $dismiss_button = '';
        if (!empty($attributes['dismissible'])) {
            $dismiss_button = '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="' . esc_attr__('Sluiten', 'fectionwp-pro') . '"></button>';
        }

        return sprintf(
            '<div class="%s" role="alert">%s%s</div>',
            esc_attr(implode(' ', $classes)),
            $content,
            $dismiss_button
        );
    }

    /**
     * Render Card Block
     */
    public function render_card_block($attributes, $content) {
        $classes = array('card');

        if (!empty($attributes['className'])) {
            $classes[] = esc_attr($attributes['className']);
        }

        $classes = apply_filters('fwp_card_block_classes', $classes, $attributes);

        $output = '<div class="' . esc_attr(implode(' ', $classes)) . '">';

        // Image top
        if (!empty($attributes['imageUrl']) && $attributes['imagePosition'] === 'top') {
            $output .= '<img src="' . esc_url($attributes['imageUrl']) . '" class="card-img-top" alt="" />';
        }

        // Header
        if (!empty($attributes['headerText'])) {
            $output .= '<div class="card-header">' . esc_html($attributes['headerText']) . '</div>';
        }

        // Body
        $output .= '<div class="card-body">' . $content . '</div>';

        // Footer
        if (!empty($attributes['footerText'])) {
            $output .= '<div class="card-footer">' . esc_html($attributes['footerText']) . '</div>';
        }

        // Image bottom
        if (!empty($attributes['imageUrl']) && $attributes['imagePosition'] === 'bottom') {
            $output .= '<img src="' . esc_url($attributes['imageUrl']) . '" class="card-img-bottom" alt="" />';
        }

        $output .= '</div>';

        return $output;
    }

    /**
     * Render Example Block
     */
    public function render_example_block($attributes, $content) {
        $slug = !empty($attributes['name']) ? sanitize_key($attributes['name']) : '';

        if (empty($slug)) {
            return '';
        }

        $template = locate_template('template-parts/examples/example-' . $slug . '.php', false, false);
        if (!$template) {
            return '<div class="alert alert-warning">' . esc_html__('Example template niet gevonden.', 'fectionwp-pro') . '</div>';
        }

        $styles = array();

        if (!empty($attributes['maxWidth'])) {
            $styles[] = 'max-width: ' . esc_attr($attributes['maxWidth']);
        }
        if (!empty($attributes['width'])) {
            $styles[] = 'width: ' . esc_attr($attributes['width']);
        }
        if (!empty($attributes['minHeight'])) {
            $styles[] = 'min-height: ' . esc_attr($attributes['minHeight']);
        }
        if (!empty($attributes['maxHeight'])) {
            $styles[] = 'max-height: ' . esc_attr($attributes['maxHeight']);
        }
        if (!empty($attributes['fontSize'])) {
            $styles[] = 'font-size: ' . esc_attr($attributes['fontSize']);
        }

        $class_names = array('fwp-example-block');
        if (!empty($attributes['className'])) {
            $class_names[] = sanitize_text_field($attributes['className']);
        }

        $id_attr = !empty($attributes['elementId']) ? sanitize_html_class($attributes['elementId']) : '';
        $style_attr = !empty($styles) ? ' style="' . implode('; ', $styles) . ';"' : '';

        ob_start();
        include $template;
        $example_output = ob_get_clean();

        return sprintf(
            '<div %s class="%s"%s>%s</div>',
            $id_attr ? 'id="' . esc_attr($id_attr) . '"' : '',
            esc_attr(implode(' ', $class_names)),
            $style_attr,
            $example_output
        );
    }

    /**
     * Laad editor assets
     */
    public function enqueue_editor_assets() {
        $js_path = plugin_dir_path(__DIR__) . 'assets/js/blocks-editor.js';
        $css_path = plugin_dir_path(__DIR__) . 'assets/css/blocks-editor.css';

        wp_enqueue_script(
            'fwp-blocks-editor',
            plugin_dir_url(__DIR__) . 'assets/js/blocks-editor.js',
            array('wp-blocks', 'wp-element', 'wp-editor', 'wp-components', 'wp-i18n', 'wp-block-editor'),
            file_exists($js_path) ? filemtime($js_path) : null,
            true
        );

        wp_enqueue_style(
            'fwp-blocks-editor',
            plugin_dir_url(__DIR__) . 'assets/css/blocks-editor.css',
            array(),
            file_exists($css_path) ? filemtime($css_path) : null
        );
    }

    /**
     * Frontend assets for inline section controls (only for editors).
     */
    public function enqueue_frontend_assets() {
        // Only load on singular views where the current user can edit the post.
        if (!is_singular()) {
            return;
        }

        $post_id = get_queried_object_id();
        if (!$post_id || !current_user_can('edit_post', $post_id)) {
            return;
        }

        $js_path = plugin_dir_path(__DIR__) . 'assets/js/frontend-editor.js';
        $css_path = plugin_dir_path(__DIR__) . 'assets/css/frontend-editor.css';

        if (file_exists($js_path)) {
            wp_enqueue_script(
                'fwp-blocks-frontend',
                plugin_dir_url(__DIR__) . 'assets/js/frontend-editor.js',
                array(),
                filemtime($js_path),
                true
            );

            wp_localize_script(
                'fwp-blocks-frontend',
                'fwpEditor',
                array(
                    'ajaxUrl' => admin_url('admin-ajax.php'),
                    'nonce'   => wp_create_nonce('fwp_frontend_edit'),
                    'postId'  => $post_id,
                )
            );
        }

        if (file_exists($css_path)) {
            wp_enqueue_style(
                'fwp-blocks-frontend',
                plugin_dir_url(__DIR__) . 'assets/css/frontend-editor.css',
                array(),
                filemtime($css_path)
            );
        }
    }
}

// Initialiseer
FWP_Bootstrap_Blocks::get_instance();
