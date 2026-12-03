# EVOLVIA ACADEMY — PROFESSIONAL UI/UX REDESIGN

## 1. Objetivo principal

Actúa como Senior UI/UX Designer, Product Designer, Design System Architect y Senior Angular Developer.

Estamos desarrollando Evolvia Academy, una plataforma LMS de formación profesional perteneciente a Evolvia ABA Services.

Directorio del proyecto: `evolvia_academy`.

Tu misión es instalar, configurar y utilizar herramientas especializadas de diseño para eliminar la apariencia genérica de las interfaces generadas por inteligencia artificial y conseguir un producto visualmente profesional, coherente, distintivo y preparado para producción.

El resultado debe parecer diseñado por un equipo experimentado de Product Design, no generado automáticamente mediante un prompt.

No te limites a realizar recomendaciones. Ejecuta las instalaciones autorizadas, configura las herramientas, audita el proyecto e implementa las mejoras.

## 2. Instalación y configuración de skills

Instala las siguientes skills para Codex, preferentemente dentro del ámbito del proyecto.

### 2.1. Impeccable

Repositorio oficial:

https://github.com/pbakaus/impeccable

Será la herramienta principal para detectar, auditar y eliminar patrones visuales característicos de interfaces generadas por IA.

Comando de instalación de referencia:

```bash
npx impeccable install --providers=codex
```

Desactivar la telemetría si la versión instalada lo permite.

### 2.2. Frontend Design

Repositorio:

https://github.com/anthropics/skills/tree/main/skills/frontend-design

Utilizar esta skill para establecer una dirección artística profesional, mejorar la composición visual y evitar interfaces genéricas.

Comando de referencia:

```bash
npx skills add anthropics/skills --skill frontend-design -a codex
```

### 2.3. UI/UX Pro Max

Repositorio:

https://github.com/nextlevelbuilder/ui-ux-pro-max-skill

Utilizar esta skill para mejorar la experiencia de usuario, accesibilidad, consistencia visual, sistemas de diseño, tipografía y patrones de interacción.

Comandos de referencia:

```bash
npm install -g uipro-cli
uipro init --ai codex
```

Priorizar una instalación local o limitada al proyecto si existe una alternativa oficialmente soportada.

### 2.4. Unslop — opcional

Repositorio:

https://github.com/heydamir/unslop

Considerar su instalación únicamente si aporta capacidades de refinamiento adicionales que no estén cubiertas por Impeccable.

Evitar instalar herramientas redundantes o generar conflictos entre instrucciones de diseño.

### 2.5. Reglas de instalación

Antes de ejecutar cualquier instalador:

- Consultar la documentación oficial actualizada de cada repositorio.
- Verificar que los comandos de instalación continúan siendo válidos.
- Verificar compatibilidad con Codex y el sistema operativo actual.
- Inspeccionar los scripts y dependencias que se ejecutarán.
- Comprobar si alguna skill ya está instalada.
- Evitar instalaciones duplicadas.
- Priorizar instalaciones limitadas al proyecto.
- No modificar configuraciones de otros proyectos.
- No instalar dependencias globales innecesarias.
- No introducir dependencias de diseño en el runtime de Angular si solamente son herramientas para agentes.
- No enviar código fuente, credenciales ni información privada a servicios externos.
- No contratar servicios de pago.

Verificar que las skills han quedado correctamente instaladas y que Codex puede localizarlas.

Si es necesario reiniciar la sesión para que estén disponibles, completar primero la configuración, documentar el estado y solicitar dicho reinicio.

No afirmar que una skill está activa si todavía no puede utilizarse.

Documentar las instalaciones, versiones, ubicaciones y comandos utilizados en:

`docs/DESIGN_TOOLING.md`

## 3. Jerarquía de responsabilidades

Utilizar las herramientas de manera complementaria:

