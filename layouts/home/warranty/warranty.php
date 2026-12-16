<?php

function Warranty(){

    return '
        <style>
            section.warranty {
                padding-top: 30px;
                padding-bottom: 100px;
                width: 100%;
                display: flex;
                align-items: center;
                justify-content: center;
            }

            section.warranty a {
                font-size: var(--text-size-small);
            }
        </style>
        <section class="warranty">
            '.Box("warranty").'
        </section>
    ';
}
