# Plan del proyecto: PMBOK 8, Scrum, cronograma, costos, PSP/TSP, control y estado

> Extraído del informe final del proyecto (capítulos 5 a 8 y 12 a 14). Documento completo: [SIGO_Informe_Final.docx](../SIGO_Informe_Final.docx)

## 5. PMBOK 8

PMBOK 8 se usa como marco de gobierno del proyecto, no como lista de procesos: sus 6 principios orientan las decisiones y sus 7 dominios de desempeño organizan el trabajo, adaptados (tailoring) a un equipo de dos personas y a un producto de software con requisitos que todavía se refinan.

### 5.1 Tailoring: enfoque híbrido

El ciclo de vida elegido es híbrido, como recomienda el material del curso para entornos con exigencia documental:

| Fase                              | Enfoque            | Qué se hace en SIGO                                                                                                                           | Estado    |
|-----------------------------------|--------------------|-----------------------------------------------------------------------------------------------------------------------------------------------|-----------|
| Inicio y planificación (Sprint 0) | Predictivo         | Enunciado y contexto, requisitos, historias, proyecto en Jira, presupuesto, riesgos, plan de calidad y de configuración, línea base funcional | Realizado |
| Construcción (Sprints 1 a 6)      | Adaptativo (Scrum) | Incrementos de 2 semanas con revisión, retrospectiva y refinamiento del Backlog                                                               | En curso  |
| Cierre y liberación               | Controlado         | Auditorías FCA y PCA, quality gate de liberación, tag v1.0.0, acta de cierre y lecciones aprendidas                                           | Plan      |

Por qué híbrido: el costo y el alcance base deben quedar aprobados antes de construir (gobierno), pero detalles como el plano de puestos o la IA se descubren mejor con entregas cortas y revisión frecuente.

### 5.2 Los 6 principios en SIGO

| Principio PMBOK 8               | Cómo se aplica en SIGO                                                                                                                                                                                                                                               |
|---------------------------------|----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------|
| 1\. Visión holística            | SIGO se analiza como parte de la cooperativa: toca a Talento Humano, TI, Servicios Generales, Dotación, Formación y Bienes y Servicios. Un cambio en la estructura organizacional o en el catálogo de cursos afecta al sistema, por eso ambos son datos versionados. |
| 2\. Enfoque en el valor         | El éxito no es “entregar el software”, sino que el colaborador tenga todo el primer día. El Backlog se ordena por valor: primero el flujo esencial de ingreso, después analítica e IA.                                                                               |
| 3\. Incorporar la calidad       | La calidad se planifica desde el Sprint 0 (plan de calidad, DoR y DoD, pruebas automatizadas, revisiones por PR) y no se deja para el final.                                                                                                                         |
| 4\. Liderar con responsabilidad | Manejo responsable de datos personales (Habeas Data), auditoría de acciones y transparencia: el informe distingue lo realizado de lo planificado y no presenta metas como resultados.                                                                                |
| 5\. Integrar la sostenibilidad  | El acta y la confirmación son digitales (menos papel); la IA reutiliza datos históricos en vez de pedir información de nuevo; la documentación facilita mantener el sistema sin depender de una sola persona.                                                        |
| 6\. Equipos empoderados         | El equipo decide cómo construir cada incremento, estima con Planning Poker, acuerda un Team Charter (horario, canales, DoD) y mejora su proceso en cada retrospectiva.                                                                                               |

### 5.3 Los 7 dominios de desempeño en SIGO