- **Impeccable:** auditoría visual, detección de patrones artificiales y refinamiento.
- **Frontend Design:** dirección artística, composición, personalidad y calidad estética.
- **UI/UX Pro Max:** usabilidad, accesibilidad, consistencia y sistema de diseño.
- **Unslop:** refinamiento complementario, únicamente si resulta necesario.

En caso de conflicto, aplicar el siguiente orden de prioridad:

1. Identidad corporativa de Evolvia ABA Services.
2. Accesibilidad y usabilidad.
3. Necesidades funcionales del producto.
4. Sistema de diseño establecido.
5. Recomendaciones de las skills.

Las skills son herramientas de asistencia, no autoridades que deban sustituir las decisiones de producto.

## 4. Auditoría inicial del proyecto

Antes de modificar el código, inspecciona:

- Arquitectura actual del frontend.
- Dependencias instaladas.
- Librerías de componentes.
- Estilos globales.
- Variables CSS.
- Design tokens.
- Tipografías.
- Paleta de colores.
- Layouts.
- Componentes compartidos.
- Formularios.
- Tablas.
- Dashboards.
- Navegación.
- Iconografía.
- Animaciones.
- Estados responsive.
- Pantallas existentes.
- Backoffice Filament, si está disponible.

Analiza también el proyecto original de Evolvia ABA Services, si está accesible, y utiliza su web corporativa como referencia complementaria:

https://evolviaabba.com

Identifica qué elementos visuales y tecnológicos pueden reutilizarse.

No modificar el proyecto corporativo original.

Genera un diagnóstico inicial en:

`docs/UI_UX_AUDIT.md`

Clasifica los problemas según su impacto:

- Critical.
- High.
- Medium.
- Low.

Identifica los componentes y archivos responsables de cada problema.

## 5. Dirección artística

La dirección visual de Evolvia Academy será:

**Premium Corporate EdTech — Human-Centered Professional Learning**

La plataforma debe transmitir:

- Profesionalidad.
- Confianza.
- Cercanía humana.
- Madurez.
- Calidad institucional.
- Claridad.
- Aprendizaje.
- Crecimiento profesional.
- Seguridad.

Debe sentirse como un producto SaaS comercial consolidado, no como una plantilla administrativa ni una demostración tecnológica.

Utilizar como referencias de calidad:

- Linear: precisión, jerarquía y consistencia.
- Stripe Dashboard: claridad y organización de información.
- Notion: simplicidad funcional.
- Coursera: estructura de aprendizaje.
- LinkedIn Learning: experiencia educativa profesional.
- Apple: refinamiento y atención a los detalles.

No copiar literalmente ninguna de estas plataformas.

La identidad visual debe seguir siendo reconociblemente Evolvia.

## 6. Anti-AI Design Rules

Eliminar activamente los siguientes patrones:

### Composición

- Dashboards genéricos construidos exclusivamente mediante grids de cards.
- Diseños excesivamente simétricos sin jerarquía.
- Cards dentro de otras cards.
- Contenedores innecesarios.
- Bloques decorativos sin propósito.
- Espacios vacíos injustificados.
- Secciones repetitivas.
- Componentes que compiten visualmente entre sí.
- Exceso de banners de bienvenida.

### Colores y superficies

- Degradados innecesarios.
- Combinaciones genéricas de morado y azul.
- Glassmorphism sin propósito funcional.
- Fondos con manchas de colores desenfocadas.
- Efectos glow.
- Sombras exageradas.
- Colores excesivamente saturados.
- Fondos decorativos que dificulten la lectura.

### Componentes

- Border radius exagerado en todos los elementos.
- Botones excesivamente redondeados.
- Uso indiscriminado de pills.
- Exceso de badges.
- Iconos dentro de cuadrados de colores sin necesidad.
- Botones con degradados.
- Bordes decorativos innecesarios.
- Cards con elevación excesiva.
- Indicadores de progreso redundantes.

### Tipografía

