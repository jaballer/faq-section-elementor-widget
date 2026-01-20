# FAQ Section - Elementor Widget
## Installation & Usage Guide

---

## Installation Instructions

### Method 1: Manual Installation (Recommended for Development)

1. **Upload Plugin Files**
   - Copy the entire `faq-section-elementor-widget` folder to `/wp-content/plugins/`
   - Ensure the folder structure is:
     ```
     /wp-content/plugins/faq-section-elementor-widget/
     ├── faq-section-elementor-widget.php
     ├── readme.txt
     ├── includes/
     ├── assets/
     ```

2. **Activate Plugin**
   - Go to WordPress Admin → Plugins
   - Find "FAQ Section - Elementor Widget"
   - Click "Activate"

3. **Verify Elementor Compatibility**
   - Ensure Elementor (free version 3.5.0+) is installed and activated
   - If Elementor is missing, you'll see an admin notice

### Method 2: ZIP Installation

1. **Create ZIP File**
   - Compress the `faq-section-elementor-widget` folder as `faq-section-elementor-widget.zip`

2. **Upload via WordPress Admin**
   - Go to Plugins → Add New → Upload Plugin
   - Choose the ZIP file
   - Click "Install Now"
   - Click "Activate Plugin"

---

## Requirements

- **WordPress:** 6.0 or higher
- **PHP:** 7.4 or higher
- **Elementor:** 3.5.0 or higher (free version works)
- **FAQ Custom Post Type:** Must exist (slug: `faq` by default, customizable)

---

## Usage Instructions

### Setting Up FAQ Custom Post Type

