<?php
// ── WordPress data, read on the server ──
// The same contract as contenido.js: boletines and
// comunicados are Documentos on fedecolombia.org, tagged "Comisión de Investigación y Acusación", with the
// category deciding boletín vs comunicado. The pages are printed with the content already in the HTML, so search
// engines, LLM crawlers and link previews read it without running JavaScript.

// Use https://staging.fedecolombia.org/wp-json/wp/v2 to test against staging
const WP_API        = 'https://fedecolombia.org/wp-json/wp/v2';
const SITE_URL      = 'https://observatoriocomision.fedecolombia.org';
const OBS_TAG       = 'comision-de-investigacion-y-acusacion';
const TIPOS = [
  'boletin'    => ['cat' => 'boletin-observatorio', 'label' => 'Boletín',    'plural' => 'boletines'],
  'comunicado' => ['cat' => 'comunicado',           'label' => 'Comunicado', 'plural' => 'comunicados'],
];
const BODY_TIPOS    = ['boletin'];   // comunicados stay header-only
const COVER_TIPOS   = ['boletin'];   // comunicados have no image: text-only cards and header
const ULTIMAS_LIMIT = 3;
const ULTIMAS_TIPO  = 'comunicado';  // the home's "Últimas publicaciones" shows only comunicados
// "100 preguntas sobre la Comisión": a one-off series of six boletines, with its own home section and page.
// Boletines tagged SERIE_TAG belong to it. Until that tag exists in WordPress, every boletín counts as part of it.
const SERIE_TAG     = '100-preguntas';
const LIST_FIELDS   = 'id,slug,link,date,modified,categories,tags,title,featured_media,acf.fecha_publicacion,acf.documento_resumen,acf.imagen_tarjeta';

// Answers from WordPress are kept on disk for a few minutes, so a visit doesn't wait on fedecolombia.org and a
// burst of crawler requests doesn't hit it. When WordPress can't be reached, an older copy is used if there is one.
const CACHE_DIR   = __DIR__ . '/../cache';
const CACHE_TTL   = 300;          // seconds a copy counts as fresh
const CACHE_STALE = 7 * 86400;    // how old a copy may be and still stand in when WordPress is down
const WP_TIMEOUT  = 8;

date_default_timezone_set('America/Bogota');

// ── HTTP + cache ──
function wp_http_get(string $url): array {
  if (function_exists('curl_init')) {
    $headers = [];
    $ch = curl_init($url);
    curl_setopt_array($ch, [
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_TIMEOUT        => WP_TIMEOUT,
      CURLOPT_CONNECTTIMEOUT => 4,
      CURLOPT_USERAGENT      => 'Observatorio-Comision/1.0 (+' . SITE_URL . ')',
      CURLOPT_HEADERFUNCTION => function ($ch, $line) use (&$headers) {
        $parts = explode(':', $line, 2);
        if (count($parts) === 2) $headers[strtolower(trim($parts[0]))] = trim($parts[1]);
        return strlen($line);
      },
    ]);
    $body = curl_exec($ch);
    $status = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
    $error = curl_error($ch);
    curl_close($ch);
    if ($body === false || $status < 200 || $status >= 300) throw new RuntimeException(trim("WP $status $url $error"));
    return [$body, $headers];
  }
  $ctx = stream_context_create(['http' => [
    'timeout' => WP_TIMEOUT, 'ignore_errors' => true,
    'header'  => 'User-Agent: Observatorio-Comision/1.0 (+' . SITE_URL . ')',
  ]]);
  $body = @file_get_contents($url, false, $ctx);
  $headers = [];
  $status = 0;
  foreach ($http_response_header ?? [] as $line) {
    if (preg_match('#^HTTP/\S+\s+(\d+)#', $line, $m)) { $status = (int) $m[1]; $headers = []; continue; }
    $parts = explode(':', $line, 2);
    if (count($parts) === 2) $headers[strtolower(trim($parts[0]))] = trim($parts[1]);
  }
  if ($body === false || $status < 200 || $status >= 300) throw new RuntimeException("WP $status $url");
  return [$body, $headers];
}

