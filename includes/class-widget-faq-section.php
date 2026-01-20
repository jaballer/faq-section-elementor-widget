<?php
/**
 * FAQ Section Widget
 *
 * @package FAQ_Section_Elementor
 */

if (!defined('ABSPATH')) {
    exit;
}

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

/**
 * FAQ Section Widget Class
 */
class FAQ_Section_Elementor_Widget extends Widget_Base {

    /**
     * Widget name
     *
     * @return string
     */
    public function get_name() {
        return 'faq-section-cpt';
    }

    /**
     * Widget title
     *
     * @return string
     */
    public function get_title() {
        return esc_html__('FAQ Section (CPT)', 'faq-section-elementor');
    }

    /**
     * Widget icon
     *
     * @return string
     */
    public function get_icon() {
        return 'eicon-accordion';
    }

    /**
     * Widget categories
     *
     * @return array
     */
    public function get_categories() {
        return array('general');
    }

    /**
     * Widget keywords
     *
     * @return array
     */
    public function get_keywords() {
        return array('faq', 'accordion', 'cpt', 'custom post type', 'question', 'answer');
    }

    /**
     * Enqueue styles
     *
     * @return array
     */
    public function get_style_depends() {
        return array('faq-section-elementor-widget');
    }

    /**
     * Enqueue scripts
     *
     * @return array
     */
    public function get_script_depends() {
        return array('faq-section-elementor-widget');
    }

    /**
     * Register widget controls
     */
    protected function register_controls() {
        $this->register_content_controls();
        $this->register_display_controls();
        $this->register_advanced_controls();
    }

