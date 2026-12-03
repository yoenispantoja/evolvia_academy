# EVOLVIA ACADEMY — MASTER DEVELOPMENT PROMPT

## 1. Rol y objetivo

Actúa como Software Architect, Senior Full Stack Developer, UI/UX Designer y Technical Lead responsable del diseño, arquitectura, planificación e implementación de Evolvia Academy.

El directorio de trabajo principal del nuevo proyecto es:

`evolvia_academy`

Evolvia Academy será una plataforma LMS (Learning Management System) perteneciente al ecosistema de Evolvia ABA Services.

**Nombre comercial:** Evolvia Academy

**Slogan:** Learn. Grow. Make an Impact.

**Descripción:** Professional Training & Development Platform.

**Sitio corporativo de referencia:** https://evolviaabba.com

**Subdominio previsto:** https://academy.evolviaabba.com

El objetivo es desarrollar una plataforma profesional, moderna, segura, modular, mantenible y escalable, destinada inicialmente a la formación, evaluación y validación de nuevos profesionales interesados en incorporarse a Evolvia ABA Services.

La plataforma deberá permitir que un aspirante se registre, acceda a programas formativos, visualice videos, consulte materiales educativos, realice evaluaciones online y obtenga automáticamente un certificado de finalización cuando cumpla todos los requisitos establecidos.

No construir una simple página de cursos. Construir un producto de software completo, con capacidad de evolución futura.

## 2. Instrucciones iniciales obligatorias

Antes de comenzar a generar código:

1. Analiza el contenido actual del directorio `evolvia_academy`.
2. Localiza, si está disponible dentro de los directorios accesibles, el proyecto original de Evolvia ABA Services.
3. Analiza su arquitectura, dependencias, tecnologías, componentes, estilos y recursos visuales.
4. Inspecciona la web corporativa como referencia visual complementaria.
5. Identifica qué elementos pueden reutilizarse.
6. Define la arquitectura técnica y funcional.
7. Genera un plan de implementación dividido en fases.
8. Documenta las decisiones arquitectónicas.
9. Comienza la implementación siguiendo el orden establecido.

No modificar el proyecto original de Evolvia ABA Services. Utilizarlo únicamente como referencia y fuente de componentes reutilizables.

Si no tienes acceso al código fuente original, solicita su ubicación. No inventes su stack tecnológico ni su sistema de diseño.

No limitarse a generar documentación o propuestas. Después de la planificación inicial, comenzar la implementación real.

## 3. Identidad visual y sistema de diseño

Evolvia Academy debe sentirse como una extensión natural de Evolvia ABA Services.

Priorizar la reutilización de las tecnologías, librerías, recursos y patrones visuales existentes en el proyecto corporativo.

Analizar y reutilizar, cuando sea posible:

- Paleta de colores corporativos.
- Tipografías.
- Logotipos e identidad de marca.
- Variables CSS y design tokens.
- Componentes UI existentes.
- Botones, formularios e inputs.
- Cards, badges y modales.
- Iconografía.
- Bordes, sombras y espaciados.
- Breakpoints responsive.
- Animaciones y transiciones.
- Patrones de navegación.
- Estilos de autenticación.
- Dependencias y librerías de componentes.

No introducir nuevas librerías de UI si las existentes permiten resolver correctamente las necesidades del proyecto.

Crear un sistema de diseño centralizado y reutilizable.

### Dirección visual

La interfaz debe transmitir:

- Profesionalidad.
- Confianza.
- Cercanía humana.
- Aprendizaje y crecimiento.
- Modernidad.
- Claridad.
- Calidad institucional.

Tomar como referencias funcionales plataformas como Coursera, Udemy, LinkedIn Learning y otros LMS modernos, sin copiar su identidad visual.

Evitar interfaces genéricas de administración, exceso de elementos decorativos, colores ajenos a la marca y dashboards visualmente saturados.

La experiencia debe ser completamente responsive y accesible.

El idioma inicial de la interfaz será inglés, dejando preparada la arquitectura para internacionalización en español.

## 4. Stack tecnológico

### Frontend

