const CACHE_NAME = "live4style-cache-v1";
const BASE_PATH = "/live4style";

const FILES_TO_CACHE = [
  `${BASE_PATH}/`,
  `${BASE_PATH}/index.php`,
  `${BASE_PATH}/productos.php`,
  `${BASE_PATH}/sobre-nosotros.php`,
  `${BASE_PATH}/sucursales.php`,
  `${BASE_PATH}/contacto.php`,
  `${BASE_PATH}/css/styles.css`,
  `${BASE_PATH}/css/responsive.css`,
  `${BASE_PATH}/css/modal-order.css`,
  `${BASE_PATH}/js/main.js`,
  `${BASE_PATH}/js/order-modal.js`,
  `${BASE_PATH}/js/notifications.js`,
  `${BASE_PATH}/img/logo.jpg`,
  `${BASE_PATH}/img/icono.ico`
];

// ============================================
// INSTALAR SW Y CACHEAR ARCHIVOS
// ============================================
self.addEventListener("install", (event) => {
  console.log("[SW] Instalando Service Worker...");

  event.waitUntil(
    caches.open(CACHE_NAME).then((cache) => {
      console.log("[SW] Cacheando archivos estáticos");
      return cache.addAll(FILES_TO_CACHE).catch((error) => {
        console.error("[SW] Error al cachear archivos:", error);
        // No fallar la instalación por archivos faltantes
      });
    })
  );

  self.skipWaiting();
});

// ============================================
// ACTIVAR SW Y LIMPIAR CACHES ANTIGUAS
// ============================================
self.addEventListener("activate", (event) => {
  console.log("[SW] Service Worker activado");

  event.waitUntil(
    caches.keys().then((keys) =>
      Promise.all(
        keys
          .filter((key) => key !== CACHE_NAME)
          .map((key) => {
            console.log("[SW] Eliminando cache antigua:", key);
            return caches.delete(key);
          })
      )
    )
  );

  return self.clients.claim();
});

// ============================================
// INTERCEPTAR PETICIONES - ESTRATEGIA NETWORK FIRST
// ============================================
self.addEventListener("fetch", (event) => {
  const { request } = event;
  const url = new URL(request.url);

  // Ignorar peticiones externas y no-GET
  if (url.origin !== location.origin || request.method !== "GET") {
    return;
  }

  event.respondWith(
    // Network First: Intentar red primero, cache como fallback
    fetch(request)
      .then((response) => {
        // Clonar la respuesta antes de usarla
        const responseClone = response.clone();
        
        // Solo cachear respuestas exitosas
        if (response.status === 200) {
          caches.open(CACHE_NAME).then((cache) => {
            cache.put(request, responseClone);
          });
        }
        
        return response;
      })
      .catch(() => {
        // Si falla la red, buscar en cache
        return caches.match(request).then((cachedResponse) => {
          if (cachedResponse) {
            return cachedResponse;
          }
          
          // Si es una página HTML y no está en cache, devolver index
          if (request.headers.get("accept").includes("text/html")) {
            return caches.match(`${BASE_PATH}/index.php`);
          }
          
          // Para otros recursos, devolver respuesta vacía
          return new Response("Recurso no disponible offline", {
            status: 503,
            statusText: "Service Unavailable"
          });
        });
      })
  );
});

