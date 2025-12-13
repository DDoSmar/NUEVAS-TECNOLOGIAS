<?php
// Configuración de la página
$page_title = "Live 4 Style | Sucursales";
$page_name = "sucursales";

// Array de sucursales
$sucursales = [
  [
    'id' => 1,
    'nombre' => 'Ciudad Verde, Soacha',
    'descripcion' => 'Local principal donde comenzó nuestra historia. Encuentra toda la línea de relojes y accesorios exclusivos.',
    'direccion' => 'Ciudad Verde, Soacha - Cundinamarca',
    'mapa_url' => 'https://maps.app.goo.gl/wU5EpJBrPwztvpjY6',
    'imagen' => './img/soacha.jpg',
    'alt' => 'Sucursal Ciudad Verde',
    'posicion' => 'info-izq' // info a la izquierda, imagen a la derecha
  ],
  [
    'id' => 2,
    'nombre' => 'CC Titan Plaza - Bogotá D.C.',
    'descripcion' => 'Una de nuestras tiendas más visitadas, ubicada en uno de los centros comerciales más modernos de la ciudad.',
    'direccion' => 'Local 406, Titan Plaza, Bogotá D.C.',
    'mapa_url' => 'https://maps.app.goo.gl/EvRiKZuk1bNjoJj68',
    'imagen' => './img/titanplaza.jpg',
    'alt' => 'Sucursal Titan Plaza',
    'posicion' => 'info-der' // imagen a la izquierda, info a la derecha
  ],
  [
    'id' => 3,
    'nombre' => 'CC Santa Fe - Bogotá D.C.',
    'descripcion' => 'Espacio moderno y cómodo para descubrir nuestros nuevos lanzamientos y promociones exclusivas.',
    'direccion' => 'Local 206, Centro Comercial Santa Fe, Bogotá D.C.',
    'mapa_url' => 'https://maps.app.goo.gl/LwCyxYVq7QZyH6tA7',
    'imagen' => './img/santafe.jpg',
    'alt' => 'Sucursal Santa Fe',
    'posicion' => 'info-izq'
  ]
];

// URL del mapa global (primera sucursal por defecto)
$mapa_global = 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3976.824574022967!2d-74.21421912504648!3d4.601796743772625!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8e3f756a2b2e3a87%3A0xe1a60a88ec3f2f24!2sCiudad%20Verde%2C%20Soacha!5e0!3m2!1ses!2sco!4v1699552421519!5m2!1ses!2sco';
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?php echo $page_title; ?></title>
  <link rel="icon" href="./img/icono.ico" type="image/x-icon" />
  <link rel="stylesheet" href="./css/styles.css" />
  <link rel="stylesheet" href="./css/responsive.css" />

  <!-- Manifest PWA -->
  <link rel="manifest" href="./manifest.json">
  <meta name="theme-color" content="#0a74da">

  <!-- iOS -->
  <link rel="apple-touch-icon" href="./icons/icon-152x152.png">
  <meta name="apple-mobile-web-app-capable" content="yes">
  <meta name="apple-mobile-web-app-status-bar-style" content="default">
</head>

