<?php
if(!function_exists('Offer')) {

    function Offer($addImage = true) {
        include __DIR__.'/../img/img.php';
    
        $style = '
        <style>
            .offer {
                --color-border-offer: var(--color-purple);
                margin-bottom: 12px;
                padding-right: 10px;
                max-width: 350px;
                height: 30px;
                display: flex;
                align-items: center;
                background-color: var(--color-box);
                border: 1px solid var(--color-box-border);
                border-radius: 25px;
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
                cursor: pointer;
                position: relative;
                transition: border-color var(--transition-one), background-color var(--transition-one);
            }
            
            .offer:hover {
                border-color: var(--color-purple-light);
                background-color: var(--color-box-pack);
                transition: border-color var(--transition-one), background-color var(--transition-one);
            }
    
            .offer:hover .off-chevron {
                transform: translate(2px, -50%);
                transition: transform var(--transition-two);
            }
            
            .offer .off-title {
                padding: 0 10px;
                display: flex;
                align-items: center;
                height: 100%;
                border-radius: 25px;
                background: var(--color-border-offer);
                font-size: var(--text-size-smaller);
                color: var(--white);
            }
            
            .offer .off-hour {
                margin-left: 8px;
                font-size: var(--text-size-smaller);
                color: var(--color-text-sure);
            }
            
            .offer .off-chevron {
                top: 50%;
                right: -12px;
                border-radius: 25px;
                position: absolute;
                transform: translateY(-50%);
                transition: transform var(--transition-two);
            }
            </style>';
    
        return '
            '.$style.'
            <a href="/planes" class="offer">
                <span class="off-title">Obtén 10% de descuento</span>
                <span class="off-hour">Disponible 00:00:00</span>
                '.($addImage ? Img("/assets/images/home-services/chevron.svg", 'class="off-chevron"') : "").'
            </a>
        ';
    }
}
