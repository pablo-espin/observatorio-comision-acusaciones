// ── CONTENIDO DINÁMICO (WordPress REST API) ──
// Boletines and comunicados are Documentos on fedecolombia.org. The tag
// "Comisión de Investigación y Acusación" decides what shows here; the category
// decides whether it's a boletín or a comunicado.
//
// The PHP pages print this content on the server (inc/wp.php, inc/plantilla.php) and mark the container with
// data-ssr. Then this script only adds behaviour (carousel, summary fitting, the boletín index and popovers).
// Without data-ssr (WordPress was unreachable from the server), it fetches and renders in the browser as before.

// Use https://staging.fedecolombia.org/wp-json/wp/v2 to test against staging
const WP_API = 'https://fedecolombia.org/wp-json/wp/v2';

const DOCS_ENDPOINT = 'doc';
const OBS_TAG       = 'comision-de-investigacion-y-acusacion';  // tag slug
const TIPOS = {
  boletin:    { cat: 'boletin-observatorio', label: 'Boletín',    plural: 'boletines' },
  comunicado: { cat: 'comunicado',           label: 'Comunicado', plural: 'comunicados' },
};
const ULTIMAS_LIMIT = 3;
const ULTIMAS_TIPO  = 'comunicado';   // the home's "Últimas publicaciones" shows only comunicados
const COVER_TIPOS   = ['boletin'];    // comunicados have no image: text-only cards and header
// "100 preguntas sobre la Comisión": boletines with this tag (every boletín while the tag doesn't exist)
const SERIE_TAG     = '100-preguntas';

// ── Helpers ──
async function wpFetch(path, params = {}) {
  const url = new URL(`${WP_API}/${path}`);
  Object.entries(params).forEach(([k, v]) => url.searchParams.set(k, v));
  const res = await fetch(url);
  if (!res.ok) throw new Error(`WP ${res.status} ${url}`);
  return { data: await res.json(), totalPages: +res.headers.get('X-WP-TotalPages') || 1 };
}

// Fetches every page of a collection (100 per request)
async function wpFetchAll(path, params = {}) {
  const first = await wpFetch(path, { ...params, per_page: 100, page: 1 });
  const rest = await Promise.all(
    Array.from({ length: first.totalPages - 1 }, (_, i) =>
      wpFetch(path, { ...params, per_page: 100, page: i + 2 }).then(r => r.data))
  );
  return first.data.concat(...rest);
}

// Term IDs differ between staging and live, so look them up by slug
let termsPromise;
function getTerms() {
  termsPromise ??= Promise.all([
    wpFetch('tags', { slug: `${OBS_TAG},${SERIE_TAG}`, _fields: 'id,slug' }),
    wpFetch('categories', { slug: Object.values(TIPOS).map(t => t.cat).join(','), _fields: 'id,slug' }),
  ]).then(([tags, cats]) => {
    const catIds = {};
    Object.entries(TIPOS).forEach(([tipo, t]) => {
      const cat = cats.data.find(c => c.slug === t.cat);
      if (cat) catIds[tipo] = cat.id;
    });
    const tagId = slug => tags.data.find(t => t.slug === slug)?.id;
    return { tagId: tagId(OBS_TAG), serieTagId: tagId(SERIE_TAG), catIds };
  });
  return termsPromise;
}

const tipoOf = (item, catIds) =>
  Object.keys(catIds).find(tipo => item.categories?.includes(catIds[tipo]));

const escapeHTML = str => String(str ?? '').replace(/[&<>"']/g, c => ({
  '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;',
}[c]));

// WP titles arrive HTML-encoded (&#8211; etc.); decode to plain text
const decodeHTML = html => new DOMParser().parseFromString(html || '', 'text/html').body.textContent;

// Only http(s) links reach an href
function safeURL(value) {
  try {
    const url = new URL(value, location.href);
    return /^https?:$/.test(url.protocol) ? url.href : null;
  } catch { return null; }
}

// ACF date picker returns "Ymd" (e.g. 20261003); fall back to the post date
function pubDate(item) {
  const ymd = item.acf?.fecha_publicacion;
  if (ymd && /^\d{8}$/.test(ymd)) {
    return new Date(+ymd.slice(0, 4), +ymd.slice(4, 6) - 1, +ymd.slice(6, 8));
  }
  return new Date(item.date);
}

