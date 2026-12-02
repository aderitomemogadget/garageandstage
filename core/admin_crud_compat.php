<?php
if (isset($_SERVER['SCRIPT_FILENAME']) && realpath($_SERVER['SCRIPT_FILENAME']) === __FILE__) exit;
if (!defined('dumpacache')) define('dumpacache', defined('dumpcache') ? dumpcache : time());
if (!defined('EDITOR') && is_dir(__DIR__.'/../admin/editor/ckeditor_4_5_1')) define('EDITOR', 'ckeditor_4_5_1');
// Optional legacy sitemap/feed hooks must not interrupt an already saved record.
if (!function_exists('migration_optional_cron')) {
    function migration_optional_cron($command) {
        if (!preg_match('~^php\s+(.+/crons/(gera_(?:sitemap|rss)\.php))\s*>\s*/dev/null\s*&\s*$~D', $command, $job)) { return false; }
        $script = realpath($job[1]);
        if (!$script || dirname($script) !== realpath(__DIR__.'/../crons')) { return false; }
        if (function_exists('exec')) { exec($command); return true; }
        // A root-managed worker may consume these fixed job names as the site's user.
        $queue = dirname(__DIR__, 2).'/private/admin-cache-jobs';
        if (!is_dir($queue) || !is_writable($queue)) { return false; }
        return file_put_contents($queue.'/'.$job[2].'.pending', (string)time(), LOCK_EX) !== false;
    }
}
