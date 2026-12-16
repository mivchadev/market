<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (empty($_SESSION['id_client']) || empty($_SESSION['client_name'])) {
        header('Location: /area-clientes');
        exit;
    }

    require_once __DIR__ . '/../../../php/controller/product/product.php';
    require_once __DIR__ . '/../../../php/controller/user/user.php';

    $clientId = (string) $_SESSION['id_client'];
    $clientName = trim((string) $_SESSION['client_name']);

    $userModel = new User();
    $profile = $userModel->getProfileById($clientId) ?? [];
    if (!empty($profile['client_name'])) {
        $clientName = trim((string) $profile['client_name']);
    }

    $clientEmail = (string) ($profile['client_email'] ?? '');
    $clientPhone = (string) ($profile['client_phone'] ?? '');
    $clientCountry = (string) ($profile['client_country'] ?? '');
    $memberSinceRaw = (string) ($profile['created_at'] ?? '');
    $isRegisteredAccount = (int) ($profile['client_registered'] ?? 1) === 1;

    $product = new Product();
    $product->client_id = $clientId;
    $orders = $product->getAllProductPaid();
    $hasProducts = !empty($orders);

    $totalOrders = count($orders);
    $totalQuantity = 0;
    $totalAmount = 0.0;
    $uniqueTools = [];
    $latestOrderDate = '';

    foreach ($orders as $order) {
        $totalQuantity += (int) ($order['product_selected_quantity'] ?? 0);
        $totalAmount += (float) ($order['product_amount_paid'] ?? 0);
        $toolLabel = trim((string) ($order['product_tool'] ?? ''));
        if ($toolLabel !== '' && !in_array($toolLabel, $uniqueTools, true)) {
            $uniqueTools[] = $toolLabel;
        }
        if ($latestOrderDate === '' && !empty($order['created_at'])) {
            $latestOrderDate = (string) $order['created_at'];
        }
    }

    $escape = static function (string $value): string {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    };

    $formatDate = static function (string $rawDate): string {
        if ($rawDate === '') {
            return '—';
        }
        $ts = strtotime($rawDate);
        return $ts ? date('d/m/Y', $ts) : '—';
    };

    $getInitials = static function (string $name): string {
        $parts = preg_split('/\s+/u', trim($name)) ?: [];
        $parts = array_values(array_filter($parts, static fn($p) => $p !== ''));
        if (count($parts) >= 2) {
            return mb_strtoupper(mb_substr($parts[0], 0, 1) . mb_substr($parts[1], 0, 1));
        }
        return mb_strtoupper(mb_substr($name !== '' ? $name : 'CL', 0, 2));
    };

    $getToolVariant = static function (string $toolName): string {
        $lower = mb_strtolower($toolName);
        if (str_contains($lower, 'local')) return 'purple';
        if (str_contains($lower, 'auditor')) return 'cyan';
        if (str_contains($lower, 'contenido') || str_contains($lower, 'keyword')) return 'emerald';
        if (str_contains($lower, 'on-page') || str_contains($lower, 'onpage')) return 'blue';
        if (str_contains($lower, 'enlace') || str_contains($lower, 'backlink')) return 'amber';
        return 'pink';
    };

    $firstName = explode(' ', $clientName)[0] ?: $clientName;
    $initials = $getInitials($clientName);
    $memberSinceFormatted = $formatDate($memberSinceRaw);
    $latestOrderFormatted = $hasProducts ? $formatDate($latestOrderDate) : 'Sin pedidos';

    $title = 'MiProyectoSEO ° Panel de Cliente';
    $navbar = false;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <?php include_once __DIR__ . '/../../../includes/header.php'; ?>
    <link rel="stylesheet" href="<?= assetUrl('/assets/css/area-clientes/panel/index-panel.css') ?>">
