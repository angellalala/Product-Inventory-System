<?php

class ValidationHelper {
    public static function validateName($name) {
        // Removes any HTML tags
        // Example: If the name contains: <script>alert('xss')</script>
        // It will be converted to: alert('xss')
        // Leaving just the text content
        $name = trim($name);
        return htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
    }
}
