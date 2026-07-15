<?php

function cache_start($cacheFile, $cacheTime = 60)
{
    if (file_exists($cacheFile) && (time() - filemtime($cacheFile)) < $cacheTime) {
        readfile($cacheFile);
        exit;
    }

    if (!is_dir(dirname($cacheFile))) {
        mkdir(dirname($cacheFile), 0755, true);
    }

    ob_start();
}

function cache_end($cacheFile)
{
    $content = ob_get_clean();
    file_put_contents($cacheFile, $content);
    echo $content;
}

function set_cache_headers($seconds = 60)
{
    header('Cache-Control: public, max-age=' . intval($seconds));
    header('Expires: ' . gmdate('D, d M Y H:i:s', time() + $seconds) . ' GMT');
}