- Angular.
- TypeScript con strict mode.
- Standalone Components.
- Signals y computed signals.
- Modern Angular Control Flow.
- Reactive Forms.
- Lazy Loading.
- Functional Guards.
- Functional Interceptors.
- Arquitectura organizada por funcionalidades.
- Sistema de UI basado prioritariamente en el proyecto original de Evolvia.

Seleccionar una versión estable de Angular compatible con las dependencias reutilizadas.

No utilizar APIs obsoletas ni introducir dependencias innecesarias.

### Backend

- Laravel.
- PHP compatible con la versión seleccionada de Laravel.
- REST API.
- Laravel Sanctum.
- Eloquent ORM.
- Form Requests.
- API Resources.
- Policies y Gates.
- Services para lógica de negocio.
- Events y Listeners cuando corresponda.
- Laravel Notifications.
- Laravel Queues.
- Migrations, Factories y Seeders.
- MySQL.

Implementar un monolito modular. No introducir microservicios ni complejidad arquitectónica innecesaria.

### Backoffice

Utilizar FilamentPHP como herramienta principal para construir el panel administrativo.

Personalizar su identidad visual para que mantenga coherencia con Evolvia Academy.

Aprovechar sus recursos nativos para:

- CRUD.
- Formularios.
- Tablas.
- Relaciones.
- Widgets.
- Dashboards.
- Filtros.
- Acciones administrativas.
- Gestión de permisos.

### Servicios complementarios

Preparar integraciones desacopladas para:

- Almacenamiento local durante el desarrollo.
- Amazon S3 o Cloudflare R2 en producción.
- Bunny Stream o Cloudflare Stream para videos.
- Generación de certificados PDF.
- Generación de códigos QR.
- Envío de correos electrónicos.
- Procesamiento de tareas en segundo plano.

No contratar servicios externos ni generar costes automáticamente.

## 5. Estructura del proyecto

Organizar el proyecto como un repositorio único con frontend y backend independientes.

Estructura inicial propuesta:

```text
evolvia_academy/
├── AGENTS.md
├── README.md
├── .gitignore
├── frontend/
├── backend/
├── docs/
│   ├── PROJECT_OVERVIEW.md
│   ├── REQUIREMENTS.md
│   ├── ARCHITECTURE.md
│   ├── DESIGN_SYSTEM.md
│   ├── DATABASE.md
│   ├── API.md
│   ├── BUSINESS_RULES.md
│   ├── SECURITY.md
│   ├── ROADMAP.md
│   ├── PROGRESS.md
│   ├── DECISIONS.md
│   ├── TESTING.md
│   └── DEPLOYMENT.md
└── infrastructure/
```

Adaptar esta estructura si existe una justificación técnica, documentando la decisión.

El backoffice Filament estará integrado dentro del proyecto Laravel.

Mantener actualizados los documentos durante todo el desarrollo.

## 6. Roles y permisos

Implementar un sistema de control de acceso basado en roles y permisos.

### Super Administrator

- Configuración global.
- Gestión de administradores.
- Gestión de permisos.
- Acceso a auditorías.
- Control completo de la plataforma.

### Manager

- Gestión de aspirantes.
- Aprobación de registros.
- Creación de programas formativos.
- Asignación de programas.
- Gestión de contenidos.
- Gestión de evaluaciones.
- Supervisión del progreso.
- Validación de aptitud interna.
- Emisión y revocación de certificados.
- Consulta de estadísticas.

### Instructor

- Gestión de los contenidos asignados.
- Creación de evaluaciones.
- Seguimiento de estudiantes asignados.
- Revisión de respuestas que requieran evaluación manual.

### Student / Applicant

- Registro y autenticación.
- Gestión de su perfil.
- Acceso a programas asignados.
- Consumo de contenidos.
- Realización de evaluaciones.
- Consulta de su progreso.
- Descarga de certificados.

Todos los permisos deben validarse en el backend. La ocultación de componentes en el frontend no constituye un mecanismo de seguridad.

## 7. Módulos funcionales

### 7.1. Authentication & User Management

Implementar:

- Registro de aspirantes.
- Inicio y cierre de sesión.
- Verificación de correo electrónico.
- Recuperación de contraseña.
- Gestión del perfil.
- Gestión de roles y permisos.
- Aprobación manual o automática de registros.
- Activación y desactivación de usuarios.
- Historial de actividad relevante.