- Títulos gigantes sin justificación.
- Subtítulos comerciales genéricos.
- Exceso de textos en mayúsculas.
- Demasiados pesos tipográficos.
- Jerarquías visuales débiles.
- Textos secundarios con contraste insuficiente.
- Uso indiscriminado de fuentes típicas de plantillas generadas por IA.

No sustituir las tipografías corporativas únicamente porque sean populares. Evaluar primero su coherencia y legibilidad.

### Contenido

- Textos de relleno.
- Mensajes de bienvenida exageradamente entusiastas.
- Frases motivacionales genéricas.
- Descripciones redundantes.
- Etiquetas que no aportan información.
- Emojis utilizados como sustitutos de iconografía profesional.
- Información ficticia presentada como real.

### Animaciones

- Animaciones de entrada en todos los componentes.
- Efectos hover exagerados.
- Transformaciones innecesarias.
- Transiciones lentas.
- Elementos flotantes decorativos.
- Animaciones que interfieran con la productividad.

Estas reglas no constituyen prohibiciones absolutas sobre determinados recursos visuales. Cada decisión debe responder a una necesidad funcional y estética justificada.

## 7. Principios de diseño obligatorios

Aplicar:

- Intentional typography.
- Strong visual hierarchy.
- Balanced information density.
- Functional minimalism.
- Purposeful iconography.
- Editorial composition.
- Consistent spacing.
- Accessible contrast.
- Refined micro-interactions.
- Clear navigation.
- Human-centered design.
- Progressive disclosure.
- Visual consistency.
- Content-first design.

Utilizar el espacio, la tipografía, la alineación y la composición como principales herramientas de diseño.

No depender de sombras, bordes y fondos de colores para diferenciar cada sección.

No confundir minimalismo con ausencia de información.

## 8. Reutilización de tecnologías existentes

Mantener las tecnologías actuales del proyecto.

No reemplazar Angular, Laravel ni FilamentPHP.

No sustituir las librerías UI existentes sin una justificación técnica aprobada.

Reutilizar prioritariamente:

- Componentes existentes.
- Sistema de diseño original de Evolvia.
- Tipografías corporativas.
- Iconografía.
- Variables CSS.
- Design tokens.
- Utilidades CSS.
- Patrones responsive.
- Recursos gráficos.
- Logotipos.
- Dependencias UI existentes.

Evitar mezclar diferentes librerías de componentes cuando las necesidades puedan resolverse con las actuales.

El rediseño debe mejorar el producto sin generar deuda técnica innecesaria.

## 9. Design System

Crear o consolidar un sistema de diseño centralizado.

Definir tokens para:

- Brand colors.
- Semantic colors.
- Surface colors.
- Text colors.
- Border colors.
- Typography.
- Font weights.
- Line heights.
- Spacing.
- Border radius.
- Shadows.
- Breakpoints.
- Transitions.
- Focus states.
- Disabled states.
- Component sizes.

Establecer una escala de espaciado consistente, preferentemente basada en múltiplos de 4 u 8 píxeles, adaptándola al sistema existente.

Centralizar los estilos y evitar valores arbitrarios repetidos.

Documentar:

- Cuándo utilizar cada color.
- Cuándo utilizar cards.
- Cuándo utilizar tablas.
- Cuándo utilizar divisores.
- Cuándo utilizar badges.
- Jerarquías de botones.
- Jerarquías tipográficas.
- Patrones de navegación.
- Estados interactivos.
- Patrones de formularios.
- Estados de error.
- Empty states.
- Loading states.

Actualizar:

`docs/DESIGN_SYSTEM.md`

Crear, si resulta conveniente, una página interna de desarrollo que permita visualizar los componentes y variantes del sistema de diseño.

Esta página no deberá quedar expuesta públicamente en producción.

## 10. Rediseño de pantallas

### 10.1. Authentication

Crear una experiencia de autenticación sobria, profesional y cercana.

Evitar formularios genéricos flotando sobre fondos con degradados.

Aprovechar la identidad visual de Evolvia.

Priorizar:

