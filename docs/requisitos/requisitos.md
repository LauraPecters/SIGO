# Requisitos de SIGO


## 4. Requisitos, historias de usuario y trazabilidad

El alcance aprobado tiene 20 requisitos funcionales (RF), 12 no funcionales (RNF) y 21 historias de usuario (HU). Cada RF se enlaza con al menos una HU, un sprint y una prueba de aceptación (PA), de modo que ningún requisito queda sin construir ni sin verificar.

**Ajustes de la línea base respecto a la planificación del 30 de septiembre** (tramitados como solicitudes de cambio, sección 11):

- Se agregan **HU20** (movimientos internos, para cubrir RF-19) y **HU21** (confirmación de recibido con código, para cubrir RF-14). El Backlog pasa de 19 a 21 historias.

- Se completan **RNF-11** y **RNF-12**, que figuraban en el inventario sin ficha.

- Se corrige el resumen que mencionaba 19 RF y 10 RNF: el inventario vigente es 20 RF y 12 RNF.

### 4.1 Requisitos funcionales

Para este sistema se distingue el **usuario del sistema** (persona con acceso a la plataforma: Root, administrador, jefe u operador) del **empleado o colaborador** (persona de la organización que es objeto del onboarding, tenga o no acceso al sistema).

| ID    | Requisito                             | Descripción                                                                                                                                                                                                                                                                                                    |
|-------|---------------------------------------|----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------|
| RF-01 | Gestión de usuarios                   | El sistema deberá permitir al Root crear, modificar y eliminar usuarios del sistema, registrándolos con nombre, correo, rol y estado. Podrá asociar opcionalmente un usuario a un empleado existente y gestionar accesos y permisos sin afectar la información del empleado.                                   |
| RF-02 | Asignación de roles                   | El sistema deberá permitir al Root asignar roles y permisos a los usuarios según su función en la organización.                                                                                                                                                                                                |
| RF-03 | Creación de proceso de onboarding     | El sistema deberá permitir al administrador de Talento Humano registrar un nuevo proceso de onboarding con código de proceso autogenerado, nombre del empleado, tipo y número de documento, cargo, área, jefe inmediato y fecha de ingreso. Cargo, área y jefe se seleccionan de la estructura organizacional. |
| RF-04 | Generación automática de solicitudes  | El sistema deberá generar automáticamente, al crear el registro de ingreso, las solicitudes o tareas para las áreas involucradas (Dotación, Tecnología, Servicios Generales, Formación y Capacitación, Bienes y Servicios) según el cargo, cada una con su fecha máxima de cumplimiento.                       |
| RF-05 | Visualización de solicitudes          | El sistema deberá permitir a los operadores de cada área visualizar las solicitudes asignadas a su área.                                                                                                                                                                                                       |
| RF-06 | Gestión de estado de solicitudes      | El sistema deberá permitir a los operadores actualizar el estado de cada solicitud entre Pendiente, En proceso y Entregado.                                                                                                                                                                                    |
| RF-07 | Validación del jefe inmediato         | El sistema deberá permitir al jefe inmediato registrar y validar la información adicional del ingreso: perfil tecnológico (tipo de computador y licencias de software) y tallas y medidas para la dotación.                                                                                                    |
| RF-08 | Asignación de puesto de trabajo       | El sistema deberá permitir a Servicios Generales asignar un puesto al nuevo colaborador mediante un plano interactivo de la oficina que muestre los puestos disponibles y ocupados.                                                                                                                            |
| RF-09 | Envío de notificaciones               | El sistema deberá enviar notificaciones automáticas por correo a las áreas cuando se genere una nueva solicitud o haya una actualización en el proceso, y enviar al colaborador su ruta de formación.                                                                                                          |
| RF-10 | Edición de procesos de ingreso        | El sistema deberá permitir editar un proceso de onboarding siempre que ninguna de las áreas haya finalizado sus tareas asignadas.                                                                                                                                                                              |
| RF-11 | Cancelación de procesos               | El sistema deberá permitir cancelar un proceso de onboarding únicamente si ninguna solicitud ha sido completada por las áreas involucradas.                                                                                                                                                                    |
| RF-12 | Postergación de fecha de ingreso      | El sistema deberá permitir modificar la fecha de ingreso únicamente para postergarla, nunca para adelantarla.                                                                                                                                                                                                  |
| RF-13 | Generación de acta de entrega         | El sistema deberá generar automáticamente un acta de entrega en PDF con los elementos entregados al colaborador (computador serializado, uniformes, llaves, puesto, entre otros).                                                                                                                              |
| RF-14 | Confirmación del colaborador          | El sistema deberá permitir al nuevo colaborador confirmar la recepción de los elementos mediante un código enviado a su correo personal.                                                                                                                                                                       |
| RF-15 | Registro histórico de ingresos        | El sistema deberá almacenar los procesos de onboarding finalizados en un historial (“Ingresos exitosos”) para su consulta posterior.                                                                                                                                                                           |
| RF-16 | Generación de reportes                | El sistema deberá generar reportes que incluyan como mínimo: nombre del colaborador, área responsable, estado del proceso, tiempo total de ejecución, tiempo por solicitud, fechas de inicio y finalización e indicadores de cumplimiento, con gráficas de qué áreas cumplen a tiempo, y exportarlos en PDF.   |
| RF-17 | Recomendaciones basadas en históricos | El sistema deberá sugerir configuraciones de hardware y software y el plan de capacitación para nuevos colaboradores, a partir de registros históricos de cargos similares, mediante un modelo de IA.                                                                                                          |
| RF-18 | Consulta y trazabilidad de tiempos    | El sistema deberá permitir consultar la duración de los procesos: los que más tiempo tomaron en un periodo, los realizados en el mes actual, el área que más demoró en un proceso, el tiempo total de cada proceso y el tiempo de atención por solicitud y por área.                                           |
| RF-19 | Gestión de movimientos internos       | El sistema deberá gestionar los casos en que un colaborador ya vinculado pase a un nuevo cargo: actualizar el cargo, registrar el cambio en el historial, liberar automáticamente la vacante anterior y evitar un registro duplicado del colaborador.                                                          |
| RF-20 | Auditoría de acciones                 | El sistema deberá registrar todas las acciones de los usuarios (creación, modificación, eliminación y consulta) con usuario, fecha y hora, acción, módulo e identificador del registro, y permitir consultarlas por usuario, fecha, módulo o tipo de acción.                                                   |

