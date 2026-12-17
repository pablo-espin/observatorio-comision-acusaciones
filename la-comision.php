<?php
// La Comisión: /la-comision/ (rewritten here by .htaccess). Who sits on the Comisión: Mesa directiva and the other
// members, the same section that was on the home until 2026-12-17. Static.
require __DIR__ . '/inc/plantilla.php';

page_head([
  'title' => 'Quiénes componen la Comisión - ' . SITE_NAME,
  'description' => 'Integrantes de la Comisión de Investigación y Acusación de la Cámara de Representantes para el período 2026-2030: mesa directiva, partido, profesión y región de cada representante.',
  'canonical' => SITE_URL . '/la-comision/',
  'jsonld' => [
    '@context' => 'https://schema.org', '@type' => 'WebPage', 'name' => 'Quiénes componen la Comisión',
    'url' => SITE_URL . '/la-comision/', 'inLanguage' => 'es-CO',
    'isPartOf' => ['@type' => 'WebSite', 'name' => SITE_NAME, 'url' => SITE_URL . '/'],
    'about' => ['@type' => 'GovernmentOrganization', 'name' => 'Comisión de Investigación y Acusación de la Cámara de Representantes de Colombia'],
  ],
]);
?>
<body>
<?php page_nav(); ?>

  <!-- PAGE HEADER -->
  <header class="page-header">
    <div class="container">
      <h1 class="page-header__title">Quiénes componen la Comisión</h1>
      <p class="page-header__intro page-header__intro--wide">La Comisión de Investigación y Acusación está integrada por diecisiete representantes a la Cámara elegidos de acuerdo con la composición política del Congreso de la República.</p>
      <p class="page-header__intro page-header__intro--wide">Aquí podrá consultar quiénes integran actualmente la Comisión. En futuras etapas del Observatorio incorporaremos información sobre las investigaciones asignadas, los mecanismos de reparto y turno, avances, responsabilidades y otros indicadores relacionados con la actividad de la Comisión.</p>
    </div>
  </header>

  <!-- INTEGRANTES -->
  <main class="la-comision la-comision--pagina" id="la-comision">
    <h2 class="members-subtitle">Mesa directiva</h2>
    <div class="members-grid members-grid--mesa">

      <div class="member-card">
        <div class="member-card__header">
          <p class="member-card__name">Carlos Alberto Cuenca Chaux</p>
          <p class="member-card__role">Presidente</p>
        </div>
        <div class="member-card__photo-wrap">
          <span class="badge badge--cambio-radical">Cambio Radical</span>
          <img src="/img/carlos-alberto-cuenca-chaux.webp" alt="Carlos Alberto Cuenca Chaux" class="member-card__photo">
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
          <img src="/img/jesus-salim-lorduy-martinez.webp" alt="Jesús Salim Lorduy Martínez" class="member-card__photo">
        </div>
        <ul class="member-card__ficha">
          <li><span class="ficha__label">Período constitucional</span><span class="ficha__value">2026–2030</span></li>
          <li><span class="ficha__label">Períodos en el Congreso</span><span class="ficha__value">1</span></li>
          <li><span class="ficha__label">Profesión</span><span class="ficha__value">Politólogo e internacionalista</span></li>
          <li><span class="ficha__label">Representante por</span><span class="ficha__value">Bogotá D.C.</span></li>
        </ul>
      </div>

    </div>

    <h2 class="members-subtitle">Demás integrantes</h2>
    <div class="members-grid">

      <div class="member-card">
        <div class="member-card__header">
          <p class="member-card__name">Daniel Felipe Briceño Montes</p>
        </div>
        <div class="member-card__photo-wrap">
          <span class="badge badge--centro-democratico">Centro Democrático</span>
          <img src="/img/daniel-felipe-briceno.webp" alt="Daniel Felipe Briceño Montes" class="member-card__photo">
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
          <img src="/img/david-alejandro-toro-ramirez.webp" alt="David Alejandro Toro Ramírez" class="member-card__photo">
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
          <img src="/img/diana-carolina-riveros-paez.webp" alt="Diana Carolina Riveros Páez" class="member-card__photo">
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
          <img src="/img/gabriel-becerra-yanez.webp" alt="Gabriel Becerra Yáñez" class="member-card__photo">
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
          <img src="/img/heraclito-landinez-suarez.webp" alt="Heráclito Landínez Suárez" class="member-card__photo">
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
          <img src="/img/jonathan-eduardo-pineda-lopez.webp" alt="Jonathan Eduardo Pineda López" class="member-card__photo">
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
          <img src="/img/jorge-hernan-bastidas-rosero.webp" alt="Jorge Hernán Bastidas Rosero" class="member-card__photo">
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
          <img src="/img/jorge-rodrigo-tovar-velez.webp" alt="Jorge Rodrigo Tovar Vélez" class="member-card__photo">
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
          <img src="/img/jose-fredy-arias-herrera.webp" alt="José Fredy Arias Herrera" class="member-card__photo">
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
          <img src="/img/jose-luis-duarte-contreras.webp" alt="José Luis Duarte Contreras" class="member-card__photo">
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
          <img src="/img/juan-loreto-gomez-soto.webp" alt="Juan Loreto Gómez Soto" class="member-card__photo">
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
          <img src="/img/kelyn-johana-gonzalez-duarte.webp" alt="Kelyn Johana González Duarte" class="member-card__photo">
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
          <img src="/img/luis-ramiro-ricardo-buelvas.webp" alt="Luis Ramiro Ricardo Buelvas" class="member-card__photo">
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
          <img src="/img/maria-del-mar-pizarro-garcia.webp" alt="María del Mar Pizarro García" class="member-card__photo">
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
          <img src="/img/mario-jose-carvajal-jaimes.webp" alt="Mario José Carvajal Jaimes" class="member-card__photo">
        </div>
        <ul class="member-card__ficha">
          <li><span class="ficha__label">Período constitucional</span><span class="ficha__value">2026–2030</span></li>
          <li><span class="ficha__label">Períodos en el Congreso</span><span class="ficha__value">1</span></li>
          <li><span class="ficha__label">Profesión</span><span class="ficha__value">Abogado</span></li>
          <li><span class="ficha__label">Representante por</span><span class="ficha__value">Santander</span></li>
        </ul>
      </div>

    </div>
  </main>

<?php page_footer(); ?>
</body>
</html>
