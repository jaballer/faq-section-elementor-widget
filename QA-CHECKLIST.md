# FAQ Section - Elementor Widget
## Quality Assurance Checklist

Use this comprehensive checklist to verify the plugin works correctly before deploying to production.

---

## Installation & Activation

- [ ] Plugin folder uploaded to `/wp-content/plugins/` correctly
- [ ] All files present and readable (check file permissions)
- [ ] Plugin appears in WordPress Admin → Plugins list
- [ ] Plugin activates without errors
- [ ] No PHP warnings or notices in debug log
- [ ] Elementor compatibility check passes
- [ ] Admin notice shows if Elementor is missing
- [ ] Admin notice shows if Elementor version < 3.5.0

---

## Widget Registration

- [ ] Widget appears in Elementor widget panel
- [ ] Widget searchable by "FAQ Section (CPT)" name
- [ ] Widget shows under "General" category
- [ ] Widget icon displays correctly (accordion icon)
- [ ] Widget keywords work (search: "faq", "accordion", "question")
- [ ] Widget can be dragged to page canvas

---

## Content & Query Controls

### Section Heading Controls
- [ ] Section heading text input works
- [ ] Section heading displays on frontend
- [ ] Heading tag selector (H2/H3/H4) works
- [ ] Selected heading tag renders correctly in HTML
- [ ] Intro text WYSIWYG editor works
- [ ] Intro text renders with formatting preserved
- [ ] Empty intro text doesn't show on frontend

### CPT & Source Controls
- [ ] CPT slug input accepts custom values
- [ ] Default "faq" slug works
- [ ] Content source selector works (content vs excerpt)
- [ ] Post content renders when selected
- [ ] Post excerpt renders when selected
- [ ] Excerpt gracefully falls back if empty

### Filter Mode: Manual Selection
- [ ] Filter mode selector changes visible options
- [ ] Include IDs input accepts comma-separated values
- [ ] Valid post IDs display correctly
- [ ] Invalid IDs are ignored gracefully
- [ ] Multiple IDs render in specified order
- [ ] Empty Include IDs shows empty state

### Filter Mode: Taxonomy Filter
- [ ] Taxonomy name input works
- [ ] Term slugs input accepts comma-separated values
- [ ] Valid taxonomy returns correct posts
- [ ] Invalid taxonomy shows empty state (no errors)
- [ ] Multiple terms work (OR relationship)
- [ ] Missing taxonomy fails gracefully

### Filter Mode: Latest FAQs
- [ ] Posts per page number input works
- [ ] Number of posts displays correctly
- [ ] Order by selector works (date/title/menu_order/rand)
- [ ] Order selector works (ASC/DESC)
- [ ] Random order changes on page reload
- [ ] Menu order respects admin settings

### Exclude IDs
- [ ] Exclude IDs removes specified posts
- [ ] Works with all filter modes
- [ ] Comma-separated IDs parsed correctly
- [ ] Invalid IDs ignored gracefully

---

## Display Controls

### Accordion Style
- [ ] Compact style applies correct spacing
- [ ] Comfortable style applies correct spacing
- [ ] Style changes visible in editor preview
- [ ] Style changes persist on frontend