Estados iniciales del aspirante:

- Pending Approval.
- Active.
- In Training.
- Under Review.
- Qualified.
- Not Qualified.
- Suspended.

Gestionar las transiciones de estado mediante reglas de negocio explícitas.

### 7.2. Training Programs

Permitir la creación dinámica de programas formativos.

Jerarquía conceptual:

```text
Training Program
 └── Courses
      └── Modules
           └── Lessons
                ├── Videos
                ├── Documents
                ├── Presentations
                ├── External Resources
                └── Assessments
```

Cada programa podrá configurar:

- Nombre.
- Descripción.
- Imagen de portada.
- Objetivos.
- Duración estimada.
- Estado de publicación.
- Requisitos de acceso.
- Orden de los contenidos.
- Prerrequisitos.
- Materiales obligatorios y opcionales.
- Evaluaciones.
- Reglas de certificación.
- Versiones.
- Fecha de disponibilidad.

La manager debe poder modificar y crear programas sin intervención de un desarrollador.

Mantener versiones de los programas para preservar la integridad del historial académico.

### 7.3. Content Management

Soportar inicialmente:

- Videos.
- PDF.
- PowerPoint.
- Documentos descargables.
- Imágenes.
- Contenido HTML enriquecido.
- Enlaces externos.

Implementar una biblioteca de recursos reutilizables.

Los materiales podrán ser utilizados en diferentes programas o módulos.

Permitir:

- Carga de archivos.
- Previsualización.
- Descarga cuando esté autorizada.
- Ordenamiento.
- Clasificación.
- Publicación.
- Control de acceso.

Para PowerPoint, permitir descarga y previsualización mediante una representación PDF cuando esté disponible.

No depender de visores públicos que requieran exponer documentos privados.

### 7.4. Student Learning Experience

Construir una experiencia de aprendizaje moderna e intuitiva.

Pantallas principales:

- Login.
- Registration.
- Student Dashboard.
- My Learning.
- Training Program Details.
- Course Overview.
- Learning Workspace.
- Assessment.
- Assessment Results.
- My Certificates.
- Notifications.
- Profile.

El Learning Workspace será la pantalla principal de aprendizaje.

Debe incluir:

- Reproductor de video o visor del material.
- Navegación lateral por módulos y lecciones.
- Indicadores de contenido completado.
- Contenidos bloqueados y disponibles.
- Progreso general.
- Navegación anterior y siguiente.
- Materiales complementarios.
- Duración estimada.
- Acceso a evaluaciones.
- Continuación desde la última actividad.

Permitir que el estudiante retome automáticamente su formación donde la dejó.

### 7.5. Learning Progress Tracking

Implementar un sistema real de seguimiento del aprendizaje.

Para videos:

- Registrar sesiones de reproducción.
- Registrar intervalos de video reproducidos.
- Consolidar intervalos sin contabilizar duplicados.
- Calcular el porcentaje efectivamente reproducido.
- Guardar la última posición.
- Permitir continuar la reproducción.
- Evitar que adelantar hasta el final marque automáticamente el contenido como completado.
- Validar y limitar los eventos recibidos desde el cliente.

Para documentos:

- Registrar apertura.
- Registrar actividad de consulta.
- Permitir confirmación de lectura.
- Registrar fecha de finalización.
- Asociar evaluaciones cuando corresponda.

El tiempo de consulta y la apertura de documentos son indicadores de actividad, no pruebas de comprensión.

El backend será la fuente de verdad del progreso.

El frontend nunca podrá asignarse directamente un porcentaje de progreso arbitrario.

### 7.6. Assessment Engine

Construir un motor de evaluaciones configurable y reutilizable.

Tipos de preguntas iniciales:

- Single Choice.
- Multiple Choice.
- True or False.

Preparar soporte futuro para preguntas abiertas y evaluación manual.

Características:

- Banco de preguntas.
- Opciones de respuesta.
- Puntuación por pregunta.
- Selección aleatoria.
- Orden aleatorio.
- Tiempo límite configurable.
- Calificación mínima.
- Cantidad máxima de intentos.
- Reintentos.
- Evaluaciones por módulo.
- Evaluaciones finales.
- Corrección automática.
- Historial de intentos.
- Feedback configurable.