| Dominio                               | Aplicación                                                                                                                                            | Sección  |
|---------------------------------------|-------------------------------------------------------------------------------------------------------------------------------------------------------|----------|
| Interesados                           | Mapa de roles (Talento Humano, jefes, operadores, colaborador, Gerencia de TI, docente como patrocinador académico); validación en cada Sprint Review | 3.3, 6   |
| Equipo                                | Roles Scrum y TSP, Team Charter, seguridad psicológica para reportar defectos                                                                         | 6, 12    |
| Enfoque de desarrollo y ciclo de vida | Ciclo híbrido (5.1)                                                                                                                                   | 5.1      |
| Planificación                         | Backlog estimado, plan de sprints y releases, presupuesto por EDT                                                                                     | 7, 8     |
| Trabajo del proyecto                  | Flujo Jira → Git → PR → CI, gestión de entornos y de la configuración                                                                                 | 11       |
| Entrega                               | Incrementos que cumplen la DoD; quality gates; releases SemVer                                                                                        | 6, 10    |
| Navegación de la incertidumbre        | Registro de riesgos, reserva de contingencia, control de cambios                                                                                      | 8, 9, 13 |

### 5.4 Del entregable al beneficio

Siguiendo el modelo de PMBOK 8, el proyecto define cómo el entregable se convierte en valor medible para la cooperativa:

| Entregable                  | Resultado (cambio en la organización)                                           | Beneficio esperado                                | Indicador propuesto                                                                           |
|-----------------------------|---------------------------------------------------------------------------------|---------------------------------------------------|-----------------------------------------------------------------------------------------------|
| SIGO v1.0.0 en operación    | Las áreas reciben y cierran sus solicitudes en un solo sistema con fecha límite | Colaboradores con todo lo necesario el primer día | % de ingresos con todas las solicitudes entregadas antes de la fecha de ingreso (meta ≥ 90 %) |
| Reportes de tiempos         | Se identifican las áreas que se retrasan                                        | Menos tiempo de preparación por ingreso           | Días promedio entre registro y entrega completa                                               |
| Acta y confirmación digital | Evidencia de qué recibió cada persona                                           | Control interno y menos pérdida de activos        | % de actas confirmadas por el colaborador                                                     |

Estos beneficios se miden después del cierre, en la operación; quedan en un registro de valor (*Value Register*) a cargo de la Product Owner.

## 6. Scrum

Scrum organiza la construcción de SIGO en 6 sprints de 2 semanas sobre un Product Backlog de 21 historias (111 puntos), gestionado en el proyecto Scrum “Onboarding” de Jira.

### 6.1 Roles

| Rol           | Responsable                                                                                                  | Responsabilidades en SIGO                                                                                                                       |
|---------------|--------------------------------------------------------------------------------------------------------------|-------------------------------------------------------------------------------------------------------------------------------------------------|
| Product Owner | Laura Pecters Martínez                                                                                       | Define el Product Goal, ordena el Backlog por valor, escribe criterios de aceptación, acepta o rechaza historias, mantiene el registro de valor |
| Scrum Master  | Juan Pablo Cepeda Montes                                                                                     | Facilita los eventos, protege el Sprint Goal, elimina impedimentos y cuida que se cumplan DoR y DoD                                             |
| Developers    | Laura Pecters y Juan Pablo Cepeda                                                                            | Estiman, planifican el Sprint Backlog, construyen, prueban e integran cada incremento                                                           |
| Interesados   | Docente (patrocinadora académica); Talento Humano, jefes y operadores de la cooperativa (usuarios simulados) | Revisan el incremento en cada Sprint Review y aportan retroalimentación                                                                         |

### 6.2 Product Goal

Al cierre del Sprint 6, Sinergia Financiera puede gestionar un ingreso completo en SIGO, desde el registro hasta el acta confirmada por el colaborador, con recomendaciones de IA validadas por el jefe inmediato.

### 6.3 Product Backlog estimado

Estimación relativa en puntos de historia (serie de Fibonacci) con Planning Poker; la prioridad viene de la planificación del 30 de septiembre.