// ============================================
// MANEJO DE NOTIFICACIONES PUSH
// ============================================
self.addEventListener("push", function(event) {
  console.log("[SW] Push recibido:", event);
  
  let notificationData = {
    title: "✨ Live 4 Style",
    body: "Tenemos novedades para ti",
    icon: `${BASE_PATH}/img/logo.jpg`,
    badge: `${BASE_PATH}/img/icono.ico`,
    url: BASE_PATH
  };

  // Procesar datos del push si existen
  if (event.data) {
    try {
      const data = event.data.json();
      notificationData = { ...notificationData, ...data };
    } catch (e) {
      notificationData.body = event.data.text();
    }
  }

  const options = {
    body: notificationData.body,
    icon: notificationData.icon || `${BASE_PATH}/img/logo.jpg`,
    badge: notificationData.badge || `${BASE_PATH}/img/icono.ico`,
    image: notificationData.image,
    vibrate: [200, 100, 200, 100, 200],
    tag: notificationData.tag || "live4style-notification",
    requireInteraction: notificationData.requireInteraction || false,
    data: {
      url: notificationData.url || BASE_PATH,
      dateOfArrival: Date.now(),
      primaryKey: notificationData.primaryKey || Date.now()
    },
    actions: notificationData.actions || [
      {
        action: "open",
        title: "👁️ Ver",
        icon: `${BASE_PATH}/img/icono.ico`
      },
      {
        action: "close",
        title: "✖️ Cerrar"
      }
    ]
  };

  event.waitUntil(
    self.registration.showNotification(notificationData.title, options)
  );
});

// ============================================
// MANEJO DE CLICKS EN NOTIFICACIONES
// ============================================
self.addEventListener("notificationclick", function(event) {
  console.log("[SW] Click en notificación:", event.action);
  
  event.notification.close();
  
  // Si el usuario hace clic en "cerrar", no hacer nada más
  if (event.action === "close") {
    return;
  }

  // Obtener la URL a abrir
  const urlToOpen = new URL(event.notification.data.url, self.location.origin).href;

  event.waitUntil(
    clients
      .matchAll({
        type: "window",
        includeUncontrolled: true
      })
      .then((windowClients) => {
        // Buscar si ya existe una ventana con la app
        for (const client of windowClients) {
          if (client.url.includes(BASE_PATH) && "focus" in client) {
            return client.focus().then((client) => {
              // Navegar a la URL si es diferente
              if (client.url !== urlToOpen) {
                return client.navigate(urlToOpen);
              }
              return client;
            });
          }
        }
        
        // Si no hay ventana abierta, abrir una nueva
        if (clients.openWindow) {
          return clients.openWindow(urlToOpen);
        }
      })
  );
});

// ============================================
// MANEJO DE CIERRE DE NOTIFICACIONES
// ============================================
self.addEventListener("notificationclose", function(event) {
  console.log("[SW] Notificación cerrada sin interacción");
  
  // Opcional: registrar analytics
  event.waitUntil(
    Promise.resolve().then(() => {
      // Aquí podrías enviar un evento de analytics
    })
  );
});

// ============================================
// SINCRONIZACIÓN EN SEGUNDO PLANO
// ============================================
self.addEventListener("sync", function(event) {
  console.log("[SW] Evento de sincronización:", event.tag);
  
  if (event.tag === "sync-orders") {
    event.waitUntil(syncOrders());
  }
  
  if (event.tag === "sync-cart") {
    event.waitUntil(syncCart());
  }
});

// ============================================
// FUNCIONES AUXILIARES
// ============================================

// Sincronizar pedidos pendientes
async function syncOrders() {
  try {
    console.log("[SW] Sincronizando pedidos pendientes...");
    
    // Ejemplo: obtener pedidos del IndexedDB y enviarlos al servidor
    // const db = await openDB();
    // const pendingOrders = await db.getAll('pending-orders');
    // 
    // for (const order of pendingOrders) {
    //   await fetch(`${BASE_PATH}/api/orders.php`, {
    //     method: 'POST',
    //     body: JSON.stringify(order)
    //   });
    // }
    
    console.log("[SW] Pedidos sincronizados correctamente");
  } catch (error) {
    console.error("[SW] Error al sincronizar pedidos:", error);
    throw error; // Re-lanzar para que se reintente
  }
}

// Sincronizar carrito
async function syncCart() {
  try {
    console.log("[SW] Sincronizando carrito...");
    // Implementar lógica de sincronización del carrito
  } catch (error) {
    console.error("[SW] Error al sincronizar carrito:", error);
    throw error;
  }
}