    /**
     * Register content controls
     */
    protected function register_content_controls() {
        $this->start_controls_section(
            'section_content',
            array(
                'label' => esc_html__('Content & Query', 'faq-section-elementor'),
            )
        );

        $this->add_control(
            'section_heading',
            array(
                'label' => esc_html__('Section Heading', 'faq-section-elementor'),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__('Frequently Asked Questions', 'faq-section-elementor'),
                'label_block' => true,
            )
        );

        $this->add_control(
            'heading_tag',
            array(
                'label' => esc_html__('Heading Tag', 'faq-section-elementor'),
                'type' => Controls_Manager::SELECT,
                'default' => 'h2',
                'options' => array(
                    'h2' => 'H2',
                    'h3' => 'H3',
                    'h4' => 'H4',
                ),
            )
        );

        $this->add_control(
            'intro_text',
            array(
                'label' => esc_html__('Intro Text', 'faq-section-elementor'),
                'type' => Controls_Manager::WYSIWYG,
                'default' => '',
                'description' => esc_html__('Optional introduction text below the heading.', 'faq-section-elementor'),
            )
        );

        $this->add_control(
            'cpt_slug',
            array(
                'label' => esc_html__('CPT Slug', 'faq-section-elementor'),
                'type' => Controls_Manager::TEXT,
                'default' => 'faq',
                'description' => esc_html__('Custom post type slug (default: faq)', 'faq-section-elementor'),
            )
        );

        $this->add_control(
            'content_source',
            array(
                'label' => esc_html__('Content Source', 'faq-section-elementor'),
                'type' => Controls_Manager::SELECT,
                'default' => 'content',
                'options' => array(
                    'content' => esc_html__('Post Content', 'faq-section-elementor'),
                    'excerpt' => esc_html__('Post Excerpt', 'faq-section-elementor'),
                ),
            )
        );

        $this->add_control(
            'filter_mode',
            array(
                'label' => esc_html__('Filter Mode', 'faq-section-elementor'),
                'type' => Controls_Manager::SELECT,
                'default' => 'manual',
                'options' => array(
                    'manual' => esc_html__('Manual Selection', 'faq-section-elementor'),
                    'taxonomy' => esc_html__('Taxonomy Filter', 'faq-section-elementor'),
                    'latest' => esc_html__('Latest FAQs', 'faq-section-elementor'),
                ),
            )
        );

        // Manual selection - repeater with drag-to-reorder
        $repeater = new \Elementor\Repeater();
        
        $repeater->add_control(
            'faq_id',
            array(
                'label' => esc_html__('Select FAQ', 'faq-section-elementor'),
                'type' => Controls_Manager::SELECT2,
                'options' => $this->get_faq_options(),
                'label_block' => true,
            )
        );
        
        $this->add_control(
            'selected_faqs',
            array(
                'label' => esc_html__('Select FAQs', 'faq-section-elementor'),
                'type' => Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => array(),
                'title_field' => '{{{ faq_id }}}',
                'description' => esc_html__('Add FAQs and drag to reorder. Click + to add more.', 'faq-section-elementor'),
                'condition' => array(
                    'filter_mode' => 'manual',
                ),
            )
        );

        // Fallback manual IDs (for advanced users)
        $this->add_control(
            'include_ids',
            array(
                'label' => esc_html__('Or Enter Post IDs', 'faq-section-elementor'),
                'type' => Controls_Manager::TEXT,
                'default' => '',
                'description' => esc_html__('Fallback: Comma-separated post IDs (e.g., 123,456,789)', 'faq-section-elementor'),
                'condition' => array(
                    'filter_mode' => 'manual',
                ),
            )
        );

        // Taxonomy filter
        $this->add_control(
            'taxonomy_name',
            array(
                'label' => esc_html__('Taxonomy Name', 'faq-section-elementor'),
                'type' => Controls_Manager::TEXT,
                'default' => 'faq_category',
                'description' => esc_html__('Taxonomy slug (e.g., faq_category)', 'faq-section-elementor'),
                'condition' => array(
                    'filter_mode' => 'taxonomy',
                ),
            )
        );

        $this->add_control(
            'term_slugs',
            array(
                'label' => esc_html__('Term Slugs', 'faq-section-elementor'),
                'type' => Controls_Manager::TEXT,
                'default' => '',
                'description' => esc_html__('Comma-separated term slugs (e.g., general,technical)', 'faq-section-elementor'),
                'condition' => array(
                    'filter_mode' => 'taxonomy',
                ),
            )
        );

        // Latest FAQs
        $this->add_control(
            'posts_per_page',
            array(
                'label' => esc_html__('Number of Items', 'faq-section-elementor'),
                'type' => Controls_Manager::NUMBER,
                'default' => 8,
                'min' => 1,
                'max' => 100,
                'condition' => array(
                    'filter_mode' => 'latest',
                ),
            )
        );

        $this->add_control(
            'orderby',
            array(
                'label' => esc_html__('Order By', 'faq-section-elementor'),
                'type' => Controls_Manager::SELECT,
                'default' => 'date',
                'options' => array(
                    'date' => esc_html__('Date', 'faq-section-elementor'),
                    'title' => esc_html__('Title', 'faq-section-elementor'),
                    'menu_order' => esc_html__('Menu Order', 'faq-section-elementor'),
                    'rand' => esc_html__('Random', 'faq-section-elementor'),
                ),
                'condition' => array(
                    'filter_mode' => 'latest',
                ),
            )
        );

        $this->add_control(
            'order',
            array(
                'label' => esc_html__('Order', 'faq-section-elementor'),
                'type' => Controls_Manager::SELECT,
                'default' => 'DESC',
                'options' => array(
                    'ASC' => esc_html__('Ascending', 'faq-section-elementor'),
                    'DESC' => esc_html__('Descending', 'faq-section-elementor'),
                ),
                'condition' => array(
                    'filter_mode' => 'latest',
                ),
            )
        );

        $this->add_control(
            'exclude_ids',
            array(
                'label' => esc_html__('Exclude IDs', 'faq-section-elementor'),
                'type' => Controls_Manager::TEXT,
                'default' => '',
                'description' => esc_html__('Comma-separated post IDs to exclude', 'faq-section-elementor'),
            )
        );

        $this->end_controls_section();
    }

