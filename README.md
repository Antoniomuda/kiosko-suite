# KioskoSuite

Plataforma modular de gestión de kioskos multi-tenant, desarrollada como
proyecto de portfolio. Un único punto de entrada sirve distintas
aplicaciones de negocio (tienda, restaurante, discoteca...) según el
kiosko y la empresa contratante, con 3 niveles de rol de usuario.

> Proyecto propio, construido desde cero, inspirado en la experiencia
> adquirida durante unas prácticas profesionales desarrollando una
> plataforma similar para clientes reales de tipo kiosko/autoventa.

## Stack

- PHP 8.1+, PDO
- [BladeOne](https://github.com/EFTEC/BladeOne) — motor de plantillas Blade standalone
- Bootstrap 5
- MySQL (una base de datos por módulo de negocio)

## Arquitectura

```
public/            → único punto de entrada (front controller)
src/Core/          → infraestructura: Auth, Database, Router, View
src/Apps/          → un módulo autónomo por app de negocio
resources/views/   → plantillas Blade, compartiendo layout base
config/            → configuración (BD, app), sin credenciales reales
database/          → esquemas SQL versionados, uno por módulo
```

**Decisiones de diseño clave:**

- **Roles como clase (`Auth`), no funciones globales.** Facilita testear
  la lógica de permisos de forma aislada.
- **Una conexión de BD por módulo de negocio**, gestionadas todas desde
  una única clase `Database` (evita repetir código de conexión en cada app).
- **Credenciales solo en `.env`** (nunca en el repositorio — mira `.gitignore`).
- **Router explícito y sin "magia"**: cada ruta se declara a mano en
  `public/index.php`. Es una decisión consciente para un proyecto de
  este tamaño, no una limitación por desconocer routers más avanzados.

## Cómo levantarlo

```bash
composer install
cp .env.example .env      # y rellena tus credenciales reales de BD
mysql -u root -p < database/schema_core.sql
```

Genera el hash de tu contraseña de superadmin (ver instrucciones dentro
de `database/schema_core.sql`) y actualiza el usuario antes de loguear.

Apunta el servidor (Apache/PHP built-in server) a la carpeta `public/`.

## Roadmap

- [x] Core: autenticación, roles, dashboard base
- [x] Módulo Catálogo (genérico, en `src/Catalogo/`) — modelos y DAOs desacoplados de cualquier app concreta
- [x] Primera app: Tienda — catálogo de productos por categoría (`src/Apps/Tienda/`)
- [ ] Carrito de la compra (sesión) + confirmación de pedido
- [ ] Estirar el mismo patrón Catálogo a Restaurante, Discoteca, Aventuras, Merchandising
- [ ] Módulo Turnos + Valoraciones
- [ ] Módulo Videollamada / Incidencias
- [ ] Panel Superadmin: gestión de empresas, kioskos y licencias
- [ ] Interfaces `PrinterInterface` / `PaymentInterface` con adaptador simulado para demo
