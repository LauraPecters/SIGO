# Plan de gestión de la configuración

> Extraído del informe final del proyecto (capítulo 11). Documento completo: [SIGO_Informe_Final.docx](../SIGO_Informe_Final.docx)

## 11. Gestión de la configuración (SCM)

Todo artefacto que define lo que SIGO es (requisitos, diseño, código, base de datos, pruebas, configuración y datos de la IA) es un elemento de configuración (SCI) versionado en Git, y ningún cambio llega a main sin solicitud, revisión y pruebas. Así se evitan las fallas del caso SIGIA: cambios directos a main y configuración de base de datos sin versión.

### 11.1 Inventario de elementos de configuración

| ID     | Elemento                                                                              | Ubicación                                             | Responsable | Línea base            |
|--------|---------------------------------------------------------------------------------------|-------------------------------------------------------|-------------|-----------------------|
| SCI-01 | Requisitos e historias de usuario                                                     | docs/requisitos/ y Jira                               | Laura       | Funcional             |
| SCI-02 | Planes: calidad, configuración, riesgos y presupuesto                                 | docs/planes/                                          | Laura       | Funcional             |
| SCI-03 | Diseño: arquitectura, modelo entidad-relación, prototipos                             | docs/diseno/                                          | Juan Pablo  | Asignada              |
| SCI-04 | Código backend (controladores, servicios, políticas)                                  | app/, routes/                                         | Developers  | Desarrollo y producto |
| SCI-05 | Vistas y estilos responsive                                                           | resources/views/, resources/css/, resources/js/       | Developers  | Desarrollo y producto |
| SCI-06 | Esquema de base de datos                                                              | database/migrations/                                  | Juan Pablo  | Desarrollo y producto |
| SCI-07 | Datos sintéticos (estructura organizacional, catálogo de cursos, histórico de prueba) | database/seeders/                                     | Laura       | Desarrollo y producto |
| SCI-08 | Pruebas automatizadas                                                                 | tests/                                                | Laura       | Desarrollo y producto |
| SCI-09 | Configuración de la aplicación (sin secretos)                                         | config/, .env.example                                 | Juan Pablo  | Producto              |
| SCI-10 | Plantillas del acta PDF y de correos                                                  | resources/views/pdf/, resources/views/mail/           | Laura       | Producto              |
| SCI-11 | Lógica de recomendación (kit estándar por cargo)                                      | app/Models/DetalleTecnologia.php, DetalleUniforme.php | Juan Pablo  | Producto              |
| SCI-12 | Pipeline de integración continua                                                      | .github/workflows/ci.yml (pendiente)                  | Laura       | Producto              |
| SCI-13 | Dependencias                                                                          | composer.json, composer.lock, package.json            | Juan Pablo  | Producto              |

Convención de nombres de documentos: \<TIPO\>-SIGO-\<tema\>-v\<versión\>, por ejemplo REQ-SIGO-requisitos-v1.1.0. Las credenciales reales viven solo en el .env de cada entorno, que no se versiona.

**¿Por qué la configuración y las pruebas también son SCI?** Porque una configuración sin versión cambia el comportamiento del sistema sin dejar rastro, y una prueba que no corresponde a su versión no demuestra nada sobre ella.

### 11.2 Líneas base

| Línea base    | Contenido                                                                 | Momento                     | Identificación              |
|---------------|---------------------------------------------------------------------------|-----------------------------|-----------------------------|
| Funcional     | Requisitos (20 RF, 12 RNF) e historias aprobadas                          | Al aprobarse este informe   | Tag lb-funcional-1.1        |
| Asignada      | Arquitectura y modelo de datos que reparten los requisitos en componentes | Fin del Sprint 1            | Tag lb-diseno-1.0           |
| De desarrollo | Integración diaria del equipo                                             | Continua                    | Rama develop                |
| De producto   | Versión probada, aprobada y entregable                                    | Fin de los sprints 2, 4 y 6 | Tags v0.1.0, v0.5.0, v1.0.0 |

### 11.3 Ramas, commits y versiones

- **Modelo GitFlow simplificado:** main (solo versiones liberadas, protegida), develop (integración), feature/HUxx-descripcion por historia y hotfix/BUG-xx para correcciones urgentes sobre una versión.

