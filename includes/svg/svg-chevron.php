<?php
if(!function_exists('Chevron')) {

    function Chevron($name ="svg-chevron", $props = 'width="9" height="10"') {
        return '<svg class="'.$name.'" '.$props.' viewBox="0 0 8 10">
                <path d="M1.21523 9L6.11999 4.70833L1.21523 0.416659L-5.51971e-06 1.47999L3.68953 4.70833L-4.87461e-06 7.93667L1.21523 9Z" />
            </svg>';
    }
}