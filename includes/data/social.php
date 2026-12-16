<?php

$social = [
    [
        "name" => "Sitio Web",
        "Svg" => function ($name) {
            return '<svg width="18" height="18" viewBox="0 0 24 24" fill="none">
                <title>'.$name.'</title>
                <circle cx="12" cy="12" r="9" stroke="#E5E7EB" stroke-width="1.8"/>
                <path d="M3.6 9H20.4M3.6 15H20.4M12 3C14.5 5.6 15.8 8.7 15.8 12C15.8 15.3 14.5 18.4 12 21M12 3C9.5 5.6 8.2 8.7 8.2 12C8.2 15.3 9.5 18.4 12 21" stroke="#E5E7EB" stroke-width="1.6"/>
            </svg>';
        },
        "link" => "/"
    ],
    [
        "name" => "Servicios SEO",
        "Svg" => function ($name) {
            return '<svg width="18" height="18" viewBox="0 0 24 24" fill="none">
                <title>'.$name.'</title>
                <path d="M4 17L10 11L14 15L20 7" stroke="#E5E7EB" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M16 7H20V11" stroke="#E5E7EB" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>';
        },
        "link" => "/planes"
    ],
    [
        "name" => "Contacto",
        "Svg" => function ($name) {
            return '<svg width="18" height="18" viewBox="0 0 24 24" fill="none">
                <title>'.$name.'</title>
                <rect x="3" y="5" width="18" height="14" rx="2" stroke="#E5E7EB" stroke-width="1.8"/>
                <path d="M4 7L12 13L20 7" stroke="#E5E7EB" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>';
        },
        "link" => "/contacto"
    ]
];