</head>
<body class="panel-body">
    <div class="panel-ambient" aria-hidden="true">
        <span class="ambient-orb ambient-orb--purple"></span>
        <span class="ambient-orb ambient-orb--cyan"></span>
    </div>

    <header class="panel-header">
        <nav class="panel-nav" aria-label="Navegación del panel">
            <div class="panel-nav__left">
                <a href="/" class="panel-brand" title="Volver al inicio de MiProyectoSEO">
                    <img src="<?= assetUrl('/assets/images/icon/logo.svg') ?>" width="36" height="36" alt="MiProyectoSEO">
                    <div class="panel-brand__text">
                        <span class="panel-brand__name">MiProyectoSEO</span>
                        <span class="panel-brand__badge">Panel de Cliente</span>
                    </div>
                </a>

                <ul class="panel-nav__links">
                    <li><a href="/" class="panel-nav__link">Inicio</a></li>
                    <li><a href="/planes" class="panel-nav__link">Servicios</a></li>
                    <li><a href="/herramientas" class="panel-nav__link">Herramientas</a></li>
                    <li><a href="/contacto" class="panel-nav__link">Soporte</a></li>
                </ul>
            </div>

            <div class="panel-nav__right">
                <div class="profile_user" title="<?= $escape($clientName) ?>">
                    <span class="profile_avatar" aria-hidden="true"><?= $escape($initials) ?></span>
                    <div class="profile_meta">
                        <span class="profile_name"><?= $escape($clientName) ?></span>
                        <?php if ($clientEmail !== ''): ?>
                            <span class="profile_email"><?= $escape($clientEmail) ?></span>
                        <?php endif; ?>
                    </div>
                </div>
                <button id="logout" type="button" class="btn-logout">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                        <polyline points="16 17 21 12 16 7"/>
                        <line x1="21" y1="12" x2="9" y2="12"/>
                    </svg>
                    <span>Cerrar Sesión</span>
                </button>
            </div>
        </nav>
    </header>

    <main id="root" class="panel-main">
        <div class="panel-container">
            <!-- Hero / Welcome Banner -->
            <section class="panel-hero">
                <div class="panel-hero__copy">
                    <span class="panel-pill">
                        <span class="panel-pill__dot" aria-hidden="true"></span>
                        Área Privada · Cliente Activo
                    </span>
                    <h1>Hola, <span class="text-gradient"><?= $escape($firstName) ?></span></h1>
                    <p>Consulta el estado e historial de tus servicios SEO contratados, revisa tu inversión acumulada y gestiona nuevas optimizaciones desde un solo lugar.</p>
                </div>
                <div class="panel-hero__actions">
                    <a href="/planes" data-link class="large gradient_purple">
                        <span>Contratar servicio</span>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <line x1="12" y1="5" x2="12" y2="19"/>
                            <line x1="5" y1="12" x2="19" y2="12"/>
                        </svg>
                    </a>
                    <a href="/contacto" data-link class="large btnLine">
                        <span>Soporte técnico</span>
                    </a>
                </div>
            </section>

            <!-- KPI Summary Grid -->
            <section class="kpi-grid" aria-label="Resumen de actividad">
                <article class="kpi-card">
                    <div class="kpi-card__head">
                        <span class="kpi-card__label">Servicios Contratados</span>
                        <span class="kpi-card__icon kpi-card__icon--purple" aria-hidden="true">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>
                                <polyline points="3.27 6.96 12 12.01 20.73 6.96"/>
                                <line x1="12" y1="22.08" x2="12" y2="12"/>
                            </svg>
                        </span>
                    </div>
                    <strong class="kpi-card__value"><?= $totalOrders ?></strong>
                    <span class="kpi-card__sub"><?= $totalOrders === 1 ? 'Pedido confirmado' : 'Pedidos confirmados' ?></span>
                </article>

                <article class="kpi-card">
                    <div class="kpi-card__head">
                        <span class="kpi-card__label">Cantidad Total</span>
                        <span class="kpi-card__icon kpi-card__icon--cyan" aria-hidden="true">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <polygon points="12 2 2 7 12 12 22 7 12 2"/>
                                <polyline points="2 17 12 22 22 17"/>
                                <polyline points="2 12 12 17 22 12"/>
                            </svg>
                        </span>
                    </div>
                    <strong class="kpi-card__value"><?= $totalQuantity ?></strong>
                    <span class="kpi-card__sub"><?= count($uniqueTools) ?> <?= count($uniqueTools) === 1 ? 'categoría activa' : 'categorías activas' ?></span>
                </article>

                <article class="kpi-card">
                    <div class="kpi-card__head">
                        <span class="kpi-card__label">Inversión Total</span>
                        <span class="kpi-card__icon kpi-card__icon--emerald" aria-hidden="true">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="12" y1="1" x2="12" y2="23"/>
                                <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
                            </svg>
                        </span>
                    </div>
                    <strong class="kpi-card__value"><?= number_format($totalAmount, 2, '.', '') ?> €</strong>
                    <span class="kpi-card__sub">IVA incluido en pedidos</span>
                </article>

                <article class="kpi-card">
                    <div class="kpi-card__head">
                        <span class="kpi-card__label">Último Pedido</span>
                        <span class="kpi-card__icon kpi-card__icon--amber" aria-hidden="true">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                                <line x1="16" y1="2" x2="16" y2="6"/>
                                <line x1="8" y1="2" x2="8" y2="6"/>
                                <line x1="3" y1="10" x2="21" y2="10"/>
                            </svg>
                        </span>
                    </div>
                    <strong class="kpi-card__value kpi-card__value--sm"><?= $escape($latestOrderFormatted) ?></strong>
                    <span class="kpi-card__sub">Estado de cuenta: <span class="text-emerald"><?= $isRegisteredAccount ? 'Verificada' : 'Modo Demo' ?></span></span>
                </article>
            </section>

            <!-- Dashboard Main Grid -->
            <div class="panel-grid">
                <!-- Orders / Services Card -->
                <section class="panel-card container__products" aria-labelledby="services-heading">
                    <div class="panel-card__header">
                        <div>
                            <div class="panel-card__title-row">
                                <h2 id="services-heading">Servicios Contratados</h2>
                                <span class="count-pill" id="ordersCountBadge"><?= $totalOrders ?></span>
                            </div>
                            <p class="panel-card__subtitle">Detalle completo de tus packs y herramientas SEO adquiridas.</p>
                        </div>

                        <?php if ($hasProducts): ?>
                            <div class="orders-toolbar">
                                <label class="search-field" aria-label="Buscar servicios">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <circle cx="11" cy="11" r="8"/>
                                        <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                                    </svg>
                                    <input type="search" id="orderSearch" placeholder="Buscar servicio o ID..." autocomplete="off">
                                </label>

                                <?php if (count($uniqueTools) > 1): ?>
                                    <select id="toolFilter" class="filter-select" aria-label="Filtrar por categoría">
                                        <option value="">Todas las categorías</option>
                                        <?php foreach ($uniqueTools as $toolOpt): ?>
                                            <option value="<?= $escape(mb_strtolower($toolOpt)) ?>"><?= $escape($toolOpt) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <?php if (!$hasProducts): ?>
                        <div class="empty-state">
                            <div class="empty-state__icon" aria-hidden="true">
                                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>
                                    <polyline points="7.5 4.21 12 6.81 16.5 4.21"/>
                                    <polyline points="7.5 19.79 7.5 14.6 3 12"/>
                                    <polyline points="21 12 16.5 14.6 16.5 19.79"/>
                                    <polyline points="3.27 6.96 12 12.01 20.73 6.96"/>
                                    <line x1="12" y1="22.08" x2="12" y2="12"/>
                                </svg>
                            </div>
                            <h3>Aún no tienes servicios contratados</h3>
                            <p>Cuando contrates cualquiera de nuestros packs SEO, aparecerá aquí con su referencia, cantidad, fecha de alta e importe total.</p>
                            <div class="empty-state__actions">
                                <a href="/planes" data-link class="large purple">Explorar Planes SEO</a>
                                <a href="/contacto" data-link class="large btnLine">Solicitar asesoría</a>
                            </div>
                        </div>
                    <?php else: ?>
                        <!-- Desktop Table -->
                        <div class="table-wrap">
                            <table class="orders-table">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Servicio / Categoría</th>
                                        <th>Referencia</th>
                                        <th>Fecha</th>
                                        <th class="is-center">Cant.</th>
                                        <th class="is-center">Estado</th>
                                        <th class="is-right">Importe</th>
                                    </tr>
                                </thead>
                                <tbody id="ordersTableBody">
                                    <?php foreach ($orders as $index => $order):
                                        $rawId = (string) ($order['product_id'] ?? '');
                                        $shortId = mb_strlen($rawId) > 12 ? mb_substr($rawId, 0, 8) . '…' : $rawId;
                                        $rawName = (string) ($order['product_name'] ?? '-');
                                        $rawTool = (string) ($order['product_tool'] ?? '-');
                                        $qty = (int) ($order['product_selected_quantity'] ?? 0);
                                        $amount = (float) ($order['product_amount_paid'] ?? 0);
                                        $dateLabel = $formatDate((string) ($order['created_at'] ?? ''));
                                        $variant = $getToolVariant($rawTool);
                                        $searchIndex = mb_strtolower($rawName . ' ' . $rawTool . ' ' . $rawId);
                                    ?>
                                        <tr class="order-row"
                                            data-search="<?= $escape($searchIndex) ?>"
                                            data-tool="<?= $escape(mb_strtolower($rawTool)) ?>"
                                            data-amount="<?= number_format($amount, 2, '.', '') ?>">
                                            <td class="cell-index"><?= str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) ?></td>
                                            <td class="cell-service">
                                                <span class="service-name"><?= $escape($rawName) ?></span>
                                                <span class="tool-badge tool-badge--<?= $escape($variant) ?>"><?= $escape($rawTool) ?></span>
                                            </td>
                                            <td class="cell-ref">
                                                <button type="button"
                                                        class="copy-id-btn"
                                                        data-copy-id="<?= $escape($rawId) ?>"
                                                        title="Copiar referencia completa: <?= $escape($rawId) ?>">
                                                    <code><?= $escape($shortId !== '' ? $shortId : '—') ?></code>
                                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                        <rect x="9" y="9" width="13" height="13" rx="2" ry="2"/>
                                                        <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/>
                                                    </svg>
                                                </button>
                                            </td>
                                            <td class="cell-date"><?= $escape($dateLabel) ?></td>
                                            <td class="cell-qty is-center">
                                                <span class="qty-pill"><?= $qty ?></span>
                                            </td>
                                            <td class="cell-status is-center">
                                                <span class="status-badge">
                                                    <span class="status-badge__dot" aria-hidden="true"></span>
                                                    Activo
                                                </span>
                                            </td>
                                            <td class="cell-amount is-right"><?= number_format($amount, 2, '.', '') ?> €</td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                                <tfoot>
                                    <tr class="orders-total-row">
                                        <td colspan="5"></td>
                                        <td class="total-label is-center">Gran total</td>
                                        <td class="total-value is-right" id="tableGrandTotal"><?= number_format($totalAmount, 2, '.', '') ?> €</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>

                        <!-- Mobile Card List -->
                        <div class="orders-mobile-list" id="ordersMobileList">
                            <?php foreach ($orders as $index => $order):
                                $rawId = (string) ($order['product_id'] ?? '');
                                $shortId = mb_strlen($rawId) > 12 ? mb_substr($rawId, 0, 8) . '…' : $rawId;
                                $rawName = (string) ($order['product_name'] ?? '-');
                                $rawTool = (string) ($order['product_tool'] ?? '-');
                                $qty = (int) ($order['product_selected_quantity'] ?? 0);
                                $amount = (float) ($order['product_amount_paid'] ?? 0);
                                $dateLabel = $formatDate((string) ($order['created_at'] ?? ''));
                                $variant = $getToolVariant($rawTool);
                                $searchIndex = mb_strtolower($rawName . ' ' . $rawTool . ' ' . $rawId);
                            ?>
                                <article class="order-mobile-card"
                                         data-search="<?= $escape($searchIndex) ?>"
                                         data-tool="<?= $escape(mb_strtolower($rawTool)) ?>"
                                         data-amount="<?= number_format($amount, 2, '.', '') ?>">
                                    <div class="order-mobile-card__top">
                                        <span class="tool-badge tool-badge--<?= $escape($variant) ?>"><?= $escape($rawTool) ?></span>
                                        <span class="status-badge">
                                            <span class="status-badge__dot" aria-hidden="true"></span>
                                            Activo
                                        </span>
                                    </div>
                                    <h3 class="order-mobile-card__title"><?= $escape($rawName) ?></h3>
                                    <div class="order-mobile-card__meta">
                                        <div>
                                            <span>Referencia</span>
                                            <button type="button" class="copy-id-btn" data-copy-id="<?= $escape($rawId) ?>">
                                                <code><?= $escape($shortId !== '' ? $shortId : '—') ?></code>
                                            </button>
                                        </div>
                                        <div>
                                            <span>Fecha</span>
                                            <strong><?= $escape($dateLabel) ?></strong>
                                        </div>
                                        <div>
                                            <span>Cantidad</span>
                                            <strong><?= $qty ?></strong>
                                        </div>
                                        <div>
                                            <span>Importe</span>
                                            <strong class="text-accent"><?= number_format($amount, 2, '.', '') ?> €</strong>
                                        </div>
                                    </div>
                                </article>
                            <?php endforeach; ?>
                            <div class="orders-mobile-total">
                                <span>Gran total</span>
                                <strong id="mobileGrandTotal"><?= number_format($totalAmount, 2, '.', '') ?> €</strong>
                            </div>
                        </div>

                        <div class="filter-empty-state" id="filterEmptyState" hidden>
                            <p>No se encontraron servicios que coincidan con tu búsqueda.</p>
                            <button type="button" id="resetFiltersBtn" class="btn-reset-filters">Limpiar filtros</button>
                        </div>
                    <?php endif; ?>
                </section>

                <!-- Right Sidebar: Client Profile & Quick Links -->
                <aside class="panel-sidebar" aria-label="Información de cuenta y accesos rápidos">
                    <section class="panel-card account-card">
                        <div class="account-card__top">
                            <span class="account-card__avatar" aria-hidden="true"><?= $escape($initials) ?></span>
                            <div>
                                <h2><?= $escape($clientName) ?></h2>
                                <span class="account-card__badge"><?= $isRegisteredAccount ? 'Cuenta verificada' : 'Cuenta Demo' ?></span>
                            </div>
                        </div>

                        <dl class="account-details">
                            <div class="account-details__item">
                                <dt>ID de Cliente</dt>
                                <dd><code><?= $escape(mb_strlen($clientId) > 16 ? mb_substr($clientId, 0, 12) . '…' : $clientId) ?></code></dd>
                            </div>
                            <?php if ($clientEmail !== ''): ?>
                                <div class="account-details__item">
                                    <dt>Correo</dt>
                                    <dd><?= $escape($clientEmail) ?></dd>
                                </div>
                            <?php endif; ?>
                            <?php if ($clientPhone !== ''): ?>
                                <div class="account-details__item">
                                    <dt>Teléfono</dt>
                                    <dd><?= $escape($clientPhone) ?></dd>
                                </div>
                            <?php endif; ?>
                            <?php if ($clientCountry !== ''): ?>
                                <div class="account-details__item">
                                    <dt>País</dt>
                                    <dd><?= $escape($clientCountry) ?></dd>
                                </div>
                            <?php endif; ?>
                            <div class="account-details__item">
                                <dt>Miembro desde</dt>
                                <dd><?= $escape($memberSinceFormatted) ?></dd>
                            </div>
                        </dl>
                    </section>

                    <section class="panel-card quick-actions-card">
                        <h3>Accesos Rápidos</h3>
                        <nav class="quick-links" aria-label="Accesos rápidos">
                            <a href="/planes" class="quick-link">
                                <span class="quick-link__icon quick-link__icon--purple" aria-hidden="true">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="10"/>
                                        <line x1="12" y1="8" x2="12" y2="16"/>
                                        <line x1="8" y1="12" x2="16" y2="12"/>
                                    </svg>
                                </span>
                                <span class="quick-link__copy">
                                    <strong>Añadir nuevo pack SEO</strong>
                                    <small>Auditoría, SEO Local, Contenidos y más</small>
                                </span>
                                <span class="quick-link__arrow" aria-hidden="true">›</span>
                            </a>

                            <a href="/herramientas" class="quick-link">
                                <span class="quick-link__icon quick-link__icon--cyan" aria-hidden="true">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/>
                                    </svg>
                                </span>
                                <span class="quick-link__copy">
                                    <strong>Explorar herramientas</strong>
                                    <small>Descubre el stack técnico incluido</small>
                                </span>
                                <span class="quick-link__arrow" aria-hidden="true">›</span>
                            </a>

                            <a href="/nosotros#preguntas" class="quick-link">
                                <span class="quick-link__icon quick-link__icon--emerald" aria-hidden="true">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="10"/>
                                        <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/>
                                        <line x1="12" y1="17" x2="12.01" y2="17"/>
                                    </svg>
                                </span>
                                <span class="quick-link__copy">
                                    <strong>Preguntas frecuentes</strong>
                                    <small>Dudas sobre plazos y entregas</small>
                                </span>
                                <span class="quick-link__arrow" aria-hidden="true">›</span>
                            </a>

                            <a href="/contacto" class="quick-link">
                                <span class="quick-link__icon quick-link__icon--amber" aria-hidden="true">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                                    </svg>
                                </span>
                                <span class="quick-link__copy">
                                    <strong>Contactar con soporte</strong>
                                    <small>Atención directa para clientes</small>
                                </span>
                                <span class="quick-link__arrow" aria-hidden="true">›</span>
                            </a>
                        </nav>
                    </section>
                </aside>
            </div>
        </div>
    </main>

    <footer class="panel-footer">
        <div class="panel-footer__inner">
            <span>© <?= date('Y') ?> MiProyectoSEO · Área de Clientes</span>
            <div class="panel-footer__links">
                <a href="/planes">Planes</a>
                <a href="/terminos-y-condiciones">Términos y Condiciones</a>
                <a href="/contacto">Contacto</a>
            </div>
        </div>
    </footer>

    <script src="<?= assetUrl('/assets/js/area-clients/panel/index.js') ?>"></script>
</body>
</html>
