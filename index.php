<?php
// Home: /. "100 preguntas sobre la Comisión" and the "Últimas publicaciones" carousel (comunicados only) are printed
// on the server from WordPress; the rest is static.
require __DIR__ . '/inc/plantilla.php';

try {
  $docs = load_docs();
  $serie = serie_docs($docs);
  $ultimas = array_slice(array_values(array_filter($docs, fn($d) => $d['tipo'] === ULTIMAS_TIPO)), 0, ULTIMAS_LIMIT);
} catch (Throwable $e) {
  $serie = $ultimas = null;   // WordPress unreachable and nothing cached: contenido.js tries again in the browser
}

page_head([
  'title' => 'Observatorio de la Comisión de Acusaciones - Fundación para el Estado de Derecho',
  'description' => 'Observatorio independiente orientado a recopilar, analizar y divulgar información verificable sobre el funcionamiento de la Comisión de Acusaciones. Un proyecto de la Fundación para el Estado de Derecho.',
  'canonical' => SITE_URL . '/',
  'og_title' => 'Observatorio de la Comisión de Acusaciones',
  'og_description' => 'Transparencia, trazabilidad y rendición de cuentas sobre la Comisión de Investigación y Acusación. Un proyecto de la Fundación para el Estado de Derecho.',
  'jsonld' => [
    '@context' => 'https://schema.org', '@type' => 'WebSite', 'name' => SITE_NAME, 'url' => SITE_URL . '/',
    'inLanguage' => 'es-CO', 'publisher' => org_ld(),
    'description' => 'Observatorio independiente que recopila, analiza y divulga información verificable sobre la Comisión de Investigación y Acusación de la Cámara de Representantes de Colombia.',
  ],
]);
?>
<body>

<?php page_nav(); ?>

  <!-- HERO -->
  <section class="hero" id="hero">
    <div class="hero__glow"></div>
    <div class="hero__content">
      <h1 class="hero__logo-box">
        <img src="img/logo-observatorio.svg" alt="Observatorio de la Comisión de Acusaciones">
      </h1>
      <p class="hero__subtitle">Un proyecto de la Fundación para el Estado de Derecho</p>
    </div>
    <img src="img/hero-observatorio5.webp" alt="" class="hero__img">
  </section>

  <!-- INTRO -->
  <section class="intro" id="intro">
    <div class="container">
      <div class="intro__callout">
        <p>La ciudadanía tiene derecho a saber cómo funciona la institución encargada de investigar a los más altos funcionarios del Estado.</p>
      </div>
      <div class="intro__body">
        <p>La Comisión de Investigación y Acusación de la Cámara de Representantes tiene una de las responsabilidades más importantes del sistema constitucional colombiano: investigar al Presidente de la República, al Fiscal General de la Nación y a los magistrados de las altas cortes.</p>
        <p>A pesar de la trascendencia de esta función, todavía es difícil saber cuántas denuncias recibe la Comisión, cuánto tardan los procesos y cómo terminan. Parte de la información está protegida por la reserva legal. Sin embargo, otra parte es pública y no siempre está disponible para la ciudadanía.</p>
        <p>El Observatorio es una iniciativa independiente que busca contribuir al conocimiento de esta institución: esclarecer las reglas que rigen su funcionamiento, producir y divulgar información verificable, hacer seguimiento a su gestión, reunir a actores interesados en su estudio y formular propuestas de mejora.</p>
        <p>¡Se trata de una institución clave para la democracia!</p>
      </div>
    </div>
  </section>

  <!-- DATOS CLAVE -->
  <section class="datos-clave" id="datos-clave">
    <div class="datos-clave__grid">
      <div class="dato">
        <span class="dato__number" data-target="2862">0</span>
        <span class="dato__label">quejas y denuncias recibidas con corte a octubre de 2025</span>
      </div>
      <div class="dato">
        <span class="dato__number" data-target="683">0</span>
        <span class="dato__label">procesos archivados con corte a octubre de 2025</span>
      </div>
      <div class="dato">
        <span class="dato__number" data-target="4">0</span>
        <span class="dato__label">resoluciones de acusación contra magistrados emitidas en más de tres décadas de funcionamiento</span>
      </div>
      <div class="dato">
        <span class="dato__number" data-target="0">0</span>
        <span class="dato__label">presidentes de la República acusados formalmente desde la Constitución de 1991</span>
      </div>
    </div>
  </section>

  <!-- 100 PREGUNTAS SOBRE LA COMISIÓN (series of six boletines, from WordPress; hidden when none is published) -->
  <section class="serie" id="cien-preguntas"<?= $serie ? ' data-ssr' : ' hidden' ?>>
    <div class="container">
      <h2 class="section-title"><?= e(SERIE_TITLE) ?></h2>
      <p class="serie__intro">La Comisión en preguntas: respuestas claras, con enlaces a normas y jurisprudencia.</p>
      <div class="pub-grid" data-feed="serie"<?= $serie ? ' data-ssr' : '' ?>><?php foreach ($serie ?? [] as $d) echo serie_card($d['item'], '(max-width: 480px) 90vw, (max-width: 768px) 45vw, 320px'); ?></div>
      <a href="/100-preguntas/" class="link-more">Ver la serie</a>
    </div>
  </section>

  <!-- ÚLTIMAS PUBLICACIONES (comunicados, from WordPress; hidden when there is nothing to show) -->
  <section class="ultimas" id="ultimas-publicaciones"<?= $ultimas ? ' data-ssr' : ' hidden' ?>>
    <div class="container">
      <h2 class="section-title">Últimas publicaciones</h2>
      <div class="carousel" data-feed="ultimas-publicaciones">
        <div class="carousel__track"><?php foreach ($ultimas ?? [] as $d) echo pub_card($d['item'], $d['tipo'], '(max-width: 768px) 80vw, 320px'); ?></div>
        <div class="carousel__controls">
          <button class="carousel__btn carousel__btn--prev" aria-label="Anterior">←</button>
          <button class="carousel__btn carousel__btn--next" aria-label="Siguiente">→</button>
        </div>
      </div>
      <a href="/publicaciones/" class="link-more">Ver todas las publicaciones</a>
    </div>
  </section>

  <!-- NORMOGRAMA (its own site; the section shows once NORMOGRAMA_URL is set in inc/plantilla.php) -->
