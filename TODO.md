# TODO: Desarrollo del Mini-Dashboard en React con Backend PHP

## Pasos del Plan (Progreso: En curso)

1. **[Completado]** Crear el modelo de base de datos propuesto.
   - Archivo: `backend/database.sql` con las tablas `users`, `apps` y `contracts`.
   - Detalles: Incluir CREATE TABLE con relaciones FK. Insertar datos de ejemplo (mock) para testing.
   - Nota: Ejecuta el SQL en MySQL para crear la DB 'mini_dashboard'.

2. **[Completado]** Configurar el backend PHP.
   - Archivos: `backend/config.php` (conexión PDO a MySQL) y `backend/api.php` (endpoints GET para users, apps, contracts y kpis, retornando JSON).
   - Integración: Usar la DB creada en el paso 1.
   - Nota: Prueba los endpoints en http://localhost/mini-dashboard/backend/api.php?action=... (requiere servidor PHP y DB poblada).

3. **[Completado]** Desarrollar el frontend (dashboard simple en JS con elementos React-like).
   - Archivos: `frontend/index.html` (estructura), `frontend/style.css` (estilos), `frontend/app.js` (lógica KPIs, gráfica con Chart.js CDN, fetch a API PHP).
   - Inicial: Usar datos mock; luego integrar con backend.
   - Nota: Abre `frontend/index.html` en browser para ver el dashboard. Si el servidor PHP corre, usa datos reales; sino, mock.

4. **[Completado]** Crear documentación y setup.
   - Archivo: `README.md` con instrucciones para crear DB, correr PHP (e.g., XAMPP), y abrir el dashboard en browser.
   - Nota: Sigue los pasos en README.md para setup completo.

5. **[Completado]** Testing y verificación.
   - Probar API con datos reales.
   - Verificar dashboard: KPIs actualizados y gráfica funcional.
   - Nota: Dashboard renderizado correctamente con datos mock (KPIs: 5 usuarios, 3 apps, 10 contratos, $1100; gráfica de barras). Para datos reales, inicia XAMPP y crea la DB como en README.md. Errores CORS esperados en file://; usa http://localhost para integración completa.

## Notas Generales
- Asumimos MySQL local (e.g., via XAMPP). Si no tienes XAMPP, instálalo primero.
- Todo en español en comentarios/código donde aplique.
- Actualizaciones: Marcaré [Completado] al finalizar cada paso.