| ID   | Historia de usuario                                   | Prioridad | Puntos | Sprint |
|------|-------------------------------------------------------|-----------|--------|--------|
| HU06 | Gestionar usuarios del sistema                        | Alta      | 3      | 1      |
| HU07 | Autenticación segura de usuarios                      | Alta      | 5      | 1      |
| HU08 | Asignar roles y permisos                              | Alta      | 5      | 1      |
| HU09 | Registrar auditoría de acciones                       | Alta      | 5      | 1      |
| HU10 | Administrar configuración global                      | Alta      | 3      | 1      |
| HU01 | Crear registro de ingreso con campos obligatorios     | Alta      | 5      | 2      |
| HU02 | Generar solicitudes automáticas al crear un ingreso   | Alta      | 8      | 2      |
| HU03 | Gestionar fecha máxima de cumplimiento por solicitud  | Media     | 3      | 2      |
| HU11 | Visualizar solicitudes asignadas por área             | Alta      | 3      | 2      |
| HU04 | Editar o postergar el ingreso antes de finalizaciones | Alta      | 5      | 3      |
| HU05 | Cancelar el ingreso antes de finalizaciones           | Alta      | 3      | 3      |
| HU12 | Actualizar estado de solicitudes                      | Alta      | 3      | 3      |
| HU13 | Registrar requerimientos del jefe inmediato           | Alta      | 5      | 3      |
| HU15 | Enviar notificaciones automáticas por correo          | Alta      | 5      | 3      |
| HU14 | Asignar puesto físico en plano interactivo            | Alta      | 8      | 4      |
| HU16 | Generar acta de entrega en PDF                        | Alta      | 8      | 4      |
| HU21 | Confirmar recepción con código por correo             | Alta      | 5      | 4      |
| HU17 | Consultar historial de procesos finalizados           | Media     | 3      | 5      |
| HU20 | Gestionar movimientos internos                        | Media     | 5      | 5      |
| HU18 | Generar reportes y consultar tiempos                  | Media     | 8      | 5      |
| HU19 | Recomendación inteligente de kit y formación (IA)     | Media     | 13     | 6      |

### 6.4 Plan de sprints

| Sprint | Sprint Goal                                                                 | Historias                            | Puntos |
|--------|-----------------------------------------------------------------------------|--------------------------------------|--------|
| 1      | Acceso seguro y trazable: solo entra quien debe y todo queda auditado       | HU06, HU07, HU08, HU09, HU10         | 21     |
| 2      | Talento Humano registra un ingreso y cada área recibe sus solicitudes       | HU01, HU02, HU03, HU11               | 19     |
| 3      | Las áreas y el jefe atienden y actualizan el ingreso, con avisos por correo | HU04, HU05, HU12, HU13, HU15         | 21     |
| 4      | Puesto asignado y entrega firmada                                           | HU14, HU16, HU21                     | 21     |
| 5      | Historia, movilidad interna y reportes de tiempos                           | HU17, HU20, HU18                     | 16     |
| 6      | Recomendación con IA y preparación de la versión 1.0.0                      | HU19 + regresión, carga y auditorías | 13     |

La capacidad del equipo es de 64 horas por integrante (128 horas en total) y la velocidad prevista es de unos 18,5 puntos por sprint. El Sprint 6 lleva menos puntos a propósito: reserva capacidad para pruebas de carga, regresión, FCA y PCA. Tras el Sprint 1, la velocidad real reemplaza esta estimación.

### 6.5 Eventos

| Evento               | Duración máxima (sprint de 2 semanas) | Práctica en SIGO                                                                       |
|----------------------|---------------------------------------|----------------------------------------------------------------------------------------|
| Sprint Planning      | 4 h                                   | Por qué (Sprint Goal), qué (historias que cumplen la DoR) y cómo (tareas en Jira)      |
| Daily Scrum          | 15 min                                | Virtual, misma hora; avance hacia el Sprint Goal e impedimentos, sin informe de estado |
| Refinamiento         | Continuo (≤ 10 % del sprint)          | Se detallan y estiman las historias del sprint siguiente                               |
| Sprint Review        | 2 h                                   | Demostración del incremento a los interesados; ajuste del Backlog                      |
| Sprint Retrospective | 1,5 h                                 | Qué funcionó, qué no y una mejora concreta para el próximo sprint                      |

