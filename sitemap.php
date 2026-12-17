<?php
// /sitemap.xml (rewritten here by .htaccess). Lists the pages whose main address is this site: the home, the
// publicaciones page and every boletín. Comunicados are left out: their main address is on fedecolombia.org.
require __DIR__ . '/inc/wp.php';

try {
  $docs = load_docs();
} catch (Throwable $e) {
  // WordPress unreachable and nothing cached: tell crawlers to come back rather than serve an empty list
  http_response_code(503);
  header('Retry-After: 300');
  exit;
}

$urls = [
  ['loc' => SITE_URL . '/', 'lastmod' => date('Y-m-d', filemtime(__DIR__ . '/index.php'))],
  ['loc' => SITE_URL . '/100-preguntas/', 'lastmod' => ($serie = serie_docs($docs)) ? max(array_map(fn($d) => pub_date($d['item']), $serie))->format('Y-m-d') : null],
  ['loc' => SITE_URL . '/publicaciones/', 'lastmod' => $docs ? pub_date($docs[0]['item'])->format('Y-m-d') : null],
  ['loc' => SITE_URL . '/la-comision/', 'lastmod' => date('Y-m-d', filemtime(__DIR__ . '/la-comision.php'))],
];
foreach ($docs as $d) {
  if ($d['tipo'] !== 'boletin') continue;
  $mod = !empty($d['item']['modified']) ? new DateTimeImmutable($d['item']['modified']) : pub_date($d['item']);
  $urls[] = ['loc' => SITE_URL . detail_path($d['item']), 'lastmod' => $mod->format('Y-m-d')];
}

header('Content-Type: application/xml; charset=UTF-8');
echo '<?xml version="1.0" encoding="UTF-8"?>', "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">', "\n";
foreach ($urls as $u) {
  echo '  <url><loc>', e($u['loc']), '</loc>', $u['lastmod'] ? '<lastmod>' . $u['lastmod'] . '</lastmod>' : '', "</url>\n";
}
echo "</urlset>\n";
