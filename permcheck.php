<?php
header('Content-Type: text/plain; charset=utf-8');
$d = __DIR__ . '/data';
$u = '/app/user_data';
function info($p) {
    if (!file_exists($p)) return 'none';
    clearstatcache();
    return 'perm=' . substr(sprintf('%o', fileperms($p)), -4) . ' owner=' . fileowner($p) . ' writable=' . (is_writable($p) ? 'yes' : 'no');
}
echo 'php_uid=' . (function_exists('posix_geteuid') ? posix_geteuid() : 'unknown') . "\n";
echo 'app=' . __DIR__ . ' ' . info(__DIR__) . "\n";
echo 'data before: ' . info($d) . "\n";
echo 'chmod 707: ' . (@chmod($d, 0707) ? 'ok' : 'fail') . "\n";
echo 'data after: ' . info($d) . "\n";
echo 'user_data: ' . info($u) . "\n";