// Returns ['data' => decoded JSON, 'totalPages' => int]
// Cache entries: 'r' the result, 'fetched' when it came from WordPress, 't' when it counts as fresh from.
function wp_fetch(string $path, array $params = []): array {
  static $memo = [];
  static $offline = false;   // after one failed call, the rest of this request doesn't wait on WordPress again
  $url = WP_API . '/' . $path . ($params ? '?' . http_build_query($params) : '');
  if (isset($memo[$url])) return $memo[$url];

  $file = CACHE_DIR . '/' . sha1($url) . '.json';
  $cached = is_file($file) ? json_decode((string) @file_get_contents($file), true) : null;
  if ($cached && time() - $cached['t'] < CACHE_TTL) return $memo[$url] = $cached['r'];
  $usable = $cached && time() - ($cached['fetched'] ?? $cached['t']) < CACHE_STALE;

  try {
    if ($offline) throw new RuntimeException("WP skipped (unreachable earlier in this request) $url");
    [$body, $headers] = wp_http_get($url);
    $data = json_decode($body, true);
    if (!is_array($data)) throw new RuntimeException("WP: not JSON $url");
    $result = ['data' => $data, 'totalPages' => max(1, (int) ($headers['x-wp-totalpages'] ?? 1))];
    if (!is_dir(CACHE_DIR)) @mkdir(CACHE_DIR, 0755, true);
    @file_put_contents($file, json_encode(['t' => time(), 'fetched' => time(), 'r' => $result]), LOCK_EX);
    return $memo[$url] = $result;
  } catch (Throwable $e) {
    if (!$offline) error_log($e->getMessage());
    $offline = true;
    if ($usable) {
      // Use the old copy, and let the next visits use it for a minute without trying WordPress again
      $cached['t'] = time() - CACHE_TTL + 60;
      @file_put_contents($file, json_encode($cached), LOCK_EX);
      return $memo[$url] = $cached['r'];
    }
    throw $e;
  }
}

// Every page of a collection (100 per request)
function wp_fetch_all(string $path, array $params = []): array {
  $first = wp_fetch($path, $params + ['per_page' => 100, 'page' => 1]);
  $items = $first['data'];
  for ($p = 2; $p <= $first['totalPages']; $p++) {
    $items = array_merge($items, wp_fetch($path, $params + ['per_page' => 100, 'page' => $p])['data']);
  }
  return $items;
}

// Term IDs differ between staging and live, so look them up by slug
function wp_terms(): array {
  static $terms;
  if ($terms) return $terms;
  $tags = wp_fetch('tags', ['slug' => OBS_TAG . ',' . SERIE_TAG, '_fields' => 'id,slug'])['data'];
  $cats = wp_fetch('categories', ['slug' => implode(',', array_column(TIPOS, 'cat')), '_fields' => 'id,slug'])['data'];
  $catIds = [];
  foreach (TIPOS as $tipo => $t) {
    foreach ($cats as $c) if ($c['slug'] === $t['cat']) $catIds[$tipo] = $c['id'];
  }
  $tagIds = array_column($tags, 'id', 'slug');
  return $terms = ['tagId' => $tagIds[OBS_TAG] ?? null, 'serieTagId' => $tagIds[SERIE_TAG] ?? null, 'catIds' => $catIds];
}

// The boletines of "100 preguntas sobre la Comisión", in reading order: by the number in "Boletín N | …", then
// by date. Only the published ones; the rest appear as they're published.
function serie_docs(array $docs): array {
  $serieTagId = wp_terms()['serieTagId'];
  $serie = array_values(array_filter($docs, fn($d) => $d['tipo'] === 'boletin'
    && (!$serieTagId || in_array($serieTagId, $d['item']['tags'] ?? [], true))));
  $num = fn($d) => preg_match('/Bolet[ií]n\s+(\d+)/u', decode_html($d['item']['title']['rendered'] ?? ''), $m) ? (int) $m[1] : PHP_INT_MAX;
  usort($serie, fn($a, $b) => [$num($a), pub_date($a['item'])] <=> [$num($b), pub_date($b['item'])]);
  return $serie;
}

function tipo_of(array $item, array $catIds): ?string {
  foreach ($catIds as $tipo => $id) if (in_array($id, $item['categories'] ?? [], true)) return $tipo;
  return null;
}

// The cover: the document's featured image (the portrait cover that fits the 3:4 slots), or acf.imagen_tarjeta
// when there is none, looked up by ID and put in the shape of ACF's image array (url, alt, width, sizes).
function with_covers(array $items): array {
  $idOf = function ($item) {
    if ((int) ($item['featured_media'] ?? 0)) return (int) $item['featured_media'];
    $t = $item['acf']['imagen_tarjeta'] ?? null;
    return is_array($t) ? null : ((int) $t ?: null);
  };
  $ids = array_values(array_unique(array_filter(array_map($idOf, $items))));
  if (!$ids) return $items;
  try {
    $media = wp_fetch('media', ['include' => implode(',', $ids), 'per_page' => 100, '_fields' => 'id,source_url,alt_text,media_details'])['data'];
  } catch (Throwable $e) {
    return $items;
  }
  $byId = [];
  foreach ($media as $m) {
    $sizes = [];
    foreach ($m['media_details']['sizes'] ?? [] as $name => $sz) {
      $sizes[$name] = $sz['source_url'];
      $sizes["$name-width"] = $sz['width'];
    }
    $byId[$m['id']] = ['url' => $m['source_url'], 'alt' => $m['alt_text'] ?? '', 'width' => $m['media_details']['width'] ?? null, 'sizes' => $sizes];
  }
  foreach ($items as &$item) {
    $id = $idOf($item);
    if ($id && isset($byId[$id])) {
      $item['acf'] = (is_array($item['acf'] ?? null) ? $item['acf'] : []);
      $item['acf']['imagen_tarjeta'] = $byId[$id];
    }
  }
  return $items;
}

