<?php 

include __DIR__.'/../includes/navbar/navbar.php';
include __DIR__.'/../includes/img/img.php';
include __DIR__.'/../includes/footer/footer.php';

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <?php $title = 'MiProyectoSEO ° Herramientas y Metodología'; include_once __DIR__.'/../includes/header.php' ?>
    <link rel="stylesheet" href="<?= assetUrl('/assets/css/index-about.css') ?>">
</head>
<body>
    <main id="root">
        <?= Navbar() ?> 
            <section class="page-sect">
                <div class="page-hero-container">
                    <div class="page-hero-content">
                        <span class="page-welcome">¡Herramientas y Metodología de MiProyectoSEO!</span>
                        <h1 class="page-title">Herramientas</h1>
                        <p>En esta sección detallamos las plataformas, técnicas de análisis y metodologías que aplicamos para auditar, posicionar y optimizar tu sitio web en los motores de búsqueda.</p>
                    </div>
                </div>
            </section>    
            <section class="page-sect">
                <div class="page-container-content">
                    <div class="content-about">
                        <div class="content-box" id="seo-local">
                            <h2>SEO LOCAL Y VISIBILIDAD GEOGRÁFICA</h2>
                            <div class="subtopic">
                                <h3>¿Para qué sirve esta metodología?</h3>
                                <p>La gestión de perfiles de negocio locales permite a las empresas administrar su presencia destacada en resultados de búsqueda geográficos y mapas digitales.</p>
                            </div>
                            <div class="subtopic">
                                <?=Img('/assets/images/services/seo-local.svg')?>
                                <p>El posicionamiento SEO Local es determinante para dominar los resultados de búsqueda de proximidad y captar clientes en tu zona geográfica.</p>
                            </div>
                            <article class="page-list-content" style="margin-top: 30px;">
                                 <h3>Puntos clave de nuestra optimización local:</h3>
                                 <ul class="list-item">
                                     <li>
                                        <p><span class="change-color">Consistencia de datos (NAP):</span> Verificamos y estandarizamos Nombre, Dirección y Teléfono en todos los directorios y citaciones locales para consolidar la confianza de los motores de búsqueda.</p>
                                     </li>
                                     <li>
                                        <p><span class="change-color">Categorización estratégica:</span> Seleccionamos las categorías primarias y secundarias idóneas para que tu negocio sea indexado en las consultas con mayor intención transaccional.</p>
                                     </li>
                                     <li>
                                        <p><span class="change-color">Interacción y reputación orgánica:</span> Asesoramos en la gestión de respuestas profesionales a clientes para mejorar la interacción y la tasa de conversión local.</p>
                                     </li>
                                     <li>
                                        <p><span class="change-color">Palabras clave geolocalizadas:</span> Integramos términos geográficos en descripciones, servicios y productos dentro de tu ficha corporativa local.</p>
                                     </li>
                                     <li>
                                        <p><span class="change-color">Publicaciones y actualizaciones periódicas:</span> Mantenemos la actividad constante del perfil con publicaciones estratégicas, ofertas y novedades relevantes para el público local.</p>
                                     </li>
                                     <li>
                                        <p><span class="change-color">Sincronización web y mapas:</span> Conectamos tu ficha corporativa con tu sitio web optimizado, transmitiendo autoridad directa a tus páginas de destino.</p>
                                     </li>
                                     <li>
                                        <p><span class="change-color">Auditoría de citaciones y enlaces locales:</span> Limpiamos datos duplicados y generamos menciones de alta autoridad en ecosistemas locales.</p>
                                     </li>
                                 </ul>
                             </article>
                             <div class="subtopic">
                                 <h3>¿Por qué priorizar el SEO Local?</h3>
                                 <p>En resumen, una gran parte de las búsquedas actuales tienen intención local. Un perfil corporativo debidamente optimizado asegura que tu negocio sea la primera opción cuando usuarios cercanos busquen tus productos o servicios.</p>
                             </div>
                        </div>
                    </div>
                    <div class="content-about" id="auditoria-tecnica">
                        <div class="content-box">
                            <h2>AUDITORÍA SEO & ANÁLISIS TÉCNICO</h2>
                            <div class="subtopic">
                                <h3>¿Por qué es indispensable una auditoría técnica profunda?</h3>
                                <p>El análisis técnico permite detectar cuellos de botella invisibles que impiden a los rastreadores web interpretar e indexar eficazmente las páginas de tu sitio web.</p>
                            </div>
                            <div class="subtopic">
                                <?=Img('/assets/images/services/auditoria-tecnica.svg')?>
                                <h3>Colócate por encima de tu competencia:</h3>
                                <p>Un sitio web técnicamente impecable carga más rápido, ofrece mejor experiencia de usuario y recibe un trato preferencial en los algoritmos de clasificación.</p>
                            </div>
                            <article class="page-list-content" style="margin-top: 30px;">
                                 <h3>Áreas clave evaluadas en nuestra auditoría técnica:</h3>
                                 <h5>Aspectos evaluados exhaustivamente:</h5>
                                 <ul class="list-item">
                                     <li>
                                        <p><span class="change-color">Rastreabilidad e Indexabilidad:</span> Análisis de archivos robots.txt, sitemaps XML, directivas meta-robots y control de páginas huérfanas o redundantes.</p>
                                     </li>
                                     <li>
                                        <p><span class="change-color">Rendimiento Core Web Vitals:</span> Diagnóstico y optimización de métricas LCP, INP y CLS para garantizar velocidad de carga y estabilidad visual.</p>
                                     </li>
                                     <li>
                                        <p><span class="change-color">Arquitectura de URLs y Enlazado Interno:</span> Estructura lógica en silos temáticos para distribuir la autoridad interna hacia las páginas transaccionales prioritarias.</p>
                                     </li>
                                     <li>
                                        <p><span class="change-color">Datos Estructurados Schema.org:</span> Implementación de microformatos enriquecidos (Rich Snippets) para destacar con valoraciones, precios y FAQs directamente en las SERPs.</p>
                                     </li>
                                     <li>
                                        <p><span class="change-color">Optimización Móvil (Mobile-First):</span> Verificación de usabilidad y adaptabilidad móvil en todos los dispositivos y pantallas.</p>
                                     </li>
                                 </ul>
                             </article>
                            <div class="subtopic">
                                <h3>¿Qué beneficios inmediatos aporta la auditoría técnica?</h3>
                                <p>Permite priorizar las correcciones con mayor impacto en el rendimiento orgánico, eliminando errores críticos antes de invertir recursos en contenidos o campañas de enlaces.</p>
                            </div>
                        </div>
                        <div class="content-box" id="contenidos-keywords">
                            <h2>ESTRATEGIA DE CONTENIDOS & OPTIMIZACIÓN ON-PAGE</h2>
                            <div class="subtopic">
                                <h3>¿Cómo funciona la autoridad semántica?</h3>
                                <p>Los motores de búsqueda priorizan entregar el resultado más completo, fidedigno y relevante para cada consulta. Nuestro enfoque combina investigación de palabras clave con optimización semántica avanzada.</p>
                                <?=Img('/assets/images/services/contenidos-keywords.svg')?>
                            </div>
                            <article class="page-list-content" style="margin-top: 30px;">
                                 <h3>Pilares de nuestra estrategia de contenidos SEO:</h3>
                                 <h5>Factores determinantes para el éxito orgánico:</h5>
                                 <ul class="list-item">
                                     <li>
                                        <p><span class="change-color">Keyword Research exhaustivo:</span> Identificación de palabras clave transaccionales, informativas y de cola larga (Long Tail) con alta intención de compra.</p>
                                     </li>
                                     <li>
                                        <p><span class="change-color">Análisis de Intención de Búsqueda (Search Intent):</span> Adaptamos el formato y contenido de cada página al tipo de respuesta que el usuario espera encontrar.</p>
                                     </li>
                                     <li>
                                        <p><span class="change-color">Optimización de Metaetiquetas:</span> Títulos SEO persuasivos y metadescripciones optimizadas para maximizar el CTR (Click-Through Rate) en los resultados de búsqueda.</p>
                                     </li>
                                     <li>
                                        <p><span class="change-color">Directrices E-E-A-T:</span> Estructuración de contenidos que demuestran experiencia, pericia, autoridad y confiabilidad en tu sector.</p>
                                     </li>
                                     <li>
                                        <p><span class="change-color">Monitoreo continuo y actualización:</span> Seguimiento de rankings y actualización periódica de contenidos para mantener y defender las primeras posiciones.</p>
                                     </li>
                                 </ul>
                             </article>
                             <div class="subtopic">
                                 <h3>¿Por qué es esencial el contenido estratégico?</h3>
                                 <p>El contenido optimizado convierte visitantes casuales en clientes recurrentes, construyendo autoridad de marca y generando activos digitales permanentes para tu empresa.</p>
                             </div>
                        </div>
                    </div>
                </div>
            </section>
        <?= Footer() ?>
    </main>
</body>
</html>
