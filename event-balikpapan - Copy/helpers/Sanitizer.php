<?php
class Sanitizer {
    // 1. text() - Basic sanitization
    public static function text($input) {
        return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
    }

    // 2. phone($value) - Format +62-XXX-XXXX-XXXX
    public static function phone($value) {
        $cleaned = preg_replace('/[^0-9]/', '', $value);
        if (substr($cleaned, 0, 1) === '0') {
            $cleaned = '62' . substr($cleaned, 1);
        }
        if (strlen($cleaned) >= 10) {
            return '+62-' . substr($cleaned, 2, 3) . '-' . substr($cleaned, 5, 4) . '-' . substr($cleaned, 9);
        }
        return $cleaned;
    }

    // 3. name($value) - Capitalize, hapus angka/special chars
    public static function name($value) {
        $cleaned = preg_replace('/[^a-zA-Z\s]/', '', $value);
        return ucwords(strtolower(trim($cleaned)));
    }

    // 4. alphanumeric($value) - Only letters & numbers
    public static function alphanumeric($value) {
        return preg_replace('/[^a-zA-Z0-9]/', '', $value);
    }
}
?>