/**
 * FAQ Section Widget JavaScript
 *
 * @package FAQ_Section_Elementor
 */

(function() {
    'use strict';

    /**
     * FAQ Accordion Class
     */
    class FAQAccordion {
        /**
         * Constructor
         *
         * @param {HTMLElement} wrapper Widget wrapper element
         */
        constructor(wrapper) {
            this.wrapper = wrapper;
            this.accordion = wrapper.querySelector('.faq-accordion');
            
            if (!this.accordion) {
                return;
            }

            // Get settings from data attributes
            this.allowMultiple = wrapper.getAttribute('data-allow-multiple') === 'yes';
            this.initiallyOpen = wrapper.getAttribute('data-initially-open');
            this.openIndex = parseInt(wrapper.getAttribute('data-open-index'), 10) || 0;

            // Get all items
            this.items = Array.from(this.accordion.querySelectorAll('.faq-item'));
            this.buttons = Array.from(this.accordion.querySelectorAll('.faq-question'));
            this.panels = Array.from(this.accordion.querySelectorAll('.faq-answer'));

            // Initialize
            this.init();
        }

        /**
         * Initialize accordion
         */
        init() {
            // Attach event listeners
            this.attachEvents();

            // Set initially open items
            this.setInitiallyOpen();
        }

        /**
         * Attach event listeners
         */
        attachEvents() {
            // Use event delegation on the accordion container
            this.accordion.addEventListener('click', (e) => {
                const button = e.target.closest('.faq-question');
                if (button) {
                    this.toggleItem(button);
                }
            });

            // Keyboard support (Enter/Space already handled by button element)
            // But we can add Arrow key navigation
            this.accordion.addEventListener('keydown', (e) => {
                const button = e.target.closest('.faq-question');
                if (!button) {
                    return;
                }

                const currentIndex = this.buttons.indexOf(button);

                switch (e.key) {
                    case 'ArrowDown':
                        e.preventDefault();
                        this.focusButton(currentIndex + 1);
                        break;
                    case 'ArrowUp':
                        e.preventDefault();
                        this.focusButton(currentIndex - 1);
                        break;
                    case 'Home':
                        e.preventDefault();
                        this.focusButton(0);
                        break;
                    case 'End':
                        e.preventDefault();
                        this.focusButton(this.buttons.length - 1);
                        break;
                }
            });
        }

        /**
         * Focus a button by index
         *
         * @param {number} index Button index
         */
        focusButton(index) {
            if (index < 0) {
                index = this.buttons.length - 1;
            } else if (index >= this.buttons.length) {
                index = 0;
            }

            if (this.buttons[index]) {
                this.buttons[index].focus();
            }
        }

        /**
         * Toggle an accordion item
         *
         * @param {HTMLElement} button Button element
         */
        toggleItem(button) {
            const isExpanded = button.getAttribute('aria-expanded') === 'true';
            const panelId = button.getAttribute('aria-controls');
            const panel = document.getElementById(panelId);

            if (!panel) {
                return;
            }

            if (isExpanded) {
                // Collapse
                this.collapseItem(button, panel);
            } else {
                // If not allowing multiple, close all others first
                if (!this.allowMultiple) {
                    this.collapseAll();
                }
                // Expand
                this.expandItem(button, panel);
            }
        }

        /**
         * Expand an item
         *
         * @param {HTMLElement} button Button element
         * @param {HTMLElement} panel Panel element
         */
        expandItem(button, panel) {
            button.setAttribute('aria-expanded', 'true');
            panel.removeAttribute('hidden');
        }

        /**
         * Collapse an item
         *
         * @param {HTMLElement} button Button element
         * @param {HTMLElement} panel Panel element
         */
        collapseItem(button, panel) {
            button.setAttribute('aria-expanded', 'false');
            panel.setAttribute('hidden', '');
        }

        /**
         * Collapse all items
         */
        collapseAll() {
            this.buttons.forEach((button, index) => {
                this.collapseItem(button, this.panels[index]);
            });
        }

        /**
         * Set initially open items based on settings
         */
        setInitiallyOpen() {
            if (this.initiallyOpen === 'first' && this.buttons.length > 0) {
                this.expandItem(this.buttons[0], this.panels[0]);
            } else if (this.initiallyOpen === 'index') {
                const index = Math.max(0, Math.min(this.openIndex, this.buttons.length - 1));
                if (this.buttons[index]) {
                    this.expandItem(this.buttons[index], this.panels[index]);
                }
            }
        }
    }

    /**
     * Initialize all FAQ accordions on the page
     */
    function initFAQAccordions() {
        const wrappers = document.querySelectorAll('.faq-section-elementor-wrapper');
        wrappers.forEach(wrapper => {
            // Check if already initialized
            if (wrapper.dataset.faqInitialized) {
                return;
            }
            
            new FAQAccordion(wrapper);
            wrapper.dataset.faqInitialized = 'true';
        });
    }

    /**
     * Initialize on DOM ready
     */
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initFAQAccordions);
    } else {
        initFAQAccordions();
    }

    /**
     * Elementor frontend support
     * Re-initialize when Elementor loads widgets (in editor preview)
     */
    if (typeof elementorFrontend !== 'undefined') {
        elementorFrontend.hooks.addAction('frontend/element_ready/faq-section-cpt.default', function($scope) {
            const wrapper = $scope[0].querySelector('.faq-section-elementor-wrapper');
            if (wrapper && !wrapper.dataset.faqInitialized) {
                new FAQAccordion(wrapper);
                wrapper.dataset.faqInitialized = 'true';
            }
        });
    }

    /**
     * Handle dynamic content loading (AJAX, infinite scroll, etc.)
     * Expose global init function
     */
    window.initFAQAccordions = initFAQAccordions;

})();
