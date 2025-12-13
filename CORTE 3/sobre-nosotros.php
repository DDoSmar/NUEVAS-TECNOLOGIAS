<?php
// Configuración de la página
$page_title = "Live 4 Style | Sobre Nosotros";
$page_name = "sobre-nosotros";

// Información de la empresa
$empresa = [
  'nombre' => 'Live 4 Style',
  'descripcion' => 'En <strong>Live 4 Style</strong> creemos que un accesorio no solo complementa tu look, sino que refleja quién eres. Nos apasiona ofrecer productos de calidad, modernos y con personalidad, pensados para quienes viven con estilo cada día.',
  'mision' => [
    'titulo' => 'Misión',
    'texto' => 'Nuestra misión es proporcionar a nuestros clientes una experiencia única y satisfactoria al adquirir accesorios de alta calidad que reflejen su estilo y personalidad. Buscamos siempre la excelencia en diseño, atención y compromiso con la innovación.',
    'imagen' => './img/mision.jpg'
  ],
  'vision' => [
    'titulo' => 'Visión',
    'texto' => 'Nuestra visión es convertirnos en una marca líder en accesorios digitales reconocida a nivel internacional por su autenticidad, calidad y compromiso con la satisfacción de nuestros clientes.',
    'imagen' => './img/vision.jpg'
  ]
];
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

  <!-- ===== SECCIÓN SOBRE NOSOTROS ===== -->
  <main class="about-page">
    <section class="intro">
      <h2>Sobre Nosotros</h2>
      <p>
        <?php echo $empresa['descripcion']; ?>
      </p>
    </section>

    <section class="mision-vision">
      <div class="mision">
        <div class="text">
          <h3><?php echo $empresa['mision']['titulo']; ?></h3>
          <p>
            <?php echo $empresa['mision']['texto']; ?>
          </p>
        </div>
        <img src="<?php echo $empresa['mision']['imagen']; ?>" alt="Imagen de misión <?php echo $empresa['nombre']; ?>" />
      </div>

      <div class="vision">
        <img src="<?php echo $empresa['vision']['imagen']; ?>" alt="Imagen de visión <?php echo $empresa['nombre']; ?>" />
        <div class="text">
          <h3><?php echo $empresa['vision']['titulo']; ?></h3>
          <p>
            <?php echo $empresa['vision']['texto']; ?>
          </p>
        </div>
      </div>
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

  <!-- ===== SCRIPT ===== -->
  <script src="./js/main.js"></script>
</body>
</html>