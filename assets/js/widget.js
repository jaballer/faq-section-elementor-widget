/**
 * FAQ Section Widget JavaScript
 *
 * Bootstrap 5 handles all accordion behavior automatically.
 * This file is kept minimal for future enhancements and Elementor integration.
 *
 * @package FAQ_Section_Elementor
 */

(function() {
    'use strict';

    /**
     * Initialize FAQ widgets
     * Bootstrap 5 automatically handles accordion functionality via data-bs-* attributes
     */
    function initFAQWidgets() {
        const widgets = document.querySelectorAll('.faq-section-elementor-wrapper');
        
        widgets.forEach(widget => {
            // Mark as initialized
            if (!widget.dataset.faqInitialized) {
                widget.dataset.faqInitialized = 'true';
                
                // Add any custom event listeners or enhancements here
                // Bootstrap 5 accordion events: show.bs.collapse, shown.bs.collapse, hide.bs.collapse, hidden.bs.collapse
            }
        });
    }

    /**
     * Initialize on DOM ready
     */
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initFAQWidgets);
    } else {
        initFAQWidgets();
    }

    /**
     * Elementor frontend support
     * Re-initialize when Elementor loads widgets (in editor preview)
     */
    if (typeof elementorFrontend !== 'undefined') {
        elementorFrontend.hooks.addAction('frontend/element_ready/faq-section-cpt.default', function($scope) {
            initFAQWidgets();
        });
    }

    /**
     * Expose global init function for dynamic content
     */
    window.initFAQWidgets = initFAQWidgets;

})();
