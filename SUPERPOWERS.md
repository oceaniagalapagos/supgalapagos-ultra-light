# 🦸 Framework Superpowers - Guía de Implementación

Este proyecto ahora integra el framework **Superpowers**, un sistema de protocolos agenticos diseñado para maximizar la precisión en el desarrollo y la resolución de problemas.

## 🛠 Skills Instalados

### 1. Systematic Debugging (Depuración Sistemática)
**Ley de Hierro:** Investigación profunda antes de cualquier cambio de código.
- **Fase 1: Reproducción.** Crear un test o script que falle de forma consistente.
- **Fase 2: Evidencia.** Observar logs, trazas y estado de memoria sin suponer causas.
- **Fase 3: Causa Raíz.** Identificar el *porqué* real antes del *cómo* arreglarlo.
- **Fase 4: Verificación.** Confirmar que el fix corrige la raíz y no solo el síntoma.

### 2. Brainstorming (Lluvia de Ideas Estructurada)
Para tareas complejas, el agente genera 3-5 enfoques distintos antes de elegir uno.
- Evalúa pros/contras de cada arquitectura.
- Identifica riesgos de regresión.
- Define el "Camino Feliz" y los "Casos Borde".

### 3. Writing Plans (Escritura de Planes)
Nunca se empieza a programar sin un plan de ejecución detallado.
- Los planes se guardan en `docs/superpowers/plans/`.
- Tareas de granularidad fina (2-5 min por paso).
- Enfoque TDD (Test Driven Development) obligatorio.

### 4. Playwright CLI (Automatización de Browser)
Este proyecto integra **Playwright CLI** — interfaz CLI token-eficiente para automatización de browsers en agentes de código.
- **Snapshot:** Captura del estado de la página con refs de elementos para interacción precisa.
- **Click / Fill / Type / Select:** Interacción completa con elementos del DOM.
- **Screenshot / PDF:** Captura visual de páginas o elementos específicos.
- **Sessions:** Gestión de múltiples sesiones de browser por proyecto (`-s=nombre`).
- **Network Mock / DevTools:** Interceptación de red, consola, trazas y grabación de video.
- **Monitoring:** Dashboard visual (`playwright-cli show`) para observar sesiones en tiempo real.
- Instalación local: `node_modules/.bin/playwright-cli` | Skills en: `.claude/skills/playwright-cli/`
- Browser disponible: **Chrome** (detectado automáticamente).

### 5. Firecrawl (Búsqueda y Extracción Web)
Este proyecto integra capacidades avanzadas de búsqueda y extracción de datos web mediante **Firecrawl**.
- **Search:** Búsqueda en tiempo real con contenido completo.
- **Scrape:** Extracción de markdown optimizado de cualquier URL.
- **Map/Crawl:** Mapeo de sitios y extracción masiva.
- **Interact:** Interacción con elementos dinámicos (clics, logins, scroll).
- Los protocolos de uso se encuentran en `docs/superpowers/skills/firecrawl/`.

### 6. Excalidraw Diagram (Diagramas Visuales con IA)
Este proyecto integra la skill **Excalidraw Diagram** — genera diagramas visuales hermosos y prácticos a partir de descripciones en lenguaje natural.
- **Diagramas que argumentan:** Cada forma espeja el concepto que representa (fan-outs, timelines, convergencias). Sin grids de tarjetas uniformes.
- **Evidencia visual:** Incluye snippets de código reales y payloads JSON en diagramas técnicos.
- **Validación automática:** Pipeline de render con Playwright — el agente ve su propia salida y corrige solapamientos, alineación y espaciado en un loop.
- **Brand-customizable:** Colores y estilos viven en `references/color-palette.md`. Edita ese archivo para aplicar la paleta de SUP Galapagos.
- Skill en: `.claude/skills/excalidraw-diagram/` | Metodología: `SKILL.md` | Plantillas JSON: `references/`
- **Setup del renderer:** Ejecuta `cd .claude/skills/excalidraw-diagram/references && uv sync && uv run playwright install chromium`

### 8. Supabase MCP (Gestión de Infraestructura)
Este proyecto integra el **Supabase MCP server**, permitiendo al agente gestionar la base de datos, funciones y almacenamiento de forma directa.
- **Query & Explore:** Ejecución de consultas SQL y exploración de esquemas.
- **Edge Functions:** Despliegue y gestión de funciones en el borde.
- **Storage:** Gestión de buckets y archivos.
- **Configuración:** Requiere `SUPABASE_ACCESS_TOKEN` en `.mcp.json`.

## 🚀 Integración con n8n
El flujo de **Lead Qualification & Email Automation** (Bt546cZwgHqURY2R) ha sido actualizado para usar el protocolo de **Causa Raíz** y **Brainstorming** en la fase de análisis de leads.

### 📜 Principios de Automatización
1. **Silent Execution:** Ejecución de herramientas sin comentarios innecesarios.
2. **Parallel Discovery:** Búsqueda de plantillas y nodos en paralelo.
3. **Templates First:** Siempre verificar plantillas existentes (2,709+ disponibles).
4. **Multi-Level Validation:** Nodo (mínimo) -> Nodo (completo) -> Flujo.
5. **Never Trust Defaults:** Configurar explícitamente TODOS los parámetros de comportamiento.

### 🛠 n8n Skills Instalados
Se han integrado las habilidades expertas del ecosistema n8n para Claude:
- **Expression Syntax:** Dominio de expresiones `{{}}` y acceso a datos.
- **MCP Tools Expert:** Uso optimizado de las herramientas de búsqueda y validación.
- **Workflow Patterns:** Implementación de patrones de arquitectura probados.
- **Validation Expert:** Diagnóstico y resolución de errores de flujo.
- **Node Configuration:** Configuración precisa de propiedades y dependencias.
- **Code (JS/Python):** Mejores prácticas para nodos de código.

### 7. WordPress Agent Skills
Se han instalado las habilidades expertas del ecosistema WordPress para Claude, garantizando que el desarrollo siga las mejores prácticas modernas (`block.json`, `theme.json`, REST API, etc.).
- **WordPress Router:** Clasifica repositorios y encamina al flujo de trabajo correcto.
- **WP Block Development:** Instrucciones expertas para bloques Gutenberg, incluyendo `block.json` y depuraciones.
- **WP Block Themes:** Desarrollo basado en `theme.json`, plantillas y patrones.
- **WP Plugin Development:** Arquitectura, hooks, API de ajustes y seguridad.
- **WP REST API:** Creación de rutas, esquemas y autenticación siguiendo estándares.
- **WP Interactivity API:** Interactividad en el frontend con directivas `data-wp-*`.
- **WP CLI & Ops:** Automatización con comandos WP-CLI y gestión de multisite.
- **WP Performance:** Optimización de base de datos, caché y perfiles de servidor.
- **WP PHPStan:** Análisis estático para evitar errores de tipado específicos de WordPress.
- **WP Plugin Dev (WPAcademy):** Mejores prácticas adicionales para el desarrollo de plugins.
- **WP Plugin Review (WPAcademy):** Protocolos de revisión de seguridad y calidad de plugins.
- **WP Theme Dev (WPAcademy):** Guía extendida para temas clásicos y de bloques.
- **WP Awesome Resources:** Catálogo curado de los mejores temas, plugins y herramientas de la comunidad.
- **Skills en:** `.claude/skills/`

### Próximos Pasos
- [ ] Activar el nodo "Análisis IA - Superpowers Mode" en n8n.
- [ ] Configurar el `SUPABASE_ACCESS_TOKEN` en el archivo `.mcp.json`.
- [ ] Crear el primer plan de ejecución para la migración de tours.
