# Diseño y arquitectura de SIGO

> Extraído del informe final del proyecto (capítulo 3). Documento completo: [SIGO_Informe_Final.docx](../SIGO_Informe_Final.docx)

## 3. El producto: SIGO

SIGO convierte el ingreso de un colaborador en un flujo único con responsables, fechas límite y evidencia de cumplimiento, desde el registro en Talento Humano hasta la firma de recibido del nuevo empleado.

### 3.1 Objetivos

**Objetivo general.** Diseñar y desarrollar un sistema web responsive que gestione de principio a fin el onboarding de colaboradores, coordinando áreas, recursos, validaciones, entregas y seguimiento.

**Objetivos específicos:**

1.  Registrar ingresos con identificación, cargo, área, jefe inmediato y fecha prevista.

2.  Generar y distribuir automáticamente solicitudes por área con fecha máxima de cumplimiento.

3.  Gestionar estados, validaciones del jefe inmediato y asignación de puestos de trabajo.

4.  Documentar la entrega con acta PDF y confirmación por código.

5.  Producir indicadores de cumplimiento y recomendaciones basadas en ingresos anteriores.

6.  Proteger los datos con autenticación, permisos por rol y auditoría.

### 3.2 Alcance

- **Dentro del alcance:** usuarios y roles; ingresos y movimientos internos; solicitudes a cinco áreas (Dotación, Tecnología, Servicios Generales, Formación y Capacitación, Bienes y Servicios); notificaciones por correo; plano de puestos; control de fechas y estados; histórico; acta PDF; confirmación de recibido; reportes; recomendación con IA.

- **Fuera del alcance:** nómina, contabilidad, créditos y demás procesos financieros de la cooperativa. Inicio de sesión único (SSO), firma digital certificada y app móvil nativa quedan como evolución futura.

### 3.3 Usuarios y roles

| Rol                            | Quién es                                                                     | Qué puede hacer                                                                      |
|--------------------------------|------------------------------------------------------------------------------|--------------------------------------------------------------------------------------|
| Root                           | Usuario maestro de TI                                                        | Crear usuarios, asignar roles y permisos, configurar parámetros                      |
| Administrador (Talento Humano) | Selección y Reclutamiento                                                    | Crear, editar, postergar y cancelar ingresos; consultar todo el flujo                |
| Jefe inmediato                 | Jefe del área que recibe al colaborador                                      | Ver los ingresos de su área; definir perfil tecnológico, licencias, tallas e insumos |
| Operador de área               | Personal de TI, Dotación, Servicios Generales, Formación, Bienes y Servicios | Ver solo las solicitudes de su área y cambiar su estado                              |
| Nuevo colaborador              | Persona que ingresa (sin cuenta en el sistema)                               | Confirmar la recepción de activos con un código enviado a su correo personal         |

### 3.4 Módulos

| Módulo del enunciado                  | Módulo en SIGO             | Función                                                                                                                                     |
|---------------------------------------|----------------------------|---------------------------------------------------------------------------------------------------------------------------------------------|
| Usuarios y roles                      | Administración y seguridad | Usuarios, roles, permisos, parámetros y auditoría de acciones                                                                               |
| Administración de procesos de ingreso | Procesos de ingreso        | Registro con código autogenerado, edición y cancelación condicionadas, postergación, histórico de “Ingresos exitosos”, movimientos internos |
| Solicitudes por área                  | Solicitudes                | Creación automática por cargo, bandeja por área, estados, validación del jefe, plano de puestos, notificaciones                             |
| Seguimiento y check-in de activos     | Entrega                    | Acta de entrega en PDF y aceptación con código                                                                                              |
| Reportes y recomendación              | Reportes e IA              | Cumplimiento por área, tiempos, cuellos de botella, kit estándar y plan de formación sugeridos                                              |

### 3.5 Flujo funcional

1.  Talento Humano crea el ingreso; el sistema asigna un código único (por ejemplo, ONB-2027-0001).

2.  Cargo, área y jefe inmediato se seleccionan desde la estructura organizacional.

3.  El sistema genera las solicitudes de las cinco áreas según el cargo, con fecha máxima de cumplimiento, y notifica por correo a los responsables.

4.  La IA sugiere el kit de hardware y software y la ruta de formación; el jefe inmediato la ajusta y completa equipo, licencias y tallas.

5.  Cada operador mueve sus solicitudes: Pendiente → En proceso → Entregado.

6.  Servicios Generales asigna un puesto libre en el plano interactivo (vista tipo mapa de sillas).

7.  El día del ingreso, el sistema consolida lo entregado y genera el acta PDF (equipo serializado, uniformes, llaves, etc.).

8.  El colaborador confirma la recepción con el código recibido en su correo.

9.  El proceso pasa al histórico de “Ingresos exitosos” y alimenta reportes y recomendaciones.

### 3.6 Reglas de negocio clave

- Un ingreso se puede **editar o cancelar** solo mientras ninguna área haya marcado una tarea como finalizada.

- La fecha de ingreso solo se puede **postergar**, nunca adelantar. Si ya hay entregas parciales, se conservan y las fechas máximas pendientes se recalculan.

- Un puesto del plano no puede quedar asignado a dos personas: la asignación se valida en la misma transacción que la guarda.

- El código de confirmación tiene 6 dígitos, vence a los 15 minutos, admite 3 intentos y se usa una sola vez *(propuesta del equipo para cerrar un hallazgo del informe del 7 de noviembre)*.