const formatDate = d => d.toLocaleDateString('es-CO', { day: 'numeric', month: 'long', year: 'numeric' });

const byDateDesc = (a, b) => pubDate(b) - pubDate(a);

// srcset from an ACF image array, so cards don't download the full-size cover
function imgAttrs(img, sizes) {
  if (!img || typeof img !== 'object' || !safeURL(img.url)) return null;
  const candidates = ['medium', 'medium_large', 'large']
    .filter(s => safeURL(img.sizes?.[s]))
    .map(s => `${img.sizes[s]} ${img.sizes[`${s}-width`]}w`);
  candidates.push(`${img.url} ${img.width}w`);
  return `src="${escapeHTML(img.sizes?.medium_large || img.url)}" srcset="${escapeHTML(candidates.join(', '))}" sizes="${sizes}"`;
}

// Cover image, or a plain blue placeholder when the document has none
function coverHTML(item, tipo, sizes, alt = '') {
  const img = imgAttrs(item.acf?.imagen_tarjeta, sizes);
  return img
    ? `<img ${img} alt="${escapeHTML(alt)}" loading="lazy">`
    : `<span class="cover-placeholder" aria-hidden="true">${escapeHTML(TIPOS[tipo].label)}</span>`;
}

function metaHTML(item, tipo) {
  return `
    <p class="pub-card__meta">
      <span class="tag tag--${tipo}">${escapeHTML(TIPOS[tipo].label)}</span>
      <time datetime="${pubDate(item).toISOString().slice(0, 10)}">${formatDate(pubDate(item))}</time>
    </p>`;
}

const detailURL = item => `/publicaciones/${encodeURIComponent(item.slug)}/`;

// Each card's summary shows as many whole lines as fit in its card (at least three), recalculated when the
// cards change size. See .pub-card__summary in styles.css.
const summaryObserver = 'ResizeObserver' in window ? new ResizeObserver(entries => {
  for (const { target: s } of entries) {
    const lh = parseFloat(getComputedStyle(s).lineHeight) || 21;
    const lines = Math.max(3, Math.floor((s.clientHeight + 2) / lh));
    const n = String(lines);
    if (s.style.webkitLineClamp !== n) { s.style.webkitLineClamp = n; s.style.lineClamp = n; }
    // The clamp doesn't hide the spare height below the last line, where the top of the next line would show
    const spare = Math.max(0, s.clientHeight - lines * lh);
    s.style.clipPath = spare > 0.5 ? `inset(0 0 ${spare}px 0)` : '';
  }
}) : null;
function fitSummaries(root) {
  if (summaryObserver) root.querySelectorAll('.pub-card__summary').forEach(s => summaryObserver.observe(s));
}

// ── Card template ──
// Boletines get their cover; comunicados are text-only cards
function pubCard(item, tipo, sizes) {
  const cover = COVER_TIPOS.includes(tipo);
  return `
    <a class="pub-card${cover ? '' : ' pub-card--texto'}" href="${detailURL(item)}">
      ${cover ? `<div class="pub-card__cover">${coverHTML(item, tipo, sizes)}</div>` : ''}
      <div class="pub-card__body">
        ${metaHTML(item, tipo)}
        <h3 class="pub-card__title">${escapeHTML(decodeHTML(item.title?.rendered))}</h3>
        ${item.acf?.documento_resumen ? `<p class="pub-card__summary">${escapeHTML(item.acf.documento_resumen)}</p>` : ''}
      </div>
    </a>`;
}

// Card of the "100 preguntas" series: cover and title only (no tag, date or summary)
function serieCard(item, sizes) {
  return `
    <a class="pub-card pub-card--serie" href="${detailURL(item)}">
      <div class="pub-card__cover">${coverHTML(item, 'boletin', sizes)}</div>
      <div class="pub-card__body">
        <h3 class="pub-card__title">${escapeHTML(decodeHTML(item.title?.rendered))}</h3>
      </div>
    </a>`;
}

