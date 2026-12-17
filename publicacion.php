<?php
// Detail page for one boletín or comunicado: /publicaciones/<slug>/ (rewritten here by .htaccess).
// Header card for every document; boletines add their full body, which lives only on this site.
require __DIR__ . '/inc/plantilla.php';

$slug = isset($_GET['slug']) && is_string($_GET['slug']) ? trim($_GET['slug'], "/ \t\n") : '';
$doc = null;
$failed = false;
if ($slug !== '' && preg_match('/^[\p{L}\p{N}%_-]+$/u', $slug)) {
  try {
    // Only slugs in the (cached) list reach WordPress, so made-up addresses cost nothing
    $known = in_array($slug, array_map(fn($d) => $d['item']['slug'], load_docs()), true);
    $doc = $known ? load_doc($slug) : null;
  } catch (Throwable $e) {
    $failed = true;   // WordPress unreachable and nothing cached: contenido.js tries again in the browser
  }
}

$extra = <<<HTML
  <!-- Boletín body (see cuerpo.css for why this order) -->
  <link rel="stylesheet" href="/cuerpo.css?v=628abe65">
  <link rel="stylesheet" href="/vendor/wordpress/wp-blocks.css?v=b957447a">
  <link rel="stylesheet" href="/vendor/fede-semaforo/semaforo.css?v=48784470">

HTML;

if (!$doc) {
  http_response_code($failed ? 503 : 404);
  if ($failed) header('Retry-After: 300');
  page_head([
    'title' => 'Publicación - ' . SITE_NAME,
    'description' => 'Publicación del Observatorio de la Comisión de Acusaciones, un proyecto de la Fundación para el Estado de Derecho.',
    'robots' => 'noindex', 'fonts' => FONTS_BODY, 'extra' => $extra,
  ]);
  ?>
<body>
<?php page_nav(); ?>

  <!-- PUBLICACIÓN -->
  <main class="detalle" id="detalle" data-feed="detalle" data-slug="<?= e($slug) ?>">
    <div class="container">
<?php if ($failed): ?>
      <p class="feed-status" role="status">Cargando publicación…</p>
<?php else: ?>
      <?= status_msg('No encontramos esta publicación.') ?>
      <a href="/publicaciones/" class="link-more">Ver todas las publicaciones</a>
<?php endif; ?>
    </div>
  </main>

<?php page_footer(); ?>
</body>
</html>
<?php
  exit;
}

['item' => $item, 'tipo' => $tipo] = $doc;
$acf = is_array($item['acf'] ?? null) ? $item['acf'] : [];
$title = decode_html($item['title']['rendered'] ?? '');
$summary = is_string($acf['documento_resumen'] ?? null) ? $acf['documento_resumen'] : '';
$pdf = safe_url(is_array($acf['archivo_pdf'] ?? null) ? ($acf['archivo_pdf']['url'] ?? null) : ($acf['archivo_pdf'] ?? null));
$hasCover = in_array($tipo, COVER_TIPOS, true);   // comunicados have no image
$cover = $hasCover && is_array($acf['imagen_tarjeta'] ?? null) ? $acf['imagen_tarjeta'] : null;
$canonical = canonical_url($item, $tipo);
$published = pub_date($item);

// The body: boletines only, sanitized; the "Semáforo y posición" box goes above the index
$top = $body = '';
$terms = [];
if (in_array($tipo, BODY_TIPOS, true) && empty($item['content']['protected'])) {
  $clean = sanitize_html($item['content']['rendered'] ?? '');
  if (trim(strip_tags($clean)) !== '') {
    [$top, $body] = split_posicion($clean);
    $terms = glossary_terms($body);
  }
}

$description = $summary !== '' ? excerpt($summary) : excerpt(decode_html($body), 300);
if ($description === '') $description = TIPOS[$tipo]['label'] . ' del Observatorio de la Comisión de Acusaciones, un proyecto de la Fundación para el Estado de Derecho.';