### 6.6 Definition of Ready y Definition of Done

**Definition of Ready (una historia entra al sprint si):**

- Está escrita como historia de usuario y enlazada a su RF.

- Tiene criterios de aceptación verificables.

- Está estimada en puntos y cabe en un sprint.

- Sus dependencias (por ejemplo, roles antes de bandejas por área) están resueltas.

**Definition of Done (una historia está terminada solo si):**

- Cumple todos sus criterios de aceptación y su prueba PA asociada.

- Tiene pruebas unitarias e integración aprobadas en CI, sin romper la regresión.

- Pasó revisión de código por PR, aprobado por el otro integrante.

- Respeta los permisos por rol y deja registro de auditoría cuando aplica.

- No deja defectos críticos ni altos abiertos.

- Es responsive (360, 768 y 1366 px).

- Documentación y ticket de Jira actualizados; trazabilidad historia → rama → commit → PR → prueba completa.

- La Product Owner la aceptó en la Sprint Review.

### 6.7 Flujo en Jira y métricas

Flujo de cada historia: **To Do → In Progress → Code Review → Ready for QA → In QA → Done**. Los defectos siguen su propio flujo: Open → Triage → In Progress → Ready for Retest → Closed o Reopened.

Métricas Scrum: velocidad (puntos terminados por sprint), burndown del sprint, burnup del proyecto (avance frente a cambios de alcance) y flujo acumulado para detectar cuellos de botella. Se usan para que el equipo prevea y se adapte, no para evaluar a nadie.

## 7. Planificación: cronograma y versiones

El proyecto tiene 7 iteraciones: el Sprint 0 de planificación, ya realizado, y 6 sprints de construcción en 12 semanas, con tres versiones que funcionan como puntos de control.

### 7.1 Planificación realizada (Sprint 0)

| Fecha        | Actividad                           | Resultado                                                                                                             |
|--------------|-------------------------------------|-----------------------------------------------------------------------------------------------------------------------|
| Dic. 2026    | Repositorio en GitHub               | Aplicación Laravel y documentación por tema (requisitos, planes y diseño) bajo control de versiones                   |
| 29 nov. 2026 | Este informe                        | Roles asignados, Backlog estimado (21 HU, 111 puntos), plan de sprints, presupuesto, riesgos, calidad y configuración |
| 7 nov. 2026  | Informe integral SIGO               | Alcance, módulos, flujo, arquitectura, riesgos iniciales y hallazgos                                                  |
| 30 sep. 2026 | Documento de planificación          | Scrum como marco, 19 historias en el Backlog, roles por definir                                                       |
| Sep. 2026    | Requisitos                          | 20 RF y 10 RNF (luego 12 RNF)                                                                                         |
| Sep. 2026    | Proyecto Scrum “Onboarding” en Jira | Backlog cargado; sprint sin iniciar                                                                                   |

### 7.2 Hoja de ruta de la construcción

<img src="../img/image2.png" width="720" alt="Hoja de ruta de SIGO · Sprint 0 y 6 sprints de 2 semanas" />

Hoja de ruta de SIGO · Sprint 0 y 6 sprints de 2 semanas

Cada dos sprints hay una versión que funciona y se demuestra; si una no pasa su puerta de calidad, se aplaza y el sprint siguiente empieza por corregirla.

### 7.3 Plan de versiones (SemVer)

