<?php
/**
 * Shared brand colors for transactional email chrome.
 * Use `require` (not require_once) so vars are set in the including scope.
 */
$brandAccentColor = (isset($brandAccentColor) && is_string($brandAccentColor) && $brandAccentColor !== '')
    ? $brandAccentColor
    : (function_exists('get_brand_button_color') ? get_brand_button_color() : '#337722');
$brandPrimaryColor = (isset($brandPrimaryColor) && is_string($brandPrimaryColor) && $brandPrimaryColor !== '')
    ? $brandPrimaryColor
    : (function_exists('get_brand_primary_color') ? get_brand_primary_color() : '#185E08');
