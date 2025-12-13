<?php
// Configuración de la página
$page_title = "Live 4 Style | Inicio";
$current_page = "inicio";
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?php echo $page_title; ?></title>

  <link rel="icon" href="./img/icono.ico" type="image/x-icon" />
  <link rel="stylesheet" href="./css/styles.css" />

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
      <a href="index.php">
        <img src="./img/logo.jpg" alt="Logo Live 4 Style" />
      </a>
      <h1>LIVE4STYLE</h1>
    </div>

    <!-- Botón menú hamburguesa -->
    <div class="menu-toggle" id="menu-toggle" aria-label="Abrir menú">
      <span></span><span></span><span></span>
    </div>

    <!-- Menú de navegación -->
    <nav class="navbar" id="navbar">
      <ul class="nav-links">
        <li><a href="index.php" class="<?php echo ($current_page == 'inicio') ? 'active' : ''; ?>">Inicio</a></li>
        <li><a href="productos.php" class="<?php echo ($current_page == 'productos') ? 'active' : ''; ?>">Productos</a></li>
        <li><a href="sobre-nosotros.php" class="<?php echo ($current_page == 'sobre-nosotros') ? 'active' : ''; ?>">Sobre Nosotros</a></li>
        <li><a href="sucursales.php" class="<?php echo ($current_page == 'sucursales') ? 'active' : ''; ?>">Sucursales</a></li>
        <li><a href="contacto.php" class="<?php echo ($current_page == 'contacto') ? 'active' : ''; ?>">Contacto</a></li>
      </ul>
    </nav>
  </header>

  <!-- ===== HERO ===== -->
  <section class="hero">
    <div class="overlay">
      <h2>Lleva tu estilo a otro Nivel</h2>
      <p>Relojes, accesorios y estilo para cada ocasión.</p>
      <a href="productos.php" class="boton1">Ver Catálogo</a>
    </div>
  </section>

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

<script>
if ('serviceWorker' in navigator) {
  window.addEventListener('load', async () => {
    try {
      const reg = await navigator.serviceWorker.register('./sw.js');
      console.log('Service worker registrado:', reg.scope);
    } catch (err) {
      console.error('Registro SW falló:', err);
    }
  });
}
</script>

<script src="./js/main.js"></script>
</body>
</html>