// Preview image: the large size of the cover, which is what a link preview shows
$image = null; $imageW = $imageH = null;
if ($cover) {
  $image = safe_url($cover['sizes']['large'] ?? null) ?? safe_url($cover['url'] ?? null);
  $imageW = $cover['sizes']['large-width'] ?? $cover['width'] ?? null;
}

$jsonld = [];
if ($tipo === 'boletin') {
  $article = [
    '@context' => 'https://schema.org', '@type' => 'Article',
    'headline' => $title, 'description' => $description, 'inLanguage' => 'es-CO',
    'url' => $canonical, 'mainEntityOfPage' => $canonical,
    'datePublished' => $published->format('Y-m-d'),
    'author' => org_ld(), 'publisher' => org_ld(),
    'isPartOf' => ['@type' => 'WebSite', 'name' => SITE_NAME, 'url' => SITE_URL . '/'],
    'about' => ['@type' => 'GovernmentOrganization', 'name' => 'Comisión de Investigación y Acusación de la Cámara de Representantes de Colombia'],
  ];
  if (!empty($item['modified'])) $article['dateModified'] = (new DateTimeImmutable($item['modified']))->format(DATE_ATOM);
  if ($image) $article['image'] = $image;
  if ($pdf) $article['associatedMedia'] = ['@type' => 'MediaObject', 'contentUrl' => $pdf, 'encodingFormat' => 'application/pdf'];
  $jsonld[] = $article;
}
$jsonld[] = [
  '@context' => 'https://schema.org', '@type' => 'BreadcrumbList',
  'itemListElement' => [
    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Inicio', 'item' => SITE_URL . '/'],
    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Publicaciones', 'item' => SITE_URL . '/publicaciones/'],
    ['@type' => 'ListItem', 'position' => 3, 'name' => $title],
  ],
];

page_head([
  'title' => $title . ' - ' . SITE_NAME,
  'description' => $description,
  'canonical' => $canonical,
  'og_title' => $title,
  'og_type' => 'article',
  'og_extra' => ['article:published_time' => $published->format('Y-m-d')],
  'image' => $image ?? DEFAULT_IMG,
  'image_w' => $imageW,
  'fonts' => FONTS_BODY,
  'jsonld' => $jsonld,
  'extra' => $extra,
]);
?>
<body>
<?php page_nav(); ?>

  <!-- PUBLICACIÓN (printed on the server; contenido.js only adds the index and popovers to the body) -->
  <main class="detalle" id="detalle" data-feed="detalle" data-slug="<?= e($item['slug']) ?>" data-ssr>
    <div class="container">
      <a href="/publicaciones/" class="detalle__back">← Volver a publicaciones</a>
      <div class="detalle__header<?= $hasCover ? '' : ' detalle__header--texto' ?>">
<?php if ($hasCover): ?>
        <div class="detalle__cover">
          <?= cover_html($item, $tipo, '(max-width: 768px) 80vw, 340px', (string) ($cover['alt'] ?? ''), false) ?>
        </div>
<?php endif; ?>
        <div class="detalle__intro">
          <?= meta_html($item, $tipo) ?>
          <h1 class="detalle__title"><?= e($title) ?></h1>
<?php if ($summary !== ''): ?>
          <p class="detalle__summary"><?= e($summary) ?></p>
<?php endif; ?>
<?php if ($pdf): ?>
          <a href="<?= e($pdf) ?>" class="btn-download" target="_blank" rel="noopener" download>Descargar PDF</a>
<?php endif; ?>
        </div>
      </div>
    </div>
<?php if ($body !== '' || $top !== ''): ?>
<?= cuerpo_html($top, $body) ?>
    <!-- Glossary definitions for the popovers (FEDe Semáforo script) -->
    <script type="application/json" id="fede-sem-terms"><?= json_encode((object) $terms, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?></script>
<?php endif; ?>
  </main>

<?php page_footer(); ?>
</body>
</html>
