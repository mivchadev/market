<?php 

function Home() {
    return '
        <section class="home">
            <div class="home__container">
                <div class="home-back-decorative" aria-hidden="true">
                    <canvas class="home-particles" id="services-particles"></canvas>
                    <div class="one-part">
                        '.Img("/assets/images/home-services/seo-local.svg").'
                        '.Img("/assets/images/home-services/onpage.svg").'
                    </div>
                    <div class="two-part">
                        '.Img("/assets/images/home-services/contenidos.svg").'
                        '.Img("/assets/images/home-services/auditoria.svg").'
                    </div>
                </div>
                <header class="home__title">
                    '.Offer(false).'
                    <h1><span>Explora Nuestros</span> <span>Servicios de SEO</span></h1>
                    <p>Descubre nuestros planes integrales para optimizar tu presencia y visibilidad en los motores de búsqueda.</p>
                </header>
            </div>
        </section>
    ';
}
