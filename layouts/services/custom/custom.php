<?php

function Custom() {
    include_once '../includes/data/box.php';
    return '
    <section class="section-custom" id="personalizadas">
    '.box("custom", 'class="gradient_purple large button"').'
    </section>';
}