- Legibilidad.
- Claridad.
- Confianza.
- Formularios accesibles.
- Mensajes de error útiles.
- Navegación sencilla.

### 10.2. Student Dashboard

El dashboard debe estar orientado a continuar el aprendizaje, no a mostrar estadísticas por mostrar.

La acción principal será Continue Learning.

Priorizar visualmente:

- Programa actual.
- Próxima lección.
- Progreso real.
- Requisitos pendientes.
- Evaluaciones.
- Certificados.

Evitar una primera fila con numerosas tarjetas KPI de idéntico tamaño.

Utilizar diferentes jerarquías visuales según la importancia de la información.

Combinar secciones abiertas, listas, indicadores de progreso y cards únicamente cuando aporten valor.

### 10.3. Learning Workspace

Esta es la pantalla más importante de la plataforma.

Debe proporcionar una experiencia cómoda durante sesiones prolongadas de formación.

Priorizar:

- Máximo aprovechamiento del espacio.
- Reproductor de video protagonista.
- Navegación clara por módulos.
- Lectura cómoda.
- Indicadores de progreso discretos.
- Materiales complementarios organizados.
- Navegación anterior y siguiente.
- Continuidad del aprendizaje.

Evitar elementos decorativos que distraigan del contenido educativo.

Permitir que la navegación lateral pueda adaptarse o contraerse cuando resulte necesario.

### 10.4. Assessment Center

Diseñar evaluaciones que transmitan claridad y concentración.

Priorizar:

- Pregunta actual.
- Opciones de respuesta.
- Progreso de la evaluación.
- Tiempo disponible cuando corresponda.
- Navegación entre preguntas.
- Confirmación antes de entregar.
- Resultados comprensibles.

Evitar interfaces visualmente recargadas o excesivamente gamificadas.

### 10.5. Certificates

Crear una sección elegante y de carácter institucional.

Los certificados deben transmitir legitimidad, profesionalidad y reconocimiento.

Priorizar:

- Información del programa.
- Fecha de emisión.
- Estado.
- Identificador.
- Descarga.
- Verificación.

Evitar efectos visuales que hagan parecer los certificados premios de videojuegos.

### 10.6. Navigation & Layout

Revisar completamente:

- Sidebar.
- Header.
- Breadcrumbs.
- Menús.
- Navegación móvil.
- Footer.
- Contenedores principales.

Evitar headers duplicados, navegación redundante y elementos que consuman espacio sin aportar funcionalidad.

La navegación debe ser intuitiva, compacta y coherente.

### 10.7. Administrative Backoffice

Personalizar FilamentPHP respetando sus capacidades nativas.

Aplicar la identidad visual de Evolvia sin reconstruir innecesariamente los componentes administrativos.

Priorizar productividad, densidad de información, legibilidad de tablas y claridad en formularios.

## 11. Accesibilidad

Tomar WCAG 2.2 AA como objetivo de accesibilidad.

Verificar:

- Contraste de colores.
- Navegación mediante teclado.
- Focus visible.
- Etiquetas de formularios.
- Semántica HTML.
- Uso correcto de ARIA.
- Tamaños de interacción.
- Lectores de pantalla.
- Mensajes de error.
- Preferencias de movimiento reducido.
- Estados que no dependan exclusivamente del color.

Considerar subtítulos y transcripciones para materiales audiovisuales cuando estén disponibles.

No sacrificar accesibilidad por estética.

## 12. Responsive Design

Validar como mínimo las siguientes resoluciones:

- 1920 × 1080.
- 1440 × 900.
- 1366 × 768.
- 1024 × 768.
- 768 × 1024.
- 390 × 844.

No limitarse a comprobar que los componentes caben en pantalla.

Verificar:

- Jerarquía visual.
- Legibilidad.
- Aprovechamiento del espacio.
- Navegación.
- Desbordamientos.
- Scroll horizontal.
- Tamaño de botones.
- Comportamiento de tablas.
- Reproductores multimedia.
- Formularios.
- Menús laterales.

