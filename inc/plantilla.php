<?php
// ── Shared page parts and the publication templates ──
// The card, header and body markup match what contenido.js builds, so the same CSS and scripts work on both.
// All links and assets are root-relative (/styles.css), because publication pages live at /publicaciones/<slug>/.

require_once __DIR__ . '/wp.php';

const SITE_NAME   = 'Observatorio de la Comisión de Acusaciones';
const SERIE_TITLE = '100 preguntas sobre la Comisión';
// The Normograma is its own site. While this is empty, its menu item and the home button stay hidden.
const NORMOGRAMA_URL = '';
const DEFAULT_IMG = SITE_URL . '/img/observatorio-thumbnail.png';
const FONTS_BASE  = 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700&family=Source+Serif+4:opsz,wght@8..60,400;8..60,700&display=swap';
// The boletín body uses the weights of fedecolombia.org: Source Serif 4 also at 300 and 500 with italics
const FONTS_BODY  = 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700&family=Source+Serif+4:ital,opsz,wght@0,8..60,300;0,8..60,400;0,8..60,500;0,8..60,700;1,8..60,300;1,8..60,500&display=swap';

/**
 * <head> of every page. $p keys: title, description, canonical, og_title, og_description, og_type, image,
 * image_w, image_h, fonts, robots, jsonld (array or list of arrays), extra (raw HTML: page-specific stylesheets).
 */