| Versión | Al cierre de         | Contenido                                                                                    | Criterio para liberar (quality gate)                                            |
|---------|----------------------|----------------------------------------------------------------------------------------------|---------------------------------------------------------------------------------|
| v0.1.0  | Sprint 2 (semana 4)  | Acceso seguro, auditoría, registro de ingreso y solicitudes automáticas                      | 100 % de pruebas obligatorias aprobadas; 0 defectos críticos; PR revisados      |
| v0.5.0  | Sprint 4 (semana 8)  | Flujo completo de onboarding: áreas, jefe, correo, plano de puestos, acta PDF y confirmación | Lo anterior + prueba de extremo a extremo de un ingreso completo                |
| v1.0.0  | Sprint 6 (semana 12) | Histórico, movimientos internos, reportes e IA                                               | Lo anterior + p95 ≤ 3 s con 100 usuarios, FCA y PCA conformes, decisión del CCB |

El número MENOR sube con funciones nuevas compatibles; un PARCHE (por ejemplo v0.5.1) se usa para correcciones entre versiones.

## 8. Gestión de costos

El presupuesto aprobado (BAC) de SIGO es **\$8.500.000 COP**. Se estimó por descomposición (EDT) con la dedicación establecida de 64 horas por integrante (128 horas de equipo) a la tarifa didáctica del curso de \$50.000 por hora, más infraestructura, costos indirectos y una reserva de contingencia del 10 % del BAC.

### 8.1 Estimación por EDT

| **Actividad**             | **Base de cálculo**                         | **Total COP**   |
|---------------------------|---------------------------------------------|-----------------|
| Análisis y requisitos     | 18 h × \$50.000                             | \$900.000       |
| Diseño y arquitectura     | 14 h × \$50.000                             | \$700.000       |
| Desarrollo                | 64 h × \$50.000                             | \$3.200.000     |
| Pruebas y calidad         | 20 h × \$50.000                             | \$1.000.000     |
| Despliegue y capacitación | 12 h × \$50.000 + \$850.000 infraestructura | \$1.450.000     |
| Administración indirecta  | Asignación fija                             | \$400.000       |
| **Subtotal**              | **Costos directos e indirectos**            | **\$7.650.000** |
| Contingencia              | 10 % del BAC                                | \$850.000       |
| **TOTAL BAC**             | **Presupuesto del proyecto**                | **\$8.500.000** |

Desglose: 128 horas de trabajo (64 por integrante) a \$50.000 = \$6.400.000; infraestructura \$850.000 (servidor en la nube 3 meses \$450.000, servicio de IA \$300.000, dominio y certificado \$100.000; Jira, GitHub y correo en planes gratuitos); administración indirecta \$400.000, que cubre la gestión del proyecto sin contarla dos veces; contingencia \$850.000. Costos directos: \$7.250.000; indirectos: \$400.000; subtotal: \$7.650.000.

La reserva solo se usa ante un riesgo del registro (sección 9) que se materialice, con aprobación del CCB y registro en el acta. El BAC no cambia sin aprobación formal.

### 8.2 Distribución en el tiempo (valor planificado)

El Sprint 0 concentra el análisis y parte del diseño (21 horas, \$1.050.000). Los otros \$6.600.000 se reparten en partes iguales entre los 6 sprints (\$1.100.000 cada uno), con unas 9 horas por integrante en cada sprint.

<img src="../img/image3.png" width="720" alt="Plan de costos del equipo · Sprint 0 a Sprint 6 · tarifas didácticas" />

Plan de costos del equipo · Sprint 0 a Sprint 6

Esta curva es la línea base contra la que se comparan EV y AC al cierre de cada sprint.

### 8.3 Control con valor ganado

Al cierre de cada sprint se registran el costo real (AC), desde las bitácoras de horas de PSP, y el valor ganado (EV), con esta regla: el EV de un sprint es su PV multiplicado por la fracción de sus puntos que cumplen la DoD. Una historia a medias aporta cero.

$$SV\  = \ EV\  - \ PV\ \ CV\  = \ EV\  - \ AC\ \ \ \ SPI\  = \frac{EV}{PV}\ \ CPI\  = \frac{EV}{AC}\ \ EAC\  = \frac{BAC}{CPI}$$

