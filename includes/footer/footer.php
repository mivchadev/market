<?php

function Footer()
{
  include __DIR__ . "/../../includes/data/social.php";
  include __DIR__ . "/../img/img.php";
  include __DIR__ . "/../button/button.php";

  $link_services = "/planes#";

  $list = [
    "services" => [
      ["name" => "Posicionamiento SEO Local", "go" => $link_services . "seo-local"],
      ["name" => "Auditoría SEO & Análisis Técnico", "go" => $link_services . "auditoria-tecnica"],
      ["name" => "Estrategia de Contenidos & Keywords", "go" => $link_services . "contenidos-keywords"],
      ["name" => "Optimización On-Page", "go" => $link_services . "optimizacion-onpage"],
      [
        "name" => "Limpieza de Enlaces & Penalizaciones",
        "go" => $link_services . "limpieza-enlaces",
      ],
      [
        "name" => "Consultoría SEO Personalizada",
        "go" => $link_services . "personalizadas",
      ],
    ],
    "mi-proyecto" => [
      ["name" => "Nosotros", "go" => "/nosotros"],
      [
        "name" => "Preguntas Frecuentes",
        "go" => "/nosotros#preguntas",
      ],
      ["name" => "Herramientas", "go" => "/herramientas"],
      [
        "name" => "Términos y Condiciones",
        "go" => "/terminos-y-condiciones",
      ],
      ["name" => "Area de Clientes", "go" => "/area-clientes"],
    ],
  ];

  function CreateList($list, $type)
  {
    $title = $type == "services" ? "Servicios" : "MiProyectoSEO";

    $listSelect = $list[$type];

    $content = "";

    foreach ($listSelect as $item) {
      $content .=
        '
                <li class="item">
                    <a class="link" href="' .
        $item["go"] .
        '">
                        ' .
        $item["name"] .
        '
                    </a>
                </li>
            ';
    }

    return '
        <div class="footer__container-list">
            <h1>' .
      $title .
      '</h1>
            <ul class="list">
                    ' .
      $content .
      '
            </ul>
        </div>

        ';
  }

  function CreateIconSocial($social)
  {
    $content = "";

    foreach ($social as $item) {
      $content .= Button(
        $item["link"],
        $item["Svg"]($item["name"]),
        'class="button"',
      );
    }

    return $content;
  }

  return '
        <footer class="footer">
            <div class="container">
                <div class="footer__about">
                    ' .
    Img("/assets/images/icon/logo-name.svg", 'width="184"') .
    '
                    <p>Agencia de Marketing Digital especializada en posicionamiento SEO, optimización técnica y visibilidad orgánica en motores de búsqueda.</p>
                    <div class="social">
                    ' .
    CreateIconSocial($social) .
    '
                    </div>
                    <div class="footer_aditional">
                        <div>
                            <span>Correo</span>
                            <span>info@miproyectoseo.com</span>
                        </div>
                    </div>
                    <span>Copyright © 2026 MiProyectoSEO</span>
                    </div>
                    ' .
    CreateList($list, "services") .
    '
                    ' .
    CreateList($list, "mi-proyecto") .
    '
                    <div style="display:flex;flex-direction:column;gap:12px;">
                    ' .
    Img(
      "/assets/images/home/compra-segura.svg",
      'width="184" style="object-fit:contain;"',
    ) .
    '
                    </div>
            </div>
        </footer>
    ';
}