La versión móvil debe estar diseñada intencionalmente, no ser una simple reducción del escritorio.

## 13. Validación visual real

Utilizar herramientas de navegador disponibles, preferentemente Playwright o una integración equivalente compatible con el entorno.

Si no están disponibles, evaluar su instalación como dependencia de desarrollo.

Proceso obligatorio:

1. Ejecutar la aplicación.
2. Navegar por las pantallas existentes.
3. Capturar screenshots antes del rediseño.
4. Analizar visualmente las capturas.
5. Implementar mejoras.
6. Capturar screenshots posteriores.
7. Comparar resultados.
8. Detectar inconsistencias.
9. Corregirlas.
10. Repetir hasta alcanzar una calidad visual satisfactoria.

Guardar las capturas de referencia, evitando información personal o sensible, en:

```text
docs/design-review/
├── before/
├── after/
└── REVIEW.md
```

No evaluar el diseño únicamente leyendo HTML y CSS.

Si no es posible ejecutar el navegador, documentar el impedimento y no afirmar que se ha realizado una validación visual.

## 14. Auditoría mediante Impeccable

Utilizar las capacidades disponibles en la versión instalada de Impeccable para:

- Auditar.
- Criticar.
- Normalizar.
- Refinar.
- Simplificar.
- Mejorar accesibilidad.
- Mejorar responsive.
- Detectar inconsistencias.
- Eliminar patrones visuales artificiales.

Consultar la documentación instalada para determinar los comandos realmente disponibles.

Ejecutar el detector de patrones visuales si está soportado.

Comando de referencia:

```bash
npx impeccable detect frontend/src/
```

No asumir que todos los comandos de versiones anteriores siguen existiendo.

No aplicar automáticamente todas las recomendaciones. Evaluar su impacto y coherencia con Evolvia.

## 15. Protección de funcionalidades existentes

Este proceso es principalmente un rediseño visual y una mejora de experiencia de usuario.

No modificar innecesariamente:

- Contratos REST API.
- Reglas de negocio.
- Autenticación.
- Autorización.
- Modelo de datos.
- Evaluaciones.
- Seguimiento de videos.
- Progreso académico.
- Certificación.
- Permisos.
- Integraciones.
- Arquitectura backend.

No eliminar funcionalidades existentes.

No sustituir datos reales por mocks.

No introducir regresiones.

Si una mejora UX requiere modificar comportamiento funcional, documentar la propuesta y solicitar autorización cuando implique una decisión de negocio.

## 16. Calidad del código

Mantener las convenciones del proyecto.

Aplicar:

- SOLID.
- Clean Code.
- DRY.
- KISS.
- YAGNI.
- Componentes reutilizables.
- Tipado estricto.
- Separación de responsabilidades.
- Accesibilidad.
- Estilos centralizados.

Añadir comentarios que expliquen el objetivo de las decisiones técnicas y visuales cuando no resulten evidentes.

Evitar:

- CSS duplicado.
- Estilos inline innecesarios.
- Valores hardcodeados repetidos.
- Uso indiscriminado de `!important`.
- Componentes gigantes.
- Dependencias innecesarias.
- Soluciones temporales presentadas como definitivas.

## 17. Configuración permanente de los agentes

Actualizar `AGENTS.md` sin eliminar las instrucciones existentes.

Incorporar una sección denominada:

**Mandatory UI/UX and Design Quality Standards**

Esta sección debe establecer permanentemente que:

- Toda nueva pantalla debe respetar el sistema de diseño.
- Debe preservarse la identidad de Evolvia.
- Deben evitarse patrones visuales genéricos de IA.
- Deben utilizarse las skills de diseño cuando corresponda.
- Debe reutilizarse la infraestructura UI existente.
- Debe verificarse la accesibilidad.
- Debe validarse el comportamiento responsive.
- Debe realizarse una revisión visual de cambios significativos.
- No deben introducirse librerías UI sin justificación.
- No debe considerarse terminada una pantalla únicamente porque compile.

