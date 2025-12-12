<?php
/**
 * Bootstrap 5.3 Page Block Shortcodes
 *
 * Gebaseerd op Bootstrap 5.3 Examples: Heroes, Features, Pricing, etc.
 * @see https://getbootstrap.com/docs/5.3/examples/
 * 
 * @package WP_Bootstrap_Starter
 * @since 1.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Class FWP_Page_Blocks
 * 
 * Registreert page section shortcodes voor landing pages
 */
class FWP_Page_Blocks {

    private static $instance = null;

    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        $this->register_shortcodes();
    }

    private function register_shortcodes() {
        $shortcodes = array(
            'hero', 'hero-centered', 'hero-split', 'hero-dark', 'hero-video', 'hero-minimal', 'hero-parallax',
            'features', 'feature', 'features-grid', 'feature-card',
            'pricing-table', 'pricing-card',
            'cta', 'cta-banner',
            'testimonials', 'testimonial',
            'team', 'team-member',
            'stats', 'stat',
            'faq', 'faq-item',
            'contact-section',
            'divider', 'spacer',
            'fwp_example',
        );

        foreach ($shortcodes as $shortcode) {
            $method = 'shortcode_' . str_replace('-', '_', $shortcode);
            if (method_exists($this, $method)) {
                add_shortcode($shortcode, array($this, $method));
            }
        }
    }

    /**
     * Get container class based on width setting
     * @param string $width - 'full', 'wide', 'normal', 'narrow'
     * @return string
     */
    private function get_container_class($width = 'normal') {
        switch ($width) {
            case 'full':
                return 'container-fluid px-0';
            case 'wide':
                return 'container-fluid px-4 px-lg-5';
            case 'narrow':
                return 'container-sm';
            case 'normal':
            default:
                return 'container';
        }
    }

    /**
     * Get inner container for full-width sections
     * @param string $width
     * @return array [open, close]
     */
    private function get_inner_container($width = 'normal') {
        if ($width === 'full' || $width === 'wide') {
            return ['<div class="container">', '</div>'];
        }
        return ['', ''];
    }

    /**
     * Render a Bootstrap example partial from the theme via shortcode.
     * Usage: [fwp_example name="pricing"]
     */
    public function shortcode_fwp_example( $atts ) {
        $atts = shortcode_atts( array(
            'name' => '',
        ), $atts, 'fwp_example' );

        $slug = sanitize_key( $atts['name'] );
        if ( empty( $slug ) ) {
            return '';
        }

        $template = locate_template( 'template-parts/examples/example-' . $slug . '.php', false, false );
        if ( ! $template ) {
            return '<div class="alert alert-warning">Example template niet gevonden.</div>';
        }

        ob_start();
        include $template;
        return ob_get_clean();
    }

    // Hero shortcode - Full width background, contained content
    public function shortcode_hero($atts, $content = null) {
        $atts = shortcode_atts(array(
            'title' => '', 'subtitle' => '', 'description' => '',
            'btn_text' => '', 'btn_url' => '#', 'btn_link' => '#',
            'btn2_text' => '', 'btn2_url' => '#', 'btn2_link' => '#',
            'image' => '', 'bg' => 'light', 'align' => 'center',
            'height' => '', 'width' => 'full', 'xclass' => '',
        ), $atts, 'hero');

        // Support both btn_url and btn_link
        $btn_url = !empty($atts['btn_url']) && $atts['btn_url'] !== '#' ? $atts['btn_url'] : $atts['btn_link'];
        $btn2_url = !empty($atts['btn2_url']) && $atts['btn2_url'] !== '#' ? $atts['btn2_url'] : $atts['btn2_link'];

        $section_classes = array('fwp-hero', 'fwp-section-full', 'py-5');
        $text_class = '';
        
        switch ($atts['bg']) {
            case 'dark': $section_classes[] = 'bg-dark text-white'; $text_class = 'text-white-50'; break;
            case 'primary': $section_classes[] = 'bg-primary text-white'; $text_class = 'text-white-50'; break;
            default: $section_classes[] = 'bg-body-tertiary'; $text_class = 'text-body-secondary';
        }

        $col_class = $atts['align'] === 'center' ? 'col-lg-8 mx-auto text-center' : 'col-lg-6';
        $style = !empty($atts['height']) ? sprintf(' style="min-height: %s; display: flex; align-items: center;"', esc_attr($atts['height'])) : '';

        $buttons = '';
        if (!empty($atts['btn_text'])) {
            $btn_class = in_array($atts['bg'], array('dark', 'primary')) ? 'btn-light' : 'btn-primary';
            $buttons .= sprintf('<a href="%s" class="btn %s btn-lg px-4 me-2">%s</a>', esc_url($btn_url), $btn_class, esc_html($atts['btn_text']));
        }
        if (!empty($atts['btn2_text'])) {
            $btn2_class = in_array($atts['bg'], array('dark', 'primary')) ? 'btn-outline-light' : 'btn-outline-secondary';
            $buttons .= sprintf('<a href="%s" class="btn %s btn-lg px-4">%s</a>', esc_url($btn2_url), $btn2_class, esc_html($atts['btn2_text']));
        }

        $title_html = !empty($atts['title']) ? sprintf('<h1 class="display-4 fw-bold mb-3">%s</h1>', esc_html($atts['title'])) : '';
        $subtitle_html = !empty($atts['subtitle']) ? sprintf('<p class="lead mb-4 %s">%s</p>', $text_class, esc_html($atts['subtitle'])) : '';
        $desc_html = !empty($atts['description']) ? sprintf('<p class="lead mb-4 %s">%s</p>', $text_class, esc_html($atts['description'])) : '';

        // Hero always has full-width background with contained content
        return sprintf(
            '<section class="%s"%s><div class="container"><div class="row align-items-center"><div class="%s">%s%s%s%s<div class="d-grid gap-2 d-sm-flex justify-content-sm-center mt-4">%s</div></div></div></div></section>',
            esc_attr(implode(' ', $section_classes) . ' ' . $atts['xclass']), $style, $col_class, $title_html, $subtitle_html, $desc_html, do_shortcode($content), $buttons
        );
    }

    // Hero Centered - Bootstrap 5.3 Hero with centered content and image (Full-width bg)
    public function shortcode_hero_centered($atts, $content = null) {
        $atts = shortcode_atts(array(
            'title' => '', 'subtitle' => '', 'description' => '',
            'btn_text' => '', 'btn_url' => '#',
            'btn2_text' => '', 'btn2_url' => '#',
            'image' => '', 'bg' => 'body-tertiary', 'xclass' => '',
        ), $atts, 'hero-centered');

        $bg_class = 'bg-' . sanitize_html_class($atts['bg']);
        $text_class = in_array($atts['bg'], array('dark', 'primary')) ? 'text-white' : '';
        $btn_primary = in_array($atts['bg'], array('dark', 'primary')) ? 'btn-light' : 'btn-primary';
        $btn_secondary = in_array($atts['bg'], array('dark', 'primary')) ? 'btn-outline-light' : 'btn-outline-secondary';

        $buttons = '';
        if (!empty($atts['btn_text'])) {
            $buttons .= sprintf('<a href="%s" class="btn %s btn-lg px-4 me-md-2">%s</a>', esc_url($atts['btn_url']), $btn_primary, esc_html($atts['btn_text']));
        }
        if (!empty($atts['btn2_text'])) {
            $buttons .= sprintf('<a href="%s" class="btn %s btn-lg px-4">%s</a>', esc_url($atts['btn2_url']), $btn_secondary, esc_html($atts['btn2_text']));
        }

        $image_html = '';
        if (!empty($atts['image'])) {
            $image_html = sprintf(
                '<div class="col-10 col-sm-8 col-lg-6 mx-auto"><img src="%s" class="d-block mx-lg-auto img-fluid" alt="%s" width="700" height="500" loading="lazy"></div>',
                esc_url($atts['image']), esc_attr($atts['title'])
            );
        }

        $col_class = !empty($atts['image']) ? 'col-lg-6 text-center text-lg-start' : 'col-lg-8 mx-auto text-center';

        ob_start();
        ?>
        <section class="fwp-hero fwp-hero-centered fwp-section-full <?php echo esc_attr($bg_class . ' ' . $text_class . ' ' . $atts['xclass']); ?>">
            <div class="container px-4 py-5">
                <div class="row flex-lg-row-reverse align-items-center g-5 py-5">
                    <?php echo $image_html; ?>
                    <div class="<?php echo esc_attr($col_class); ?>">
                        <?php if (!empty($atts['subtitle'])) : ?>
                        <p class="lead text-primary fw-semibold mb-2"><?php echo esc_html($atts['subtitle']); ?></p>
                        <?php endif; ?>
                        <h1 class="display-5 fw-bold text-body-emphasis lh-1 mb-3"><?php echo esc_html($atts['title']); ?></h1>
                        <?php if (!empty($atts['description'])) : ?>
                        <p class="lead"><?php echo esc_html($atts['description']); ?></p>
                        <?php endif; ?>
                        <?php echo do_shortcode($content); ?>
                        <?php if ($buttons) : ?>
                        <div class="d-grid gap-2 d-md-flex <?php echo !empty($atts['image']) ? 'justify-content-md-start' : 'justify-content-md-center'; ?>">
                            <?php echo $buttons; ?>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </section>
        <?php
        return ob_get_clean();
    }

    // Hero Split - Split layout with text and image (Full-width bg)
    public function shortcode_hero_split($atts, $content = null) {
        $atts = shortcode_atts(array(
            'title' => '', 'description' => '',
            'btn_text' => '', 'btn_url' => '#',
            'btn2_text' => '', 'btn2_url' => '#',
            'image' => '', 'reverse' => 'false', 'bg' => '', 'xclass' => '',
        ), $atts, 'hero-split');

        $is_reverse = $atts['reverse'] === 'true';
        $bg_class = !empty($atts['bg']) ? 'bg-' . sanitize_html_class($atts['bg']) : '';
        $is_dark = in_array($atts['bg'], array('dark', 'primary'));
        $text_class = $is_dark ? 'text-white' : '';

        $buttons = '';
        if (!empty($atts['btn_text'])) {
            $btn_class = $is_dark ? 'btn-light' : 'btn-primary';
            $buttons .= sprintf('<a href="%s" class="btn %s btn-lg px-4 me-md-2">%s</a>', esc_url($atts['btn_url']), $btn_class, esc_html($atts['btn_text']));
        }
        if (!empty($atts['btn2_text'])) {
            $btn2_class = $is_dark ? 'btn-outline-light' : 'btn-outline-secondary';
            $buttons .= sprintf('<a href="%s" class="btn %s btn-lg px-4">%s</a>', esc_url($atts['btn2_url']), $btn2_class, esc_html($atts['btn2_text']));
        }

        ob_start();
        ?>
        <section class="fwp-hero fwp-hero-split fwp-section-full <?php echo esc_attr($bg_class . ' ' . $text_class . ' ' . $atts['xclass']); ?>">
            <div class="container px-4 py-5">
                <div class="row <?php echo $is_reverse ? 'flex-lg-row-reverse' : ''; ?> align-items-center g-5 py-5">
                    <div class="col-lg-6">
                        <h1 class="display-5 fw-bold lh-1 mb-3"><?php echo esc_html($atts['title']); ?></h1>
                        <?php if (!empty($atts['description'])) : ?>
                        <p class="lead"><?php echo esc_html($atts['description']); ?></p>
                        <?php endif; ?>
                        <?php echo do_shortcode($content); ?>
                        <?php if ($buttons) : ?>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-start">
                            <?php echo $buttons; ?>
                        </div>
                        <?php endif; ?>
                    </div>
                    <?php if (!empty($atts['image'])) : ?>
                    <div class="col-10 col-sm-8 col-lg-6">
                        <img src="<?php echo esc_url($atts['image']); ?>" class="d-block mx-lg-auto img-fluid rounded-3 shadow-lg" alt="<?php echo esc_attr($atts['title']); ?>" width="700" height="500" loading="lazy">
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </section>
        <?php
        return ob_get_clean();
    }

    // Hero Dark - Dark themed hero
    public function shortcode_hero_dark($atts, $content = null) {
        $atts['bg'] = 'dark';
        return $this->shortcode_hero($atts, $content);
    }

    // CTA Banner - Full width call to action (Always full-width)
    public function shortcode_cta_banner($atts, $content = null) {
        $atts = shortcode_atts(array(
            'title' => '', 'description' => '',
            'btn_text' => '', 'btn_url' => '#',
            'btn2_text' => '', 'btn2_url' => '#',
            'bg' => 'primary', 'xclass' => '',
        ), $atts, 'cta-banner');

        $bg_class = 'text-bg-' . sanitize_html_class($atts['bg']);
        $btn_class = in_array($atts['bg'], array('primary', 'dark', 'success', 'danger')) ? 'btn-light' : 'btn-primary';
        $btn2_class = in_array($atts['bg'], array('primary', 'dark', 'success', 'danger')) ? 'btn-outline-light' : 'btn-outline-secondary';

        $buttons = '';
        if (!empty($atts['btn_text'])) {
            $buttons .= sprintf('<a href="%s" class="btn %s btn-lg px-4 me-2">%s</a>', esc_url($atts['btn_url']), $btn_class, esc_html($atts['btn_text']));
        }
        if (!empty($atts['btn2_text'])) {
            $buttons .= sprintf('<a href="%s" class="btn %s btn-lg px-4">%s</a>', esc_url($atts['btn2_url']), $btn2_class, esc_html($atts['btn2_text']));
        }

        ob_start();
        ?>
        <section class="fwp-cta-banner fwp-section-full <?php echo esc_attr($bg_class . ' ' . $atts['xclass']); ?>">
            <div class="container px-4 py-5">
                <div class="row align-items-center g-4 py-4">
                    <div class="col-lg-8">
                        <h2 class="display-6 fw-bold mb-3"><?php echo esc_html($atts['title']); ?></h2>
                        <?php if (!empty($atts['description'])) : ?>
                        <p class="lead opacity-75 mb-0"><?php echo esc_html($atts['description']); ?></p>
                        <?php endif; ?>
                        <?php echo do_shortcode($content); ?>
                    </div>
                    <?php if ($buttons) : ?>
                    <div class="col-lg-4 text-lg-end">
                        <div class="d-grid gap-2 d-md-flex justify-content-lg-end">
                            <?php echo $buttons; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </section>
        <?php
        return ob_get_clean();
    }

    // Team container - Container width for card readability
    public function shortcode_team($atts, $content = null) {
        $atts = shortcode_atts(array('title' => '', 'subtitle' => '', 'columns' => '4', 'bg' => '', 'width' => 'normal', 'xclass' => ''), $atts, 'team');
        
        $header = '';
        if (!empty($atts['title'])) {
            $header = sprintf('<div class="text-center mb-5"><h2 class="display-6 fw-bold">%s</h2>%s</div>', 
                esc_html($atts['title']), 
                !empty($atts['subtitle']) ? '<p class="lead text-body-secondary">' . esc_html($atts['subtitle']) . '</p>' : ''
            );
        }
        
        $bg_class = !empty($atts['bg']) ? 'bg-' . sanitize_html_class($atts['bg']) : '';
        $container_class = $this->get_container_class($atts['width']);
        
        return sprintf(
            '<section class="fwp-team py-5 %s %s"><div class="%s">%s<div class="row row-cols-1 row-cols-sm-2 row-cols-lg-%s g-4">%s</div></div></section>',
            $bg_class, esc_attr($atts['xclass']), $container_class, $header, min(intval($atts['columns']), 6), do_shortcode($content)
        );
    }

    // Team member
    public function shortcode_team_member($atts, $content = null) {
        $atts = shortcode_atts(array(
            'name' => '', 'role' => '', 'image' => '',
            'linkedin' => '', 'twitter' => '', 'email' => '',
            'xclass' => '',
        ), $atts, 'team-member');

        $image_html = !empty($atts['image']) 
            ? sprintf('<img src="%s" class="card-img-top" alt="%s">', esc_url($atts['image']), esc_attr($atts['name']))
            : '<div class="card-img-top bg-secondary d-flex align-items-center justify-content-center" style="height: 250px;"><i class="bi bi-person fs-1 text-white"></i></div>';

        $social = '';
        if (!empty($atts['linkedin']) || !empty($atts['twitter']) || !empty($atts['email'])) {
            $social .= '<div class="mt-3">';
            if (!empty($atts['linkedin'])) $social .= sprintf('<a href="%s" class="text-body-secondary me-3" target="_blank"><i class="bi bi-linkedin fs-5"></i></a>', esc_url($atts['linkedin']));
            if (!empty($atts['twitter'])) $social .= sprintf('<a href="%s" class="text-body-secondary me-3" target="_blank"><i class="bi bi-twitter-x fs-5"></i></a>', esc_url($atts['twitter']));
            if (!empty($atts['email'])) $social .= sprintf('<a href="mailto:%s" class="text-body-secondary"><i class="bi bi-envelope fs-5"></i></a>', esc_attr($atts['email']));
            $social .= '</div>';
        }

        return sprintf(
            '<div class="col %s"><div class="card h-100 border-0 shadow-sm">%s<div class="card-body text-center"><h5 class="card-title mb-1">%s</h5><p class="card-text text-body-secondary">%s</p>%s%s</div></div></div>',
            esc_attr($atts['xclass']), $image_html, esc_html($atts['name']), esc_html($atts['role']), do_shortcode($content), $social
        );
    }

    // Features container - Container width for readability
    public function shortcode_features($atts, $content = null) {
        $atts = shortcode_atts(array('title' => '', 'subtitle' => '', 'description' => '', 'columns' => '3', 'style' => 'icon', 'bg' => '', 'width' => 'normal', 'xclass' => ''), $atts, 'features');
        $GLOBALS['fwp_features_style'] = $atts['style'];

        $header = '';
        if (!empty($atts['title'])) {
            $desc = !empty($atts['description']) ? $atts['description'] : $atts['subtitle'];
            $header = sprintf('<div class="text-center mb-5"><h2 class="display-6 fw-bold pb-2">%s</h2>%s</div>', 
                esc_html($atts['title']), 
                !empty($desc) ? '<p class="lead text-body-secondary col-lg-8 mx-auto">' . esc_html($desc) . '</p>' : ''
            );
        }

        $bg_class = !empty($atts['bg']) ? 'bg-' . sanitize_html_class($atts['bg']) : '';
        $container_class = $this->get_container_class($atts['width']);
        
        $output = sprintf('<section class="fwp-features py-5 %s %s"><div class="%s">%s<div class="row g-4 row-cols-1 row-cols-md-2 row-cols-lg-%s">%s</div></div></section>',
            $bg_class, esc_attr($atts['xclass']), $container_class, $header, intval($atts['columns']), do_shortcode($content)
        );
        unset($GLOBALS['fwp_features_style']);
        return $output;
    }

    // Feature item
    public function shortcode_feature($atts, $content = null) {
        $atts = shortcode_atts(array('title' => '', 'description' => '', 'icon' => 'star-fill', 'link' => '', 'btn_text' => '', 'xclass' => ''), $atts, 'feature');
        $link_html = !empty($atts['link']) ? sprintf('<a href="%s" class="icon-link d-inline-flex align-items-center">%s <i class="bi bi-chevron-right"></i></a>', esc_url($atts['link']), esc_html($atts['btn_text'] ?: __('Lees meer', 'fectionwp-pro'))) : '';
        $desc = !empty($atts['description']) ? $atts['description'] : do_shortcode($content);

        return sprintf(
            '<div class="col %s"><div class="feature-icon d-inline-flex align-items-center justify-content-center text-bg-primary bg-gradient fs-2 mb-3 rounded-3" style="width: 4rem; height: 4rem;"><i class="bi bi-%s"></i></div><h3 class="fs-4 text-body-emphasis">%s</h3><p class="text-body-secondary">%s</p>%s</div>',
            esc_attr($atts['xclass']), esc_attr($atts['icon']), esc_html($atts['title']), $desc, $link_html
        );
    }

    // Pricing table - Container width for card readability
    public function shortcode_pricing_table($atts, $content = null) {
        $atts = shortcode_atts(array('title' => '', 'subtitle' => '', 'description' => '', 'columns' => '3', 'bg' => '', 'width' => 'normal', 'xclass' => ''), $atts, 'pricing-table');
        $desc = !empty($atts['description']) ? $atts['description'] : $atts['subtitle'];
        $header = !empty($atts['title']) ? sprintf('<div class="text-center mb-5"><h2 class="display-6 fw-bold">%s</h2>%s</div>', esc_html($atts['title']), !empty($desc) ? '<p class="lead text-body-secondary col-lg-8 mx-auto">' . esc_html($desc) . '</p>' : '') : '';
        $bg_class = !empty($atts['bg']) ? 'bg-' . sanitize_html_class($atts['bg']) : '';
        $container_class = $this->get_container_class($atts['width']);
        
        return sprintf('<section class="fwp-pricing py-5 %s %s"><div class="%s">%s<div class="row row-cols-1 row-cols-md-2 row-cols-lg-%s g-4 justify-content-center">%s</div></div></section>', $bg_class, esc_attr($atts['xclass']), $container_class, $header, min(intval($atts['columns']), 4), do_shortcode($content));
    }

    // Pricing card
    public function shortcode_pricing_card($atts, $content = null) {
        $atts = shortcode_atts(array('title' => '', 'price' => '', 'period' => '/maand', 'features' => '', 'btn_text' => __('Aan de slag', 'fectionwp-pro'), 'btn_link' => '#', 'btn_url' => '#', 'featured' => 'false', 'xclass' => ''), $atts, 'pricing-card');
        $is_featured = $atts['featured'] === 'true';
        $card_class = $is_featured ? 'border-primary shadow' : 'border-0 shadow-sm';
        $header_class = $is_featured ? 'text-bg-primary border-primary' : 'bg-body-secondary';
        $btn_class = $is_featured ? 'btn-primary' : 'btn-outline-primary';
        $btn_url = !empty($atts['btn_url']) && $atts['btn_url'] !== '#' ? $atts['btn_url'] : $atts['btn_link'];

        $features_html = '';
        if (!empty($atts['features'])) {
            foreach (array_map('trim', explode(',', $atts['features'])) as $feature) {
                $features_html .= sprintf('<li class="mb-2"><i class="bi bi-check-lg text-success me-2"></i>%s</li>', esc_html($feature));
            }
        }

        return sprintf(
            '<div class="col %s"><div class="card rounded-4 %s h-100"><div class="card-header py-3 %s border-0"><h4 class="my-0 fw-semibold">%s</h4></div><div class="card-body d-flex flex-column p-4"><h1 class="card-title pricing-card-title display-5 fw-bold mb-0">%s<small class="text-body-secondary fw-light fs-6">%s</small></h1><ul class="list-unstyled mt-4 mb-4 flex-grow-1 text-start">%s</ul><a href="%s" class="w-100 btn btn-lg %s rounded-pill">%s</a></div></div></div>',
            esc_attr($atts['xclass']), $card_class, $header_class, esc_html($atts['title']), esc_html($atts['price']), esc_html($atts['period']), $features_html, esc_url($btn_url), $btn_class, esc_html($atts['btn_text'])
        );
    }

    // CTA - Full-width background with contained content
    public function shortcode_cta($atts, $content = null) {
        $atts = shortcode_atts(array('title' => '', 'subtitle' => '', 'description' => '', 'btn_text' => '', 'btn_link' => '#', 'btn_url' => '#', 'bg' => 'primary', 'xclass' => ''), $atts, 'cta');
        $bg_class = 'text-bg-' . sanitize_html_class($atts['bg']);
        $btn_class = in_array($atts['bg'], array('primary', 'dark', 'success', 'danger')) ? 'btn-light' : 'btn-primary';
        $btn_url = !empty($atts['btn_url']) && $atts['btn_url'] !== '#' ? $atts['btn_url'] : $atts['btn_link'];
        $button = !empty($atts['btn_text']) ? sprintf('<a href="%s" class="btn %s btn-lg px-4">%s</a>', esc_url($btn_url), $btn_class, esc_html($atts['btn_text'])) : '';
        $desc = !empty($atts['description']) ? $atts['description'] : $atts['subtitle'];

        return sprintf(
            '<section class="fwp-cta fwp-section-full %s py-5 %s"><div class="container py-4"><div class="row align-items-center g-4"><div class="col-lg-8"><h2 class="display-6 fw-bold mb-2">%s</h2><p class="lead mb-lg-0 opacity-75">%s</p></div><div class="col-lg-4 text-lg-end">%s</div></div></div></section>',
            $bg_class, esc_attr($atts['xclass']), esc_html($atts['title']), esc_html($desc), $button
        );
    }

    // Stats container - Full-width background with contained content
    public function shortcode_stats($atts, $content = null) {
        $atts = shortcode_atts(array('title' => '', 'bg' => 'primary', 'columns' => '4', 'xclass' => ''), $atts, 'stats');
        $header = !empty($atts['title']) ? sprintf('<h2 class="text-center mb-5 display-6 fw-bold">%s</h2>', esc_html($atts['title'])) : '';
        return sprintf('<section class="fwp-stats fwp-section-full text-bg-%s py-5 %s"><div class="container">%s<div class="row row-cols-2 row-cols-md-%s g-4 text-center">%s</div></div></section>', sanitize_html_class($atts['bg']), esc_attr($atts['xclass']), $header, intval($atts['columns']), do_shortcode($content));
    }

    // Stat item
    public function shortcode_stat($atts, $content = null) {
        $atts = shortcode_atts(array('value' => '', 'number' => '', 'label' => '', 'icon' => '', 'xclass' => ''), $atts, 'stat');
        // Support both 'value' and 'number' attributes
        $value = !empty($atts['value']) ? $atts['value'] : $atts['number'];
        $icon_html = !empty($atts['icon']) ? sprintf('<i class="bi bi-%s fs-1 mb-2 d-block opacity-75"></i>', esc_attr($atts['icon'])) : '';
        return sprintf('<div class="col %s">%s<h2 class="display-5 fw-bold mb-1">%s</h2><p class="mb-0 opacity-75">%s</p></div>', esc_attr($atts['xclass']), $icon_html, esc_html($value), esc_html($atts['label']));
    }

    // Testimonials container - Container width for card readability
    public function shortcode_testimonials($atts, $content = null) {
        $atts = shortcode_atts(array('title' => '', 'subtitle' => '', 'columns' => '3', 'bg' => 'body-tertiary', 'width' => 'normal', 'xclass' => ''), $atts, 'testimonials');
        $header = !empty($atts['title']) ? sprintf('<div class="text-center mb-5"><h2 class="display-6 fw-bold">%s</h2>%s</div>', esc_html($atts['title']), !empty($atts['subtitle']) ? '<p class="lead text-body-secondary">' . esc_html($atts['subtitle']) . '</p>' : '') : '';
        $bg_class = !empty($atts['bg']) ? 'bg-' . sanitize_html_class($atts['bg']) : '';
        $container_class = $this->get_container_class($atts['width']);
        
        return sprintf('<section class="fwp-testimonials py-5 %s %s"><div class="%s">%s<div class="row row-cols-1 row-cols-md-2 row-cols-lg-%s g-4">%s</div></div></section>', $bg_class, esc_attr($atts['xclass']), $container_class, $header, min(intval($atts['columns']), 4), do_shortcode($content));
    }

    // Testimonial item
    public function shortcode_testimonial($atts, $content = null) {
        $atts = shortcode_atts(array('name' => '', 'author' => '', 'role' => '', 'avatar' => '', 'rating' => '', 'content' => '', 'xclass' => ''), $atts, 'testimonial');
        $name = !empty($atts['name']) ? $atts['name'] : $atts['author'];
        $quote = !empty($atts['content']) ? $atts['content'] : do_shortcode($content);
        
        $avatar_html = !empty($atts['avatar']) 
            ? sprintf('<img src="%s" alt="%s" class="rounded-circle mb-3" width="80" height="80" style="object-fit: cover;">', esc_url($atts['avatar']), esc_attr($name)) 
            : '<div class="rounded-circle bg-primary text-white mb-3 d-flex align-items-center justify-content-center mx-auto" style="width:80px;height:80px;"><i class="bi bi-person fs-1"></i></div>';
        
        $rating_html = '';
        if (!empty($atts['rating'])) {
            $rating = min(5, max(0, intval($atts['rating'])));
            $rating_html = '<div class="mb-3">' . str_repeat('<i class="bi bi-star-fill text-warning"></i>', $rating) . str_repeat('<i class="bi bi-star text-warning opacity-25"></i>', 5 - $rating) . '</div>';
        }

        return sprintf(
            '<div class="col %s"><div class="card h-100 border-0 shadow-sm"><div class="card-body text-center p-4">%s%s<blockquote class="blockquote mb-3"><p class="fst-italic text-body-secondary">"%s"</p></blockquote><h5 class="card-title mb-0 fw-semibold">%s</h5><small class="text-body-secondary">%s</small></div></div></div>', 
            esc_attr($atts['xclass']), $avatar_html, $rating_html, esc_html($quote), esc_html($name), esc_html($atts['role'])
        );
    }

    // FAQ container - Narrow container for readability
    public function shortcode_faq($atts, $content = null) {
        $atts = shortcode_atts(array('title' => '', 'description' => '', 'bg' => '', 'width' => 'normal', 'xclass' => ''), $atts, 'faq');
        static $faq_count = 0;
        $faq_count++;
        $GLOBALS['fwp_faq_id'] = 'fwp-faq-' . $faq_count;
        $GLOBALS['fwp_faq_count'] = 0;

        $header = '';
        if (!empty($atts['title'])) {
            $header = sprintf('<div class="text-center mb-5"><h2 class="display-6 fw-bold">%s</h2>%s</div>', 
                esc_html($atts['title']),
                !empty($atts['description']) ? '<p class="lead text-body-secondary">' . esc_html($atts['description']) . '</p>' : ''
            );
        }
        
        $bg_class = !empty($atts['bg']) ? 'bg-' . sanitize_html_class($atts['bg']) : '';
        $container_class = $this->get_container_class($atts['width']);

        $output = sprintf(
            '<section class="fwp-faq py-5 %s %s"><div class="%s">%s<div class="row justify-content-center"><div class="col-lg-8"><div class="accordion accordion-flush" id="%s">%s</div></div></div></div></section>', 
            $bg_class, esc_attr($atts['xclass']), $container_class, $header, esc_attr($GLOBALS['fwp_faq_id']), do_shortcode($content)
        );
        unset($GLOBALS['fwp_faq_id'], $GLOBALS['fwp_faq_count']);
        return $output;
    }

    // FAQ item
    public function shortcode_faq_item($atts, $content = null) {
        $atts = shortcode_atts(array('question' => '', 'answer' => '', 'open' => 'false', 'xclass' => ''), $atts, 'faq-item');
        if (!isset($GLOBALS['fwp_faq_id'])) return do_shortcode($content);

        $faq_id = $GLOBALS['fwp_faq_id'];
        $item_id = $faq_id . '-item-' . $GLOBALS['fwp_faq_count']++;
        $is_open = $atts['open'] === 'true';
        $answer = !empty($atts['answer']) ? $atts['answer'] : do_shortcode($content);

        return sprintf(
            '<div class="accordion-item %s"><h2 class="accordion-header"><button class="accordion-button fw-semibold%s" type="button" data-bs-toggle="collapse" data-bs-target="#%s" aria-expanded="%s">%s</button></h2><div id="%s" class="accordion-collapse collapse%s" data-bs-parent="#%s"><div class="accordion-body text-body-secondary">%s</div></div></div>',
            esc_attr($atts['xclass']), $is_open ? '' : ' collapsed', esc_attr($item_id), $is_open ? 'true' : 'false', esc_html($atts['question']), esc_attr($item_id), $is_open ? ' show' : '', esc_attr($faq_id), $answer
        );
    }

    // Divider
    public function shortcode_divider($atts, $content = null) {
        $atts = shortcode_atts(array('style' => '', 'color' => '', 'margin' => '4', 'xclass' => ''), $atts, 'divider');
        $classes = array('my-' . intval($atts['margin']));
        if (!empty($atts['color'])) $classes[] = 'border-' . sanitize_html_class($atts['color']);
        $style = $atts['style'] === 'dashed' ? ' style="border-style: dashed;"' : ($atts['style'] === 'dotted' ? ' style="border-style: dotted;"' : '');
        return sprintf('<hr class="%s"%s>', esc_attr(implode(' ', $classes) . ' ' . $atts['xclass']), $style);
    }

    // Spacer
    public function shortcode_spacer($atts, $content = null) {
        $atts = shortcode_atts(array('height' => '3rem', 'xclass' => ''), $atts, 'spacer');
        return sprintf('<div class="fwp-spacer %s" style="height: %s;" aria-hidden="true"></div>', esc_attr($atts['xclass']), esc_attr($atts['height']));
    }

    // Hero Video - Video background hero section
    public function shortcode_hero_video($atts, $content = null) {
        $atts = shortcode_atts(array(
            'title' => '', 'subtitle' => '', 'description' => '',
            'btn_text' => '', 'btn_url' => '#',
            'video_url' => '', 'youtube_id' => '', 'poster' => '',
            'overlay' => 'medium', 'height' => 'full',
            'align' => 'center', 'xclass' => '',
        ), $atts, 'hero-video');

        $height_class = $atts['height'] === 'full' ? 'min-vh-100' : 'vh-' . esc_attr($atts['height']);
        $overlay_classes = array('light' => 'bg-dark bg-opacity-25', 'medium' => 'bg-dark bg-opacity-50', 'dark' => 'bg-dark bg-opacity-75');
        $overlay = isset($overlay_classes[$atts['overlay']]) ? $overlay_classes[$atts['overlay']] : $overlay_classes['medium'];
        
        $video_html = '';
        if (!empty($atts['video_url'])) {
            $video_html = sprintf('<video autoplay muted loop playsinline class="position-absolute top-0 start-0 w-100 h-100" style="object-fit: cover;"><source src="%s" type="video/mp4"></video>', esc_url($atts['video_url']));
        } elseif (!empty($atts['youtube_id'])) {
            $video_html = sprintf('<iframe class="position-absolute top-0 start-0 w-100 h-100" src="https://www.youtube.com/embed/%s?autoplay=1&mute=1&loop=1&controls=0&showinfo=0&playlist=%s" style="object-fit: cover; pointer-events: none;" allow="autoplay; encrypted-media" allowfullscreen></iframe>', 
                esc_attr($atts['youtube_id']), esc_attr($atts['youtube_id']));
        }

        $html = sprintf(
            '<section class="fwp-hero-video position-relative %s %s">
                %s
                <div class="position-absolute top-0 start-0 w-100 h-100 %s"></div>
                <div class="container position-relative h-100">
                    <div class="row h-100 align-items-center">
                        <div class="col-12 text-%s text-white">
                            %s%s%s%s
                        </div>
                    </div>
                </div>
            </section>',
            esc_attr($height_class),
            esc_attr($atts['xclass']),
            $video_html,
            esc_attr($overlay),
            esc_attr($atts['align']),
            !empty($atts['subtitle']) ? '<p class="lead mb-2">' . esc_html($atts['subtitle']) . '</p>' : '',
            !empty($atts['title']) ? '<h1 class="display-4 fw-bold mb-3">' . esc_html($atts['title']) . '</h1>' : '',
            !empty($atts['description']) ? '<p class="lead mb-4">' . esc_html($atts['description']) . '</p>' : '',
            !empty($atts['btn_text']) ? sprintf('<a href="%s" class="btn btn-primary btn-lg">%s</a>', esc_url($atts['btn_url']), esc_html($atts['btn_text'])) : ''
        );

        return $html;
    }

    // Hero Minimal - Minimalist hero with just text
    public function shortcode_hero_minimal($atts, $content = null) {
        $atts = shortcode_atts(array(
            'title' => '', 'description' => '',
            'btn_text' => '', 'btn_url' => '#',
            'bg_color' => 'white', 'text_color' => 'dark',
            'padding' => 'medium', 'xclass' => '',
        ), $atts, 'hero-minimal');

        $bg_classes = array('white' => 'bg-white', 'light' => 'bg-light', 'cream' => 'bg-light');
        $bg = isset($bg_classes[$atts['bg_color']]) ? $bg_classes[$atts['bg_color']] : 'bg-white';
        $text = $atts['text_color'] === 'muted' ? 'text-muted' : 'text-' . esc_attr($atts['text_color']);
        $padding_classes = array('small' => 'py-4', 'medium' => 'py-5', 'large' => 'py-6');
        $padding = isset($padding_classes[$atts['padding']]) ? $padding_classes[$atts['padding']] : 'py-5';

        return sprintf(
            '<section class="fwp-hero-minimal %s %s %s %s">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-8 text-center">
                            %s%s%s
                        </div>
                    </div>
                </div>
            </section>',
            esc_attr($bg),
            esc_attr($text),
            esc_attr($padding),
            esc_attr($atts['xclass']),
            !empty($atts['title']) ? '<h1 class="display-5 fw-normal mb-3">' . esc_html($atts['title']) . '</h1>' : '',
            !empty($atts['description']) ? '<p class="lead">' . esc_html($atts['description']) . '</p>' : '',
            !empty($atts['btn_text']) ? sprintf('<p class="mt-4"><a href="%s" class="btn btn-outline-dark">%s</a></p>', esc_url($atts['btn_url']), esc_html($atts['btn_text'])) : ''
        );
    }

    // Hero Parallax - Hero with parallax effect
    public function shortcode_hero_parallax($atts, $content = null) {
        $atts = shortcode_atts(array(
            'title' => '', 'subtitle' => '', 'description' => '',
            'btn_text' => '', 'btn_url' => '#',
            'bg_image' => '', 'speed' => 'medium', 'overlay' => 'medium',
            'height' => 'large', 'xclass' => '',
        ), $atts, 'hero-parallax');

        $height_class = $atts['height'] === 'full' ? 'min-vh-100' : ($atts['height'] === 'large' ? 'vh-90' : 'vh-70');
        $overlay_classes = array('light' => 'bg-dark bg-opacity-25', 'medium' => 'bg-dark bg-opacity-50', 'dark' => 'bg-dark bg-opacity-75', 'gradient' => 'bg-gradient-dark');
        $overlay = isset($overlay_classes[$atts['overlay']]) ? $overlay_classes[$atts['overlay']] : $overlay_classes['medium'];
        $parallax_speed = $atts['speed'] === 'slow' ? '0.3' : ($atts['speed'] === 'fast' ? '0.7' : '0.5');

        $bg_style = !empty($atts['bg_image']) ? sprintf('background-image: url(%s); background-size: cover; background-position: center; background-attachment: fixed;', esc_url($atts['bg_image'])) : '';

        return sprintf(
            '<section class="fwp-hero-parallax position-relative %s %s" style="%s" data-parallax-speed="%s">
                <div class="position-absolute top-0 start-0 w-100 h-100 %s"></div>
                <div class="container position-relative h-100">
                    <div class="row h-100 align-items-center">
                        <div class="col-12 text-center text-white">
                            %s%s%s%s
                        </div>
                    </div>
                </div>
            </section>',
            esc_attr($height_class),
            esc_attr($atts['xclass']),
            esc_attr($bg_style),
            esc_attr($parallax_speed),
            esc_attr($overlay),
            !empty($atts['subtitle']) ? '<p class="lead mb-2">' . esc_html($atts['subtitle']) . '</p>' : '',
            !empty($atts['title']) ? '<h1 class="display-3 fw-bold mb-3">' . esc_html($atts['title']) . '</h1>' : '',
            !empty($atts['description']) ? '<p class="lead mb-4">' . esc_html($atts['description']) . '</p>' : '',
            !empty($atts['btn_text']) ? sprintf('<a href="%s" class="btn btn-light btn-lg">%s</a>', esc_url($atts['btn_url']), esc_html($atts['btn_text'])) : ''
        );
    }
}

function fwp_init_page_blocks() {
    FWP_Page_Blocks::get_instance();
}
add_action('init', 'fwp_init_page_blocks');