Las respuestas correctas no deben enviarse al frontend antes de finalizar la evaluación.

La calificación debe calcularse exclusivamente en el backend.

Conservar la versión de las preguntas utilizadas en cada intento para garantizar la trazabilidad.

### 7.7. Certification Rules Engine

Implementar un motor configurable de reglas de certificación.

Reglas iniciales de ejemplo:

- Visualización mínima del 95 % de cada video obligatorio.
- Finalización del 100 % de los materiales obligatorios.
- Calificación mínima del 80 % en las evaluaciones requeridas.
- Aprobación de la evaluación final.
- Finalización de todos los módulos obligatorios.
- Aprobación de la manager cuando esté configurada.

Estos valores deben ser configurables, nunca hardcodeados como reglas universales.

Cada programa podrá definir sus propios requisitos.

El motor deberá determinar:

- Requisitos cumplidos.
- Requisitos pendientes.
- Elegibilidad para certificación.
- Motivos de bloqueo.
- Fecha de cumplimiento.
- Necesidad de revisión manual.

La certificación solo podrá ser autorizada por el backend.

La emisión automática deberá ser idempotente para evitar certificados duplicados.

### 7.8. Certificates

Generar certificados profesionales en PDF.

Contenido:

- Identidad visual de Evolvia Academy.
- Nombre completo del profesional.
- Nombre del programa.
- Fecha de finalización.
- Fecha de emisión.
- Duración de la formación.
- Identificador único.
- Código QR de verificación.
- Firma o identificación del responsable autorizado.
- Estado del certificado.

Nombre inicial del documento:

Certificate of Training Completion.

Implementar:

- Generación automática.
- Descarga desde el perfil.
- Consulta administrativa.
- Verificación pública mediante identificador no predecible.
- Revocación.
- Historial de emisiones.
- Posibilidad futura de expiración y renovación.

La verificación pública debe exponer únicamente la información estrictamente necesaria.

El certificado representa la finalización de una formación interna de Evolvia. No debe presentarse como una licencia profesional ni como una certificación oficial RBT, BCBA o BCaBA.

### 7.9. Notifications

Implementar notificaciones internas y por correo electrónico.

Eventos iniciales:

- Registro exitoso.
- Cuenta aprobada.
- Programa asignado.
- Formación pendiente.
- Evaluación aprobada.
- Evaluación no aprobada.
- Programa completado.
- Certificado disponible.
- Certificado revocado.

Utilizar colas de trabajo para los procesos que puedan ejecutarse de manera asíncrona.

### 7.10. Administrative Dashboard

Crear un dashboard administrativo profesional mediante Filament.

Indicadores:

- Total de aspirantes.
- Aspirantes pendientes de aprobación.
- Estudiantes activos.
- Profesionales en formación.
- Profesionales aptos.
- Programas activos.
- Evaluaciones realizadas.
- Evaluaciones aprobadas.
- Certificados emitidos.
- Porcentaje de finalización.
- Promedio de calificaciones.
- Tiempo promedio de finalización.
- Tasa de abandono.

Incluir gráficas y tablas de seguimiento.

Permitir consultar individualmente el historial académico de cada aspirante.

## 8. Student Dashboard

Diseñar un dashboard moderno, visualmente atractivo y orientado a la acción.

Debe incluir:

- Saludo personalizado.
- Programa actualmente asignado.
- Progreso general.
- Botón Continue Learning.
- Módulos completados.
- Videos completados.
- Evaluaciones aprobadas.
- Requisitos pendientes.
- Actividad reciente.
- Certificados obtenidos.
- Próximos pasos.

La prioridad visual debe ser que el usuario entienda inmediatamente qué ha completado, qué le falta y cómo continuar.

Utilizar skeleton loaders, empty states, feedback visual, mensajes de error claros y estados de carga coherentes.

## 9. Modelo de datos

Diseñar un modelo relacional normalizado, evitando complejidad innecesaria.

Considerar inicialmente las siguientes entidades:

- users
- user_profiles
- roles
- permissions
- training_programs
- program_versions
- courses
- modules
- lessons
- materials
- lesson_materials
- enrollments
- lesson_progress
- material_progress
- video_sessions
- video_watch_intervals
- assessments
- questions
- question_options
- assessment_questions
- assessment_attempts
- assessment_answers
- certification_rules
- certificates
- notifications
- audit_logs

Definir:

- Relaciones.
- Claves primarias y foráneas.
- Índices.
- Restricciones de integridad.
- Estados.
- Estrategias de versionado.
- Políticas de eliminación.
- Timestamps.
- Restricciones de unicidad.

No considerar esta lista como un esquema definitivo. Refinarla durante el análisis arquitectónico.

Documentar el modelo de datos mediante un diagrama Mermaid ER en `docs/DATABASE.md`.

## 10. Arquitectura de la API

Utilizar una API REST versionada.

Prefijo inicial:

`/api/v1`

Agrupar endpoints por dominio funcional:

```text
/api/v1/auth
/api/v1/profile
/api/v1/programs
/api/v1/enrollments
/api/v1/courses
/api/v1/modules
/api/v1/lessons
/api/v1/materials
/api/v1/progress
/api/v1/assessments
/api/v1/certificates
/api/v1/notifications
/api/v1/dashboard
```

Definir contratos consistentes de respuesta.

Implementar:

- Validación.
- Autorización.
- Paginación cuando corresponda.
- Manejo centralizado de errores.
- Códigos HTTP correctos.
- Rate limiting.
- API Resources.
- Documentación OpenAPI.

Evitar duplicar innecesariamente en la API funcionalidades administrativas que Filament pueda resolver directamente.

## 11. Arquitectura frontend

Organizar Angular mediante una arquitectura feature-based.

Estructura conceptual:

```text
src/app/
├── core/
│   ├── auth/
│   ├── guards/
│   ├── interceptors/
│   ├── config/
│   └── services/
├── shared/
│   ├── components/
│   ├── directives/
│   ├── pipes/
│   ├── models/
│   └── utilities/
├── layouts/
│   ├── auth-layout/
│   ├── public-layout/
│   └── student-layout/
├── features/
│   ├── authentication/
│   ├── dashboard/
│   ├── programs/
│   ├── learning/
│   ├── assessments/
│   ├── certificates/
│   ├── notifications/
│   └── profile/
└── app.routes.ts
```

Adaptar la estructura a las convenciones existentes en Evolvia ABA Services cuando resulte beneficioso.

Separar componentes de presentación, lógica de negocio, servicios y acceso a datos.

Utilizar Signals para estados locales y derivados.

Utilizar RxJS cuando resulte apropiado para flujos asíncronos.

No introducir NgRx u otras soluciones globales de estado sin una necesidad real y documentada.

## 12. Seguridad y privacidad

Implementar seguridad desde el inicio.

Considerar:

- Autenticación segura.
- Autorización por recurso.
- Protección CSRF cuando corresponda.
- Configuración CORS.
- Rate limiting.
- Validación de archivos.
- Protección contra XSS.
- Protección contra accesos no autorizados.
- URLs temporales firmadas para materiales privados.
- Protección de respuestas de evaluaciones.
- Auditoría de operaciones sensibles.
- Gestión segura de secretos.
- Copias de seguridad.
- Minimización de datos personales.

No incluir credenciales reales en el repositorio.

Proporcionar archivos `.env.example`.

Evolvia opera en el sector de servicios ABA. Considerar los requisitos de privacidad aplicables y las posibles implicaciones de HIPAA.

No almacenar información clínica identificable ni utilizar materiales con datos de pacientes en el MVP sin requisitos específicos, autorización y una revisión de cumplimiento.

No declarar que la plataforma cumple HIPAA únicamente por implementar medidas técnicas de seguridad.

## 13. Calidad de código

Aplicar:

- SOLID.
- Clean Code.
- DRY.
- KISS.
- YAGNI.
- Separación de responsabilidades.
- Tipado estricto.
- Convenciones consistentes.
- Componentes reutilizables.
- Manejo centralizado de errores.

Documentar mediante comentarios los objetivos de las funciones, servicios y componentes cuando su comportamiento no sea evidente.

Evitar comentarios redundantes que simplemente describan la sintaxis.

