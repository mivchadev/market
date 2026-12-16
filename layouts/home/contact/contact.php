<?php

function Contact() {

    return '
        <section class="contact">
            <div class="container">
                <div class="ellipses">
                    '.Img("/assets/images/home/ellipses-blue-decorative.webp").'
                    '.Img("/assets/images/home/ellipses-blue-large-decorative.webp").'
                </div>
                <article class="content">
                    <h1>Obtén consulta técnica gratuita con nosotros​</h1>
                    <p>Toma acción y agenda una llamada personalizada con nosotros, donde te haremos un estudio personalizado sobre tus necesidades en comunicación digital.</p>
                    '.Button("/contacto", "Contactar Ahora".Chevron(), 'class="gradient_purple large"').'
                </article>
                <div class="image">
                    '.Img("/assets/images/home/headphone.webp").'
                </div>
            </div>
        </section>
    ';
}