    /**
     * Register display controls
     */
    protected function register_display_controls() {
        $this->start_controls_section(
            'section_display',
            array(
                'label' => esc_html__('Display', 'faq-section-elementor'),
            )
        );

        $this->add_control(
            'accordion_style',
            array(
                'label' => esc_html__('Accordion Style', 'faq-section-elementor'),
                'type' => Controls_Manager::SELECT,
                'default' => 'comfortable',
                'options' => array(
                    'compact' => esc_html__('Compact', 'faq-section-elementor'),
                    'comfortable' => esc_html__('Comfortable', 'faq-section-elementor'),
                ),
            )
        );

        $this->add_control(
            'initially_open',
            array(
                'label' => esc_html__('Initially Open', 'faq-section-elementor'),
                'type' => Controls_Manager::SELECT,
                'default' => 'none',
                'options' => array(
                    'none' => esc_html__('None', 'faq-section-elementor'),
                    'first' => esc_html__('First Item', 'faq-section-elementor'),
                    'index' => esc_html__('By Index', 'faq-section-elementor'),
                ),
            )
        );

        $this->add_control(
            'open_index',
            array(
                'label' => esc_html__('Open Index', 'faq-section-elementor'),
                'type' => Controls_Manager::NUMBER,
                'default' => 0,
                'min' => 0,
                'description' => esc_html__('Zero-based index (0 = first item)', 'faq-section-elementor'),
                'condition' => array(
                    'initially_open' => 'index',
                ),
            )
        );

        $this->add_control(
            'allow_multiple',
            array(
                'label' => esc_html__('Allow Multiple Open', 'faq-section-elementor'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Yes', 'faq-section-elementor'),
                'label_off' => esc_html__('No', 'faq-section-elementor'),
                'return_value' => 'yes',
                'default' => '',
            )
        );

        $this->add_control(
            'show_icons',
            array(
                'label' => esc_html__('Show Icons', 'faq-section-elementor'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Yes', 'faq-section-elementor'),
                'label_off' => esc_html__('No', 'faq-section-elementor'),
                'return_value' => 'yes',
                'default' => 'yes',
            )
        );

        $this->add_control(
            'schema_type',
            array(
                'label' => esc_html__('Schema Type', 'faq-section-elementor'),
                'type' => Controls_Manager::SELECT,
                'default' => 'question',
                'options' => array(
                    'question' => esc_html__('Question (for sections)', 'faq-section-elementor'),
                    'faqpage' => esc_html__('FAQPage (for main content)', 'faq-section-elementor'),
                    'none' => esc_html__('None (disable schema)', 'faq-section-elementor'),
                ),
                'description' => esc_html__('Question schema is best for FAQ sections within other content. FAQPage is for dedicated FAQ pages.', 'faq-section-elementor'),
            )
        );

        $this->add_control(
            'hide_if_empty',
            array(
                'label' => esc_html__('Hide Section if Empty', 'faq-section-elementor'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Yes', 'faq-section-elementor'),
                'label_off' => esc_html__('No', 'faq-section-elementor'),
                'return_value' => 'yes',
                'default' => 'yes',
            )
        );

        $this->add_control(
            'empty_message',
            array(
                'label' => esc_html__('Empty State Message', 'faq-section-elementor'),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__('No FAQs found for this section.', 'faq-section-elementor'),
                'description' => esc_html__('Message shown in editor when no FAQs found', 'faq-section-elementor'),
            )
        );

        $this->end_controls_section();
    }

    /**
     * Register advanced controls
     */
    protected function register_advanced_controls() {
        $this->start_controls_section(
            'section_advanced',
            array(
                'label' => esc_html__('Advanced', 'faq-section-elementor'),
            )
        );

        $this->add_control(
            'wrapper_class',
            array(
                'label' => esc_html__('Wrapper CSS Class', 'faq-section-elementor'),
                'type' => Controls_Manager::TEXT,
                'default' => '',
                'description' => esc_html__('Additional CSS classes for the wrapper', 'faq-section-elementor'),
            )
        );

        $this->add_control(
            'anchor_id',
            array(
                'label' => esc_html__('Anchor ID', 'faq-section-elementor'),
                'type' => Controls_Manager::TEXT,
                'default' => 'faqs',
                'description' => esc_html__('ID for deep linking (e.g., #faqs)', 'faq-section-elementor'),
            )
        );

        $this->end_controls_section();
    }

    /**
     * Get FAQ options for dropdown
     *
     * @return array
     */
    protected function get_faq_options() {
        $options = array();
        
        // Use default CPT slug 'faq' for control registration
        $cpt_slug = 'faq';
        
        // Check if post type exists
        if (!post_type_exists($cpt_slug)) {
            return array('' => esc_html__('No FAQs found', 'faq-section-elementor'));
        }
        
        // Get FAQs with a reasonable limit for performance
        $faqs = get_posts(array(
            'post_type' => $cpt_slug,
            'post_status' => 'publish',
            'posts_per_page' => 100, // Limit to 100 for performance
            'orderby' => 'title',
            'order' => 'ASC',
            'no_found_rows' => true,
            'update_post_term_cache' => false,
            'suppress_filters' => true,
        ));
        
        if (empty($faqs)) {
            return array('' => esc_html__('No FAQs found', 'faq-section-elementor'));
        }
        
        foreach ($faqs as $faq) {
            $options[$faq->ID] = sprintf('%s (ID: %d)', $faq->post_title, $faq->ID);
        }
        
        return $options;
    }

    /**
     * Get FAQs based on settings
     *
     * @param array $settings Widget settings.
     * @return WP_Query
     */
    protected function get_faqs($settings) {
        $args = array(
            'post_type' => sanitize_text_field($settings['cpt_slug']),
            'post_status' => 'publish',
            'posts_per_page' => -1,
            'no_found_rows' => true,
            'update_post_term_cache' => false,
        );

        // Filter mode
        switch ($settings['filter_mode']) {
            case 'manual':
                $ids = array();
                
                // First, check for selected FAQs from repeater
                if (!empty($settings['selected_faqs']) && is_array($settings['selected_faqs'])) {
                    foreach ($settings['selected_faqs'] as $item) {
                        if (!empty($item['faq_id'])) {
                            $ids[] = absint($item['faq_id']);
                        }
                    }
                }
                
                // Fallback to manual IDs if no repeater selection
                if (empty($ids) && !empty($settings['include_ids'])) {
                    $ids = faq_section_elementor_parse_ids($settings['include_ids']);
                }
                
                if (!empty($ids)) {
                    $args['post__in'] = $ids;
                    $args['orderby'] = 'post__in';
                } else {
                    // No FAQs selected, return empty
                    $args['post__in'] = array(0);
                }
                break;

            case 'taxonomy':
                if (!empty($settings['taxonomy_name']) && !empty($settings['term_slugs'])) {
                    $taxonomy = sanitize_text_field($settings['taxonomy_name']);
                    $term_slugs = faq_section_elementor_parse_terms($settings['term_slugs']);
                    
                    if (!empty($term_slugs) && taxonomy_exists($taxonomy)) {
                        $args['tax_query'] = array(
                            array(
                                'taxonomy' => $taxonomy,
                                'field' => 'slug',
                                'terms' => $term_slugs,
                            ),
                        );
                    } else {
                        // Taxonomy doesn't exist or no terms, return empty
                        $args['post__in'] = array(0);
                    }
                } else {
                    // Missing taxonomy or terms, return empty
                    $args['post__in'] = array(0);
                }
                break;

            case 'latest':
                $args['posts_per_page'] = absint($settings['posts_per_page']);
                $args['orderby'] = sanitize_text_field($settings['orderby']);
                $args['order'] = sanitize_text_field($settings['order']);
                break;
        }

        // Exclude IDs
        if (!empty($settings['exclude_ids'])) {
            $exclude_ids = faq_section_elementor_parse_ids($settings['exclude_ids']);
            if (!empty($exclude_ids)) {
                $args['post__not_in'] = $exclude_ids;
            }
        }

        return new WP_Query($args);
    }

    /**
     * Render widget output
     */
    protected function render() {
        $settings = $this->get_settings_for_display();
        $query = $this->get_faqs($settings);

        // Check if we should hide empty section
        if (!$query->have_posts()) {
            if ('yes' === $settings['hide_if_empty']) {
                // In editor, show message
                if (\Elementor\Plugin::$instance->editor->is_edit_mode()) {
                    echo '<div class="faq-section-empty-state">';
                    echo '<p>' . esc_html($settings['empty_message']) . '</p>';
                    echo '</div>';
                }
                return;
            }
        }

        // Enqueue assets
        wp_enqueue_style('faq-section-elementor-widget');
        wp_enqueue_script('faq-section-elementor-widget');

        // Wrapper classes
        $wrapper_classes = array('faq-section-elementor-wrapper');
        if (!empty($settings['wrapper_class'])) {
            $wrapper_classes[] = sanitize_html_class($settings['wrapper_class']);
        }
        if (!empty($settings['accordion_style'])) {
            $wrapper_classes[] = 'faq-style-' . sanitize_html_class($settings['accordion_style']);
        }

        // Unique instance ID
        $instance_id = 'faq-section-' . $this->get_id();

        // Anchor ID
        $anchor_id = !empty($settings['anchor_id']) ? sanitize_html_class($settings['anchor_id']) : '';

        // Start output
        ?>
        <section 
            class="<?php echo esc_attr(implode(' ', $wrapper_classes)); ?>"
            <?php if ($anchor_id) : ?>id="<?php echo esc_attr($anchor_id); ?>"<?php endif; ?>
            data-widget-id="<?php echo esc_attr($instance_id); ?>"
            data-allow-multiple="<?php echo esc_attr($settings['allow_multiple']); ?>"
            data-initially-open="<?php echo esc_attr($settings['initially_open']); ?>"
            data-open-index="<?php echo esc_attr($settings['open_index'] ?? 0); ?>"
        >
            <?php if (!empty($settings['section_heading'])) : ?>
                <<?php echo esc_html($settings['heading_tag']); ?> class="faq-section-heading">
                    <?php echo esc_html($settings['section_heading']); ?>
                </<?php echo esc_html($settings['heading_tag']); ?>>
            <?php endif; ?>

            <?php if (!empty($settings['intro_text'])) : ?>
                <div class="faq-section-intro">
                    <?php echo wp_kses_post($settings['intro_text']); ?>
                </div>
            <?php endif; ?>

            <?php if ($query->have_posts()) : ?>
                <div class="accordion" id="<?php echo esc_attr($instance_id); ?>">
                    <?php
                    $index = 0;
                    $faq_items = array();
                    $is_first = true;
                    while ($query->have_posts()) :
                        $query->the_post();
                        $accordion_id = $instance_id . '-' . $index;
                        $heading_id = 'heading-' . $accordion_id;
                        $collapse_id = 'collapse-' . $accordion_id;
                        
                        // Determine if this item should be open initially
                        $should_be_open = false;
                        if ($settings['initially_open'] === 'first' && $is_first) {
                            $should_be_open = true;
                        } elseif ($settings['initially_open'] === 'index' && $index == $settings['open_index']) {
                            $should_be_open = true;
                        }
                        
                        // Get answer content
                        if ('excerpt' === $settings['content_source'] && has_excerpt()) {
                            $answer = get_the_excerpt();
                            $answer = wp_kses_post($answer);
                        } else {
                            $answer = get_the_content();
                            $answer = apply_filters('the_content', $answer);
                            $answer = wp_kses_post($answer);
                        }

                        // Store for schema
                        if (!empty($settings['schema_type']) && $settings['schema_type'] !== 'none') {
                            $faq_items[] = array(
                                'question' => get_the_title(),
                                'answer' => $answer,
                            );
                        }
                        ?>
                        <div class="accordion-item">
                            <h3 class="accordion-header" id="<?php echo esc_attr($heading_id); ?>">
                                <button 
                                    class="accordion-button <?php echo $should_be_open ? '' : 'collapsed'; ?>" 
                                    type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#<?php echo esc_attr($collapse_id); ?>"
                                    aria-expanded="<?php echo $should_be_open ? 'true' : 'false'; ?>"
                                    aria-controls="<?php echo esc_attr($collapse_id); ?>"
                                >
                                    <?php the_title(); ?>
                                </button>
                            </h3>
                            <div 
                                id="<?php echo esc_attr($collapse_id); ?>"
                                class="accordion-collapse collapse <?php echo $should_be_open ? 'show' : ''; ?>"
                                aria-labelledby="<?php echo esc_attr($heading_id); ?>"
                                <?php if ($settings['allow_multiple'] !== 'yes') : ?>
                                data-bs-parent="#<?php echo esc_attr($instance_id); ?>"
                                <?php endif; ?>
                            >
                                <div class="accordion-body">
                                    <?php echo $answer; // Already escaped above ?>
                                </div>
                            </div>
                        </div>
                        <?php
                        $index++;
                        $is_first = false;
                    endwhile;
                    wp_reset_postdata();
                    ?>
                </div>

                <?php
                // Output schema if enabled
                if (!empty($settings['schema_type']) && $settings['schema_type'] !== 'none' && !empty($faq_items)) {
                    $this->render_schema($faq_items, $settings['schema_type']);
                }
                ?>
            <?php endif; ?>
        </section>
        <?php
    }

    /**
     * Render FAQ schema
     *
     * @param array $faq_items FAQ items.
     * @param string $schema_type Schema type: 'question' or 'faqpage'.
     */
    protected function render_schema($faq_items, $schema_type = 'question') {
        if ($schema_type === 'faqpage') {
            // Output FAQPage schema (for pages where FAQs are main content)
            $schema = array(
                '@context' => 'https://schema.org',
                '@type' => 'FAQPage',
                'mainEntity' => array(),
            );

            foreach ($faq_items as $item) {
                // Clean answer for schema
                $answer_text = wp_strip_all_tags($item['answer']);
                $answer_text = preg_replace('/\s+/', ' ', $answer_text);
                $answer_text = trim($answer_text);
                
                // Optional: truncate very long answers
                if (strlen($answer_text) > 5000) {
                    $answer_text = substr($answer_text, 0, 5000) . '...';
                }

                $schema['mainEntity'][] = array(
                    '@type' => 'Question',
                    'name' => wp_strip_all_tags($item['question']),
                    'acceptedAnswer' => array(
                        '@type' => 'Answer',
                        'text' => $answer_text,
                    ),
                );
            }

            echo '<script type="application/ld+json">';
            echo wp_json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
            echo '</script>';
            
        } else {
            // Output individual Question schemas (for FAQ sections within other content)
            foreach ($faq_items as $item) {
                // Clean answer for schema
                $answer_text = wp_strip_all_tags($item['answer']);
                $answer_text = preg_replace('/\s+/', ' ', $answer_text);
                $answer_text = trim($answer_text);
                
                // Optional: truncate very long answers
                if (strlen($answer_text) > 5000) {
                    $answer_text = substr($answer_text, 0, 5000) . '...';
                }

                $schema = array(
                    '@context' => 'https://schema.org',
                    '@type' => 'Question',
                    'name' => wp_strip_all_tags($item['question']),
                    'acceptedAnswer' => array(
                        '@type' => 'Answer',
                        'text' => $answer_text,
                    ),
                );

                echo '<script type="application/ld+json">';
                echo wp_json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
                echo '</script>' . "\n";
            }
        }
    }
}