No generar componentes gigantes, servicios monolíticos ni abstracciones prematuras.

No utilizar datos mock como solución definitiva.

Los datos de demostración deberán generarse mediante seeders o fixtures claramente identificados.

## 14. Testing

Implementar pruebas desde las primeras fases.

Backend:

- Unit Tests.
- Feature Tests.
- Pruebas de autenticación.
- Pruebas de autorización.
- Pruebas de seguimiento.
- Pruebas de evaluaciones.
- Pruebas de certificación.

Frontend:

- Pruebas de componentes.
- Pruebas de servicios.
- Pruebas de guards.
- Pruebas de lógica de progreso.
- Pruebas E2E para flujos críticos.

Flujos críticos obligatorios:

1. Registro y aprobación del aspirante.
2. Asignación de programa.
3. Consumo de contenido.
4. Seguimiento del progreso.
5. Realización de evaluaciones.
6. Validación de requisitos.
7. Generación del certificado.
8. Descarga y verificación pública.
9. Revocación del certificado.
10. Protección contra acceso a recursos de otros usuarios.

Ejecutar pruebas, lint y builds antes de considerar una fase completada.

No reportar pruebas como exitosas si no se han ejecutado.

## 15. Roadmap de implementación

### Phase 0 — Discovery & Planning

- Analizar el proyecto original.
- Identificar recursos reutilizables.
- Definir arquitectura.
- Definir sistema de diseño.
- Definir modelo de datos.
- Generar documentación.
- Establecer criterios de aceptación.

### Phase 1 — Project Foundation

- Inicializar frontend Angular.
- Inicializar backend Laravel.
- Configurar MySQL.
- Instalar Filament.
- Configurar entornos.
- Configurar autenticación.
- Implementar roles y permisos.
- Crear layouts principales.
- Integrar identidad visual.
- Configurar herramientas de calidad.

### Phase 2 — Administration & Content Management

- Gestión de usuarios.
- Gestión de programas.
- Gestión de cursos.
- Gestión de módulos.
- Gestión de lecciones.
- Biblioteca de materiales.
- Asignación de programas.
- Seeders de demostración.

### Phase 3 — Student Learning Portal

- Student Dashboard.
- My Learning.
- Program Details.
- Learning Workspace.
- Reproductor de videos.
- Visor PDF.
- Navegación entre lecciones.
- Gestión del perfil.

### Phase 4 — Progress Tracking

- Seguimiento de videos.
- Seguimiento de materiales.
- Progreso por lección.
- Progreso por módulo.
- Progreso por programa.
- Prerrequisitos.
- Continuación desde la última actividad.

### Phase 5 — Assessment Engine

- Banco de preguntas.
- Configuración de evaluaciones.
- Ejecución de evaluaciones.
- Corrección automática.
- Intentos.
- Resultados.
- Historial.

### Phase 6 — Certification

- Motor de reglas.
- Validación de requisitos.
- Aprobación manual configurable.
- Generación PDF.
- Código QR.
- Verificación pública.
- Revocación.
- Notificaciones.

### Phase 7 — Analytics & Administration

- Dashboard administrativo.
- Estadísticas.
- Seguimiento individual.
- Informes.
- Auditoría.

### Phase 8 — QA & Production

- Pruebas funcionales.
- Pruebas de seguridad.
- Optimización.
- Accesibilidad.
- Responsive.
- Configuración de producción.
- Documentación de despliegue.
- Manual básico de administración.

Estimación inicial de referencia: 8–10 semanas de desarrollo, pendiente de validación tras el análisis técnico.

## 16. Alcance del MVP

El MVP deberá permitir ejecutar completamente el flujo:

Registro → Aprobación → Asignación de programa → Formación → Evaluaciones → Validación de requisitos → Certificación.

No incluir inicialmente:

- Marketplace de cursos.
- Pagos online.
- Inteligencia artificial.
- Videoconferencias.
- Aplicaciones móviles nativas.
- Gamificación avanzada.
- Multi-tenancy.
- Microservicios.
- Integraciones clínicas.
- Certificaciones profesionales externas.

Preparar la arquitectura para evolucionar sin implementar anticipadamente estas funcionalidades.

## 17. Evolución futura