// Every tagged boletín and comunicado, newest first, as ['item' => …, 'tipo' => …]
function load_docs(): array {
  ['tagId' => $tagId, 'catIds' => $catIds] = wp_terms();
  if (!$tagId || !$catIds) return [];
  $items = with_covers(wp_fetch_all('doc', [
    'tags' => $tagId, 'categories' => implode(',', $catIds), 'acf_format' => 'standard', '_fields' => LIST_FIELDS,
  ]));
  $docs = [];
  foreach ($items as $item) {
    $tipo = tipo_of($item, $catIds);
    if ($tipo) $docs[] = ['item' => $item, 'tipo' => $tipo];
  }
  usort($docs, fn($a, $b) => pub_date($b['item']) <=> pub_date($a['item']));
  return $docs;
}

// One document by slug, with its body; null when it isn't an Observatorio document
function load_doc(string $slug): ?array {
  ['tagId' => $tagId, 'catIds' => $catIds] = wp_terms();
  if (!$tagId) return null;
  $found = wp_fetch('doc', [
    'slug' => $slug, 'tags' => $tagId, 'acf_format' => 'standard', '_fields' => LIST_FIELDS . ',acf.archivo_pdf,content',
  ])['data'];
  if (!$found) return null;
  $item = with_covers([$found[0]])[0];
  $tipo = tipo_of($item, $catIds);
  return $tipo ? ['item' => $item, 'tipo' => $tipo] : null;
}

// Definitions of the glossary terms marked in a body (<span class="fede-term" data-term="ID">), in the shape the
// FEDe Semáforo script expects. A failed lookup only loses the popovers.
function glossary_terms(string $bodyHtml): array {
  preg_match_all('/class="[^"]*\bfede-term\b[^"]*"[^>]*data-term="(\d+)"|data-term="(\d+)"[^>]*class="[^"]*\bfede-term\b/', $bodyHtml, $m);
  $ids = array_values(array_unique(array_filter(array_merge($m[1], $m[2]))));
  if (!$ids) return [];
  try {
    $items = wp_fetch_all('glosario', ['include' => implode(',', $ids), '_fields' => 'id,slug,title,content']);
  } catch (Throwable $e) {
    return [];
  }
  $terms = [];
  foreach ($items as $t) {
    $terms[$t['id']] = [
      'title'  => decode_html($t['title']['rendered'] ?? ''),
      'def'    => sanitize_html($t['content']['rendered'] ?? ''),
      'anchor' => 'g-' . $t['slug'],
    ];
  }
  return $terms;
}

