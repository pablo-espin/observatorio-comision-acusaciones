<?php
// Home: /. The "Últimas publicaciones" carousel is printed on the server from WordPress; the rest is static.
require __DIR__ . '/inc/plantilla.php';

try {
  $ultimas = array_slice(load_docs(), 0, ULTIMAS_LIMIT);
} catch (Throwable $e) {
  $ultimas = null;   // WordPress unreachable and nothing cached: contenido.js tries again in the browser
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

  <!-- ÚLTIMAS PUBLICACIONES (from WordPress, printed on the server; hidden when there is nothing to show) -->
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

  <!-- QUIÉNES COMPONEN LA COMISIÓN -->
  <section class="la-comision" id="la-comision">
    <div class="container">
      <h2 class="section-title">Quiénes componen la Comisión</h2>
      <div class="la-comision__intro">
        <p>La Comisión de Investigación y Acusación está integrada por diecisiete representantes a la Cámara elegidos de acuerdo con la composición política del Congreso de la República.</p>
        <p>Aquí podrá consultar quiénes integran actualmente la Comisión. En futuras etapas del Observatorio incorporaremos información sobre las investigaciones asignadas, los mecanismos de reparto y turno, avances, responsabilidades y otros indicadores relacionados con la actividad de la Comisión.</p>
      </div>
    </div>

    <h3 class="members-subtitle">Mesa directiva</h3>
    <div class="members-grid members-grid--mesa">

      <div class="member-card">
        <div class="member-card__header">
          <p class="member-card__name">Carlos Alberto Cuenca Chaux</p>
          <p class="member-card__role">Presidente</p>
        </div>
        <div class="member-card__photo-wrap">
          <span class="badge badge--cambio-radical">Cambio Radical</span>
          <img src="img/carlos-alberto-cuenca-chaux.webp" alt="Carlos Alberto Cuenca Chaux" class="member-card__photo">
        </div>
        <ul class="member-card__ficha">
          <li><span class="ficha__label">Período constitucional</span><span class="ficha__value">2026–2030</span></li>
          <li><span class="ficha__label">Períodos en el Congreso</span><span class="ficha__value">5</span></li>
          <li><span class="ficha__label">Profesión</span><span class="ficha__value">Administrador de empresas</span></li>
          <li><span class="ficha__label">Representante por</span><span class="ficha__value">Guainía</span></li>
        </ul>
      </div>

      <div class="member-card">
        <div class="member-card__header">
          <p class="member-card__name">Jesús Salim Lorduy Martínez</p>
          <p class="member-card__role">Vicepresidente</p>
        </div>
        <div class="member-card__photo-wrap">
          <span class="badge badge--centro-democratico">Centro Democrático</span>
          <img src="img/jesus-salim-lorduy-martinez.webp" alt="Jesús Salim Lorduy Martínez" class="member-card__photo">
        </div>
        <ul class="member-card__ficha">
          <li><span class="ficha__label">Período constitucional</span><span class="ficha__value">2026–2030</span></li>
          <li><span class="ficha__label">Períodos en el Congreso</span><span class="ficha__value">1</span></li>
          <li><span class="ficha__label">Profesión</span><span class="ficha__value">Politólogo e internacionalista</span></li>
          <li><span class="ficha__label">Representante por</span><span class="ficha__value">Bogotá D.C.</span></li>
        </ul>
      </div>

    </div>

    <h3 class="members-subtitle">Demás integrantes</h3>
    <div class="members-grid">

      <div class="member-card">
        <div class="member-card__header">
          <p class="member-card__name">Daniel Felipe Briceño Montes</p>
        </div>
        <div class="member-card__photo-wrap">
          <span class="badge badge--centro-democratico">Centro Democrático</span>
          <img src="img/daniel-felipe-briceno.webp" alt="Daniel Felipe Briceño Montes" class="member-card__photo">
        </div>
        <ul class="member-card__ficha">
          <li><span class="ficha__label">Período constitucional</span><span class="ficha__value">2026–2030</span></li>
          <li><span class="ficha__label">Períodos en el Congreso</span><span class="ficha__value">1</span></li>
          <li><span class="ficha__label">Profesión</span><span class="ficha__value">Abogado</span></li>
          <li><span class="ficha__label">Representante por</span><span class="ficha__value">Bogotá D.C.</span></li>
        </ul>
      </div>

      <div class="member-card">
        <div class="member-card__header">
          <p class="member-card__name">David Alejandro Toro Ramírez</p>
        </div>
        <div class="member-card__photo-wrap">
          <span class="badge badge--pacto">Pacto Histórico</span>
          <img src="img/david-alejandro-toro-ramirez.webp" alt="David Alejandro Toro Ramírez" class="member-card__photo">
        </div>
        <ul class="member-card__ficha">
          <li><span class="ficha__label">Período constitucional</span><span class="ficha__value">2026–2030</span></li>
          <li><span class="ficha__label">Períodos en el Congreso</span><span class="ficha__value">2</span></li>
          <li><span class="ficha__label">Profesión</span><span class="ficha__value">Administrador público</span></li>
          <li><span class="ficha__label">Representante por</span><span class="ficha__value">Antioquia</span></li>
        </ul>
      </div>

      <div class="member-card">
        <div class="member-card__header">
          <p class="member-card__name">Diana Carolina Riveros Páez</p>
        </div>
        <div class="member-card__photo-wrap">
          <span class="badge badge--u">Partido de la U</span>
          <img src="img/diana-carolina-riveros-paez.webp" alt="Diana Carolina Riveros Páez" class="member-card__photo">
        </div>
        <ul class="member-card__ficha">
          <li><span class="ficha__label">Período constitucional</span><span class="ficha__value">2026–2030</span></li>
          <li><span class="ficha__label">Períodos en el Congreso</span><span class="ficha__value">1</span></li>
          <li><span class="ficha__label">Profesión</span><span class="ficha__value">Abogada</span></li>
          <li><span class="ficha__label">Representante por</span><span class="ficha__value">Norte de Santander</span></li>
        </ul>
      </div>

      <div class="member-card">
        <div class="member-card__header">
          <p class="member-card__name">Gabriel Becerra Yáñez</p>
        </div>
        <div class="member-card__photo-wrap">
          <span class="badge badge--pacto">Pacto Histórico</span>
          <img src="img/gabriel-becerra-yanez.webp" alt="Gabriel Becerra Yáñez" class="member-card__photo">
        </div>
        <ul class="member-card__ficha">
          <li><span class="ficha__label">Período constitucional</span><span class="ficha__value">2026–2030</span></li>
          <li><span class="ficha__label">Períodos en el Congreso</span><span class="ficha__value">2</span></li>
          <li><span class="ficha__label">Profesión</span><span class="ficha__value">Abogado</span></li>
          <li><span class="ficha__label">Representante por</span><span class="ficha__value">Bogotá D.C.</span></li>
        </ul>
      </div>

      <div class="member-card">
        <div class="member-card__header">
          <p class="member-card__name">Heráclito Landínez Suárez</p>
        </div>
        <div class="member-card__photo-wrap">
          <span class="badge badge--pacto">Pacto Histórico</span>
          <img src="img/heraclito-landinez-suarez.webp" alt="Heráclito Landínez Suárez" class="member-card__photo">
        </div>
        <ul class="member-card__ficha">
          <li><span class="ficha__label">Período constitucional</span><span class="ficha__value">2026–2030</span></li>
          <li><span class="ficha__label">Períodos en el Congreso</span><span class="ficha__value">2</span></li>
          <li><span class="ficha__label">Profesión</span><span class="ficha__value">Politólogo</span></li>
          <li><span class="ficha__label">Representante por</span><span class="ficha__value">Bogotá D.C.</span></li>
        </ul>
      </div>

      <div class="member-card">
        <div class="member-card__header">
          <p class="member-card__name">Jonathan Eduardo Pineda López</p>
        </div>
        <div class="member-card__photo-wrap">
          <span class="badge badge--centro-democratico">Centro Democrático</span>
          <img src="img/jonathan-eduardo-pineda-lopez.webp" alt="Jonathan Eduardo Pineda López" class="member-card__photo">
        </div>
        <ul class="member-card__ficha">
          <li><span class="ficha__label">Período constitucional</span><span class="ficha__value">2026–2030</span></li>
          <li><span class="ficha__label">Períodos en el Congreso</span><span class="ficha__value">1</span></li>
          <li><span class="ficha__label">Profesión</span><span class="ficha__value">Abogado</span></li>
          <li><span class="ficha__label">Representante por</span><span class="ficha__value">Santander</span></li>
        </ul>
      </div>

      <div class="member-card">
        <div class="member-card__header">
          <p class="member-card__name">Jorge Hernán Bastidas Rosero</p>
        </div>
        <div class="member-card__photo-wrap">
          <span class="badge badge--pacto">Pacto Histórico</span>
          <img src="img/jorge-hernan-bastidas-rosero.webp" alt="Jorge Hernán Bastidas Rosero" class="member-card__photo">
        </div>
        <ul class="member-card__ficha">
          <li><span class="ficha__label">Período constitucional</span><span class="ficha__value">2026–2030</span></li>
          <li><span class="ficha__label">Períodos en el Congreso</span><span class="ficha__value">2</span></li>
          <li><span class="ficha__label">Profesión</span><span class="ficha__value">Abogado</span></li>
          <li><span class="ficha__label">Representante por</span><span class="ficha__value">Cauca</span></li>
        </ul>
      </div>

      <div class="member-card">
        <div class="member-card__header">
          <p class="member-card__name">Jorge Rodrigo Tovar Vélez</p>
        </div>
        <div class="member-card__photo-wrap">
          <span class="badge badge--curules">Curules de Paz</span>
          <img src="img/jorge-rodrigo-tovar-velez.webp" alt="Jorge Rodrigo Tovar Vélez" class="member-card__photo">
        </div>
        <ul class="member-card__ficha">
          <li><span class="ficha__label">Período constitucional</span><span class="ficha__value">2026–2030</span></li>
          <li><span class="ficha__label">Períodos en el Congreso</span><span class="ficha__value">2</span></li>
          <li><span class="ficha__label">Profesión</span><span class="ficha__value">Abogado</span></li>
          <li><span class="ficha__label">Representante por</span><span class="ficha__value">Circunscripción Especial de Paz (CITREP 12)</span></li>
        </ul>
      </div>

      <div class="member-card">
        <div class="member-card__header">
          <p class="member-card__name">José Fredy Arias Herrera</p>
        </div>
        <div class="member-card__photo-wrap">
          <span class="badge badge--liberal">Partido Liberal</span>
          <img src="img/jose-fredy-arias-herrera.webp" alt="José Fredy Arias Herrera" class="member-card__photo">
        </div>
        <ul class="member-card__ficha">
          <li><span class="ficha__label">Período constitucional</span><span class="ficha__value">2026–2030</span></li>
          <li><span class="ficha__label">Períodos en el Congreso</span><span class="ficha__value">1</span></li>
          <li><span class="ficha__label">Profesión</span><span class="ficha__value">Abogado</span></li>
          <li><span class="ficha__label">Representante por</span><span class="ficha__value">Risaralda</span></li>
        </ul>
      </div>

      <div class="member-card">
        <div class="member-card__header">
          <p class="member-card__name">José Luis Duarte Contreras</p>
        </div>
        <div class="member-card__photo-wrap">
          <span class="badge badge--conservador">Partido Conservador</span>
          <img src="img/jose-luis-duarte-contreras.webp" alt="José Luis Duarte Contreras" class="member-card__photo">
        </div>
        <ul class="member-card__ficha">
          <li><span class="ficha__label">Período constitucional</span><span class="ficha__value">2026–2030</span></li>
          <li><span class="ficha__label">Períodos en el Congreso</span><span class="ficha__value">1</span></li>
          <li><span class="ficha__label">Profesión</span><span class="ficha__value">Abogado</span></li>
          <li><span class="ficha__label">Representante por</span><span class="ficha__value">Norte de Santander</span></li>
        </ul>
      </div>

      <div class="member-card">
        <div class="member-card__header">
          <p class="member-card__name">Juan Loreto Gómez Soto</p>
        </div>
        <div class="member-card__photo-wrap">
          <span class="badge badge--conservador">Partido Conservador</span>
          <img src="img/juan-loreto-gomez-soto.webp" alt="Juan Loreto Gómez Soto" class="member-card__photo">
        </div>
        <ul class="member-card__ficha">
          <li><span class="ficha__label">Período constitucional</span><span class="ficha__value">2026–2030</span></li>
          <li><span class="ficha__label">Períodos en el Congreso</span><span class="ficha__value">2</span></li>
          <li><span class="ficha__label">Profesión</span><span class="ficha__value">Ingeniero industrial</span></li>
          <li><span class="ficha__label">Representante por</span><span class="ficha__value">La Guajira</span></li>
        </ul>
      </div>

      <div class="member-card">
        <div class="member-card__header">
          <p class="member-card__name">Kelyn Johana González Duarte</p>
        </div>
        <div class="member-card__photo-wrap">
          <span class="badge badge--liberal">Partido Liberal</span>
          <img src="img/kelyn-johana-gonzalez-duarte.webp" alt="Kelyn Johana González Duarte" class="member-card__photo">
        </div>
        <ul class="member-card__ficha">
          <li><span class="ficha__label">Período constitucional</span><span class="ficha__value">2026–2030</span></li>
          <li><span class="ficha__label">Períodos en el Congreso</span><span class="ficha__value">4</span></li>
          <li><span class="ficha__label">Profesión</span><span class="ficha__value">Abogada</span></li>
          <li><span class="ficha__label">Representante por</span><span class="ficha__value">Magdalena</span></li>
        </ul>
      </div>

      <div class="member-card">
        <div class="member-card__header">
          <p class="member-card__name">Luis Ramiro Ricardo Buelvas</p>
        </div>
        <div class="member-card__photo-wrap">
          <span class="badge badge--curules">Curules de Paz</span>
          <img src="img/luis-ramiro-ricardo-buelvas.webp" alt="Luis Ramiro Ricardo Buelvas" class="member-card__photo">
        </div>
        <ul class="member-card__ficha">
          <li><span class="ficha__label">Período constitucional</span><span class="ficha__value">2026–2030</span></li>
          <li><span class="ficha__label">Períodos en el Congreso</span><span class="ficha__value">2</span></li>
          <li><span class="ficha__label">Profesión</span><span class="ficha__value">Administrador de empresas</span></li>
          <li><span class="ficha__label">Representante por</span><span class="ficha__value">Circunscripción Especial de Paz (CITREP 8)</span></li>
        </ul>
      </div>

      <div class="member-card">
        <div class="member-card__header">
          <p class="member-card__name">María del Mar Pizarro García</p>
        </div>
        <div class="member-card__photo-wrap">
          <span class="badge badge--pacto">Pacto Histórico</span>
          <img src="img/maria-del-mar-pizarro-garcia.webp" alt="María del Mar Pizarro García" class="member-card__photo">
        </div>
        <ul class="member-card__ficha">
          <li><span class="ficha__label">Período constitucional</span><span class="ficha__value">2026–2030</span></li>
          <li><span class="ficha__label">Períodos en el Congreso</span><span class="ficha__value">2</span></li>
          <li><span class="ficha__label">Profesión</span><span class="ficha__value">Politóloga, empresaria</span></li>
          <li><span class="ficha__label">Representante por</span><span class="ficha__value">Bogotá D.C.</span></li>
        </ul>
      </div>

      <div class="member-card">
        <div class="member-card__header">
          <p class="member-card__name">Mario José Carvajal Jaimes</p>
        </div>
        <div class="member-card__photo-wrap">
          <span class="badge badge--liberal">Partido Liberal</span>
          <img src="img/mario-jose-carvajal-jaimes.webp" alt="Mario José Carvajal Jaimes" class="member-card__photo">
        </div>
        <ul class="member-card__ficha">
          <li><span class="ficha__label">Período constitucional</span><span class="ficha__value">2026–2030</span></li>
          <li><span class="ficha__label">Períodos en el Congreso</span><span class="ficha__value">1</span></li>
          <li><span class="ficha__label">Profesión</span><span class="ficha__value">Abogado</span></li>
          <li><span class="ficha__label">Representante por</span><span class="ficha__value">Santander</span></li>
        </ul>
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
