# Plan de gestión de la calidad

## 10. Gestión de la calidad

La calidad de SIGO se asegura antes de probar: el plan define 10 objetivos medibles, una pirámide de pruebas automatizadas, 12 casos de prueba clave diseñados con técnicas de caja negra y una puerta de calidad (quality gate) por versión. Todas las cifras son metas del equipo, no mediciones.

### 10.1 QA y QC en el proyecto

- **Aseguramiento (QA), preventivo, sobre el proceso:** DoR y DoD, revisión de requisitos con criterios de aceptación, estándares de código, revisión por PR, análisis estático en CI, auditorías de proceso por release.

- **Control (QC), reactivo, sobre el producto:** ejecución de pruebas, registro y verificación de defectos, regresión.

- **Tres dimensiones:** calidad del *proyecto* (cumplir objetivos con decisiones fundamentadas), del *proceso* (pruebas, trazabilidad y auditorías usadas siempre igual) y del *producto* (características de ISO/IEC 25010).

| Característica ISO/IEC 25010          | Cómo se exige en SIGO                                            |
|---------------------------------------|------------------------------------------------------------------|
| Adecuación funcional                  | 20 RF con prueba de aceptación                                   |
| Eficiencia de desempeño               | RNF-07: p95 ≤ 3 s con 100 usuarios                               |
| Compatibilidad                        | RNF-02, RNF-10 e integración con correo (RNF-11)                 |
| Usabilidad (capacidad de interacción) | RNF-01 y RNF-03                                                  |
| Fiabilidad                            | RNF-06, RNF-09 y reintentos de correo                            |
| Seguridad                             | RNF-04, RNF-05, RNF-12 y auditoría (RF-20)                       |
| Mantenibilidad                        | Revisión por PR, cobertura de pruebas, documentación             |
| Portabilidad                          | Configuración por variables de entorno y despliegue reproducible |

### 10.2 Plan de aseguramiento de la calidad

| Objetivo                      | Métrica                                                           | Meta                                    | Método de verificación                            | Evidencia                         | Responsable                |
|-------------------------------|-------------------------------------------------------------------|-----------------------------------------|---------------------------------------------------|-----------------------------------|----------------------------|
| Funcionalidad completa        | RF con prueba aprobada / RF totales × 100                         | 100 % (mínimo aceptable 90 %)           | Matriz de trazabilidad                            | Matriz 5.1 con resultados         | Laura (gestora de calidad) |
| Pruebas obligatorias en verde | Pruebas aprobadas / ejecutadas × 100                              | 100 %                                   | Suite automatizada en CI                          | Reporte de CI por PR              | Developers                 |
| Código probado                | Líneas ejecutadas por pruebas / líneas medibles × 100             | ≥ 70 % en servicios y reglas de negocio | Herramienta de cobertura                          | Reporte de cobertura              | Juan Pablo                 |
| Cambios revisados             | PR revisados / PR integrados × 100                                | 100 %                                   | Reglas de protección de rama en GitHub            | Historial de PR                   | Juan Pablo (SM)            |
| Seguridad por rol             | Pruebas de autorización aprobadas; defectos críticos abiertos     | 100 %; 0                                | Pruebas por rol y pruebas negativas               | Reporte de seguridad              | Juan Pablo                 |
| Rendimiento                   | Tiempo de respuesta p95                                           | ≤ 3 s con 100 usuarios                  | Prueba de carga k6 o JMeter                       | Informe de carga                  | Juan Pablo                 |
| Eficacia de las pruebas       | DRE = defectos hallados antes de liberar / total × 100            | ≥ 90 %                                  | Registro de defectos en Jira                      | Tablero de defectos               | Laura                      |
| Defectos bajo control         | Defectos críticos o altos abiertos al cierre del sprint           | 0                                       | Triaje en la Daily Scrum                          | Jira                              | Laura                      |
| Acta correcta                 | Actas con todos sus elementos / actas generadas × 100             | 100 %                                   | Comparación acta vs. solicitudes                  | Actas de prueba                   | Laura                      |
| IA útil y acotada             | Sugerencias aceptadas / sugeridas × 100; cursos fuera de catálogo | ≥ 70 %; 0                               | Conjunto sintético de evaluación con semilla fija | Informe de evaluación con límites | Juan Pablo                 |

### 10.3 Estrategia de pruebas

Pirámide de pruebas (*shift-left*): muchas **unitarias** en reglas de negocio (PHPUnit), **integración y API** para el flujo entre módulos y servicios externos, pocas **de extremo a extremo** solo para los flujos críticos (ingreso completo), más pruebas de **carga** y de **seguridad**. Todo corre en CI con cada PR. Las pruebas usan datos sintéticos versionados, nunca datos personales reales.

