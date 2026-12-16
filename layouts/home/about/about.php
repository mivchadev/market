<?php
function About() {
    include "./layouts/home/about/features.php";
    return '
        <section class="about">
            <div class="container">
                <div class="ellipse-blue-home"></div>
                <div class="image">
                    '.Img("/assets/images/home/stars.png").'
                </div>
                <div class="content">
                    <header class="title">
                        <h1><span>Razones para Elegir</span> <span>Nuestro Servicio</span> </h1>
                        <p>Nuestro equipo de consultores SEO te ayuda a escalar posiciones en los principales motores de búsqueda de forma sostenible. Ofrecemos auditorías técnicas exhaustivas, optimización continua y planes estratégicos a medida.</p>
                        '.Button("/planes", "Explorar Servicios".Chevron(), 'class="gradient_purple large btn"').'
                    </header>

                    '.Features().'

                </div>
            </div>
        </section>
    ';
}
