<?php

function Navbar()
{
  include __DIR__ . "/../img/img.php";
  include __DIR__ . "/../button/button.php";
  include __DIR__ . "/../svg/svg-chevron.php";

  $logoPath = "/assets/images/icon/logo.svg";
  $logoFull = __DIR__ . "/../.." . $logoPath;
  $imageLogo = file_exists($logoFull) ? $logoPath . "?v=" . filemtime($logoFull) : $logoPath;

  $currentPath = parse_url($_SERVER["REQUEST_URI"] ?? "/", PHP_URL_PATH) ?: "/";
  $currentPath = $currentPath !== "/" ? rtrim($currentPath, "/") : "/";

  // Botón contacto
  function ItemRight()
  {
    return Button("/contacto", "Contacto" . Chevron(), 'class="btnLine small"');
  }

  function NavbarMenu($select, $currentPath = "/")
  {
    $menu = [
      "MiProyectoSEO" => [
        "/nosotros" => "Nosotros",
        "/nosotros#preguntas" => "Preguntas Frecuentes",
        "/herramientas" => "Herramientas",
        "/terminos-y-condiciones" => "Términos y Condiciones",
      ],
    ];

    if (!isset($menu[$select])) {
      return "";
    }

    $content = "";

    foreach ($menu[$select] as $key => $value) {
      $linkPath = parse_url($key, PHP_URL_PATH) ?: $key;
      $isActive = strpos($key, "#") === false && $currentPath === $linkPath;
      $linkClass = $isActive ? 'class="link active"' : 'class="link"';

      $content .=
        '
                <li class="navbar-menu-item">
                ' .
        Button($key, $value, $linkClass) .
        '
                </li>
                ';
    }

    return "<ul class='navbar-menu'>$content</ul>";
  }

  // Elementos del contenedor de lista
  function ListItem($currentPath = "/")
  {
    // Contenido de <li></li>
    $items = [
      [
        "name" => "Inicio",
        "link" => "/",
      ],
      [
        "name" => "MiProyectoSEO",
        "link" => null,
        "svg",
        "matches" => ["/nosotros", "/herramientas", "/terminos-y-condiciones"],
      ],
      [
        "name" => "Servicios",
        "link" => "/planes",
        "matches" => ["/planes"],
      ],
      [
        "name" => "Área de Clientes",
        "link" => "/area-clientes",
        "matches" => ["/area-clientes", "/panel-cliente"],
      ],
    ];

    $container = "";
    foreach ($items as $key) {
      // if $key[link] is null -> put $menu
      $bool = $key["link"] != null;
      $btn_html = isset($key[0]) ? Chevron("itemSvg rotate") : "";

      $isActive = false;
      if ($key["link"] === "/") {
        $isActive = $currentPath === "/";
      } elseif (!empty($key["matches"])) {
        foreach ($key["matches"] as $matchPath) {
          if (
            $currentPath === $matchPath ||
            strpos($currentPath, $matchPath . "/") === 0
          ) {
            $isActive = true;
            break;
          }
        }
      }

      $props =
        'class="item__link ' .
        ($isActive ? "active " : "") .
        'navbar-link"' .
        ($bool
          ? ""
          : ' type="button" aria-expanded="false" aria-haspopup="true"');

      $container .=
        '
           <li class="item">
               ' .
        Button(
          $bool ? $key["link"] : "",
          $key["name"] . $btn_html,
          $props,
          $bool ? "a" : "button",
        ) .
        '
               ' .
        NavbarMenu($key["name"], $currentPath) .
        '
           </li>';
    }

    return $container;
  }

  // Responsive Navbar

  return '
        <header class="header__navbar">
            <nav class="navbar" aria-label="Navegación principal">
                <a href="/" class="logo">
                    <img src="' . $imageLogo . '" width="32" height="32" alt="MiProyectoSEO">
                    <span>MiProyectoSEO</span>
                </a>
                <ul class="list hidden">
                    ' .
    ListItem($currentPath) .
    '
                    <li class="item">' .
    ItemRight() .
    '</li>
                </ul>
                <div class="right">
                    ' .
    ItemRight() .
    '
                    <div class="menu" role="button" tabindex="0" aria-label="Abrir menú" aria-expanded="false">
                        <div></div>
                        <div></div>
                        <div></div>
                    </div>
                </div>
            </nav>
        </header>
    ';
}

?>