const statusMsg = text => `<p class="feed-status" role="status">${escapeHTML(text)}</p>`;

// Every tagged boletín and comunicado, newest first, each with its tipo attached
const LIST_FIELDS = 'id,slug,date,categories,tags,title,featured_media,acf.fecha_publicacion,acf.documento_resumen,acf.imagen_tarjeta';

// The cover: the document's featured image (imagen destacada, the portrait cover that fits the 3:4 cover slots),
// or acf.imagen_tarjeta when there is none. Images are looked up by ID in the media library and turned into the
// same shape as ACF's image array (url, alt, width, sizes), so imgAttrs() works either way.
async function withCovers(items) {
  const idOf = item => {
    if (+item.featured_media) return +item.featured_media;
    const t = item.acf?.imagen_tarjeta;
    if (t && typeof t === 'object') return null;   // already an image array: used as is
    return +t || null;
  };
  const ids = [...new Set(items.map(idOf).filter(Boolean))];
  if (!ids.length) return items;
  let media = [];
  try {
    media = (await wpFetch('media', { include: ids.join(','), per_page: 100, _fields: 'id,source_url,alt_text,media_details' })).data;
  } catch (err) {
    console.error(err);
    return items;
  }
  const byId = new Map(media.map(m => {
    const sizes = {};
    for (const [name, sz] of Object.entries(m.media_details?.sizes || {})) {
      sizes[name] = sz.source_url;
      sizes[`${name}-width`] = sz.width;
    }
    return [m.id, { url: m.source_url, alt: m.alt_text || '', width: m.media_details?.width, sizes }];
  }));
  items.forEach(item => {
    const img = byId.get(idOf(item));
    if (img) item.acf = { ...(item.acf || {}), imagen_tarjeta: img };
  });
  return items;
}

async function loadDocs() {
  const { tagId, catIds } = await getTerms();
  if (!tagId || !Object.keys(catIds).length) return [];
  const items = await wpFetchAll(DOCS_ENDPOINT, {
    tags: tagId,
    categories: Object.values(catIds).join(','),
    acf_format: 'standard',
    _fields: LIST_FIELDS,
  });
  await withCovers(items);
  return items
    .map(item => ({ item, tipo: tipoOf(item, catIds) }))
    .filter(d => d.tipo)
    .sort((a, b) => byDateDesc(a.item, b.item));
}

// The boletines of "100 preguntas sobre la Comisión", in reading order: by the number in "Boletín N | …", then by date
async function serieDocs(docs) {
  const { serieTagId } = await getTerms();
  const num = d => +(decodeHTML(d.item.title?.rendered).match(/Bolet[ií]n\s+(\d+)/u)?.[1] ?? Infinity);
  return docs
    .filter(d => d.tipo === 'boletin' && (!serieTagId || d.item.tags?.includes(serieTagId)))
    .sort((a, b) => num(a) - num(b) || pubDate(a.item) - pubDate(b.item));
}

// ── Series grid (home section and its page) ──
async function loadSerie(grid) {
  if (grid.hasAttribute('data-ssr')) return fitSummaries(grid);
  let serie;
  try {
    serie = await serieDocs(await loadDocs());
  } catch (err) {
    console.error(err);
    grid.innerHTML = statusMsg('No pudimos cargar el contenido. Intente de nuevo más tarde.');
    return;
  }
  const section = grid.closest('section[hidden]');
  if (section && !serie.length) return;   // home: the section stays hidden
  grid.innerHTML = serie.length
    ? serie.map(d => serieCard(d.item, '(max-width: 480px) 90vw, (max-width: 768px) 45vw, 320px')).join('')
    : statusMsg('Pronto publicaremos los boletines de esta serie.');
  if (section) section.hidden = false;
  fitSummaries(grid);
}

// ── Home: últimas publicaciones (comunicados only) ──
async function loadUltimas(section) {
  if (section.hasAttribute('data-ssr')) {
    const carousel = section.querySelector('.carousel');
    fitSummaries(carousel);
    initCarousel(carousel);
    return;
  }
  const docs = (await loadDocs()).filter(d => d.tipo === ULTIMAS_TIPO).slice(0, ULTIMAS_LIMIT);
  if (!docs.length) return;
  const carousel = section.querySelector('.carousel');
  carousel.querySelector('.carousel__track').innerHTML =
    docs.map(d => pubCard(d.item, d.tipo, '(max-width: 768px) 80vw, 320px')).join('');
  section.hidden = false;
  fitSummaries(carousel);
  initCarousel(carousel);
}