- **Commits convencionales enlazados al ticket:** feat(HU02): generar solicitudes por cargo, fix(BUG-07): validar puesto ocupado, test(HU14): concurrencia de asignación, docs:, chore:. Commits pequeños y frecuentes; nunca se reescribe el historial compartido.

- **Pull Request como solicitud de cambio técnica:** exige CI en verde y la aprobación del otro integrante; sin eso GitHub no permite la fusión.

- **SemVer (MAYOR.MENOR.PARCHE)** para identificar versiones (sección 7.3).

### 11.4 Flujo de trabajo de configuración

1.  La PO crea o refina la historia en Jira (identificación).

2.  El developer crea feature/HU14-plano-puestos desde develop.

3.  Desarrolla con commits que citan la historia y hace *push*.

4.  Abre un PR hacia develop, enlazado al ticket.

5.  GitHub Actions compila, ejecuta pruebas y análisis estático.

6.  El otro integrante revisa y aprueba (función de CCB técnico para el código).

7.  Se fusiona a develop: nueva línea base de desarrollo.

8.  Al cierre del sprint de versión, develop pasa la puerta de calidad, se fusiona a main, se etiqueta (v0.5.0) y se publican las notas de versión.

### 11.5 Control de cambios y CCB

Los cambios dentro del sprint en curso los decide la PO; un cambio que toca una **línea base aprobada**, el BAC o la fecha final pasa por el Comité de Control de Cambios.

| Integrante del CCB                  | Qué evalúa                                                       |
|-------------------------------------|------------------------------------------------------------------|
| Laura Pecters (PO)                  | Valor de negocio y prioridad frente al Backlog                   |
| Juan Pablo Cepeda (SM y arquitecto) | Viabilidad técnica, SCI afectados, esfuerzo, riesgo y cronograma |
| Docente (patrocinadora académica)   | Cambios que afectan el alcance aprobado, el BAC o la fecha final |

Proceso: solicitud (CR) en Jira → análisis de impacto (alcance, SCI, tiempo, costo, riesgos, pruebas) → decisión del CCB (aprobar, aplazar o rechazar) → implementación en rama aislada → PR, pruebas y fusión → cierre y registro.

**Registro de cambios de la línea base funcional:**

| CR    | Fecha        | Cambio                                                                                                    | Impacto                                                           | Decisión               |
|-------|--------------|-----------------------------------------------------------------------------------------------------------|-------------------------------------------------------------------|------------------------|
| CR-04 | 4 dic. 2026  | Implementar el plan de formación de HU19 como recomendador predictivo; la redacción generativa pasa a evolución futura | Sin cambio de puntos; reduce R02 al no depender de un servicio externo en línea | Aprobada por el equipo |
| CR-03 | 29 nov. 2026 | Completar RNF-11 (correo) y RNF-12 (protección de datos)                                                  | Sin cambio de puntos; 2 pruebas nuevas (CP-11 y revisión de logs) | Aprobada por el equipo |
| CR-02 | 10 nov. 2026 | Separar la IA en una parte predictiva (kit) y una generativa (plan de formación), como exige el enunciado | HU19 sube a 13 puntos; nuevo riesgo R02                           | Aprobada por el equipo |
| CR-01 | 29 sep. 2026 | Agregar HU20 (movimientos internos) y HU21 (confirmación con código) para cubrir RF-19 y RF-14            | +10 puntos; Backlog de 19 a 21 historias                          | Aprobada por el equipo |

### 11.6 Registro de estado (CSA)

Jira guarda el estado de historias, defectos y CR; Git guarda quién cambió qué, cuándo y por qué. Cada versión publica un CHANGELOG.md y notas de versión generadas de esos registros. El reporte de estado de cada sprint incluye: versión vigente, CR abiertos y cerrados, defectos por versión y tiempo de ciclo de los cambios.

### 11.7 Auditorías de configuración antes de v1.0.0

- **FCA (funcional, «¿hace lo que debe?»):** cada RF de la matriz 5.1 tiene su prueba aprobada sobre el código de la versión candidata.

- **PCA (física, «¿es lo que debe ser?»):** el paquete etiquetado contiene exactamente los SCI de la versión, la documentación corresponde a lo construido, las dependencias están fijadas y no hay secretos ni datos reales.