| Indicador | Verde  | Amarillo    | Rojo: acción                                                                         |
|-----------|--------|-------------|--------------------------------------------------------------------------------------|
| SPI       | ≥ 0,95 | 0,90 a 0,94 | \< 0,90: reordenar el Backlog y revisar la capacidad del sprint siguiente            |
| CPI       | ≥ 0,95 | 0,90 a 0,94 | \< 0,90: analizar la causa por paquete de la EDT y evaluar el uso de la contingencia |

El PV, EV y AC son valores en pesos: no se confunden con número de tareas ni con porcentaje de código escrito.

### 8.4 Costo de la calidad y costo total de propiedad

- **Costo de la calidad (COQ):** prevención y evaluación suman 20 h de pruebas más las revisiones incluidas en desarrollo, cerca del 16 % de la mano de obra. Es una inversión deliberada: un defecto que llega a producción cuesta mucho más que uno detectado en requisitos o en un PR.

- **Costo total de propiedad (TCO):** después del cierre, la cooperativa asume la operación (servidor, correo, IA) y el mantenimiento correctivo y evolutivo; el informe de cierre entregará ese estimado mensual.

## 12. PSP y TSP aplicados

PSP da a cada integrante datos propios de tiempo y defectos; TSP los junta para planificar y controlar el equipo. En SIGO se usan como la disciplina técnica dentro de los sprints, tal como el curso plantea su integración con Scrum.

### 12.1 PSP: disciplina personal

| Nivel PSP  | Práctica en SIGO                                                                                                                                                            | Para qué sirve                                                              |
|------------|-----------------------------------------------------------------------------------------------------------------------------------------------------------------------------|-----------------------------------------------------------------------------|
| PSP0 / 0.1 | Bitácora de tiempo por fase (diseño, código, revisión, prueba) y bitácora de defectos (tipo, fase de inyección y de remoción); estándar de codificación de Laravel (PSR-12) | Las horas registradas son el costo real (AC) del valor ganado               |
| PSP1 / 1.1 | Desde el Sprint 2, estimación con PROBE: tamaño y horas a partir de los datos propios del Sprint 1                                                                          | Reemplaza la relación horas por punto supuesta al inicio por un dato propio |
| PSP2 / 2.1 | Revisión personal de diseño y de código con lista de chequeo antes de abrir el PR                                                                                           | Encontrar defectos antes de las pruebas, donde son más baratos              |
| PSP3       | Desarrollo cíclico: cada historia es un ciclo corto planificado, construido y revisado                                                                                      | Escalar la disciplina a un producto de 21 historias                         |

Plantilla mínima de la bitácora de tiempo:

| Fecha | Historia | Fase | Inicio | Fin | Interrupciones (min) | Minutos netos |
|-------|----------|------|--------|-----|----------------------|---------------|

**Métricas personales:** horas por fase, defectos por KLOC, rendimiento de remoción (*yield*: defectos hallados antes de la primera compilación o prueba sobre el total) y precisión de la estimación (estimado vs. real). En el *postmortem* de cada historia se comparan estimado y real para ajustar la siguiente.

### 12.2 TSP: el equipo

El **Sprint 0 funciona como el lanzamiento TSP** (*launch*): allí se fijaron metas, roles, riesgos y el plan que este informe documenta.

| Rol TSP                      | Responsable       | Función en SIGO                                                          |
|------------------------------|-------------------|--------------------------------------------------------------------------|
| Líder de equipo              | Juan Pablo Cepeda | Coordina y representa al equipo; coincide con su rol de Scrum Master     |
| Planificador                 | Juan Pablo Cepeda | Mantiene el plan de sprints, el valor ganado y el tablero de control     |
| Gestora de calidad y proceso | Laura Pecters     | Plan de calidad, métricas, auditorías por versión y registro de defectos |
| Arquitecto o diseñador       | Juan Pablo Cepeda | Arquitectura, modelo de datos y decisiones técnicas                      |
| Soporte y configuración      | Laura Pecters     | Repositorio, CI, entornos y releases                                     |