Indicar que antes de desarrollar una nueva funcionalidad visual deben consultarse:

```text
AGENTS.md
docs/DESIGN_SYSTEM.md
docs/DESIGN_TOOLING.md
docs/UI_UX_AUDIT.md
docs/ARCHITECTURE.md
docs/PROGRESS.md
```

Adaptar las referencias a los archivos realmente existentes.

## 18. Plan de ejecución

### Phase 0 — Tooling

- Inspeccionar el entorno.
- Verificar las skills.
- Instalar las herramientas necesarias.
- Configurar Codex.
- Documentar instalaciones.

### Phase 1 — Design Audit

- Analizar todas las pantallas existentes.
- Capturar screenshots.
- Identificar patrones artificiales.
- Analizar la identidad original de Evolvia.
- Generar un diagnóstico priorizado.

### Phase 2 — Design Foundation

- Consolidar design tokens.
- Definir tipografía.
- Definir colores.
- Definir espaciados.
- Definir superficies.
- Establecer jerarquías.
- Actualizar el sistema de diseño.

### Phase 3 — Shared Components

- Botones.
- Formularios.
- Cards.
- Badges.
- Tablas.
- Modales.
- Menús.
- Indicadores de progreso.
- Loading states.
- Empty states.
- Feedback visual.

### Phase 4 — Layouts

- Authentication Layout.
- Student Layout.
- Header.
- Sidebar.
- Navigation.
- Responsive Navigation.

### Phase 5 — Feature Redesign

- Authentication.
- Student Dashboard.
- My Learning.
- Learning Workspace.
- Assessments.
- Certificates.
- Profile.
- Notifications.
- Administrative Backoffice.

Trabajar únicamente sobre las funcionalidades existentes o previstas en el roadmap actual.

No crear funcionalidades ficticias para completar visualmente una pantalla.

### Phase 6 — Quality Assurance

- Auditoría visual.
- Validación responsive.
- Accesibilidad.
- Comparación before/after.
- Pruebas funcionales.
- Lint.
- Build.
- Corrección de regresiones.

### Phase 7 — Documentation

- Actualizar AGENTS.md.
- Actualizar DESIGN_SYSTEM.md.
- Actualizar DESIGN_TOOLING.md.
- Actualizar UI_UX_AUDIT.md.
- Actualizar PROGRESS.md.
- Documentar decisiones.
- Registrar mejoras pendientes.

## 19. Definition of Done

El rediseño solo podrá considerarse completado cuando:

- La identidad visual sea coherente con Evolvia.
- Las pantallas tengan personalidad propia.
- Se hayan reducido los patrones visuales artificiales.
- Exista una jerarquía visual clara.
- Los componentes sean consistentes.
- La interfaz sea responsive.
- La navegación sea intuitiva.
- Se hayan comprobado los criterios de accesibilidad aplicables.
- No existan regresiones funcionales conocidas.
- Las pruebas disponibles se ejecuten correctamente.
- El proyecto compile.
- El sistema de diseño esté documentado.
- Las skills estén correctamente configuradas.
- Las reglas de diseño permanezcan incorporadas en AGENTS.md.

## 20. Instrucción final

Comienza ahora.

Inspecciona el proyecto, verifica las herramientas disponibles, instala y configura las skills necesarias, realiza la auditoría inicial y comienza la implementación progresiva del rediseño.

No te limites a entregar un plan.

Trabaja de manera autónoma sobre decisiones técnicas ordinarias y reversibles.

Solicita confirmación únicamente cuando existan costes externos, operaciones destructivas, cambios importantes de arquitectura, riesgos de seguridad o decisiones de negocio.

No realizar commits, pushes ni despliegues sin autorización.

El resultado debe ser una plataforma de formación profesional con identidad propia, visualmente refinada, funcional, accesible y comparable con productos SaaS comerciales de alta calidad.

**Design like a professional product team, not like an AI template generator.**