// ── Publicaciones page: one fetch, split into the two sections ──
async function loadRepositorio(grids) {
  if ([...grids].every(g => g.hasAttribute('data-ssr'))) {
    grids.forEach(fitSummaries);
    return;
  }
  let docs;
  try {
    docs = await loadDocs();
  } catch (err) {
    console.error(err);
    grids.forEach(g => { g.innerHTML = statusMsg('No pudimos cargar el contenido. Intente de nuevo más tarde.'); });
    return;
  }
  grids.forEach(grid => {
    const tipo = grid.dataset.tipo;
    const mine = docs.filter(d => d.tipo === tipo);
    grid.innerHTML = mine.length
      ? mine.map(d => pubCard(d.item, tipo, '(max-width: 480px) 90vw, (max-width: 768px) 45vw, 320px')).join('')
      : statusMsg(`Aún no hay ${TIPOS[tipo].plural} publicados.`);
    fitSummaries(grid);
  });
  // Content above the anchor just changed height; land on the right section
  if (location.hash) document.querySelector(location.hash)?.scrollIntoView();
}

// ── Boletín body ──
// Boletines show their full text under the header card, laid out like a Semáforo on fedecolombia.org:
// side index on desktop, sticky bar + drawer on phones, footnote and glossary popovers. WordPress sends
// the body already rendered as block HTML; vendor/wordpress/wp-blocks.css and
// vendor/fede-semaforo/semaforo.css style it, and vendor/fede-semaforo/semaforo.js (the FEDe Semáforo
// plugin's own front-end script, unmodified) builds the index and popovers once the body is in the page.
// fedecolombia.org itself shows only the summary and PDF for these documents.
const BODY_TIPOS   = ['boletin'];   // comunicados stay header-only
const SEM_SCRIPT   = '/vendor/fede-semaforo/semaforo.js?v=c438c99b';
const GLOSSARY_URL = 'https://fedecolombia.org/glosario/';
const SEM_I18N = {
  index: 'Índice', openIndex: 'Abrir índice', closeIndex: 'Cerrar índice', close: 'Cerrar',
  note: 'Nota', seeSources: 'Ver en fuentes', seeGlossary: 'Ver en el glosario',
};

