<?php
// Local preview only (never needed on Hostinger, where .htaccess does this):
//   php -S localhost:8000 router.php
// Mirrors the clean addresses and redirects in .htaccess.
$path = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
$redirect = function (string $to) { header("Location: $to", true, 301); exit; };

if (preg_match('#^/(inc|cache|tools)(/|$)#', $path)) { http_response_code(403); exit; }
if ($path === '/publicacion.html') {
  $redirect(isset($_GET['slug']) ? '/publicaciones/' . rawurlencode($_GET['slug']) . '/' : '/publicaciones/');
}
if ($path === '/publicaciones.html' || $path === '/publicaciones') $redirect('/publicaciones/');
if ($path === '/index.html') $redirect('/');
if ($path === '/la-comision.php' || $path === '/la-comision') $redirect('/la-comision/');
if ($path === '/cien-preguntas.php' || $path === '/100-preguntas') $redirect('/100-preguntas/');
if ($path === '/' ) { require __DIR__ . '/index.php'; return true; }
if ($path === '/la-comision/') { require __DIR__ . '/la-comision.php'; return true; }
if ($path === '/100-preguntas/') { require __DIR__ . '/cien-preguntas.php'; return true; }
if ($path === '/publicaciones/') { require __DIR__ . '/publicaciones.php'; return true; }
if (preg_match('#^/publicaciones/([^/]+)$#', $path, $m)) $redirect("/publicaciones/{$m[1]}/");
if (preg_match('#^/publicaciones/([^/]+)/$#', $path, $m)) { $_GET['slug'] = $m[1]; require __DIR__ . '/publicacion.php'; return true; }
if ($path === '/sitemap.xml') { require __DIR__ . '/sitemap.php'; return true; }
if ($path === '/llms.txt') { require __DIR__ . '/llms.php'; return true; }
return false;   // static files as they are
