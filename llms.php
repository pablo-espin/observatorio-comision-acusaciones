<?php
// /llms.txt (rewritten here by .htaccess): a plain-text guide to the site for language models (llmstxt.org).
// The pages themselves carry the full text in their HTML; this only says what's here and where.
require __DIR__ . '/inc/wp.php';

try {
  $docs = load_docs();
} catch (Throwable $e) {
  // WordPress unreachable and nothing cached: tell crawlers to come back rather than serve an empty list
  http_response_code(503);
  header('Retry-After: 300');
  exit;
}

$line = function (array $d): string {
  $title = decode_html($d['item']['title']['rendered'] ?? '');
  $date = format_date(pub_date($d['item']));
  $summary = $d['item']['acf']['documento_resumen'] ?? '';
  $text = "- [$title](" . canonical_url($d['item'], $d['tipo']) . "): $date.";
  return $text . (is_string($summary) && $summary !== '' ? ' ' . excerpt($summary, 400) : '') . "\n";
};

header('Content-Type: text/plain; charset=UTF-8');
echo "# Observatorio de la Comisión de Acusaciones\n\n";
echo "> Observatorio independiente de la Fundación para el Estado de Derecho (FEDe. Colombia) que recopila, analiza y divulga información verificable sobre la Comisión de Investigación y Acusación de la Cámara de Representantes de Colombia: el órgano que investiga y acusa al presidente de la República, a los magistrados de las altas cortes y al fiscal general.\n\n";
echo "El sitio está en español (Colombia). Publica boletines de análisis, cuyo texto completo está en este sitio, y comunicados de prensa, cuya versión principal está en fedecolombia.org. La página de inicio presenta datos clave, la serie «100 preguntas sobre la Comisión», los últimos comunicados, qué observa el Observatorio, decisiones judiciales relevantes y líneas de mejora institucional.\n\n";
echo "## Páginas principales\n\n";
echo '- [Inicio](' . SITE_URL . "/): datos clave, la serie «100 preguntas sobre la Comisión», últimos comunicados, qué observa el Observatorio, decisiones judiciales y líneas de mejora institucional.\n";
echo '- [100 preguntas sobre la Comisión](' . SITE_URL . "/100-preguntas/): serie especial de seis boletines que explica la Comisión en lenguaje claro.\n";
echo '- [Quiénes componen la Comisión](' . SITE_URL . "/la-comision/): integrantes y mesa directiva de la Comisión para el período 2026-2030.\n";
echo '- [Publicaciones](' . SITE_URL . "/publicaciones/): todos los boletines y comunicados.\n\n";
foreach (TIPOS as $tipo => $t) {
  $mine = array_filter($docs, fn($d) => $d['tipo'] === $tipo);
  if (!$mine) continue;
  echo '## ' . ucfirst($t['plural']) . "\n\n";
  foreach ($mine as $d) echo $line($d);
  echo "\n";
}
echo "## Optional\n\n";
echo "- [Fundación para el Estado de Derecho](https://fedecolombia.org/): la organización detrás del Observatorio.\n";
echo "- [Glosario de FEDe](https://fedecolombia.org/glosario/): definiciones de los términos jurídicos usados en los boletines.\n";
