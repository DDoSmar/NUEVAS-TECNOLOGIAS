<?php
// Configuración de la página
$page_title = "Live 4 Style | Contacto";
$page_name = "contacto";

// Información de contacto
$contacto = [
  'direccion' => 'Ciudad Verde, Soacha - Cundinamarca, Colombia',
  'telefono' => '+57 300 123 4567',
  'telefono_whatsapp' => '573001234567',
  'email' => 'live4stylecompany@gmail.com',
  'horario' => 'Lunes a Sábado: 9:00 AM - 7:00 PM'
];

// Redes sociales
$redes_sociales = [
  [
    'nombre' => 'Instagram',
    'url' => 'https://www.instagram.com',
    'icono' => './img/instagram.svg'
  ],
  [
    'nombre' => 'Facebook',
    'url' => 'https://www.facebook.com',
    'icono' => './img/facebook.svg'
  ],
  [
    'nombre' => 'WhatsApp',
    'url' => 'https://wa.me/' . $contacto['telefono_whatsapp'],
    'icono' => './img/whatsapp.svg'
  ]
];

// URL del mapa
$mapa_url = 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3976.824574022967!2d-74.21421912504648!3d4.601796743772625!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8e3f756a2b2e3a87%3A0xe1a60a88ec3f2f24!2sCiudad%20Verde%2C%20Soacha!5e0!3m2!1ses!2sco!4v1699552421519!5m2!1ses!2sco';

// Variables para el mensaje de éxito/error
$mensaje = '';
$mensaje_tipo = '';

// Procesamiento del formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nombre = htmlspecialchars(trim($_POST['nombre'] ?? ''));
  $correo = htmlspecialchars(trim($_POST['correo'] ?? ''));
  $asunto = htmlspecialchars(trim($_POST['asunto'] ?? ''));
  $mensaje_form = htmlspecialchars(trim($_POST['mensaje'] ?? ''));
  
  // Validación básica
  if (empty($nombre) || empty($correo) || empty($mensaje_form)) {
    $mensaje = 'Por favor completa todos los campos obligatorios.';
    $mensaje_tipo = 'error';
  } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    $mensaje = 'Por favor ingresa un correo electrónico válido.';
    $mensaje_tipo = 'error';
  } else {
    // Aquí puedes procesar el formulario (enviar email, guardar en BD, etc.)
    // Por ahora solo mostramos un mensaje de éxito
    
    /* Ejemplo de envío de email (descomenta si tienes configurado el servidor de correo):
    $para = $contacto['email'];
    $asunto_email = 'Nuevo mensaje de contacto: ' . $asunto;
    $mensaje_email = "Nombre: $nombre\nCorreo: $correo\nAsunto: $asunto\n\nMensaje:\n$mensaje_form";
    $headers = "From: $correo\r\nReply-To: $correo\r\n";
    
    if (mail($para, $asunto_email, $mensaje_email, $headers)) {
      $mensaje = '¡Gracias por contactarnos! Tu mensaje ha sido enviado correctamente.';
      $mensaje_tipo = 'exito';
    } else {
      $mensaje = 'Hubo un error al enviar el mensaje. Por favor intenta nuevamente.';
      $mensaje_tipo = 'error';
    }
    */
    
    // Por ahora solo mensaje de éxito simulado
    $mensaje = '¡Gracias por contactarnos! Tu mensaje ha sido recibido correctamente. Pronto nos pondremos en contacto contigo.';
    $mensaje_tipo = 'exito';
  }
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

  <!-- Manifest PWA -->
  <link rel="manifest" href="./manifest.json">
  <meta name="theme-color" content="#0a74da">

  <!-- iOS -->
  <link rel="apple-touch-icon" href="./icons/icon-152x152.png">
  <meta name="apple-mobile-web-app-capable" content="yes">
  <meta name="apple-mobile-web-app-status-bar-style" content="default">

  <style>
    .mensaje-formulario {
      padding: 15px;
      margin-bottom: 20px;
      border-radius: 5px;
      text-align: center;
      font-weight: 500;
    }
    .mensaje-formulario.exito {
      background-color: #d4edda;
      color: #155724;
      border: 1px solid #c3e6cb;
    }
    .mensaje-formulario.error {
      background-color: #f8d7da;
      color: #721c24;
      border: 1px solid #f5c6cb;
    }
  </style>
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

  <!-- ===== SECCIÓN DE CONTACTO ===== -->
  <main class="contacto-page">
    <section class="intro-contacto">
      <h2>Contáctanos</h2>
      <p>¿Tienes preguntas, sugerencias o deseas más información sobre nuestros productos?  
      Escríbenos y nuestro equipo te responderá lo antes posible.</p>
    </section>

    <section class="contacto-contenedor">
      <div class="contacto-info">
        <h3>Información de Contacto</h3>
        <ul>
          <li>📍 <?php echo $contacto['direccion']; ?></li>
          <li>📞 <?php echo $contacto['telefono']; ?></li>
          <li>📧 <?php echo $contacto['email']; ?></li>
          <li>🕒 <?php echo $contacto['horario']; ?></li>
        </ul>

        <h3>Síguenos</h3>
        <div class="redes-sociales">
          <?php foreach ($redes_sociales as $red): ?>
          <a href="<?php echo $red['url']; ?>" target="_blank" rel="noopener noreferrer">
            <img src="<?php echo $red['icono']; ?>" alt="<?php echo $red['nombre']; ?>">
          </a>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="contacto-formulario">
        <h3>Envíanos un mensaje</h3>
        
        <?php if (!empty($mensaje)): ?>
        <div class="mensaje-formulario <?php echo $mensaje_tipo; ?>">
          <?php echo $mensaje; ?>
        </div>
        <?php endif; ?>

        <form id="form-contacto" method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
          <div class="form-group">
            <label for="nombre">Nombre *</label>
            <input type="text" id="nombre" name="nombre" required value="<?php echo isset($_POST['nombre']) ? htmlspecialchars($_POST['nombre']) : ''; ?>" />
          </div>

          <div class="form-group">
            <label for="correo">Correo electrónico *</label>
            <input type="email" id="correo" name="correo" required value="<?php echo isset($_POST['correo']) ? htmlspecialchars($_POST['correo']) : ''; ?>" />
          </div>

          <div class="form-group">
            <label for="asunto">Asunto</label>
            <input type="text" id="asunto" name="asunto" value="<?php echo isset($_POST['asunto']) ? htmlspecialchars($_POST['asunto']) : ''; ?>" />
          </div>

          <div class="form-group">
            <label for="mensaje">Mensaje *</label>
            <textarea id="mensaje" name="mensaje" rows="5" required><?php echo isset($_POST['mensaje']) ? htmlspecialchars($_POST['mensaje']) : ''; ?></textarea>
          </div>

          <button type="submit" class="boton2">Enviar Mensaje</button>
        </form>
      </div>
    </section>

    <section class="mapa-contacto">
      <h3>Encuéntranos</h3>
      <iframe
        src="<?php echo $mapa_url; ?>"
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
          <li>📞 <?php echo $contacto['telefono']; ?></li>
          <li>📧 <?php echo $contacto['email']; ?></li>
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