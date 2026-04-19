# Supabase MCP - Protocolo de Uso

Este MCP permite la interacción directa con proyectos de Supabase.

## Configuración
Asegúrate de tener las siguientes variables en tu `.mcp.json` local:

```json
"env": {
  "SUPABASE_URL": "https://mcp.supabase.com/mcp",
  "SUPABASE_ACCESS_TOKEN": "SU_TOKEN_AQUI"
}
```

## Capacidades
- **sql_query**: Ejecutar SQL en la base de datos de Supabase.
- **list_tables**: Listar las tablas del proyecto.
- **get_table_schema**: Obtener el esquema de una tabla específica.
- **manage_functions**: Listar y gestionar Edge Functions.

## Obtención del Token
1. Ve a [Supabase Dashboard](https://supabase.com/dashboard/account/tokens).
2. Genera un nuevo "Personal Access Token".
3. Cópialo en `.mcp.json`.
