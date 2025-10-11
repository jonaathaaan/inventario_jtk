# Requerimientos del Sistema — Motorepuestos JTK

Última actualización: YYYY-MM-DD

## 1. Resumen del producto

Aplicación web local (intranet LAN) para la gestión de ventas, inventario, estadísticas, gastos, empleados y caja registradora de una tienda de repuestos y reparación de motocicletas. Backend en PHP, base de datos MySQL/MariaDB, interfaz web responsive usable desde PCs y celulares dentro de la misma red local.

## 2. Objetivos principales

- Proveer un **POS local** simple y fiable para ventas y facturación.
- Gestionar inventario, productos, categorías y stock.
- Registrar reparaciones y gastos.
- Gestionar empleados, roles y permisos.
- Mostrar un **dashboard** con KPIs y gráficas (ventas, productos, reparaciones).
- Permitir múltiples terminales en la LAN accediendo al servidor central.
- Seguridad y privacidad: proteger credenciales, prevenir inyección/CSRF/XSS.
- Rendimiento: consultas paginadas, thumbnails, cache cuando sea necesario.

## 3. Pilas y herramientas recomendadas

- Backend: **PHP 8.1+ / 8.2** (usar Composer para dependencias).
- Framework recomendado (opcional pero muy recomendable): **Laravel** (mejor organización, Eloquent, seguridad). Si no se adopta, estructurar con un micro-framework o PSR-4 + router simple.
- DB: **MySQL / MariaDB** (usar InnoDB).
- Frontend: HTML5, CSS (variables + BEM), Bootstrap 4/5 o Tailwind; Chart.js para gráficas.
- Imágenes: filesystem (`uploads/products/`) con referencias en la DB; crear thumbnails (GD o ImageMagick).
- Testing: PHPUnit + PHPStan (static analysis).
- Control de versiones: Git (GitHub).
- Local SSL: **mkcert** o CA interna para evitar advertencias en dispositivos del negocio.

## 4. Paleta de diseño (corporativo)

- Azul principal: `#1E4ED8` (o `#254887` si prefieres).
- Amarillo acento: `#FFD400` (o `#FFD800`).
- Blanco / fondo: `#FFFFFF`.
- Grises UI: `#F1F2F7` (superfondo), texto `#333333`.

CSS variables (ejemplo):

```css
:root {
  --brand-blue: #1e4ed8;
  --brand-yellow: #ffd400;
  --white: #ffffff;
  --bg: #f1f2f7;
  --text: #333333;
}
```

5. Requerimientos funcionales (alto nivel)
   5.1 Usuarios y autenticación

Registro solo por admin.

Login con username + password (hashado con password_hash()).

Roles: Admin (1), Supervisor (2), User/Cajero (3).

Session timeout configurable; soporte para revocar sesiones.

Protección contra fuerza bruta (rate limit).

5.2 Productos & Inventario

CRUD productos: nombre, categoría, stock, costo, precio de venta, código, imágenes.

Control de stock por movimientos (entrada/salida).

Alertas stock bajo.

5.3 Ventas (POS)

Interfaz rápida para seleccionar productos, cantidad, descuentos, tipo de pago (efectivo, tarjeta).

Registro de sales y sale_items.

Cierre de caja diario con arqueo.

Soporte para facturas rápidas y tickets (impresión local).

5.4 Reparaciones

Registro de reparaciones con descripción, encargado, monto, fecha, partes usadas.

Informe por fechas y por encargado.

5.5 Gestión de gastos y empleados

Registrar gastos (proveedor, monto, categoría).

CRUD empleados (nombre, rol, turno, contacto).

Control de permisos por rol.

5.6 Medios (imágenes)

Subir imágenes de producto con validación (tipo, tamaño).

Generación de thumbnails y almacenamiento eficiente.

Visualización en tabla y galería, visor modal con navegación.

5.7 Dashboard y reportes

KPIs: ventas diarias, top productos, ventas mensuales, total reparaciones, caja actual.

Gráficas: usando Chart.js (líneas, barras).

Exportar reportes a CSV/PDF.

6. Requerimientos no funcionales
   6.1 Rendimiento

Paginación SQL (LIMIT/OFFSET) para tablas grandes.

Índices en columnas de búsqueda (products.name, sales.date).

Thumbnails para grid (no cargar imágenes originales).

Cache de consultas frecuentes (APCu o Redis) opcional.

Minificar assets (CSS/JS) y servir localmente.

6.2 Seguridad

Usar PDO con prepared statements.

password_hash() y password_verify() para contraseñas.

CSRF tokens en formularios.

Escapar salidas (XSS) con htmlspecialchars.

Validación de uploads: MIME permitidos, max size, renombrar archivos (hash+timestamp).

Restringir accesos DB a cuentas con permisos mínimos.

HTTPS en LAN (mkcert / CA interna). session.cookie_secure = 1 si usas HTTPS.

Deshabilitar display_errors en producción.

Logs de auditoría: acciones críticas (login, eliminar producto, eliminar media, cerrar caja).

