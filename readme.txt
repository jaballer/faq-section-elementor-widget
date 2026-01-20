=== FAQ Section - Elementor Widget ===
Contributors: yourname
Tags: faq, elementor, accordion, custom post type, widget
Requires at least: 6.0
Tested up to: 6.4
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Adds a custom Elementor widget for rendering FAQ Custom Post Type as an accessible accordion section for page bottoms.

== Description ==

FAQ Section - Elementor Widget provides a production-ready widget that allows you to display FAQs from a Custom Post Type as a beautiful, accessible accordion section on any Elementor page.

**Key Features:**

* **Flexible Query Options:**
  - Manual selection of specific FAQ posts
  - Filter by taxonomy terms
  - Display latest FAQs with custom ordering
  
* **Display Customization:**
  - Choose between compact or comfortable spacing
  - Control which items are initially open
  - Allow single or multiple items open at once
  - Optional expand/collapse icons
  
* **SEO Optimized:**
  - Automatic FAQPage schema (JSON-LD) output
  - Semantic HTML markup
  - Proper heading hierarchy
  
* **Accessibility:**
  - ARIA attributes for screen readers
  - Keyboard navigation support (Arrow keys, Home, End)
  - Focus-visible styles
  - Button-based interactions
  
* **Performance:**
  - Assets only loaded when widget is used
  - Vanilla JavaScript (no jQuery)
  - Optimized CSS with minimal specificity
  - Works in Elementor editor preview and frontend

**Perfect For:**

Adding FAQ sections at the bottom of:
- Product pages
- Service pages
- Landing pages
- Documentation pages
- Support pages

== Installation ==

1. Upload the `faq-section-elementor-widget` folder to the `/wp-content/plugins/` directory
2. Activate the plugin through the 'Plugins' menu in WordPress
3. Make sure Elementor (free version) is installed and activated
4. Edit any page with Elementor
5. Search for "FAQ Section (CPT)" in the widgets panel
6. Drag the widget to your page

== Frequently Asked Questions ==

= Does this require Elementor Pro? =

No, this plugin works with the free version of Elementor.

= What Custom Post Type does it use? =

By default, it looks for a CPT with slug "faq", but you can customize this in the widget settings.

= Can I use multiple FAQ sections on one page? =

Yes, you can add multiple instances of the widget on the same page. Each operates independently.

= Does it work with my theme? =

Yes, the widget uses minimal styling that adapts to your theme's colors and typography.

= Is it accessible? =

Yes, the accordion follows WCAG 2.1 guidelines with proper ARIA attributes, keyboard navigation, and focus management.

= Does it output structured data for SEO? =

Yes, when enabled (default), it outputs FAQPage schema in JSON-LD format for each widget instance.

== Changelog ==

= 1.0.0 =
* Initial release
* Manual post selection
* Taxonomy filtering
* Latest posts query
* Compact and comfortable display modes
* FAQPage schema output
* Full accessibility support
* Elementor editor preview support

== Upgrade Notice ==

= 1.0.0 =
Initial release.
