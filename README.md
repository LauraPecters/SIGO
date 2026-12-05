# SIGO – Sistema Interno de Gestión de Onboarding

Sistema web para gestionar el ingreso de nuevos colaboradores a la **Cooperativa Sinergia Financiera**. SIGO registra el ingreso, genera solicitudes automáticas a las áreas responsables con fecha límite, asigna el puesto de trabajo en un plano interactivo, produce el acta de entrega en PDF, pide la confirmación del colaborador y recomienda kit y ruta de formación según el cargo.

**Universidad Tecnológica de Pereira · Ingeniería de Sistemas y Computación**
Asignatura: IS953 – Administración de Proyectos de Software · Docente: Dinora Seneth Monsalve

| Integrante | Rol Scrum |
| --- | --- |
| Laura Pecters Martínez | Product Owner y Developer |
| Juan Pablo Cepeda Montes | Scrum Master y Developer |

---

## Contenido del repositorio

```
SIGO/
├── docs/                         Documentación del proyecto
│   ├── SIGO_Informe_Final.docx   Informe final completo (también en PDF)
│   ├── requisitos/               Requisitos, historias de usuario y trazabilidad
│   ├── planes/                   Plan del proyecto, riesgos, calidad y configuración
│   ├── diseno/                   Arquitectura, modelo de datos y estructura del código
│   ├── presentacion/             Presentación de la exposición
│   └── img/                      Diagramas
├── app/  config/  database/  resources/  routes/  …   Aplicación Laravel
└── README.md
```

## Documentación

| Documento | Contenido |
| --- | --- |
| [Informe final](docs/SIGO_Informe_Final.docx) ([PDF](docs/SIGO_Informe_Final.pdf)) | Documento completo del proyecto |
| [Requisitos](docs/requisitos/requisitos.md) | 20 requisitos funcionales y 12 no funcionales con criterio verificable |
| [Historias de usuario](docs/requisitos/historias_usuario.md) | 21 historias con criterios de aceptación y matriz de trazabilidad |
| [Plan del proyecto](docs/planes/plan_proyecto.md) | PMBOK 8, Scrum, cronograma, presupuesto, valor ganado, PSP/TSP y monitoreo |
| [Plan de riesgos](docs/planes/plan_riesgos.md) | Registro de 10 riesgos priorizados por probabilidad e impacto |
| [Plan de calidad](docs/planes/plan_calidad.md) | QA y QC, métricas, casos de prueba y puertas de calidad |
| [Plan de configuración](docs/planes/plan_configuracion.md) | Elementos de configuración, líneas base, ramas, control de cambios y auditorías |
| [Arquitectura](docs/diseno/arquitectura.md) | Producto, módulos, flujo, arquitectura, IA y modelo entidad-relación |
| [Estructura del código](docs/diseno/estructura_codigo.md) | Modelos, controladores, rutas y vistas de la aplicación |
## Demostración

Video de la demostración (Google Drive, acceso con cuenta UTP): https://drive.google.com/file/d/1mdW4CHnM2PvqiMu7_NISqjw2h6vSEU7/view?usp=sharing

## Estado de la implementación

De las 21 historias de usuario, **17 están implementadas, 3 de forma parcial y 1 está pendiente** (95 de 111 puntos). El detalle está en el capítulo 14 del informe y en el [plan del proyecto](docs/planes/plan_proyecto.md).

- **Parciales:** gestión de usuarios (HU06), configuración global (HU10) y confirmación con código (HU21).
- **Pendiente:** movimientos internos (HU20).
- **Siguiente paso:** pruebas automatizadas de las reglas de negocio e integración continua.

## Funcionalidades

- Usuarios, roles y permisos (Root, Jefe de RRHH, jefes y operadores por área) con auditoría de acciones.
- Registro del proceso de ingreso con código autogenerado; cargo, área y jefe desde la estructura organizacional.
- Solicitudes automáticas a Tecnología, Dotación, Servicios Generales, Formación y Bienes y Servicios, con fecha límite y estados.
- Asignación de puesto de trabajo en un plano interactivo.
- Notificaciones por correo y ruta de formación con el catálogo de 31 cursos.
- Recomendación con IA predictiva del kit estándar (tecnología y dotación) y del plan de formación, con porcentaje de confianza y motivo, a partir de los ingresos anteriores del cargo y del área.
- Acta de entrega en PDF y confirmación de recepción por parte del colaborador.
- Reportes de cumplimiento y tiempos por área.

## Tecnologías

Laravel 12 · PHP 8.2+ · MySQL / MariaDB · Blade, Tailwind CSS y Alpine.js (Vite) · Spatie Laravel Permission · DomPDF · Endroid QR Code

## Ejecución en local

**Requisitos:** PHP 8.2 o superior (con las extensiones `pdo_mysql`, `gd`, `zip`, `mbstring`, `fileinfo` y `openssl`), Composer, Node.js y MySQL (por ejemplo, con XAMPP).

1. Instalar dependencias:
   ```bash
   composer install
   npm install
   ```
2. Crear el archivo de entorno y la clave de la aplicación:
   ```bash
   cp .env.example .env        # en Windows: copy .env.example .env
   php artisan key:generate
   ```
3. Configurar la base de datos en `.env` (crear antes una base vacía llamada `onboarding`):
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=onboarding
   DB_USERNAME=root
   DB_PASSWORD=
   ```
   Con `MAIL_MAILER=log` los correos se escriben en `storage/logs/laravel.log` en lugar de enviarse.
4. Crear las tablas y los datos de prueba:
   ```bash
   php artisan migrate --seed
   ```
5. Iniciar la aplicación (en Windows también se puede usar `start-dev.bat`):
   ```bash
   php artisan serve
   npm run dev
   php artisan queue:listen --tries=1 --timeout=60
   ```
6. Abrir http://127.0.0.1:8000

Si el campo «Jefe directo» del formulario de ingreso aparece vacío, ejecutar `php artisan db:seed --class=CargoHierarchySeeder`, que asigna el jefe inmediato de cada cargo.

### Usuarios de demostración

Solo para el entorno local de pruebas.

| Usuario | Contraseña | Rol |
| --- | --- | --- |
| root@sinergia.com | root123456 | Root (acceso total) |
| jefe.rrhh@sinergia.com | rrhh123456 | Jefe de RRHH (gestiona el onboarding) |
| jefe.tecnologia@sinergia.com | tech123456 | Jefe de Tecnología |
| jefe.dotacion@sinergia.com | dotacion123456 | Jefe de Dotación |
| jefe.servicios@sinergia.com | servicios123456 | Jefe de Servicios Generales |
| jefe.formacion@sinergia.com | formacion123456 | Jefe de Formación |
| jefe.bienes@sinergia.com | bienes123456 | Jefe de Bienes y Servicios |

## Flujo de trabajo del repositorio

El repositorio sigue el [plan de gestión de la configuración](docs/planes/plan_configuracion.md):

- `main`: solo versiones liberadas y etiquetadas (`v0.1.0`, `v0.5.0`, `v1.0.0`).
- `develop`: integración del equipo.
- `feature/HUxx-descripcion`: una rama por historia de usuario, integrada mediante Pull Request revisado.
- Commits convencionales enlazados a la historia: `feat(HU02): …`, `fix(BUG-07): …`, `docs: …`.
