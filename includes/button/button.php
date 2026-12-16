<?php

if(!function_exists('Button')) {
    function Button($href, $html = "", $props = "", $type = "a") {
    
        return '
            <'.$type.' href="'.$href.'" '.$props.' data-link>
                '.$html.'
            </'.$type.'>
        ';
    
    }
}