<?php

function PackFeature(string $packName = '')
{
    $features = [
        'basico' => [
            'Optimización de Ficha Local',
            'Auditoría inicial de palabras clave',
            'Publicación mensual de novedades',
            'Reporte de rendimiento trimestral'
        ],
        'pro' => [
            'Todo lo del plan Básico',
            'Optimización de 3 categorías principales',
            'Optimización de autoridad y CTR',
            'SEO On-Page básico en tu web',
            'Reporte mensual con métricas de conversión'
        ],
        'enterprise' => [
            'Multi-ubicación (hasta 3 sucursales)',
            'Estrategia completa de linkbuilding local',
            'Monitorización y reportes de posicionamiento',
            'Soporte prioritario y asesor dedicado'
        ],
        'seo-local' => [
            'Optimización de presencia geográfica',
            'Consistencia NAP en directorios',
            'Reporte mensual de visibilidad local'
        ],
        'auditoria-tecnica' => [
            'Análisis de rastreo e indexabilidad',
            'Optimización Core Web Vitals',
            'Plan de correcciones priorizado'
        ],
        'contenidos-keywords' => [
            'Investigación de palabras clave',
            'Arquitectura semántica de contenidos',
            'Optimización de intención de búsqueda'
        ],
        'optimizacion-onpage' => [
            'Optimización de encabezados y metas',
            'Datos estructurados Schema.org',
            'Enlazado interno estratégico'
        ],
        'limpieza-enlaces' => [
            'Auditoría de perfil de enlaces',
            'Detección de enlaces tóxicos',
            'Recuperación y prevención algorítmica'
        ]
    ];

    $list = $features[$packName] ?? [];
    $container = '<ul class="list__features">';

    foreach ($list as $feature) {
        $container .= '
        <li class="featureItem">
            <svg width="13" height="10" viewBox="0 0 13 10" fill="none">
                <path d="M4.05258 7.14001L1.21741 4.30484L0 5.52225L4.05258 9.57483L12.41 1.21741L11.1926 0L4.05258 7.14001Z" fill="#34A87B" />
            </svg>
            <span>' . $feature . '</span>
        </li>';
    }

    $container .= '</ul>';
    return $container;
}