Los datos PSP de ambos se consolidan en las métricas de equipo: valor ganado, densidad de defectos y rendimiento de remoción por fase. El riesgo de sobrecarga administrativa que advierte el curso se controla registrando en Jira y en una hoja compartida, no en formularios aparte.

## 13. Monitoreo y control

Al cierre de cada sprint, el equipo revisa un tablero de 8 indicadores que une cronograma, costo, alcance, calidad y riesgo; los umbrales en rojo obligan a una acción documentada antes del siguiente Sprint Planning.

### 13.1 Tablero de control por sprint

| Indicador                              | Ámbito        | Fórmula o fuente                                    | Umbral de alerta           | Acción                                                     |
|----------------------------------------|---------------|-----------------------------------------------------|----------------------------|------------------------------------------------------------|
| SPI                                    | Cronograma    | EV / PV                                             | \< 0,90                    | Reordenar Backlog, ajustar capacidad del sprint siguiente  |
| CPI                                    | Costo         | EV / AC (horas PSP × tarifa)                        | \< 0,90                    | Analizar causa por paquete de la EDT; evaluar contingencia |
| Velocidad                              | Proceso Scrum | Puntos que cumplen la DoD                           | \< 16 dos sprints seguidos | Activar respuesta del riesgo R01                           |
| Cambio de alcance                      | Alcance       | Puntos agregados / puntos de la línea base (burnup) | \> 10 %                    | Llevar al CCB                                              |
| Pruebas aprobadas                      | Producto      | Aprobadas / ejecutadas × 100                        | \< 100 % en obligatorias   | No se libera; corregir y repetir regresión                 |
| Defectos críticos o altos abiertos     | Producto      | Registro de Jira                                    | \> 0                       | Prioridad máxima en el sprint                              |
| PR revisados                           | Proceso       | Revisados / integrados × 100                        | \< 100 %                   | Revisar el PR y reforzar la protección de rama             |
| Riesgos críticos con disparador activo | Riesgo        | Registro de riesgos                                 | ≥ 1                        | Ejecutar la respuesta planeada                             |

Las métricas se mantienen separadas por ámbito, como sabemos un 100 % de pruebas aprobadas no compensa un SPI bajo, ni al revés.

### 13.2 Regla de decisión del comité de cambios

Aquí la regla es si la función nueva no entra a la línea base si el proyecto ya está en problemas:

| Situación del proyecto al recibir un CR                                          | Decisión del CCB                                               |
|----------------------------------------------------------------------------------|----------------------------------------------------------------|
| SPI y CPI ≥ 0,95, sin defectos críticos y con capacidad disponible               | Aprobar, con análisis de impacto y nueva estimación            |
| Cualquier indicador entre 0,90 y 0,94, o el CR desplaza historias de mayor valor | Aprobar solo intercambiando alcance de igual tamaño, o aplazar |
| SPI o CPI \< 0,90, o defectos críticos abiertos                                  | Aplazar hasta recuperar el proyecto                            |
| El CR contradice el enunciado o expone datos personales                          | Rechazar                                                       |

**Ejemplo de aplicación del procedimiento** (caso ilustrativo, no es un cambio solicitado): en el Sprint 4, Talento Humano pide recordatorios por WhatsApp al nuevo colaborador sin mover la fecha final.

- **Impacto:** alcance nuevo (integración con otra API externa); calidad (pruebas de entrega y de privacidad); costo (horas y posibles tarifas del servicio); cronograma (unos 8 puntos que no caben sin sacar otra historia); riesgos (dependencia externa y tratamiento de datos personales).

- **Decisión:** aplazar a una versión posterior a v1.0.0. El correo ya cubre la necesidad (RF-09) y el CR desplazaría HU19 (IA), que es obligatoria en el enunciado.

- **Evidencia:** CR registrado en Jira, análisis de impacto, acta del CCB y actualización del registro de riesgos.

