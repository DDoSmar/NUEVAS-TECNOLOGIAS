<?php
// Configuración de la página
$page_title = "Live 4 Style | Productos";
$page_name = "productos";

// Array de productos
$productos = [
  [
    'id' => 1,
    'nombre' => 'GFORCE',
    'imagen' => './img/producto1.jpeg',
    'precio' => 80000,
    'alt' => 'Reloj GFORCE'
  ],
  [
    'id' => 2,
    'nombre' => 'QYQ',
    'imagen' => './img/product2.jpeg',
    'precio' => 100000,
    'alt' => 'Reloj QYQ'
  ],
  [
    'id' => 3,
    'nombre' => 'CURREN',
    'imagen' => './img/producto3.jpeg',
    'precio' => 75000,
    'alt' => 'Reloj CURREN'
  ],
  [
    'id' => 4,
    'nombre' => 'CASIO Classic',
    'imagen' => './img/producto4.jpg',
    'precio' => 120000,
    'alt' => 'Reloj CASIO'
  ],
  [
    'id' => 5,
    'nombre' => 'NAVIFORCE',
    'imagen' => './img/producto5.jpg',
    'precio' => 95000,
    'alt' => 'Reloj NAVIFORCE'
  ],
  [
    'id' => 6,
    'nombre' => 'LIGE Sport',
    'imagen' => './img/producto6.jpg',
    'precio' => 110000,
    'alt' => 'Reloj LIGE'
  ]
];

// Función para formatear precio
function formatear_precio($precio) {
  return '$' . number_format($precio, 0, ',', '.');
}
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
  <link rel="stylesheet" href="./css/modal-order.css" />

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

  <!-- ===== SECCIÓN PRODUCTOS ===== -->
  <main class="productos">
    <section class="hero-productos">
      <h2>Catálogo de Productos</h2>
      <p>Explora nuestra colección de relojes y accesorios que combinan estilo, tecnología y elegancia.</p>
    </section>

    <section class="catalogo">
      <div class="grid-productos">
        <?php foreach ($productos as $producto): ?>
        <!-- PRODUCTO <?php echo $producto['id']; ?> -->
        <article class="producto" data-producto-id="<?php echo $producto['id']; ?>">
          <img src="<?php echo $producto['imagen']; ?>" alt="<?php echo $producto['alt']; ?>">
          <h3><?php echo $producto['nombre']; ?></h3>
          <p class="precio"><?php echo formatear_precio($producto['precio']); ?></p>
          <button class="btn-pedir" 
                  data-nombre="<?php echo $producto['nombre']; ?>" 
                  data-precio="<?php echo $producto['precio']; ?>">
            Pedir Contra Entrega
          </button>
        </article>
        <?php endforeach; ?>
      </div>
    </section>
  </main>

  <!-- ========== MODAL FORMULARIO ========== -->
  <div id="order-modal" class="order-modal" aria-hidden="true">
    <div class="order-modal-backdrop" id="order-modal-backdrop"></div>
    <div class="order-modal-panel" role="dialog" aria-modal="true" aria-labelledby="order-modal-title">
      <button class="order-modal-close" id="order-modal-close" aria-label="Cerrar">×</button>
      <h2 id="order-modal-title">Pedir Contra entrega</h2>

      <form id="order-form" class="order-form" novalidate>
        <input type="hidden" id="producto-nombre" name="producto_nombre" />
        <input type="hidden" id="producto-precio" name="producto_precio" />

        <div class="form-row">
          <label for="nombre">Nombre</label>
          <input id="nombre" name="nombre" type="text" required />
        </div>

        <div class="form-row">
          <label for="apellido">Apellido</label>
          <input id="apellido" name="apellido" type="text" required />
        </div>

        <div class="form-row">
          <label for="telefono">Teléfono</label>
          <input id="telefono" name="telefono" type="tel" pattern="[\d +()-]{6,}" required />
        </div>

        <div class="form-row">
          <label for="departamento">Departamento</label>
          <input id="departamento" name="departamento" type="text" required />
        </div>

        <div class="form-row">
          <label for="ciudad">Ciudad</label>
          <input id="ciudad" name="ciudad" type="text" required />
        </div>

        <div class="form-row">
          <label for="direccion">Dirección completa</label>
          <input id="direccion" name="direccion" type="text" required placeholder="Ej: Calle 58 # 22 - 33" />
        </div>

        <div class="form-actions">
          <button type="submit" id="submit-order" class="btn-submit">Pedir Contra entrega</button>
        </div>

        <div id="order-form-msg" class="order-form-msg" aria-live="polite"></div>
      </form>
    </div>
  </div>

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

  <!-- Script de notificaciones -->
  <script src="./js/notifications.js"></script>

  <!-- ===== SCRIPTS ===== -->
  <script src="./js/order-modal.js"></script>
  <script src="./js/main.js"></script>
</body>
</html>