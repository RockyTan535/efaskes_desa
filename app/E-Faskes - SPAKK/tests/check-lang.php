<?php

$files = array_merge(
    glob(__DIR__.'/lang/*/*.php') ?: [],
    glob(__DIR__.'/resources/lang/*/*.php') ?: []
);

if (! $files) {
    echo "No lang files found.".PHP_EOL;
}

foreach ($files as $f) {
    $result = include $f;
    echo $f.PHP_EOL;
    echo '  returns: '.gettype($result).PHP_EOL;
    echo '  size: '.filesize($f).' bytes, first bytes: '.bin2hex(substr(file_get_contents($f), 0, 8)).PHP_EOL;
}