// ── Small helpers ──
function e($s): string { return htmlspecialchars((string) $s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }

// WP titles arrive HTML-encoded (&#8211; etc.); decode to plain text
function decode_html(?string $html): string {
  return trim(html_entity_decode(strip_tags((string) $html), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
}

// Only absolute http(s) links reach an href
function safe_url($value): ?string {
  return is_string($value) && preg_match('#^https?://[^\s"\'<>]+$#i', $value) ? $value : null;
}

// ACF date picker returns "Ymd" (e.g. 20261003); fall back to the post date
function pub_date(array $item): DateTimeImmutable {
  $ymd = $item['acf']['fecha_publicacion'] ?? '';
  if (is_string($ymd) && preg_match('/^\d{8}$/', $ymd)) return DateTimeImmutable::createFromFormat('!Ymd', $ymd);
  return new DateTimeImmutable($item['date'] ?? 'now');
}

function format_date(DateTimeImmutable $d): string {
  static $meses = ['enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];
  return $d->format('j') . ' de ' . $meses[(int) $d->format('n') - 1] . ' de ' . $d->format('Y');
}

function detail_path(array $item): string { return '/publicaciones/' . rawurlencode($item['slug']) . '/'; }

// A comunicado's main address is its page on fedecolombia.org; a boletín's is its page here
function canonical_url(array $item, string $tipo): string {
  $link = safe_url($item['link'] ?? null);
  if ($tipo === 'comunicado' && $link && preg_match('#^https://(www\.)?fedecolombia\.org/#', $link)) return $link;
  return SITE_URL . detail_path($item);
}

// Plain text cut at a word boundary, for meta descriptions
function excerpt(string $text, int $max = 300): string {
  $text = trim(preg_replace('/\s+/u', ' ', $text));
  if (mb_strlen($text) <= $max) return $text;
  $cut = mb_substr($text, 0, $max);
  return rtrim(mb_substr($cut, 0, (int) mb_strrpos($cut, ' ')), " ,;:.") . '…';
}

// ── Sanitizing the body ──
// The same rules as sanitizeHTML() in contenido.js: the body comes from FEDe's own WordPress, but anything that
// could run code is dropped first: script-like elements, on* handlers, and URLs that aren't http(s), mailto, tel
// or relative. A one-off graphic's own <style> is kept when every rule is scoped to a .fede-… class and it loads
// nothing.
function is_scoped_graphic_style(string $css): bool {
  $code = preg_replace('#/\*.*?\*/#s', '', $css);
  if (preg_match('/@import|url\s*\(|expression\s*\(|<\//i', $code)) return false;
  preg_match_all('/([^{}]+)\{/', $code, $m);
  $preludes = array_filter(array_map('trim', $m[1]), fn($p) => !preg_match('/^@media\b/i', $p));
  if (!$preludes) return false;
  foreach ($preludes as $p) {
    foreach (explode(',', $p) as $sel) if (!preg_match('/^\.fede-[\w-]/', trim($sel))) return false;
  }
  return true;
}

// Parses an HTML fragment inside a wrapper. Returns [wrapper element, function that serializes a node].
// PHP 8.4+ parses like a browser (HTML5). Older versions fall back to libxml, an HTML4 parser. OBS_LIBXML=1 in the
// environment forces the fallback, to test it.
function parse_fragment(string $html): array {
  $wrapped = '<html><body><div id="obs-root">' . $html . '</div></body></html>';
  if (class_exists('Dom\HTMLDocument') && !getenv('OBS_LIBXML')) {
    $doc = Dom\HTMLDocument::createFromString('<!DOCTYPE html>' . $wrapped, LIBXML_NOERROR);
    return [$doc->getElementById('obs-root'), fn($n) => $doc->saveHtml($n)];
  }
  $doc = new DOMDocument();
  libxml_use_internal_errors(true);
  $doc->loadHTML('<?xml encoding="UTF-8"?>' . $wrapped, LIBXML_NOERROR | LIBXML_NOWARNING);
  libxml_clear_errors();
  return [$doc->getElementById('obs-root'), fn($n) => $doc->saveHTML($n)];
}

function sanitize_html(string $html): string {
  if (trim($html) === '') return '';
  [$root, $save] = parse_fragment($html);
  if (!$root) return '';

  $unsafe = ['script', 'style', 'link', 'meta', 'base', 'object', 'embed', 'frame', 'frameset', 'template'];
  $all = [];
  foreach ($root->getElementsByTagName('*') as $el) $all[] = $el;
  foreach ($all as $el) {
    if (!$el->parentNode) continue;
    $tag = strtolower($el->localName);
    if (in_array($tag, $unsafe, true)) {
      if ($tag === 'style' && is_scoped_graphic_style($el->textContent)) {
        foreach (iterator_to_array($el->attributes) as $a) $el->removeAttribute($a->nodeName);
        continue;
      }
      $el->parentNode->removeChild($el);
      continue;
    }
    if ($tag === 'iframe' && !preg_match('/^https:/i', (string) $el->getAttribute('src'))) {
      $el->parentNode->removeChild($el);
      continue;
    }
    foreach (iterator_to_array($el->attributes) as $a) {
      $name = strtolower($a->nodeName);
      $url = preg_replace('/[\x00-\x20]/', '', $a->nodeValue);
      $isUrlAttr = preg_match('/^(href|src|action|formaction|xlink:href|poster|background)$/', $name);
      if (str_starts_with($name, 'on') || $name === 'srcdoc'
          || ($isUrlAttr && !preg_match('/^(https?:|mailto:|tel:|#|\/|\.|\?|[^:]*$)/i', $url))) {
        $el->removeAttribute($a->nodeName);
      }
    }
  }

  $out = '';
  foreach ($root->childNodes as $child) $out .= $save($child);
  return $out;
}

// The "Semáforo y posición" box, if it's a top-level block of the body, comes out separately: as in the plugin, it
// spans the full width above the index and the text. Returns [box HTML, rest of the body HTML].
function split_posicion(string $html): array {
  if (!preg_match('/class="[^"]*\b(wp-block-fede-posicion|fede-posicion)\b/', $html)) return ['', $html];
  [$root, $save] = parse_fragment($html);
  $top = '';
  $rest = '';
  foreach ($root->childNodes as $child) {
    $cls = $child->nodeType === XML_ELEMENT_NODE ? ' ' . $child->getAttribute('class') . ' ' : '';
    if ($top === '' && preg_match('/\s(wp-block-fede-posicion|fede-posicion)\s/', $cls)) $top = $save($child);
    else $rest .= $save($child);
  }
  return [$top, $rest];
}