<body>
  <!-- ===== HEADER ===== -->
  <header class="header">
    <div class="logo">
      <a href="index.php"><img src="./img/logo.jpg" alt="Logo Live 4 Style" /></a>
      <h1>LIVE4STYLE</h1>
    </div>

    <!-- Botón menú hamburguesa -->
    <div class="menu-toggle" id="menu-toggle" aria-label="Abrir menú">
      <span></span><span></span><span></span>
    </div>

    <nav class="navbar" id="navbar">
      <ul class="nav-links">
        <li><a href="index.php" <?php echo ($page_name == 'inicio') ? 'class="active"' : ''; ?>>Inicio</a></li>
        <li><a href="productos.php" <?php echo ($page_name == 'productos') ? 'class="active"' : ''; ?>>Productos</a></li>
        <li><a href="sobre-nosotros.php" <?php echo ($page_name == 'sobre-nosotros') ? 'class="active"' : ''; ?>>Sobre Nosotros</a></li>
        <li><a href="sucursales.php" <?php echo ($page_name == 'sucursales') ? 'class="active"' : ''; ?>>Sucursales</a></li>
        <li><a href="contacto.php" <?php echo ($page_name == 'contacto') ? 'class="active"' : ''; ?>>Contacto</a></li>
      </ul>
      <div class="menu-toggle" id="menu-toggle">
        <span></span><span></span><span></span>
      </div>
    </nav>
  </header>

  <!-- ===== SECCIÓN SUCURSALES ===== -->
  <main class="sucursales-page">
    <section class="intro-sucursales">
      <h2>Nuestras Sucursales</h2>
      <p>Visítanos en cualquiera de nuestras tiendas y vive la experiencia <strong>Live 4 Style</strong> en persona.  
      Contamos con presencia en diferentes puntos estratégicos para tu comodidad.</p>
    </section>

    <section class="lista-sucursales">
      <?php foreach ($sucursales as $sucursal): ?>
      <!-- SUCURSAL <?php echo $sucursal['id']; ?> -->
      <article class="sucursal">
        <?php if ($sucursal['posicion'] == 'info-izq'): ?>
          <!-- Info a la izquierda -->
          <div class="sucursal-info">
            <h3><?php echo $sucursal['nombre']; ?></h3>
            <p><?php echo $sucursal['descripcion']; ?></p>
            <p><strong>Dirección:</strong> <?php echo $sucursal['direccion']; ?></p>
            <a href="<?php echo $sucursal['mapa_url']; ?>" class="boton2" target="_blank" rel="noopener noreferrer">Ver en Google Maps</a>
          </div>
          <div class="sucursal-img">
            <img src="<?php echo $sucursal['imagen']; ?>" alt="<?php echo $sucursal['alt']; ?>" />
          </div>
        <?php else: ?>
          <!-- Imagen a la izquierda -->
          <div class="sucursal-img">
            <img src="<?php echo $sucursal['imagen']; ?>" alt="<?php echo $sucursal['alt']; ?>" />
          </div>
          <div class="sucursal-info">
            <h3><?php echo $sucursal['nombre']; ?></h3>
            <p><?php echo $sucursal['descripcion']; ?></p>
            <p><strong>Dirección:</strong> <?php echo $sucursal['direccion']; ?></p>
            <a href="<?php echo $sucursal['mapa_url']; ?>" class="boton2" target="_blank" rel="noopener noreferrer">Ver en Google Maps</a>
          </div>
        <?php endif; ?>
      </article>
      <?php endforeach; ?>
    </section>

    <!-- MAPA GLOBAL -->
    <section class="mapa-global">
      <h3>Encuéntranos fácilmente</h3>
      <iframe
        src="<?php echo $mapa_global; ?>"
        width="100%"
        height="400"
        style="border:0;"
        allowfullscreen=""
        loading="lazy">
      </iframe>
    </section>
  </main>

  <!-- ===== FOOTER ===== -->
  <footer class="footer">
    <div class="footer-content">
      <div class="footer-section about">
        <img src="./img/logo.jpg" alt="Logo Live 4 Style" class="footer-logo" />
        <p>Accesorios que definen tu estilo. Live 4 Style: diseño, calidad y personalidad en cada pieza.</p>
      </div>
      <div class="footer-section links">
        <h3>Enlaces</h3>
        <ul>
          <li><a href="index.php">Inicio</a></li>
          <li><a href="productos.php">Productos</a></li>
          <li><a href="sobre-nosotros.php">Sobre Nosotros</a></li>
          <li><a href="sucursales.php">Sucursales</a></li>
          <li><a href="contacto.php">Contacto</a></li>
        </ul>
      </div>
      <div class="footer-section contact">
        <h3>Contáctanos</h3>
        <ul>
          <li>📞 +57 300 123 4567</li>
          <li>📧 live4stylecompany@gmail.com</li>
          <li>📍 Ciudad Verde, Soacha - Colombia</li>
        </ul>
      </div>
    </div>
    <div class="footer-bottom">
      <p>&copy; <?php echo date('Y'); ?> Live 4 Style. Todos los derechos reservados.</p>
    </div>
  </footer>

  <!-- ===== SCRIPT GLOBAL ===== -->
  <script src="./js/main.js"></script>
</body>
</html>