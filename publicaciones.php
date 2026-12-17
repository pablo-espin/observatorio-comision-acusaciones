<?php
// Repository page: /publicaciones/ (rewritten here by .htaccess). Two grids, boletines and comunicados.
require __DIR__ . '/inc/plantilla.php';

try {
  $docs = load_docs();
} catch (Throwable $e) {
  $docs = null;   // WordPress unreachable and nothing cached: contenido.js tries again in the browser
}

$sizes = '(max-width: 480px) 90vw, (max-width: 768px) 45vw, 320px';
function grid_html(?array $docs, string $tipo, string $sizes): string {
  if ($docs === null) return status_msg('Cargando ' . TIPOS[$tipo]['plural'] . '…');
  $mine = array_filter($docs, fn($d) => $d['tipo'] === $tipo);
  if (!$mine) return status_msg('Aún no hay ' . TIPOS[$tipo]['plural'] . ' publicados.');
  return implode('', array_map(fn($d) => pub_card($d['item'], $tipo, $sizes), $mine));
}

$items = [];
foreach ($docs ?? [] as $i => $d) {
  $items[] = ['@type' => 'ListItem', 'position' => $i + 1, 'url' => canonical_url($d['item'], $d['tipo']),
              'name' => decode_html($d['item']['title']['rendered'] ?? '')];
}

page_head([
  'title' => 'Publicaciones - ' . SITE_NAME,
  'description' => 'Boletines y comunicados del Observatorio de la Comisión de Acusaciones, un proyecto de la Fundación para el Estado de Derecho.',
  'canonical' => SITE_URL . '/publicaciones/',
  'jsonld' => $items ? [
    '@context' => 'https://schema.org', '@type' => 'CollectionPage', 'name' => 'Publicaciones',
    'url' => SITE_URL . '/publicaciones/', 'inLanguage' => 'es-CO',
    'isPartOf' => ['@type' => 'WebSite', 'name' => SITE_NAME, 'url' => SITE_URL . '/'],
    'mainEntity' => ['@type' => 'ItemList', 'itemListElement' => $items],
  ] : [],
]);
$ssr = $docs !== null ? ' data-ssr' : '';
?>
<body>
<?php page_nav(); ?>

  <!-- PAGE HEADER -->
  <header class="page-header">
    <div class="container">
      <h1 class="page-header__title">Publicaciones</h1>
      <p class="page-header__intro">Aquí encontrará todos los boletines y comunicados del Observatorio.</p>
      <ul class="page-header__jump">
        <li><a href="#boletines">Boletines</a></li>
        <li><a href="#comunicados">Comunicados</a></li>
      </ul>
    </div>
  </header>

  <!-- BOLETINES -->
  <section class="repositorio" id="boletines">
    <div class="container">
      <h2 class="section-title">Boletines</h2>
      <div class="pub-grid" data-feed="repositorio" data-tipo="boletin"<?= $ssr ?>>
        <?= grid_html($docs, 'boletin', $sizes) ?>
      </div>
    </div>
  </section>

  <!-- COMUNICADOS -->
  <section class="repositorio repositorio--alt" id="comunicados">
    <div class="container">
      <h2 class="section-title">Comunicados</h2>
      <div class="pub-grid" data-feed="repositorio" data-tipo="comunicado"<?= $ssr ?>>
        <?= grid_html($docs, 'comunicado', $sizes) ?>
      </div>
    </div>
  </section>

<?php page_footer(); ?>
</body>
</html>