### 4.2 Requisitos no funcionales con criterio verificable

Cada RNF se convirtió en un criterio medible, porque “el sistema debe ser seguro” no se puede verificar. Los valores son metas del equipo.

| RNF    | Atributo                             | Criterio de aceptación                                                          | Verificación                                |
|--------|--------------------------------------|---------------------------------------------------------------------------------|---------------------------------------------|
| RNF-01 | Usabilidad                           | Un usuario nuevo crea un ingreso sin ayuda en ≤ 5 min                           | Prueba con 3 usuarios de Talento Humano     |
| RNF-02 | Accesibilidad                        | Funciona en Chrome, Edge y Firefox (versiones vigentes)                         | Lista de verificación por navegador         |
| RNF-03 | Diseño responsive                    | Sin pérdida de funciones a 360, 768 y 1366 px de ancho                          | Revisión visual por pantalla                |
| RNF-04 | Seguridad de acceso                  | 100 % de pruebas de autorización por rol aprobadas                              | Pruebas automatizadas de permisos           |
| RNF-05 | Integridad                           | Ningún dato cambia sin el permiso correspondiente                               | Pruebas negativas y auditoría               |
| RNF-06 | Disponibilidad                       | ≥ 99 % en horario laboral (lunes a viernes, 7:00–18:00)                         | Monitoreo del servidor                      |
| RNF-07 | Rendimiento                          | p95 ≤ 3 s con 100 usuarios concurrentes                                         | Prueba de carga con k6 o JMeter             |
| RNF-08 | Generación de PDF                    | 100 % de actas con todos sus elementos y formato correcto                       | Comparación acta vs. solicitudes entregadas |
| RNF-09 | Almacenamiento                       | Histórico consultable y respaldo diario de la base de datos                     | Prueba de restauración                      |
| RNF-10 | Compatibilidad                       | Funciona en Windows, Linux y macOS vía navegador                                | Lista de verificación por sistema operativo |
| RNF-11 | Integración de correo *(completado)* | Cada envío queda registrado con estado; hasta 3 reintentos ante fallo           | Prueba con el servicio de correo caído      |
| RNF-12 | Protección de datos *(completado)*   | Mínimos datos personales, HTTPS y registros de auditoría sin datos innecesarios | Revisión de logs y de campos almacenados    |