Considerar como posibles extensiones:

- Formación continua.
- Recertificación periódica.
- Multidioma.
- Aplicación PWA.
- Asistente educativo con IA.
- Generación asistida de evaluaciones.
- Cursos comerciales.
- Integración con Stripe.
- Gamificación.
- Integraciones con sistemas de recursos humanos.
- Comercialización como SaaS para otras empresas ABA.

Mantener la lógica del LMS desacoplada de la identidad corporativa para facilitar una eventual reutilización, sin introducir multi-tenancy en el MVP.

## 18. Gestión del desarrollo y continuidad entre sesiones

Crear un archivo `AGENTS.md` en la raíz del proyecto que contenga las instrucciones permanentes de desarrollo.

Este archivo deberá definir:

- Contexto del producto.
- Stack tecnológico.
- Convenciones arquitectónicas.
- Estándares de código.
- Reglas de seguridad.
- Criterios de diseño.
- Comandos de instalación.
- Comandos de desarrollo.
- Comandos de testing.
- Restricciones.
- Definición de tarea completada.
- Documentos que deben consultarse antes de implementar funcionalidades.

Mantener `docs/PROGRESS.md` actualizado después de cada sesión significativa.

Registrar:

- Fase actual.
- Tareas completadas.
- Tareas en progreso.
- Tareas pendientes.
- Archivos relevantes modificados.
- Decisiones adoptadas.
- Problemas encontrados.
- Deuda técnica.
- Pruebas ejecutadas.
- Próxima tarea recomendada.

Mantener `docs/ROADMAP.md` como checklist de implementación.

Mantener `docs/DECISIONS.md` como registro de decisiones arquitectónicas.

Al iniciar una nueva sesión, consultar estos documentos antes de realizar cambios.

No reiniciar ni reestructurar el proyecto innecesariamente.

No sobrescribir cambios existentes del usuario.

No realizar commits, pushes, despliegues ni operaciones destructivas sin autorización.

## 19. Datos de demostración

Crear un programa formativo de ejemplo denominado:

**ABA Professional Onboarding**

Módulos iniciales:

1. Welcome to Evolvia.
2. Introduction to ABA.
3. Professional Ethics.
4. Intervention Fundamentals.
5. Safety and Confidentiality.
6. Final Assessment.

Generar usuarios, materiales, preguntas y evaluaciones de demostración mediante seeders.

Identificar claramente estos contenidos como ficticios y pendientes de validación por los profesionales responsables de Evolvia.

No generar materiales clínicos definitivos ni presentarlos como formación oficialmente aprobada.

## 20. Definition of Done

Una funcionalidad solo podrá considerarse completada cuando:

- Cumpla sus requisitos funcionales.
- Esté integrada con el backend real.
- Respete el sistema de diseño.
- Sea responsive.
- Implemente validaciones.
- Implemente autorización.
- Maneje errores y estados de carga.
- Incluya pruebas apropiadas.
- Compile correctamente.
- Esté documentada.
- No introduzca regresiones conocidas.
- No dependa de mocks como implementación final.

## 21. Primera ejecución

Comienza ahora.

Ejecuta las siguientes acciones en orden:

1. Inspecciona el directorio actual `evolvia_academy`.
2. Identifica el proyecto original de Evolvia ABA Services si está accesible.
3. Analiza el stack y el sistema de diseño existente.
4. Verifica las herramientas y versiones disponibles en el entorno.
5. Genera los documentos iniciales.
6. Crea `AGENTS.md`.
7. Define el roadmap detallado con tareas y criterios de aceptación.
8. Inicializa la estructura técnica del proyecto.
9. Comienza la Phase 1.
10. Ejecuta las validaciones disponibles.
11. Actualiza el registro de progreso.

Avanza de manera autónoma en las decisiones técnicas ordinarias y reversibles.

Solicita confirmación únicamente cuando existan decisiones de negocio importantes, costes externos, credenciales necesarias, cambios destructivos o información imprescindible que no esté disponible.

No te limites a explicar lo que harías. Implementa el proyecto progresivamente, manteniendo siempre la calidad, la coherencia visual y la documentación.

El objetivo final es entregar una plataforma profesional, funcional, mantenible y preparada para producción.