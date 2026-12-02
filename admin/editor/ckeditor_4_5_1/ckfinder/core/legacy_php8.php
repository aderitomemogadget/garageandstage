<?php
// Small compatibility helpers for call sites previously supported by PHP 5.
if (!function_exists('migration_count')) {
    function migration_count($value, $mode = COUNT_NORMAL) { return count(is_countable($value) ? $value : (array)$value, $mode); }
    function migration_each(&$array) {
        if (!is_array($array)) { return false; }
        $key = key($array); if ($key === null) { return false; }
        $value = current($array); next($array);
        return array(1 => $value, 'value' => $value, 0 => $key, 'key' => $key);
    }
    function migration_magic_quotes_gpc() { return false; }
    function migration_magic_quotes_runtime() { return false; }
    function migration_fread($stream, $length) { return is_resource($stream) && $length > 0 ? fread($stream, $length) : false; }
    function migration_set_magic_quotes_runtime($value) { return false; }
    function migration_implode($first, $second = null) {
        if (func_num_args() === 1) { return implode((array)$first); }
        return is_array($first) ? implode((string)$second, $first) : implode((string)$first, (array)$second);
    }
    function migration_in_array($needle, $haystack, $strict = false) { return in_array($needle, (array)$haystack, $strict); }
    function migration_array_key_exists($key, $array) { return array_key_exists($key, (array)$array); }
    function migration_split($pattern, $subject, $limit = -1) { return preg_split('~' . str_replace('~', '\\~', $pattern) . '~', (string)$subject, $limit > 0 ? $limit : -1); }
    function migration_spliti($pattern, $subject, $limit = -1) { return preg_split('~' . str_replace('~', '\\~', $pattern) . '~i', (string)$subject, $limit > 0 ? $limit : -1); }
    function migration_ereg($pattern, $subject, &$matches = null) { $n = preg_match('~' . str_replace('~', '\\~', $pattern) . '~', (string)$subject, $m); $matches = $m; return $n ? max(1, strlen($m[0])) : false; }
    function migration_eregi($pattern, $subject, &$matches = null) { $n = preg_match('~' . str_replace('~', '\\~', $pattern) . '~i', (string)$subject, $m); $matches = $m; return $n ? max(1, strlen($m[0])) : false; }
    function migration_ereg_replace($pattern, $replacement, $subject) { return preg_replace('~' . str_replace('~', '\\~', $pattern) . '~', $replacement, (string)$subject); }
    function migration_eregi_replace($pattern, $replacement, $subject) { return preg_replace('~' . str_replace('~', '\\~', $pattern) . '~i', $replacement, (string)$subject); }
}