<?php if (NORMOGRAMA_URL): ?>
  <section class="normograma" id="normograma">
    <div class="container">
      <div class="normograma__box">
        <h2 class="section-title">Normograma</h2>
        <p class="normograma__text">Reúne en un solo lugar la información sobre la Comisión de Investigación y Acusación: las normas que la regulan, la jurisprudencia, los boletines del Observatorio, los expedientes de los casos en que hubo acusación ante el Senado, los documentos que publica la Comisión y los intentos de reforma.</p>
        <a href="<?= e(NORMOGRAMA_URL) ?>" class="btn-primary" target="_blank" rel="noopener">Ir al Normograma</a>
      </div>
    </div>
  </section>
<?php endif; ?>

  <!-- QUÉ OBSERVAMOS -->
  <section class="que-observamos" id="que-observamos">
    <h2 class="section-title">¿Qué observamos?</h2>
    <div class="flip-cards">

      <div class="flip-card" tabindex="0" aria-label="Investigaciones de interés público">
        <div class="flip-card__inner">
          <div class="flip-card__front">
            <img src="img/icono-investigaciones.svg" alt="" class="flip-card__icon">
            <p>Investigaciones de interés público</p>
          </div>
          <div class="flip-card__back">
            <p><strong>Seguimiento a los asuntos que plantean debates jurídicos, constitucionales e institucionales relevantes para el país.</strong> El Observatorio busca contribuir a la comprensión de las competencias de la Comisión, el alcance de las investigaciones que adelanta y los criterios aplicados en el control de los aforados constitucionales.</p>
          </div>
        </div>
      </div>

      <div class="flip-card" tabindex="0" aria-label="Seguimiento a procesos">
        <div class="flip-card__inner">
          <div class="flip-card__front">
            <img src="img/icono-seguimiento.svg" alt="" class="flip-card__icon">
            <p>Seguimiento a procesos, reparto y asignación de expedientes</p>
          </div>
          <div class="flip-card__back">
            <p><strong>Seguimiento a denuncias, quejas y procesos que involucran a altos funcionarios aforados.</strong> Monitoreo de los criterios utilizados para distribuir las investigaciones entre representantes investigadores, los mecanismos de reparto y turno, los tiempos de asignación y las cargas de trabajo.</p>
          </div>
        </div>
      </div>

      <div class="flip-card" tabindex="0" aria-label="Tiempos procesales y resultados">
        <div class="flip-card__inner">
          <div class="flip-card__front">
            <img src="img/icono-tiempos-procesales.svg" alt="" class="flip-card__icon">
            <p>Tiempos procesales y resultados</p>
          </div>
          <div class="flip-card__back">
            <p>Análisis de la <strong>duración de las investigaciones, turnos, archivos, prescripciones, caducidades</strong> y demás decisiones adoptadas por la Comisión.</p>
          </div>
        </div>
      </div>

      <div class="flip-card" tabindex="0" aria-label="Transparencia y acceso a la información">
        <div class="flip-card__inner">
          <div class="flip-card__front">
            <img src="img/icono-transparencia.svg" alt="" class="flip-card__icon">
            <p>Transparencia y acceso a la información</p>
          </div>
          <div class="flip-card__back">
            <p>Seguimiento al cumplimiento de las <strong>obligaciones legales de publicidad, respuesta a solicitudes de información y rendición de cuentas</strong>.</p>
          </div>
        </div>
      </div>

      <div class="flip-card" tabindex="0" aria-label="Propuestas de mejora institucional">
        <div class="flip-card__inner">
          <div class="flip-card__front">
            <img src="img/icono-mejora-institucional.svg" alt="" class="flip-card__icon">
            <p>Propuestas de mejora institucional</p>
          </div>
          <div class="flip-card__back">
            <p>Formulación de recomendaciones orientadas a <strong>fortalecer la eficiencia, la transparencia, la trazabilidad de los procesos, la publicidad de las actuaciones y la confianza ciudadana</strong> en la Comisión.</p>
          </div>
        </div>
      </div>

    </div>
  </section>

  <!-- DECISIONES JUDICIALES -->
  <section class="decisiones" id="decisiones-judiciales">
    <div class="container">
      <h2 class="section-title">Tres decisiones judiciales que abrieron información de interés público</h2>
      <div class="decisiones__content">
        <div class="decisiones__text">
          <p>Durante 2025 y 2026, la Fundación para el Estado de Derecho obtuvo tres decisiones favorables del Tribunal Administrativo de Cundinamarca mediante recursos de insistencia promovidos contra negativas de acceso a información pública de la Comisión.</p>
          <p>Los jueces concluyeron que información relacionada con el funcionamiento institucional de la Comisión, sus investigaciones, archivos, prescripciones, caducidades e indicadores de gestión no puede permanecer oculta cuando no existe una reserva legal expresa.</p>
          <p>Estas decisiones constituyen uno de los avances más importantes en materia de acceso a la información y rendición de cuentas sobre la Comisión desde la expedición de la Constitución de 1991.</p>
        </div>
        <div class="decisiones__box">
          <h3>Hoy, la ciudadanía puede exigir conocer</h3>
          <ul>
            <li>Indicadores de gestión institucional, sistema de repartos y turnos.</li>
            <li>Número de denuncias y quejas recibidas.</li>
            <li>Número de investigaciones abiertas.</li>
            <li>Procesos terminados por prescripción o caducidad.</li>
            <li>Estado general de los expedientes.</li>
            <li>Estadísticas sobre el trámite de las investigaciones.</li>
          </ul>
        </div>
      </div>
    </div>
  </section>

  <!-- LÍNEAS DE MEJORA INSTITUCIONAL -->
  <section class="observar" id="observar-para-mejorar">
    <div class="container">
      <div class="observar__inner">
        <div class="observar__title-group">
          <h2 class="observar__title">Líneas de mejora institucional</h2>
        </div>
        <div class="observar__text">
          <p>A partir del estudio de las reglas y del funcionamiento de la Comisión, el Observatorio identificará problemas y formulará propuestas para su discusión pública.</p>
          <ul class="observar__list">
            <li>Reglas claras, objetivas y verificables para asignar expedientes.</li>
            <li>Criterios públicos y preestablecidos para prevenir conflictos de interés.</li>
            <li>Publicidad de sesiones, deliberaciones, informes y actas oficiales.</li>
            <li>Cooperación académica, colaboración con entes de control y apoyo técnico para el desarrollo de las investigaciones de la Comisión.</li>
            <li>Reportes e inventarios al cierre e inicio de cada periodo.</li>
            <li>Promover que la Comisión publique información verificable sobre carga de trabajo, estado de las investigaciones, términos, cierres, acusaciones, prescripciones y resultados.</li>
          </ul>
        </div>
      </div>
    </div>
  </section>

<?php page_footer(); ?>
</body>
</html>
