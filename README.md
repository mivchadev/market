# MiProyectoSEO — Plataforma Web y Marketplace de Servicios SEO

> **Contexto del proyecto (Archivo — 2023):** Esta plataforma fue desarrollada originalmente en **2023** con PHP nativo, enfocada en resolver un flujo comercial completo de extremo a extremo. Se mantiene publicada como referencia histórica de mi evolución técnica y no refleja la arquitectura ni los estándares (Clean Architecture, SOLID, desacoplamiento y CI/CD) que aplico en mis proyectos actuales.

Plataforma web desarrollada en **PHP** para la gestión y contratación de servicios de posicionamiento web y SEO (**MiProyectoSEO**). Incluye sitio institucional, catálogo dinámico de planes y packs SEO, flujo de contratación/checkout, área de clientes con panel de gestión, generación de comprobantes en PDF y sistema de notificaciones por correo.

---

DEMO WEB -> [https://mivchadev.cloud/demos/market/](https://mivchadev.cloud/demos/market/)

## Características principales

- **Catálogo de servicios y packs SEO**: Planes configurables desde [`assets/json/packs.json`](assets/json/packs.json) (SEO Local, Auditoría Técnica, Contenidos y Keywords, Optimización On-Page, Limpieza de Enlaces y Consultoría).
- **Rutas amigables con Apache**: Reescritura de URLs mediante [`.htaccess`](.htaccess) (`/planes`, `/nosotros`, `/herramientas`, `/contacto`, `/area-clientes`, `/panel-cliente`, `/contratar/servicio/...`).
- **Área y panel de clientes**: Registro, inicio de sesión y panel de seguimiento en [`views/clients/`](views/clients/).
- **Flujo de pago y checkout**: Integración preparada para Stripe (con modo demo en local cuando no se define `STRIPE_SECRET_KEY`) en [`php/controller/payments/`](php/controller/payments/).
- **Generación de PDF y envío de correos**: Emisión de comprobantes con `dompdf/dompdf` en [`php/pdf/`](php/pdf/) y envío de emails mediante SMTP / `mailersend/mailersend` en [`php/email/`](php/email/).

---

## Estructura del proyecto

```text
market/
├── .htaccess               # Reglas de reescritura de URLs (Apache)
├── .gitignore              # Exclusión de archivos sensibles (.env, vendor, logs)
├── index.php               # Página principal
├── assets/                 # CSS, JS, fuentes, imágenes e inventario JSON (packs.json)
├── includes/               # Componentes reutilizables (navbar, footer, packs, ofertas)
├── layouts/                # Secciones modulares de las vistas Home y Servicios
├── views/                  # Vistas de páginas, área de clientes y checkout
└── php/                    # Lógica backend, configuración, controladores y dependencias
    ├── .env.example        # Plantilla de variables de entorno
    ├── composer.json       # Dependencias PHP (dompdf, stripe-php, mailersend)
    ├── config/             # Conexión PDO y carga de variables de entorno
    ├── controller/         # Controladores de pagos, productos y usuarios
    ├── access/             # Endpoints de autenticación
    ├── checkout/           # Endpoints de checkout
    ├── email/              # Envío y validación de correos
    └── pdf/                # Plantillas y generación de PDFs
```
---

## Requisitos e instalación local

1. **Entorno recomendado**: Apache con `mod_rewrite` habilitado, PHP 8.x y MySQL/MariaDB (por ejemplo, Laragon o XAMPP).
2. **Clonar el repositorio**:
   ```bash
   git clone https://github.com/mivchadev/market.git
   cd market
   ```
3. **Instalar dependencias PHP** (opcional si se usan paquetes de Composer):
   ```bash
   cd php
   composer install
   ```
4. **Configurar variables de entorno**:
   Copia `php/.env.example` a `php/.env` y ajusta tus credenciales locales:
   ```bash
   cp php/.env.example php/.env
   ```
   > **Nota de seguridad**: `php/.env` está excluido en `.gitignore` y nunca debe subirse al repositorio.

---

## Flujo de trabajo GitHub (Git Flow)

Este repositorio sigue un flujo basado en ramas para mantener la estabilidad de producción:

- `main`: Rama de producción estable. Solo recibe cambios mediante Pull Request desde `develop`.
- `develop`: Rama de integración para el desarrollo continuo.
- `feat/*`, `fix/*`, `docs/*`: Ramas creadas desde `develop` para cada nueva funcionalidad, corrección o actualización.

### Ciclo para actualizar el proyecto

1. Crear una rama desde `develop`:
   ```bash
   git checkout develop
   git pull origin develop
   git checkout -b feat/mi-actualizacion
   ```
2. Realizar los cambios, hacer commit y subir la rama:
   ```bash
   git add .
   git commit -m "feat: descripción del cambio"
   git push -u origin feat/mi-actualizacion
   ```
3. Abrir un **Pull Request** hacia `develop` y fusionarlo tras la revisión.
4. Cuando `develop` esté listo para publicación, abrir un **Pull Request** de `develop` hacia `main`.