// The body is the only remote HTML this site inserts as HTML. It comes from FEDe's own WordPress, but
// anything that could run code is dropped first: script-like elements, on* handlers, and URLs that
// aren't http(s), mailto, tel or relative.
const UNSAFE_TAGS  = 'script, style, link, meta, base, object, embed, frame, frameset, template';
// Exception: the <style> of a one-off graphic (a Custom HTML block made with FEDe's graphics rules) is kept when
// all its rules are scoped to a .fede-… class and it loads nothing (no @import, no url()). Any other <style> goes.
function isScopedGraphicStyle(css) {
  const code = css.replace(/\/\*[\s\S]*?\*\//g, '');
  if (/@import|url\s*\(|expression\s*\(|<\//i.test(code)) return false;
  const preludes = [...code.matchAll(/([^{}]+)\{/g)].map(m => m[1].trim()).filter(p => !/^@media\b/i.test(p));
  return preludes.length > 0 && preludes.every(p => p.split(',').every(sel => /^\.fede-[\w-]/.test(sel.trim())));
}
const URL_ATTRS    = /^(href|src|action|formaction|xlink:href|poster|background)$/i;
const SAFE_URL     = /^(https?:|mailto:|tel:|#|\/|\.|\?|[^:]*$)/i;

function sanitizeHTML(html) {
  const doc = new DOMParser().parseFromString(html || '', 'text/html');
  doc.body.querySelectorAll(UNSAFE_TAGS).forEach(n => {
    if (n.tagName === 'STYLE' && isScopedGraphicStyle(n.textContent)) {
      [...n.attributes].forEach(({ name }) => n.removeAttribute(name));
      return;
    }
    n.remove();
  });
  doc.body.querySelectorAll('*').forEach(el => {
    if (el.tagName === 'IFRAME' && !/^https:/i.test(el.getAttribute('src') || '')) return el.remove();
    [...el.attributes].forEach(({ name, value }) => {
      const url = value.replace(/[\u0000- ]/g, '');
      if (/^on/i.test(name) || name.toLowerCase() === 'srcdoc' || (URL_ATTRS.test(name) && !SAFE_URL.test(url))) {
        el.removeAttribute(name);
      }
    });
  });
  return doc.body;
}

// Definitions of the glossary terms marked in the text (<span class="fede-term" data-term="ID">),
// in the shape the plugin script expects. A failed lookup only loses the popovers.
async function glossaryTerms(body) {
  const ids = [...new Set([...body.querySelectorAll('.fede-term[data-term]')]
    .map(s => s.dataset.term).filter(id => /^\d+$/.test(id)))];
  if (!ids.length) return {};
  try {
    const items = await wpFetchAll('glosario', { include: ids.join(','), _fields: 'id,slug,title,content' });
    return Object.fromEntries(items.map(t => [t.id, {
      title: decodeHTML(t.title?.rendered),
      def: sanitizeHTML(t.content?.rendered).innerHTML,
      anchor: `g-${t.slug}`,
    }]));
  } catch (err) {
    console.error(err);
    return {};
  }
}

function loadScript(src) {
  return new Promise((resolve, reject) => {
    const s = document.createElement('script');
    s.src = src;
    s.onload = resolve;
    s.onerror = () => reject(new Error(`No se pudo cargar ${src}`));
    document.body.append(s);
  });
}

// Same markup as fede_sem_body_html() in the plugin (inc/frontend.php), which the script relies on.
const CUERPO_HTML = `
  <div class="fede-sem">
    <div class="fede-sem-bar">
      <button type="button" class="fede-sem-toggle" aria-controls="fede-sem-rail" aria-expanded="false" aria-label="${SEM_I18N.openIndex}">
        <svg class="fede-sem-bars" viewBox="0 0 20 20" aria-hidden="true"><path d="M2 5h16M2 10h16M2 15h16" stroke="currentColor" stroke-width="2"/></svg>
        <svg class="fede-sem-x" viewBox="0 0 20 20" aria-hidden="true"><path d="M4 4l12 12M16 4L4 16" stroke="currentColor" stroke-width="2"/></svg>
      </button>
      <span class="fede-sem-cur"></span>
    </div>
    <div class="fede-sem-scrim" aria-hidden="true"></div>
    <div class="fede-sem-layout">
      <nav class="fede-sem-rail" id="fede-sem-rail" aria-label="${SEM_I18N.index}">
        <p class="fede-sem-eyebrow">${SEM_I18N.index}</p>
        <ol></ol>
      </nav>
      <div class="fede-sem-body"></div>
    </div>
  </div>
  <div class="fede-sem-pop" role="dialog" hidden></div>`;

async function renderCuerpo(main, html) {
  const content = sanitizeHTML(html);
  if (!content.textContent.trim()) return;

  const section = document.createElement('section');
  // wp-embed-responsive: WordPress's body class that makes embedded videos keep their aspect ratio
  section.className = 'detalle__cuerpo wp-embed-responsive';
  section.innerHTML = CUERPO_HTML;
  const sem = section.querySelector('.fede-sem');

  // As in the plugin: a "Semáforo y posición" box spans the full width above the index and the text.
  const posicion = [...content.children].find(el => el.matches('.wp-block-fede-posicion, .fede-posicion'));
  if (posicion) {
    const top = document.createElement('div');
    top.className = 'fede-sem-top';
    top.append(posicion);
    sem.prepend(top);
  }
  sem.querySelector('.fede-sem-body').append(...content.childNodes);
  main.append(section);
  await startCuerpo(sem, await glossaryTerms(sem));
}

// Index, popovers and the rest of the body's behaviour, once the body is in the page (printed by the server or
// rendered above).
async function startCuerpo(sem, terms) {
  // The sticky index and bar sit under the fixed nav, whose height changes with the screen width.
  const nav = document.getElementById('nav');
  if (nav) {
    new ResizeObserver(() => document.documentElement.style.setProperty('--nav-real', `${nav.offsetHeight}px`)).observe(nav);
  }

  window.FEDE_SEM = { i18n: SEM_I18N, terms, glossaryUrl: GLOSSARY_URL };
  await loadScript(SEM_SCRIPT);

  // The script gives headings their ids; a shared link to a section can only land now.
  if (location.hash) document.getElementById(decodeURIComponent(location.hash.slice(1)))?.scrollIntoView();
}

// ── Detail page ──
// Header card for every document: cover, meta, title, summary and PDF. Boletines add their body below.
async function loadDetalle(main) {
  if (main.hasAttribute('data-ssr')) {
    const sem = main.querySelector('.fede-sem');
    if (sem) {
      let terms = {};
      try { terms = JSON.parse(document.getElementById('fede-sem-terms')?.textContent || '{}'); } catch {}
      startCuerpo(sem, terms).catch(console.error);
    }
    return;
  }
  const container = main.querySelector('.container');
  const slug = main.dataset.slug || new URLSearchParams(location.search).get('slug');
  const notFound = () => {
    container.innerHTML = `
      ${statusMsg('No encontramos esta publicación.')}
      <a href="/publicaciones/" class="link-more">Ver todas las publicaciones</a>`;
  };
  if (!slug) return notFound();

  let item, tipo;
  try {
    const { tagId, catIds } = await getTerms();
    if (!tagId) return notFound();
    ({ data: [item] } = await wpFetch(DOCS_ENDPOINT, {
      slug,
      tags: tagId,
      acf_format: 'standard',
      _fields: `${LIST_FIELDS},acf.archivo_pdf,content`,
    }));
    if (item) await withCovers([item]);
    tipo = item && tipoOf(item, catIds);
  } catch (err) {
    console.error(err);
    container.innerHTML = statusMsg('No pudimos cargar la publicación. Intente de nuevo más tarde.');
    return;
  }
  if (!tipo) return notFound();

  const acf = item.acf || {};
  const title = decodeHTML(item.title?.rendered);
  const pdf = safeURL(typeof acf.archivo_pdf === 'string' ? acf.archivo_pdf : acf.archivo_pdf?.url);

  document.title = `${title} - Observatorio de la Comisión de Acusaciones`;

  container.innerHTML = `
    <a href="/publicaciones/" class="detalle__back">← Volver a publicaciones</a>
    <div class="detalle__header${COVER_TIPOS.includes(tipo) ? '' : ' detalle__header--texto'}">
      ${COVER_TIPOS.includes(tipo) ? `<div class="detalle__cover">
        ${coverHTML(item, tipo, '(max-width: 768px) 80vw, 340px', acf.imagen_tarjeta?.alt)}
      </div>` : ''}
      <div class="detalle__intro">
        ${metaHTML(item, tipo)}
        <h1 class="detalle__title">${escapeHTML(title)}</h1>
        ${acf.documento_resumen ? `<p class="detalle__summary">${escapeHTML(acf.documento_resumen)}</p>` : ''}
        ${pdf ? `<a href="${escapeHTML(pdf)}" class="btn-download" target="_blank" rel="noopener" download>Descargar PDF</a>` : ''}
      </div>
    </div>`;

  if (BODY_TIPOS.includes(tipo) && item.content && !item.content.protected) {
    renderCuerpo(main, item.content.rendered).catch(console.error);
  }
}

// ── Boot: each loader runs only if its container is on the page ──
const ultimasSection = document.getElementById('ultimas-publicaciones');
if (ultimasSection) loadUltimas(ultimasSection).catch(console.error);

document.querySelectorAll('[data-feed="serie"]').forEach(grid => loadSerie(grid).catch(console.error));

const repoGrids = document.querySelectorAll('[data-feed="repositorio"]');
if (repoGrids.length) loadRepositorio(repoGrids);

const detalleMain = document.querySelector('[data-feed="detalle"]');
if (detalleMain) loadDetalle(detalleMain);