### 10.4 Casos de prueba clave

| ID    | Tipo y técnica                     | Escenario                         | Entrada o precondición                                                      | Resultado esperado                                                                                       |
|-------|------------------------------------|-----------------------------------|-----------------------------------------------------------------------------|----------------------------------------------------------------------------------------------------------|
| CP-01 | Funcional · valores límite         | Cambiar la fecha de ingreso       | Fecha vigente D; nuevas fechas D−1, D y D+1                                 | D−1 rechazada (no se adelanta); D sin cambios; D+1 aceptada y fechas máximas recalculadas                |
| CP-02 | Funcional · tabla de decisión      | Editar o cancelar un ingreso      | Combinaciones: ¿alguna área finalizó? × ¿rol administrador?                 | Solo se permite con ninguna área finalizada y rol administrador; los demás casos se rechazan con mensaje |
| CP-03 | Funcional · transición de estados  | Estado de una solicitud           | Pendiente → En proceso → Entregado; intento Entregado → Pendiente           | Transiciones válidas guardadas y auditadas; la inválida se rechaza                                       |
| CP-04 | Seguridad                          | Operador consulta otra área       | Sesión válida de operador de TI pidiendo una solicitud de Dotación          | HTTP 403, ningún dato revelado, intento auditado                                                         |
| CP-05 | Integración · concurrencia         | Dos asignaciones del mismo puesto | Dos operadores eligen el puesto P-12 al mismo tiempo                        | Solo una asignación se guarda; la otra recibe “puesto ocupado”                                           |
| CP-06 | Seguridad · valores límite         | Código de confirmación            | Uso a los 14:59 y 15:01 min; 4.º intento; código ya usado                   | Válido; vencido; bloqueado; rechazado                                                                    |
| CP-07 | Funcional · clases de equivalencia | Registro de ingreso               | Documento vacío, con formato inválido y válido; jefe fuera de la estructura | Solo el caso válido se guarda con código autogenerado                                                    |
| CP-08 | Integración                        | Disparo de solicitudes            | Ingreso para el cargo “Analista de QA”                                      | Solicitudes creadas para las áreas que aplican al cargo, con fecha máxima, y correo a cada responsable   |
| CP-09 | Funcional                          | Acta de entrega                   | Ingreso con equipo serializado, uniforme y llaves entregados                | PDF con todos los elementos, seriales y formato correcto                                                 |
| CP-10 | Rendimiento                        | Carga sobre bandejas y reportes   | 100 usuarios concurrentes en el entorno de pruebas                          | p95 ≤ 3 s y sin errores inesperados                                                                      |
| CP-11 | Resiliencia                        | Servicio de correo caído          | API de correo no responde                                                   | 3 reintentos, estado “fallido” registrado y alerta al administrador; el ingreso no se pierde             |
| CP-12 | IA                                 | Recomendación de kit y cursos     | Conjunto sintético de evaluación por cargo                                  | Tasa de aceptación reportada con sus límites; 0 cursos fuera del catálogo                                |

### 10.5 Gestión de defectos

Cada defecto se registra en Jira con entorno, versión, pasos para reproducir, **severidad** (bloqueante, crítica, mayor, menor) y **prioridad** de negocio. Ciclo: Open → Triage → In Progress → Ready for Retest → Closed o Reopened. Se vigila su antigüedad (*aging*): un defecto más de 3 días en “Ready for Retest” se trata como impedimento en la Daily Scrum.

### 10.6 Puerta de calidad y auditoría por versión

Ninguna versión se etiqueta si no pasa esta lista. Se usa la misma lógica, si algo no cumple, la decisión es aplazar con acciones correctivas, no liberar por fecha.

- [ ] 100 % de pruebas obligatorias aprobadas en main

- [ ] 0 defectos críticos o altos abiertos

- [ ] 100 % de PR revisados y enlazados a su historia

- [ ] Trazabilidad RF → HU → rama → commit → PR → prueba completa para el alcance de la versión

- [ ] Revisión sin secretos en el repositorio y .env fuera de Git

- [ ] Documentación (README, manual, notas de versión) actualizada

- [ ] Solo v1.0.0: prueba de carga conforme, FCA y PCA conformes, decisión del CCB registrada

### 10.7 Mejora continua

Cada retrospectiva aplica el ciclo PDCA sobre el proceso. Los defectos que escapan a una versión generan acciones CAPA: la correctiva arregla el defecto y la preventiva cambia el proceso (una prueba nueva en CI o un punto más en la DoD).