function page_head(array $p): void {
  $title = $p['title'];
  $desc = $p['description'];
  $ogTitle = $p['og_title'] ?? $title;
  $ogDesc = $p['og_description'] ?? $desc;
  $image = $p['image'] ?? DEFAULT_IMG;
  $isDefaultImg = $image === DEFAULT_IMG;
  ?>
<!DOCTYPE html>
<html lang="es">
<head>

  <!-- Google tag (gtag.js): only on the live domain, so previews and local tests aren't counted -->
  <script>
    if (location.hostname === 'observatoriocomision.fedecolombia.org') {
      const gtagScript = document.createElement('script');
      gtagScript.async = true;
      gtagScript.src = 'https://www.googletagmanager.com/gtag/js?id=G-76JD3PP0E9';
      document.head.appendChild(gtagScript);

      window.dataLayer = window.dataLayer || [];
      window.gtag = function () { dataLayer.push(arguments); };
      gtag('js', new Date());
      gtag('config', 'G-76JD3PP0E9');
    }
  </script>

  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($title) ?></title>
  <meta name="description" content="<?= e($desc) ?>">
<?php if (!empty($p['robots'])): ?>
  <meta name="robots" content="<?= e($p['robots']) ?>">
<?php endif; ?>
<?php if (!empty($p['canonical'])): ?>
  <link rel="canonical" href="<?= e($p['canonical']) ?>">
<?php endif; ?>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="<?= e($p['fonts'] ?? FONTS_BASE) ?>" rel="stylesheet">
  <link rel="icon" href="/favicon.svg" type="image/svg+xml">
  <link rel="icon" href="/favicon.ico" sizes="32x32">
  <link rel="apple-touch-icon" href="/apple-touch-icon.png">
  <link rel="alternate" type="text/plain" href="/llms.txt" title="llms.txt">

  <!-- Open Graph -->
  <meta property="og:type" content="<?= e($p['og_type'] ?? 'website') ?>">
<?php if (!empty($p['canonical'])): ?>
  <meta property="og:url" content="<?= e($p['canonical']) ?>">
<?php endif; ?>
  <meta property="og:title" content="<?= e($ogTitle) ?>">
  <meta property="og:description" content="<?= e($ogDesc) ?>">
  <meta property="og:image" content="<?= e($image) ?>">
<?php if ($isDefaultImg): ?>
  <meta property="og:image:width" content="1200">
  <meta property="og:image:height" content="630">
<?php elseif (!empty($p['image_w']) && !empty($p['image_h'])): ?>
  <meta property="og:image:width" content="<?= (int) $p['image_w'] ?>">
  <meta property="og:image:height" content="<?= (int) $p['image_h'] ?>">
<?php endif; ?>
  <meta property="og:locale" content="es_CO">
  <meta property="og:site_name" content="<?= e(SITE_NAME) ?>">
<?php foreach ($p['og_extra'] ?? [] as $prop => $val): ?>
  <meta property="<?= e($prop) ?>" content="<?= e($val) ?>">
<?php endforeach; ?>

  <!-- Twitter / X -->
  <meta name="twitter:card" content="<?= $isDefaultImg ? 'summary_large_image' : 'summary' ?>">
  <meta name="twitter:title" content="<?= e($ogTitle) ?>">
  <meta name="twitter:description" content="<?= e($ogDesc) ?>">
  <meta name="twitter:image" content="<?= e($image) ?>">
<?php
  $ld = $p['jsonld'] ?? [];
  foreach (isset($ld['@context']) ? [$ld] : $ld as $block): ?>
  <script type="application/ld+json"><?= json_encode($block, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?></script>
<?php endforeach; ?>

  <link rel="stylesheet" href="/styles.css?v=0755711e">
<?= $p['extra'] ?? '' ?>
</head>
<?php
}

function page_nav(): void { ?>
  <!-- NAV -->
  <nav class="nav" id="nav">
    <a href="/" class="nav__logo-link">
      <img src="/img/logo-observatorio.svg" alt="Observatorio de la Comisión de Acusaciones" class="nav__logo-box">
    </a>
    <button class="nav__burger" id="navBurger" aria-label="Abrir menú">
      <span></span><span></span><span></span>
    </button>
    <ul class="nav__menu" id="navMenu">
      <li><a href="/#datos-clave" class="nav__link">Datos clave</a></li>
      <li><a href="/#que-observamos" class="nav__link">Qué observamos</a></li>
      <li><a href="/la-comision/" class="nav__link">La Comisión</a></li>
      <li><a href="/100-preguntas/" class="nav__link">100 preguntas</a></li>
      <li class="nav__dropdown">
        <button class="nav__link nav__dropdown-toggle" aria-expanded="false" aria-controls="navSubPublicaciones">Publicaciones</button>
        <ul class="nav__submenu" id="navSubPublicaciones">
          <li><a href="/publicaciones/#boletines" class="nav__sublink">Boletines</a></li>
          <li><a href="/publicaciones/#comunicados" class="nav__sublink">Comunicados</a></li>
        </ul>
      </li>
<?php if (NORMOGRAMA_URL): ?>
      <li><a href="<?= e(NORMOGRAMA_URL) ?>" class="nav__link" target="_blank" rel="noopener">Normograma</a></li>
<?php endif; ?>
      <li><a href="https://fedecolombia.org/" class="nav__link" target="_blank" rel="noopener noreferrer">Sobre nosotros</a></li>
    </ul>
  </nav>
<?php
}

function page_footer(): void { ?>
  <!-- FOOTER -->
  <footer class="footer" id="footer">
    <div class="container">

      <div class="footer__inner">

        <div class="footer__left">
          <img src="/img/logo-observatorio.svg" alt="Observatorio de la Comisión de Acusaciones" class="footer__obs-logo">
          <p class="footer__tagline">Transparencia, trazabilidad y rendición de cuentas sobre la Comisión de Investigación y Acusación.</p>
        </div>

        <nav class="footer__nav">
          <p class="footer__label">Explorar</p>
          <ul>
            <li><a href="/#datos-clave">Datos clave</a></li>
            <li><a href="/#que-observamos">Qué observamos</a></li>
            <li><a href="/la-comision/">La Comisión</a></li>
            <li><a href="/100-preguntas/">100 preguntas</a></li>
            <li><a href="/publicaciones/#boletines">Boletines</a></li>
            <li><a href="/publicaciones/#comunicados">Comunicados</a></li>
<?php if (NORMOGRAMA_URL): ?>
            <li><a href="<?= e(NORMOGRAMA_URL) ?>" target="_blank" rel="noopener">Normograma</a></li>
<?php endif; ?>
            <li><a href="https://fedecolombia.org/" target="_blank" rel="noopener noreferrer">Sobre nosotros</a></li>
          </ul>
        </nav>

        <div class="footer__right">
          <p class="footer__label">Un proyecto de</p>
          <a href="https://fedecolombia.org/" target="_blank" rel="noopener">
            <img src="/img/logo-fede-blanco.png" alt="Fundación para el Estado de Derecho" class="footer__fede-logo">
          </a>
          <div class="footer__social">
            <a href="https://x.com/fede_colombia_" target="_blank" rel="noopener" aria-label="X">
              <img src="/img/x-logo.svg" alt="X">
            </a>
            <a href="https://www.instagram.com/fedecolombiaoficial/" target="_blank" rel="noopener" aria-label="Instagram">
              <img src="/img/Instagram-logo.svg" alt="Instagram">
            </a>
            <a href="https://www.tiktok.com/@fedecolombiaoficial" target="_blank" rel="noopener" aria-label="TikTok">
              <img src="/img/tiktok-logo.svg" alt="TikTok">
            </a>
            <a href="https://www.linkedin.com/company/fede-colombia/posts/?feedView=all" target="_blank" rel="noopener" aria-label="LinkedIn">
              <img src="/img/linkedin-logo.svg" alt="LinkedIn">
            </a>
          </div>
          <p class="footer__contact"><a href="mailto:notificaciones@fedecolombia.org">notificaciones@fedecolombia.org</a></p>
        </div>

      </div>

      <div class="footer__bottom">
        <p>2026. Observatorio de la Comisión de Acusaciones</p>
        <p>Fundación para el Estado de Derecho</p>
      </div>

    </div>
  </footer>

  <script src="/script.js?v=43a5d052"></script>
  <script src="/contenido.js?v=dbc1a345"></script>
<?php
}

// The organization behind the site, for structured data
function org_ld(): array {
  return [
    '@type' => 'Organization', 'name' => 'Fundación para el Estado de Derecho (FEDe. Colombia)',
    'url' => 'https://fedecolombia.org/', 'logo' => SITE_URL . '/img/logo-fede-blanco.png',
  ];
}

// ── Publication templates (same markup as contenido.js) ──

// srcset from an ACF image array, so cards don't download the full-size cover
function img_attrs($img, string $sizes): ?string {
  if (!is_array($img) || !safe_url($img['url'] ?? null)) return null;
  $candidates = [];
  foreach (['medium', 'medium_large', 'large'] as $s) {
    if (safe_url($img['sizes'][$s] ?? null)) $candidates[] = $img['sizes'][$s] . ' ' . ($img['sizes']["$s-width"] ?? '') . 'w';
  }
  $candidates[] = $img['url'] . ' ' . ($img['width'] ?? '') . 'w';
  $src = safe_url($img['sizes']['medium_large'] ?? null) ?? $img['url'];
  return 'src="' . e($src) . '" srcset="' . e(implode(', ', $candidates)) . '" sizes="' . e($sizes) . '"';
}

function cover_html(array $item, string $tipo, string $sizes, string $alt = '', bool $lazy = true): string {
  $img = img_attrs($item['acf']['imagen_tarjeta'] ?? null, $sizes);
  return $img
    ? '<img ' . $img . ' alt="' . e($alt) . '"' . ($lazy ? ' loading="lazy"' : '') . '>'
    : '<span class="cover-placeholder" aria-hidden="true">' . e(TIPOS[$tipo]['label']) . '</span>';
}

function meta_html(array $item, string $tipo): string {
  $d = pub_date($item);
  return '
    <p class="pub-card__meta">
      <span class="tag tag--' . e($tipo) . '">' . e(TIPOS[$tipo]['label']) . '</span>
      <time datetime="' . $d->format('Y-m-d') . '">' . e(format_date($d)) . '</time>
    </p>';
}

// Boletines get their cover; comunicados are text-only cards
function pub_card(array $item, string $tipo, string $sizes): string {
  $summary = $item['acf']['documento_resumen'] ?? '';
  $cover = in_array($tipo, COVER_TIPOS, true);
  return '
    <a class="pub-card' . ($cover ? '' : ' pub-card--texto') . '" href="' . e(detail_path($item)) . '">
      ' . ($cover ? '<div class="pub-card__cover">' . cover_html($item, $tipo, $sizes) . '</div>' : '') . '
      <div class="pub-card__body">
        ' . meta_html($item, $tipo) . '
        <h3 class="pub-card__title">' . e(decode_html($item['title']['rendered'] ?? '')) . '</h3>
        ' . ($summary ? '<p class="pub-card__summary">' . e($summary) . '</p>' : '') . '
      </div>
    </a>';
}

// Card of the "100 preguntas" series: cover and title only (no tag, date or summary)
function serie_card(array $item, string $sizes): string {
  return '
    <a class="pub-card pub-card--serie" href="' . e(detail_path($item)) . '">
      <div class="pub-card__cover">' . cover_html($item, 'boletin', $sizes) . '</div>
      <div class="pub-card__body">
        <h3 class="pub-card__title">' . e(decode_html($item['title']['rendered'] ?? '')) . '</h3>
      </div>
    </a>';
}

function status_msg(string $text): string { return '<p class="feed-status" role="status">' . e($text) . '</p>'; }

// Same markup as fede_sem_body_html() in the FEDe Semáforo plugin (inc/frontend.php), which its script relies on.
function cuerpo_html(string $top, string $body): string {
  return '
  <section class="detalle__cuerpo wp-embed-responsive">
  <div class="fede-sem">' . ($top !== '' ? '
    <div class="fede-sem-top">' . $top . '</div>' : '') . '
    <div class="fede-sem-bar">
      <button type="button" class="fede-sem-toggle" aria-controls="fede-sem-rail" aria-expanded="false" aria-label="Abrir índice">
        <svg class="fede-sem-bars" viewBox="0 0 20 20" aria-hidden="true"><path d="M2 5h16M2 10h16M2 15h16" stroke="currentColor" stroke-width="2"/></svg>
        <svg class="fede-sem-x" viewBox="0 0 20 20" aria-hidden="true"><path d="M4 4l12 12M16 4L4 16" stroke="currentColor" stroke-width="2"/></svg>
      </button>
      <span class="fede-sem-cur"></span>
    </div>
    <div class="fede-sem-scrim" aria-hidden="true"></div>
    <div class="fede-sem-layout">
      <nav class="fede-sem-rail" id="fede-sem-rail" aria-label="Índice">
        <p class="fede-sem-eyebrow">Índice</p>
        <ol></ol>
      </nav>
      <div class="fede-sem-body">' . $body . '</div>
    </div>
  </div>
  <div class="fede-sem-pop" role="dialog" hidden></div>
  </section>';
}
