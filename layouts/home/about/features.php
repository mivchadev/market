<?php

include './includes/svg/svg-features.php';

function Features() {
    
    $contentItem = [
        [
            "title" => "Auditoría SEO Integral", 
            "description" => "Diagnóstico técnico profundo de tu sitio web para identificar y resolver factores que limitan tu visibilidad.", 
            "Svg" => Group()
        ], 
        [
            "title" => "Optimización On-Page", 
            "description" => "Mejora de arquitectura, etiquetas, velocidad de carga y relevancia semántica para captar tráfico cualificado.", 
            "Svg" => Star() 
        ], 
        [
            "title" => "Posicionamiento Orgánico", 
            "description" => "Escala a las primeras posiciones de los buscadores con estrategias avanzadas de palabras clave y contenidos.", 
            "Svg" => Crown() 
        ], 
        [
            "title" => "SEO Local Avanzado", 
            "description" => "Visibilidad geolocalizada en mapas digitales y directorios locales para dominar el mercado de tu sector.", 
            "Svg" => World() 
        ] 
     ]; 

    function Item ($contentItem) {

        $content = "";

        foreach ($contentItem as $props) {
            $content .= '
            <div class="item">

                <header class="features__title">

                    '.$props["Svg"].'
                    <h2>'.$props["title"].'</h2>

                </header>

                <p>'.$props["description"].'</p>

            </div>';
        }

        return $content;
    }

    return '
        <article class="box-features">
            '.Item($contentItem).'
        </article>
    ';
}