Before using the widget, ensure you have a FAQ Custom Post Type with:
- **Post Type Slug:** `faq` (or custom slug you'll specify in widget)
- **Title Field:** Question text
- **Content Field:** Answer text (can also use excerpt)
- **Optional Taxonomy:** `faq_category` for filtering

### Adding Widget to a Page

1. **Edit Page with Elementor**
   - Go to any page
   - Click "Edit with Elementor"

2. **Find the Widget**
   - In the left panel, search for "FAQ Section (CPT)"
   - Or browse under "General" category

3. **Add to Page**
   - Drag the widget to your desired location
   - Typically placed near the bottom of the page as a section

4. **Configure Widget Settings**
   - See detailed settings below

---

## Widget Settings Reference

### Content & Query Tab

#### Section Heading
- **Section Heading:** Title for the FAQ section (e.g., "Frequently Asked Questions")
- **Heading Tag:** Choose H2, H3, or H4 for SEO hierarchy
- **Intro Text:** Optional WYSIWYG introduction paragraph

#### Query Settings
- **CPT Slug:** Custom post type slug (default: `faq`)
- **Content Source:** 
  - Post Content (full content)
  - Post Excerpt (if you use excerpts)

#### Filter Mode
Choose one of three filtering methods:

**1. Manual Selection** (Recommended for curated FAQs)
- **Include IDs:** Comma-separated post IDs (e.g., `123,456,789`)
- Best for hand-picking specific FAQs per page

**2. Taxonomy Filter**
- **Taxonomy Name:** Taxonomy slug (e.g., `faq_category`)
- **Term Slugs:** Comma-separated term slugs (e.g., `general,technical`)
- Best for categorized FAQs

**3. Latest FAQs**
- **Number of Items:** How many FAQs to show (default: 8)
- **Order By:** Date, Title, Menu Order, or Random
- **Order:** Ascending or Descending
- Best for auto-updating FAQ sections

#### Additional Filters
- **Exclude IDs:** Comma-separated post IDs to exclude from results

---

### Display Tab

#### Accordion Styling
- **Accordion Style:**
  - Compact: Tighter spacing for more FAQs
  - Comfortable: More breathing room (default)

#### Behavior
- **Initially Open:**
  - None: All items closed
  - First Item: First FAQ auto-expanded
  - By Index: Specific item number (0-based)
- **Open Index:** Which item to open (when "By Index" selected)
- **Allow Multiple Open:** 
  - Yes: Multiple FAQs can be open simultaneously
  - No: Opening one closes others (accordion behavior)

#### Visual Elements
- **Show Icons:** Display expand/collapse icons (+ and -)
- **Output FAQPage Schema:** Enable JSON-LD structured data (recommended for SEO)

#### Empty States
- **Hide Section if Empty:** Hide entire section when no FAQs found
- **Empty State Message:** Editor-only message when no FAQs (helps with debugging)

---

### Advanced Tab

- **Wrapper CSS Class:** Add custom CSS classes for styling hooks
- **Anchor ID:** ID for deep linking (e.g., `faqs` creates `#faqs` anchor)
  - Example: Link to section with `yourdomain.com/page#faqs`

---

## Common Use Cases

### Use Case 1: Product Page Bottom Section

**Goal:** Show product-specific FAQs at bottom of product pages

**Settings:**
- Filter Mode: Manual Selection
- Include IDs: Specific FAQ post IDs for this product
- Heading: "Product Questions"
- Heading Tag: H3 (if H2 is product title)
- Initially Open: First Item
- Allow Multiple: Yes
- Anchor ID: `product-faqs`

### Use Case 2: General Support Page

**Goal:** Display all support FAQs, categorized

**Settings:**
- Filter Mode: Taxonomy Filter
- Taxonomy Name: `faq_category`
- Term Slugs: `general-support`
- Heading: "How Can We Help?"
- Accordion Style: Comfortable
- Number shown: 10 latest from category
- Order By: Menu Order (manually sorted in admin)

### Use Case 3: Dynamic Homepage Section

**Goal:** Show 5 most recent FAQs on homepage

**Settings:**
- Filter Mode: Latest FAQs
- Number of Items: 5
- Order By: Date
- Order: Descending
- Initially Open: None
- Allow Multiple: No (classic accordion)

### Use Case 4: Multiple FAQ Sections on One Page

**Goal:** Different FAQ sections for different topics

**Setup:**
1. Add first widget: "Pricing FAQs"
   - Taxonomy Filter: `pricing`
   - Anchor ID: `pricing-faqs`

2. Add second widget: "Technical FAQs"
   - Taxonomy Filter: `technical`
   - Anchor ID: `technical-faqs`

Each widget operates independently with its own JSON-LD schema.

---

## Styling Customization

### CSS Custom Classes

Add custom classes in "Advanced → Wrapper CSS Class":

```css
/* Example: Blue theme for specific section */
.faq-blue-theme .faq-question {
    background-color: #e3f2fd;
}

.faq-blue-theme .faq-question:hover {
    background-color: #bbdefb;
}
```

### Using Theme Colors

The widget inherits your theme's colors via `currentColor`. To override:

```css
.faq-section-elementor-wrapper {
    color: #333; /* All text and icons */
}

.faq-item {
    border-color: #e0e0e0; /* Item borders */
}
```

### Custom Animations

Override the default transition:

```css
.faq-answer {
    transition: height 0.5s cubic-bezier(0.4, 0, 0.2, 1);
}
```

---

## Accessibility Features

The widget is built with WCAG 2.1 AA compliance:

### Keyboard Navigation
- **Tab:** Navigate between FAQ buttons
- **Enter/Space:** Toggle current FAQ
- **Arrow Down:** Focus next FAQ
- **Arrow Up:** Focus previous FAQ
- **Home:** Focus first FAQ
- **End:** Focus last FAQ

### Screen Reader Support
- Proper ARIA attributes (`aria-expanded`, `aria-controls`, `role`)
- Semantic HTML (`<button>`, `<section>`)
- Hidden content properly marked with `hidden` attribute
- Region roles for answer panels

### Visual Accessibility
- Focus-visible outlines for keyboard users
- Sufficient color contrast (uses theme colors)
- No reliance on color alone (icons + text)

---

## SEO & Schema Markup

When "Output FAQPage Schema" is enabled, each widget outputs JSON-LD:

```json
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "What is your return policy?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "We accept returns within 30 days..."
      }
    }
  ]
}
```

**Benefits:**
- Rich results in Google Search (FAQ snippets)
- Increased click-through rates
- Better content understanding by search engines

**Note:** Multiple widgets on same page will output multiple schema blocks (valid per Google guidelines).

---

## Troubleshooting

### Widget Not Appearing in Elementor

**Solution:**
1. Check that Elementor is activated
2. Verify Elementor version is 3.5.0+
3. Deactivate and reactivate the plugin
4. Clear Elementor cache: Elementor → Tools → Regenerate CSS

### No FAQs Showing

**Solution:**
1. Check CPT slug matches in widget settings
2. Ensure FAQs are published (not draft)
3. Verify Include IDs are correct (for manual mode)
4. Check taxonomy exists (for taxonomy filter mode)
5. Enable empty state message to see editor feedback

### Accordion Not Working

**Solution:**
1. Check browser console for JavaScript errors
2. Verify no JavaScript conflicts with other plugins
3. Clear browser cache
4. Test in Elementor preview vs published page

### Schema Not Showing

**Solution:**
1. Verify "Output FAQPage Schema" is enabled
2. View page source and search for `application/ld+json`
3. Use Google's Rich Results Test tool
4. Check that FAQs have content (not empty)

### Styling Issues

**Solution:**
1. Check for theme CSS conflicts
2. Increase CSS specificity if needed
3. Verify theme isn't overriding widget styles
4. Use browser dev tools to inspect elements

---

## Performance Optimization

### Best Practices

1. **Use Manual Selection for Fixed Pages**
   - Faster than taxonomy queries
   - Predictable results

2. **Limit Number of FAQs**
   - 5-10 FAQs per section optimal
   - Use multiple sections for more

3. **Enable "Hide if Empty"**
   - Prevents rendering empty sections
   - Better UX

4. **Combine with Caching**
   - Works great with page caching plugins
   - Assets only load when widget present

---

## Browser Support

- Chrome/Edge (latest 2 versions)
- Firefox (latest 2 versions)
- Safari (latest 2 versions)
- Mobile browsers (iOS Safari, Chrome Android)

**Fallbacks:**
- CSS Grid with flexbox fallback
- Modern JavaScript with graceful degradation
- Print styles for PDF generation

---

## Developer Notes

### Filters and Hooks

Developers can extend the widget using WordPress filters:

```php
// Modify answer content before output
add_filter('the_content', 'custom_faq_content_filter', 20);
```

### Custom Styling

Override styles by enqueueing custom CSS after widget styles:

```php
add_action('wp_enqueue_scripts', 'custom_faq_styles', 20);
function custom_faq_styles() {
    wp_enqueue_style(
        'custom-faq',
        get_stylesheet_directory_uri() . '/custom-faq.css',
        array('faq-section-elementor-widget'),
        '1.0.0'
    );
}
```

### JavaScript Events

Listen for accordion events:

```javascript
document.addEventListener('click', function(e) {
    if (e.target.matches('.faq-question')) {
        console.log('FAQ clicked:', e.target);
    }
});
```

---

## Support

For issues, feature requests, or questions:
- Check troubleshooting section above
- Review FAQ in readme.txt
- Contact: support@yoursite.com

---

## Credits

Built with:
- Vanilla JavaScript (ES6)
- WordPress Best Practices
- Elementor Widget API
- WCAG 2.1 AA Standards
