# FAQ Section - Elementor Widget

A production-ready WordPress plugin that adds a custom Elementor widget for rendering FAQ Custom Post Type as an accessible accordion section.

## Version

**1.2.0**

## Features

- 🎯 **Intuitive FAQ Selection** - Repeater interface with searchable dropdowns
- 🔄 **Drag-to-Reorder** - Visual ordering with drag handles
- 🎨 **Multiple Filter Modes** - Manual selection, taxonomy filter, or latest FAQs
- ♿ **Fully Accessible** - WCAG 2.1 compliant with ARIA attributes and keyboard navigation
- 🔍 **SEO Optimized** - Automatic FAQPage schema (JSON-LD) output
- 📱 **Responsive** - Mobile-friendly accordion design
- 🎛️ **Customizable** - Section heading, intro text, styling options
- ⚡ **Performance** - Assets only load when widget is used
- 🔧 **No jQuery** - Pure vanilla JavaScript

## Requirements

- WordPress 6.0+
- PHP 7.4+
- Elementor 3.5.0+ (free version works)
- FAQ Custom Post Type with slug `faq`

## Installation

1. Upload the `faq-section-elementor-widget` folder to `/wp-content/plugins/`
2. Activate the plugin through the Plugins menu in WordPress
3. The widget will appear in Elementor as "FAQ Section (CPT)"

## Usage

### Basic Setup

1. Edit any page with Elementor
2. Search for "FAQ Section (CPT)" in the widget panel
3. Drag the widget to your page (typically near the bottom)
4. Configure the settings:
   - **Section Heading:** Main title for your FAQ section
   - **Filter Mode:** Choose how to select FAQs
   - **Display Options:** Customize accordion behavior

### Filter Modes

#### Manual Selection (Recommended)
- Click "+ Add Item" to add FAQs one at a time
- Search and select each FAQ by title
- Drag the ≡ icon to reorder
- FAQs appear in exact order you arrange them

#### Taxonomy Filter
- Filter FAQs by taxonomy terms
- Enter taxonomy slug and term slugs
- Great for categorized FAQ sections

#### Latest FAQs
- Automatically display most recent FAQs
- Set number of items and ordering
- Updates automatically when new FAQs are published

## Display Options

- **Accordion Style:** Compact or Comfortable spacing
- **Initially Open:** None, First item, or specific index
- **Allow Multiple Open:** Single or multiple expanded items
- **Show Icons:** Display expand/collapse indicators
- **FAQPage Schema:** Enable JSON-LD structured data for SEO
- **Anchor ID:** Deep linking support (e.g., `#faqs`)

## Accessibility Features

- ✅ ARIA attributes (`aria-expanded`, `aria-controls`)
- ✅ Keyboard navigation (Tab, Enter, Space, Arrow keys)
- ✅ Focus-visible styles
- ✅ Screen reader compatible
- ✅ Semantic HTML

## Technical Details

### File Structure
```
faq-section-elementor-widget/
├── faq-section-elementor-widget.php (main plugin file)
├── includes/
│   ├── class-widget-faq-section.php (widget class)
│   └── helpers.php (utility functions)
├── assets/
│   ├── css/widget.css (widget styles)
│   └── js/widget.js (accordion behavior)
├── readme.txt (WordPress.org format)
└── README.md (this file)
```

### Schema Output

When enabled, the widget outputs FAQPage schema:

```json
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "Question text",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Answer text"
      }
    }
  ]
}
```

## Browser Support

- Chrome/Edge (latest 2 versions)
- Firefox (latest 2 versions)
- Safari (latest 2 versions)
- Mobile browsers (iOS Safari, Chrome Android)

## Changelog

### 1.2.0 (2026-01-20)
- Added repeater control with drag-to-reorder functionality
- Improved FAQ selection UX with searchable dropdowns
- FAQs now display in exact order selected
- Better visual feedback during configuration

### 1.1.0 (2026-01-20)
- Added searchable dropdown for FAQ selection
- Replaced manual ID entry with Select2 control
- Improved performance with query limits
- Added FAQ ID display for clarity

### 1.0.0 (2026-01-20)
- Initial release
- Manual post selection
- Taxonomy filtering
- Latest posts query
- Accessible accordion
- FAQPage schema output
- Elementor editor preview support

## Support

For issues or feature requests, please refer to the documentation files:
- `INSTALLATION-AND-USAGE.md` - Detailed setup guide
- `QA-CHECKLIST.md` - Testing checklist

## License

GPL v2 or later

## Credits

Built with WordPress and Elementor best practices.
