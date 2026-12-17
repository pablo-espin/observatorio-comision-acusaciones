<?php
// "100 preguntas sobre la Comisión": /100-preguntas/ (rewritten here by .htaccess). The one-off series of six
// boletines, in reading order; each appears once it's published in WordPress (see serie_docs() in inc/wp.php).
require __DIR__ . '/inc/plantilla.php';

try {
  $serie = serie_docs(load_docs());
} catch (Throwable $e) {
  $serie = null;   // WordPress unreachable and nothing cached: contenido.js tries again in the browser
}

$description = 'Esta colección reúne lo esencial para entender qué es y cómo funciona la Comisión de Investigación y Acusación. Cada entrega responde, en lenguaje claro y citando sus fuentes, una serie de preguntas sobre cómo funciona la Comisión. Las entregas pueden leerse por separado y cada pregunta puede consultarse por sí sola, pero juntas ofrecen un mapa completo de la institución.';

$items = [];
foreach ($serie ?? [] as $i => $d) {
  $items[] = ['@type' => 'ListItem', 'position' => $i + 1, 'url' => canonical_url($d['item'], $d['tipo']),
              'name' => decode_html($d['item']['title']['rendered'] ?? '')];
}

page_head([
  'title' => SERIE_TITLE . ' - ' . SITE_NAME,
  'description' => $description,
  'canonical' => SITE_URL . '/100-preguntas/',
  'og_title' => SERIE_TITLE,
  'jsonld' => [
    '@context' => 'https://schema.org', '@type' => 'CollectionPage', 'name' => SERIE_TITLE, 'description' => $description,
    'url' => SITE_URL . '/100-preguntas/', 'inLanguage' => 'es-CO',
    'isPartOf' => ['@type' => 'WebSite', 'name' => SITE_NAME, 'url' => SITE_URL . '/'],
  ] + ($items ? ['mainEntity' => ['@type' => 'ItemList', 'itemListElement' => $items]] : []),
]);
?>
<body>
<?php page_nav(); ?>

  <!-- PAGE HEADER -->
  <header class="page-header">
    <div class="container">
      <h1 class="page-header__title"><?= e(SERIE_TITLE) ?></h1>
      <p class="page-header__intro page-header__intro--wide"><?= e($description) ?></p>
    </div>
  </header>

  <!-- BOLETINES DE LA SERIE -->
  <section class="repositorio" id="boletines-serie">
    <div class="container">
      <div class="pub-grid" data-feed="serie"<?= $serie !== null ? ' data-ssr' : '' ?>>
<?php if ($serie === null): ?>
        <?= status_msg('Cargando boletines…') ?>
<?php elseif (!$serie): ?>
        <?= status_msg('Pronto publicaremos los boletines de esta serie.') ?>
<?php else: foreach ($serie as $d) echo serie_card($d['item'], '(max-width: 480px) 90vw, (max-width: 768px) 45vw, 320px'); endif; ?>
      </div>
    </div>
  </section>

<?php page_footer(); ?>
</body>
</html>