## 14. Estado de la implementación

La aplicación ya está construida en Laravel y publicada en un repositorio de GitHub junto con la documentación del proyecto. De las 21 historias de usuario, 17 están implementadas, 3 de forma parcial y 1 está pendiente; las 17 implementadas suman 95 de los 111 puntos del Backlog (86 %). La tabla se basa en la revisión del código.

| **HU** | **Historia**                  | **Estado**   | **Evidencia en el código**                                                                                      |
|--------|-------------------------------|--------------|-----------------------------------------------------------------------------------------------------------------|
| HU01   | Crear registro de ingreso     | Implementada | Código autogenerado (ING-AAAAMMDDhhmmss); gerencia, área, cargo y jefe desde la estructura                      |
| HU02   | Solicitudes automáticas       | Implementada | Plantillas de solicitud por cargo para las cinco áreas                                                          |
| HU03   | Fecha máxima por solicitud    | Implementada | Fecha límite por solicitud, recalculada al postergar                                                            |
| HU04   | Editar o postergar el ingreso | Implementada | Edición solo sin solicitudes finalizadas; la fecha solo se posterga                                             |
| HU05   | Cancelar el ingreso           | Implementada | Cancelación solo sin solicitudes finalizadas                                                                    |
| HU06   | Gestionar usuarios            | Parcial      | Usuarios creados por seeders; falta la pantalla de administración                                               |
| HU07   | Autenticación segura          | Implementada | Inicio de sesión de Laravel Breeze                                                                              |
| HU08   | Roles y permisos              | Implementada | Roles y permisos con Spatie Laravel Permission, asignados por seeders                                           |
| HU09   | Auditoría de acciones         | Implementada | Módulo de auditoría con consulta y tablero                                                                      |
| HU10   | Configuración global          | Parcial      | Gestión de cargos y archivo de configuración corporativa; falta pantalla de parámetros                          |
| HU11   | Solicitudes por área          | Implementada | Bandeja de solicitudes por área                                                                                 |
| HU12   | Estado de solicitudes         | Implementada | Cambio de estado y detalle por tipo de solicitud                                                                |
| HU13   | Requerimientos del jefe       | Implementada | Detalles de tecnología y dotación (equipo, tallas)                                                              |
| HU14   | Plano de puestos              | Implementada | Plano interactivo con reserva de puesto                                                                         |
| HU15   | Notificaciones por correo     | Implementada | Envío por cola de trabajos (EnviarNotificacionesProcesoJob)                                                     |
| HU16   | Acta de entrega en PDF        | Implementada | Check-in consolidado y acta con DomPDF                                                                          |
| HU17   | Historial de procesos         | Implementada | Vista de procesos finalizados                                                                                   |
| HU18   | Reportes y tiempos            | Implementada | Tablero, cumplimiento por área, eficiencia y exportación                                                        |
| HU19   | Recomendación con IA          | Implementada | Kit estándar por cargo (tecnología y dotación) y plan de formación recomendado con porcentaje y motivo (servicio RecomendadorFormacion) |
| HU20   | Movimientos internos          | Pendiente    | Sin implementar                                                                                                 |
| HU21   | Confirmación con código       | Parcial      | Confirmación pública con código de verificación y QR; faltan el vencimiento de 15 min y el límite de 3 intentos |

Para que estas historias cumplan la Definition of Done (sección 6.6) y la puerta de calidad de la versión v1.0.0 (sección 10.6), falta:

- Completar HU20 y las partes pendientes de HU06, HU10 y HU21.

- Escribir las pruebas automatizadas de las reglas de negocio; hoy el proyecto solo tiene las pruebas base de autenticación.

- Configurar la integración continua (SCI-12) y la revisión por Pull Request en las ramas definidas en el plan de configuración.

- Empezar a registrar horas reales (bitácoras PSP) para calcular el costo real (AC) y los índices SPI y CPI del valor ganado.