Backups automáticos de DB (scripts cron desde servidor principal) y backups de uploads.

6.3 Disponibilidad

Servidor local principal con UPS recomendado.

Copia de seguridad diaria (dump SQL + rsync de uploads a disco externo).

En caso de crecimiento, plan de replicación o migración a un VPS/host externo.

6.4 Mantenibilidad

Seguir PSR-12 y un estilo consistente.

Tests unitarios para lógica crítica (cálculo de total ventas, inventario).

Documentación en README + requirements.md + deploy.md.

7. Esquema de base de datos (sugerido)

Resumen de tablas principales (tipos ejemplo, ajustar a MySQL):

users (id, username, password_hash, name, email, image, user_level, last_login, created_at)

roles (id, name, permissions_json)

categories (id, name, description)

products (id, sku, name, description, category_id, cost_price, sale_price, stock, media_id, created_at)

sales (id, user_id, total, payment_type, created_at, status)

sale_items (id, sale_id, product_id, quantity, price, discount)

repairs (id, description, encargado, monto, date, status)

expenses (id, description, amount, category, date, user_id)

cash_registers (id, user_id, open_amount, close_amount, date_open, date_close)

media (id, file_name, file_type, file_size, created_at, uploaded_by)

audit_logs (id, user_id, action, resource, details, created_at)

Generar migraciones SQL iniciales es obligatorio; incluye índices en products.name, sales.created_at, media.file_name.

8. UI/UX y diseño

Mobile-first, tocables (botones grandes).

Navbar responsive: brand centrado en móvil; botón hamburguesa a la derecha; gear icon para perfil que abre menú lateral en móvil (izquierda).

Sidebar como drawer en móvil (push content on desktop, overlay on mobile).

Dark mode toggle opcional (añadir .dark-mode en body).

Dashboard con cards y dos gráficas: ventas (últimos 30 días) y top 5 productos.

POS view: pantalla simplificada, búsqueda rápida por SKU, teclado numérico optimizado para táctil, botón "Cobrar" y impresión.

9. Requisitos de red y despliegue (LAN)

Servidor central (PC casa) con IP estática en LAN (ej: 192.168.1.100) o nombre de host motorepuestosjtk.local.

MySQL: bind-address = 0.0.0.0 (solo si restrict firewall) o bind-address = 192.168.1.100 y crear DB user jtk_user@192.168.%.

Apache vhost para motorepuestosjtk.local y servir DocumentRoot.

Generar certificado local (mkcert) y configurar SSL en Apache para evitar advertencias en los móviles.

En PCs clientes: modificar hosts a motorepuestosjtk.local -> 192.168.1.100 si no se tiene control del router DNS.

Auto-arranque: configurar XAMPP/servicio Apache y MySQL para iniciarse automáticamente.

10. Backups y monitorización

Script backup_db.sh: mysqldump diario con rotación 7 días.

Backup de uploads/ diario (rsync a disco externo).

Logs rotativos (logrotate).

Monitor básico: uso de disco, estado MySQL y Apache (cron + mail).

11. Testing y QA

PHPUnit para lógica (venta, stock).

Tests manuales: login, crear producto, venta con 2 terminales simultáneos, subida de imagen, eliminar imagen, cierre de caja.

Criterios de aceptación: no errores JS en consola, ventas registradas con total correcto, lista paginada sin tiempo de carga >2s en LAN.

12. Sugerencias extras (priorizadas)

Migrar a framework (Laravel) — alto ROI en seguridad, mantenimiento y pruebas.

Thumbnail generation al subir imágenes.

Implementar WebSockets (Ratchet o Pusher) para sincronizar stock en tiempo real entre terminales.

Crear API REST autenticado para POS móviles (token per device).

Integrar exportación CSV/PDF en reportes.

Añadir registro de actividad (audit trail) completo para cumplimiento y auditoría.

Automatizar generación de certificados con mkcert y script de distribución (clientes).

13. Entregables mínimos (MVP)

Login seguro (roles) y dashboard básico.

CRUD productos con imágenes (thumbnails).

POS funcional que registre ventas y actualice stock.

Visualización de últimas ventas y reparaciones.

Paginación SQL en tablas mayores a 50 registros.

Backup automático diario de DB y uploads.

14. Checklist de seguridad rápido (mínimos)

Usar PDO y prepared statements

CSRF tokens en todos los forms POST

Validar / sanear entradas y salidas

Limitar tamaño y tipos de uploads

Usar password_hash y no almacenar contraseñas en texto

HTTPS en LAN con certificados de confianza

Configurar firewall + usuarios DB con host restringido

Desactivar display_errors en producción

Revisar permisos de filesystem (uploads no ejecutable)

15. Notas finales

Este documento es la guía base. En próximos pasos se puede generar:

Migraciones SQL completas (migrations/).

Lista de PRs priorizados y parches de seguridad inmediatos.

Plantilla de README para desarrolladores y para operaciones (deploy.md).