- En un movimiento interno se actualiza el cargo del colaborador existente y se libera la vacante anterior, sin crear un registro duplicado.

### 3.7 Arquitectura y tecnología

Arquitectura cliente-servidor con patrón Modelo–Vista–Controlador:

- **Frontend:** vistas HTML, CSS y JavaScript responsive (Blade de Laravel), con la paleta corporativa.

- **Backend:** Laravel (PHP) para reglas de negocio, autenticación, autorización por roles y servicios; API REST con JSON sobre HTTPS.

- **Base de datos:** MySQL.

- **Servicios externos:** API de correo (por ejemplo SendGrid, como sugiere el enunciado) para notificaciones, códigos y rutas de formación; generador de PDF para el acta.

- **IA:** servicio de recomendación que lee el histórico de ingresos y el catálogo de cursos.

<img src="../img/image1.png" width="720" alt="Arquitectura de SIGO · cliente-servidor MVC con tres servicios externos" />

Arquitectura de SIGO · cliente-servidor MVC con tres servicios externos

El navegador solo habla con Laravel; correo, PDF e IA quedan detrás de la capa de servicios, así un proveedor se puede cambiar sin tocar las vistas.

### 3.8 Componente de inteligencia artificial

El enunciado exige IA generativa o predictiva. SIGO usa IA predictiva en dos partes, siempre con validación humana:

| Parte                  | Tipo       | Qué hace                                                                                                                                               | Quién valida             |
|------------------------|------------|--------------------------------------------------------------------------------------------------------------------------------------------------------|--------------------------|
| Kit estándar por cargo | Predictiva | Calcula, con los ingresos anteriores del mismo cargo o de cargos similares, los elementos de hardware y software más probables y su nivel de confianza | Jefe inmediato           |
| Plan de formación      | Predictiva | Puntúa los 31 cursos del catálogo con el historial de ingresos del mismo cargo y área, las reglas de cursos obligatorios y la afinidad con el perfil; muestra el porcentaje y el motivo de cada sugerencia | Formación y Capacitación |

Meta propuesta: al menos 70 % de los elementos sugeridos aceptados por el jefe. Las sugerencias son apoyo; nunca se aplican sin aprobación.

Estado actual: las dos partes están implementadas. La aplicación sugiere el kit estándar de tecnología y dotación de cada cargo a partir de los ingresos anteriores, y recomienda el plan de formación con su nivel de confianza (`app/Services/RecomendadorFormacion.php`); el responsable lo aplica con un botón y puede ajustarlo antes de asignar. El modelo mejora con el uso: cada plan asignado se vuelve historial para los ingresos siguientes del mismo cargo. Por decisión del CCB (CR-04), la redacción automática de la ruta con un modelo generativo queda como evolución futura.

### 3.9 Modelo de información

Entidades principales: Usuario, Rol, Permiso, Empleado, Cargo, Área, ProcesoOnboarding, Solicitud, TipoSolicitud, ElementoEntregado, PuestoTrabajo, ActaEntrega, Confirmación, Notificación, Auditoría y CursoFormación. Todas llevan identificador, estado y marcas de tiempo, que son la base de los reportes de tiempos y de la auditoría.

### Modelo entidad-relación (base de datos implementada)

```mermaid
erDiagram
   %% Estructura Organizacional
   GERENCIAS ||--o{ AREAS : contiene
   AREAS ||--o{ CARGOS : agrupa
   CARGOS ||--o{ USERS : ocupa
   CARGOS ||--o{ PLANTILLA_SOLICITUDES : define
   
   %% Proceso de Ingreso
   PROCESOS_INGRESOS }o--|| CARGOS : "para cargo"
   PROCESOS_INGRESOS }o--|| AREAS : "para area"
   PROCESOS_INGRESOS }o--|| USERS : "jefe responsable"
   PROCESOS_INGRESOS ||--o{ SOLICITUDES : genera
   PROCESOS_INGRESOS ||--o| CHECKINS : confirma
   
   %% Solicitudes y Detalles
   SOLICITUDES }o--|| AREAS : "responsable"
   SOLICITUDES ||--o| DETALLES_TECNOLOGIA : "TI"
   SOLICITUDES ||--o| DETALLES_UNIFORMES : "dotacion"
   SOLICITUDES ||--o| DETALLES_BIENES : "bienes"
   SOLICITUDES }o--o| PUESTOS_TRABAJO : "asigna puesto"
   SOLICITUDES }o--o{ CURSOS : "formacion"
   
   %% Formación
   AREAS ||--o{ CURSOS : "responsable"
   PROCESOS_INGRESOS ||--o{ ASIGNACION_CURSOS : "recibe cursos"
   CURSOS ||--o{ ASIGNACION_CURSOS : "asignado"
   CARGOS ||--o{ RUTAS_FORMACION : "ruta"
   RUTAS_FORMACION }o--o{ CURSOS : "incluye"
   
   %% Auditoría y Reportes
   USERS ||--o{ AUDITORIA_ONBOARDING : "registra"
   PROCESOS_INGRESOS ||--o{ REPORTE_CUMPLIMIENTO : "medido en"
   
   %% Seguridad
   USERS }o--o{ ROLES : "tiene"
   ROLES }o--o{ PERMISSIONS : "otorga"
```