### Initially Open
- [ ] "None" keeps all items closed on load
- [ ] "First Item" opens first FAQ on load
- [ ] "By Index" opens correct item by index
- [ ] Open index respects zero-based indexing
- [ ] Invalid index fails gracefully (doesn't break)

### Behavior Controls
- [ ] "Allow Multiple Open" toggle works
- [ ] When OFF: opening one closes others
- [ ] When ON: multiple items stay open
- [ ] Initially open respects this setting

### Icons
- [ ] Show icons toggle works
- [ ] Icons display when enabled
- [ ] Icons hidden when disabled
- [ ] Collapsed icon shows when item closed
- [ ] Expanded icon shows when item open
- [ ] Icon transition animates smoothly

### Schema & Empty State
- [ ] Output schema toggle works
- [ ] Schema appears in page source when enabled
- [ ] Schema hidden when disabled
- [ ] "Hide if empty" hides section on frontend
- [ ] "Hide if empty" shows message in editor
- [ ] Empty message displays in editor only

---

## Advanced Controls

- [ ] Wrapper CSS class applies to section
- [ ] Multiple classes (space-separated) work
- [ ] Invalid class names sanitized
- [ ] Anchor ID creates correct ID attribute
- [ ] Anchor link navigation works (#anchor-id)
- [ ] Duplicate anchor IDs warned (browser behavior)

---

## Frontend Rendering

### HTML Structure
- [ ] Section element renders with correct wrapper
- [ ] Heading renders with selected tag
- [ ] Intro text renders if present
- [ ] Accordion container renders
- [ ] FAQ items render in correct order
- [ ] Each item has unique IDs
- [ ] Button elements have correct attributes
- [ ] Answer panels have correct attributes

### ARIA & Accessibility
- [ ] Buttons have `aria-expanded` attribute
- [ ] `aria-expanded` starts as "false"
- [ ] `aria-expanded` changes to "true" when open
- [ ] Buttons have `aria-controls` pointing to panel ID
- [ ] Panels have `role="region"`
- [ ] Panels have `aria-labelledby` pointing to button ID
- [ ] Hidden attribute applied to closed panels
- [ ] Focus-visible styles work for keyboard users

### Content Escaping
- [ ] Titles properly escaped with `esc_html()`
- [ ] Content filtered through `wp_kses_post()`
- [ ] Excerpt filtered through `wp_kses_post()`
- [ ] Apply filters ('the_content') processes shortcodes
- [ ] No XSS vulnerabilities (test with script tags)
- [ ] HTML entities display correctly

---

## Accordion Behavior (JavaScript)

### Basic Functionality
- [ ] Clicking question toggles panel
- [ ] Panel expands smoothly with animation
- [ ] Panel collapses smoothly with animation
- [ ] Icon rotates/changes on toggle
- [ ] Multiple clicks toggle correctly

### Allow Multiple Setting
- [ ] When OFF: clicking new item closes previous
- [ ] When ON: clicking new item keeps others open
- [ ] Behavior consistent across all items

### Initially Open
- [ ] Correct item opens on page load
- [ ] Item remains open until user interaction
- [ ] Works with "allow multiple" setting

### Keyboard Navigation
- [ ] Tab key moves between question buttons
- [ ] Enter key toggles current item
- [ ] Space key toggles current item
- [ ] Arrow Down focuses next item
- [ ] Arrow Up focuses previous item
- [ ] Arrow keys wrap (last → first, first → last)
- [ ] Home key focuses first item
- [ ] End key focuses last item

### Multiple Widgets
- [ ] Multiple widgets on same page work
- [ ] Each widget operates independently
- [ ] No ID conflicts between widgets
- [ ] JavaScript doesn't interfere between widgets
- [ ] Each widget initializes only once

---

## Elementor Editor Integration

### Editor Preview
- [ ] Widget renders in editor preview
- [ ] Changes update preview in real-time
- [ ] FAQ query runs in editor (shows real data)
- [ ] Accordion behavior works in editor
- [ ] JavaScript initializes in editor
- [ ] Empty state shows in editor when no FAQs
- [ ] Doesn't cause editor crashes or errors

### Live Editing
- [ ] Heading changes update immediately
- [ ] Intro text changes update immediately
- [ ] Filter mode switches update results
- [ ] Style changes apply immediately
- [ ] Icon toggle works immediately

---

## Schema (JSON-LD) Output

### Schema Structure
- [ ] Schema tag present in page source
- [ ] Schema type is "FAQPage"
- [ ] mainEntity array present
- [ ] Each FAQ is a "Question" type
- [ ] Each has "acceptedAnswer" of type "Answer"
- [ ] Question names match FAQ titles
- [ ] Answer text matches FAQ content

### Schema Content
- [ ] HTML tags stripped from answer text
- [ ] Whitespace normalized in answers
- [ ] Long answers truncated gracefully (if >5000 chars)
- [ ] Special characters encoded properly
- [ ] Schema is valid JSON (no syntax errors)

### Schema Validation
- [ ] Passes Google Rich Results Test
- [ ] Passes Schema.org validator
- [ ] No errors in Search Console
- [ ] Multiple widgets = multiple schema blocks (OK)

---

## Styling & Visual

### Default Styles
- [ ] Section has top margin/padding
- [ ] Section has border-top divider
- [ ] Items have borders and border-radius
- [ ] Spacing matches selected style (compact/comfortable)
- [ ] Typography inherits from theme
- [ ] Colors use currentColor (theme-adaptive)

### Hover States
- [ ] Question button hover shows background
- [ ] Hover style visible and smooth
- [ ] No layout shift on hover

### Focus States
- [ ] Focus-visible outline appears on keyboard nav
- [ ] Focus outline doesn't show on mouse click
- [ ] Focus outline sufficient contrast
- [ ] Focus outline doesn't get cut off

### Transitions
- [ ] Panel expand/collapse is smooth
- [ ] Icon rotation is smooth
- [ ] No janky animations
- [ ] Performance is good (60fps)

### Responsive Design
- [ ] Desktop layout works (1200px+)
- [ ] Tablet layout works (768px-1199px)
- [ ] Mobile layout works (<768px)
- [ ] Text scales appropriately
- [ ] Padding adjusts for smaller screens
- [ ] No horizontal scroll on mobile

### Dark Mode
- [ ] Borders visible in dark mode
- [ ] Text readable in dark mode
- [ ] Hover states work in dark mode
- [ ] Icons visible in dark mode
- [ ] Uses `prefers-color-scheme` media query

---

## Performance

### Asset Loading
- [ ] CSS only loads when widget present on page
- [ ] JS only loads when widget present on page
- [ ] Assets registered but not enqueued globally
- [ ] No unnecessary dependencies
- [ ] Files minifiable (if needed for production)

### Query Performance
- [ ] WP_Query uses efficient args
- [ ] `no_found_rows` set to true
- [ ] `update_post_term_cache` disabled when not needed
- [ ] Taxonomy queries only run when taxonomy exists
- [ ] No queries run if widget set to hide when empty

### Frontend Performance
- [ ] No jQuery dependency
- [ ] Vanilla JS is lightweight
- [ ] Event delegation used (not individual listeners)
- [ ] No memory leaks on repeated init
- [ ] Works well with page builders' preview modes

---

## Cross-Browser Testing

### Desktop Browsers
- [ ] Chrome (latest) - all features work
- [ ] Firefox (latest) - all features work
- [ ] Safari (latest) - all features work
- [ ] Edge (latest) - all features work

### Mobile Browsers
- [ ] iOS Safari - touch interactions work
- [ ] Chrome Android - touch interactions work
- [ ] Keyboard shows/hides properly on mobile
- [ ] No mobile-specific bugs

### Accessibility Testing
- [ ] NVDA screen reader (Windows)
- [ ] JAWS screen reader (Windows)
- [ ] VoiceOver (macOS/iOS)
- [ ] All elements announced correctly
- [ ] Focus management works with screen readers

---

## Edge Cases & Error Handling

### Missing Dependencies
- [ ] CPT doesn't exist: shows empty state
- [ ] Taxonomy doesn't exist: shows empty state
- [ ] Elementor not active: admin notice shows
- [ ] Old Elementor version: admin notice shows

### Empty States
- [ ] No FAQs published: handles gracefully
- [ ] All FAQs excluded: shows empty state
- [ ] Invalid Include IDs: shows empty state
- [ ] Invalid taxonomy: shows empty state

### Content Issues
- [ ] FAQ with no title: handles gracefully
- [ ] FAQ with no content: shows title only
- [ ] FAQ with shortcodes: processes correctly
- [ ] FAQ with embeds: renders correctly
- [ ] Very long title: wraps properly
- [ ] Very long answer: scrollable or truncated

### Multiple Widgets
- [ ] 5+ widgets on same page work
- [ ] Different settings don't interfere
- [ ] Each schema block is separate
- [ ] Performance acceptable with many widgets

---

## Security

### Input Sanitization
- [ ] All text inputs sanitized with `sanitize_text_field()`
- [ ] WYSIWYG content filtered with `wp_kses_post()`
- [ ] IDs converted to integers with `absint()`
- [ ] Class names sanitized with `sanitize_html_class()`
- [ ] No SQL injection possible
- [ ] No XSS vulnerabilities

### Output Escaping
- [ ] All dynamic content escaped
- [ ] Titles use `esc_html()`
- [ ] Attributes use `esc_attr()`
- [ ] URLs use `esc_url()`
- [ ] No unescaped user input

### WordPress Standards
- [ ] No direct file access (ABSPATH check)
- [ ] Nonces not needed (no form submissions)
- [ ] Capability checks not needed (frontend only)
- [ ] Follows WordPress Coding Standards

---

## Compatibility

### WordPress Versions
- [ ] WordPress 6.0 - works
- [ ] WordPress 6.1 - works
- [ ] WordPress 6.2 - works
- [ ] WordPress 6.3 - works
- [ ] WordPress 6.4 - works

### Elementor Versions
- [ ] Elementor 3.5.0 - works
- [ ] Elementor 3.10+ - works
- [ ] Latest stable - works

### PHP Versions
- [ ] PHP 7.4 - no errors
- [ ] PHP 8.0 - no errors
- [ ] PHP 8.1 - no errors
- [ ] PHP 8.2 - no errors

### Common Plugins
- [ ] Yoast SEO - no conflicts
- [ ] Rank Math - no conflicts
- [ ] WP Rocket - works with caching
- [ ] Autoptimize - CSS/JS don't break
- [ ] ACF (if used for FAQs) - compatible

### Themes
- [ ] Twenty Twenty-One - styles adapt
- [ ] Twenty Twenty-Two (FSE) - works
- [ ] Twenty Twenty-Three - works
- [ ] Popular commercial themes - test 2-3

---

## Documentation

- [ ] readme.txt complete and accurate
- [ ] INSTALLATION-AND-USAGE.md clear and helpful
- [ ] Code comments present and useful
- [ ] Inline documentation follows PHPDoc standards
- [ ] Examples provided for common use cases
- [ ] Troubleshooting section helpful

---

## Pre-Production Checklist

### Code Quality
- [ ] No PHP errors or warnings
- [ ] No JavaScript console errors
- [ ] No CSS validation errors (if strict)
- [ ] Code follows WordPress Coding Standards
- [ ] All functions prefixed correctly
- [ ] No hardcoded values where settings exist

### Testing
- [ ] All checklist items above passed
- [ ] Tested on staging environment
- [ ] Tested with real content
- [ ] Tested by non-developer (UX check)
- [ ] No known bugs

### Deployment
- [ ] Version number set correctly
- [ ] Changelog updated
- [ ] Assets optimized (if minifying)
- [ ] Backup created before deployment
- [ ] Deployment method documented

---

## Post-Deployment Monitoring

### First 24 Hours
- [ ] Check for PHP errors in logs
- [ ] Monitor JavaScript console errors
- [ ] Check Google Search Console for schema errors
- [ ] Verify page speed not impacted
- [ ] Collect initial user feedback

### First Week
- [ ] Monitor support requests
- [ ] Check FAQ engagement (if analytics set up)
- [ ] Verify schema showing in search results
- [ ] Test on additional browsers/devices
- [ ] Document any issues for next version

---

## Notes & Issues Log

Use this section to document any issues found during QA:

**Issue:** [Describe issue]  
**Severity:** [Critical/High/Medium/Low]  
**Steps to Reproduce:**  
1. [Step 1]
2. [Step 2]

**Expected Result:** [What should happen]  
**Actual Result:** [What actually happens]  
**Status:** [Open/In Progress/Resolved]  
**Resolution:** [How it was fixed]

---

## Sign-Off

- **QA Tester:** ___________________________
- **Date:** ___________________________
- **Status:** [ ] Pass [ ] Pass with Notes [ ] Fail
- **Notes:** ___________________________

---

*This checklist should be completed before deploying to production. Keep a copy with each release for documentation purposes.*
