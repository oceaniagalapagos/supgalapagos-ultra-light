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

## 🚀 Integración con n8n
El flujo de **Lead Qualification & Email Automation** (Bt546cZwgHqURY2R) ha sido actualizado para usar el protocolo de **Causa Raíz** y **Brainstorming** en la fase de análisis de leads.

### Próximos Pasos
- [ ] Activar el nodo "Análisis IA - Superpowers Mode" en n8n.
- [ ] Crear el primer plan de ejecución para la migración de tours.
