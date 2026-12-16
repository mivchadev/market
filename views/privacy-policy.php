<?php 

$actualizacion = '13/12/2026';

include __DIR__.'/../includes/navbar/navbar.php';
include __DIR__.'/../includes/footer/footer.php';

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <?php $title = 'MiProyectoSEO ° Legal'; include_once __DIR__.'/../includes/header.php' ?>
    <link rel="stylesheet" href="<?= assetUrl('/assets/css/index-about.css') ?>">
</head>
<body>
    <main id="root">
        <?= Navbar() ?> 
            <section class="page-sect">
                <div class="page-hero-container">
                    <div class="page-hero-content">
                        <span class="page-welcome">¡Parte legal de MiProyectoSEO!</span>
                        <h1 class="page-title">Términos y Condiciones</h1>
                        <p>Por favor, revisa nuestros Términos y Condiciones antes de utilizar nuestros servicios. Al hacer uso de nuestro sitio, aceptas los términos establecidos en este documento.</p>
                    </div>
                </div>
            </section>    
            <section class="page-sect">
                <div class="page-container-content">
                    <div class="content-about">
                        <div class="content-box">
                            <h2>Política de Privacidad</h2>
                            <h5 class="date">Última actualización <?=$actualizacion?></h5>
                            <p>La presente Política de Privacidad establece los términos en que MiProyectoSEO usa y protege la información que es proporcionada por sus usuarios al momento de utilizar su sitio web.</p>
                            <p>Esta compañía está comprometida con la seguridad de los datos de sus usuarios.</p>
                            <p>Cuando le pedimos llenar los campos de información personal con la cual usted pueda ser identificado, lo hacemos asegurando que sólo se emplea de acuerdo con los términos de este documento.</p>
                            <p>La Política de Privacidad puede cambiar con el tiempo o ser actualizada por lo que le recomendamos y enfatizamos revisar continuamente esta página para asegurarse que está de acuerdo con dichos cambios.</p>
                        </div>
                        <div class="content-box" id="warranty">
                            <h2>Políticas de Garantía</h2>
                            <div class="subtopic">
                                <h3>Servicios SEO y Marketing Digital por 1 Mes</h3>
                                <p>En MiProyectoSEO, comprendemos la importancia de ofrecer servicios SEO y de marketing digital efectivos que impulsen el crecimiento y el éxito de tu negocio. Por esta razón, respaldamos nuestra calidad con una garantía de satisfacción de 1 mes para nuestros servicios de optimización. Nuestro compromiso es garantizar mejoras medibles y una experiencia positiva para nuestros clientes.</p>
                            </div>
                            <article class="page-list-content" style="margin-top: 30px;">
                                <h3>Alcance de la Garantía:</h3>
                                <h4>Consultoría Estratégica Personalizada:</h4>
                                 <ul class="list-item">
                                     <li>
                                        <p>Nuestro equipo de expertos se compromete a proporcionar una consultoría estratégica adaptada a las necesidades y objetivos específicos de tu empresa. Si no estás satisfecho con la estrategia propuesta o implementada en el primer mes, revisaremos y ajustaremos la estrategia de manera gratuita.</p>
                                     </li>
                                 </ul>
                                 <h4>Ejecución de Estrategias SEO:</h4>
                                 <ul class="list-item">
                                     <li>
                                        <p>Garantizamos la ejecución eficaz de optimizaciones técnicas y de contenido diseñadas para aumentar el tráfico orgánico, la visibilidad y el compromiso en línea. Si durante el primer mes no se observa un progreso medible en estos aspectos, realizaremos modificaciones y ajustes sin costo adicional.</p>
                                     </li>
                                 </ul>
                                 <h4>Optimización de Contenido y Arquitectura Web:</h4>
                                 <ul class="list-item">
                                     <li>
                                        <p>Nos comprometemos a mejorar y optimizar el contenido existente o a estructurar nuevo contenido que responda a la intención de búsqueda de tu audiencia. Si el contenido no alcanza los estándares técnicos o editoriales deseados, realizaremos las correcciones necesarias durante el período de garantía.</p>
                                     </li>
                                 </ul>
                                 <h4>Procedimiento para hacer valer la Garantía:</h4>
                                 <ul class="list-item">
                                     <li>
                                        <p>Comunícate con nuestro equipo de soporte dentro de los 30 días posteriores al inicio de nuestros servicios, detallando las áreas específicas que consideras que no cumplen con tus expectativas.</p>
                                     </li>
                                     <li>
                                        <p>Evaluaremos exhaustivamente tu requerimiento y elaboraremos un plan de acción correctivo detallado para abordar las áreas mencionadas, garantizando mejoras concretas y medibles.</p>
                                     </li>
                                 </ul>
                                 <h4>Condiciones y Términos:</h4>
                                 <ul class="list-item">
                                     <li>
                                         <p>La garantía de 1 mes comienza desde el inicio formal de nuestros servicios SEO contratados.</p>
                                        </li>
                                        <li>
                                        <p>No se aplicará la garantía en casos de modificaciones no coordinadas en el sitio web por parte de terceros posteriores a su implementación.</p>
                                     </li>
                                     <li>
                                        <p>Nos reservamos el derecho de finalizar la garantía si se evidencia un uso inadecuado o abuso de nuestros servicios.</p>
                                     </li>
                                 </ul>
                                </article>
                                <div class="subtopic">
                                    <p>En MiProyectoSEO, nos esforzamos por brindar resultados sobresalientes y nos comprometemos a trabajar de manera colaborativa para asegurar que obtengas el máximo valor de nuestros servicios SEO.</p>
                                    <p>Por favor, no dudes en contactarnos si necesitas hacer valer esta garantía o si tienes alguna otra consulta relacionada con nuestros servicios.</p>
                                </div>
                                <img width="280px" height="280" src="/assets/images/services/warranty.png" alt="Garantía de satisfacción 1 mes MiProyectoSEO">
                        </div>
                        <div class="content-box">
                            <h2>Información que es recogida</h2>
                            <p>Nuestro sitio web podrá recoger <span class="change-color">información personal</span> por ejemplo: Nombre, información de contacto como su dirección de correo electrónica e información de facturación.</p>
                            <p>Así mismo cuando sea necesario podrá ser requerida información específica para procesar algún pedido o realizar una entrega o facturación.</p>
                            <div class="subtopic">
                                <h3>Uso de la información recogida</h3>
                                <p>Nuestro sitio web emplea la información con <span class="change-color">el fin de proporcionar el mejor servicio posible</span>, particularmente para mantener un registro de usuarios, pedidos y optimizar nuestros servicios profesionales.</p>
                                <p>Es posible que sean enviados correos electrónicos periódicamente a través de nuestro sitio con actualizaciones técnicas, nuevos servicios y recomendaciones SEO relevantes para su sitio web. Estos correos podrán ser cancelados en cualquier momento.</p>
                            </div>
                        </div>
                        <div class="content-box" id="cookies">
                            <h2>Cookies</h2>
                            <p>Una <span class="change-color">cookie</span> se refiere a un fichero que es enviado con la finalidad de solicitar permiso para almacenarse en su ordenador. Al aceptar dicho fichero, se crea la cookie para analizar el tráfico web y facilitar las visitas recurrentes.</p>
                            <p>Otra función que tienen las cookies es permitir a las webs reconocerle individualmente y brindarle una experiencia personalizada.</p>
                            <p>Nuestro sitio web emplea las cookies para poder identificar las páginas que son visitadas y su frecuencia. Esta información es empleada únicamente para análisis estadístico y después se elimina permanentemente.</p>
                            <p>Usted puede <span class="change-color">eliminar las cookies</span> en cualquier momento desde su navegador. Las cookies no dan acceso a información personal de su ordenador, salvo que usted decida proporcionarla directamente.</p>
                            <p><span class="change-color">Usted puede aceptar o rechazar el uso de cookies</span> en cualquier momento configurando las opciones de su navegador.</p>
                        </div>
                        <div class="content-box">
                            <h2>Enlaces a Terceros</h2>
                            <p>Este sitio web pudiera contener <span class="change-color">enlaces a otros sitios</span> que pudieran ser de su interés. Una vez que usted haga clic en estos enlaces y abandone nuestra página, no tenemos control sobre el sitio redirigido y por tanto no somos responsables de sus términos ni de la protección de sus datos en dichos sitios terceros.</p>
                            <p>Dichos sitios están sujetos a sus propias políticas de privacidad, por lo cual es recomendable que las consulte.</p>
                        </div>
                        <div class="content-box">
                            <h2>Control de su información personal</h2>
                            <p>En cualquier momento <span class="change-color">usted puede restringir la recopilación o el uso de la información personal</span> proporcionada a nuestro sitio web.</p>
                            <p>Esta compañía no venderá, cederá ni distribuirá la información personal recopilada sin su consentimiento, salvo que sea requerido por una orden judicial competente.</p>
                            <p>MiProyectoSEO se reserva el derecho de cambiar los términos de la presente Política de Privacidad en cualquier momento.</p>
                        </div>
                    </div>
                </div>
            </section>
        <?= Footer() ?>
    </main>
</body>
</html>
