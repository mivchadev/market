<?php

if(!function_exists('Img')) {
    function Img($src, $props = "") {
        $fullPath = __DIR__ . '/../..' . $src;
        $versionedSrc = (strpos($src, '/') === 0 && file_exists($fullPath))
            ? $src . '?v=' . filemtime($fullPath)
            : $src;
        return "<img src='$versionedSrc' $props loading='lazy' alt='MiProyectoSEO - Servicios SEO'/>";
    }
}
