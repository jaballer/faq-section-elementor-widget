<?php
/**
 * Helper functions
 *
 * @package FAQ_Section_Elementor
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Parse comma-separated IDs into array of integers
 *
 * @param string $ids Comma-separated IDs.
 * @return array Array of integers.
 */
function faq_section_elementor_parse_ids($ids) {
    if (empty($ids)) {
        return array();
    }

    // Split by comma
    $ids = explode(',', $ids);
    
    // Clean and convert to integers
    $ids = array_map('trim', $ids);
    $ids = array_map('absint', $ids);
    
    // Remove zeros
    $ids = array_filter($ids);
    
    return array_values($ids);
}

/**
 * Parse comma-separated term slugs into array
 *
 * @param string $terms Comma-separated term slugs.
 * @return array Array of sanitized term slugs.
 */
function faq_section_elementor_parse_terms($terms) {
    if (empty($terms)) {
        return array();
    }

    // Split by comma
    $terms = explode(',', $terms);
    
    // Clean and sanitize
    $terms = array_map('trim', $terms);
    $terms = array_map('sanitize_text_field', $terms);
    
    // Remove empty values
    $terms = array_filter($terms);
    
    return array_values($terms);
}

/**
 * Normalize whitespace in text
 *
 * @param string $text Text to normalize.
 * @return string Normalized text.
 */
function faq_section_elementor_normalize_whitespace($text) {
    // Replace multiple spaces/newlines with single space
    $text = preg_replace('/\s+/', ' ', $text);
    
    // Trim
    $text = trim($text);
    
    return $text;
}

/**
 * Safely truncate text to a maximum length
 *
 * @param string $text Text to truncate.
 * @param int $max_length Maximum length.
 * @param string $suffix Suffix to append if truncated.
 * @return string Truncated text.
 */
function faq_section_elementor_truncate_text($text, $max_length = 5000, $suffix = '...') {
    if (strlen($text) <= $max_length) {
        return $text;
    }

    // Truncate to max length
    $text = substr($text, 0, $max_length);
    
    // Try to truncate at last space
    $last_space = strrpos($text, ' ');
    if ($last_space !== false && $last_space > ($max_length * 0.8)) {
        $text = substr($text, 0, $last_space);
    }
    
    return $text . $suffix;
}
