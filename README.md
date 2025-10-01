# Mini-Dashboard: Usuarios, Apps y Contratos

## Descripción
Este es un ejemplo sencillo de un mini-dashboard en JavaScript (con estructura similar a React, pero vanilla para simplicidad) que muestra KPIs (totales de usuarios, apps, contratos y valor total) y una gráfica de barras (contratos por app) usando Chart.js. 

- **Frontend**: Dashboard responsive con datos cargados dinámicamente via fetch a la API PHP. Fallback a datos mock si el backend no está disponible.
- **Backend**: API PHP simple con PDO para conexión a MySQL, endpoints para obtener datos de la DB.
- **Base de Datos**: Modelo relacional simple (tablas: users, apps, contracts) con datos mock insertados.
- **Integración**: El frontend se conecta al backend PHP para datos reales. Todo en español en comentarios.

El proyecto está diseñado para correr localmente sin dependencias complejas (solo XAMPP para PHP/MySQL).

## Estructura de Archivos
```
mini-dashboard/
├── TODO.md              # Progreso del desarrollo
├── README.md            # Esta documentación
├── backend/
│   ├── database.sql     # Script SQL para crear DB y datos mock
│   ├── config.php       # Conexión PDO a MySQL
│   └── api.php          # Endpoints API (GET: users, apps, contracts, kpis)
└── frontend/
    ├── index.html       # Estructura HTML del dashboard
    ├── style.css        # Estilos CSS responsive
    └── app.js           # Lógica JS: fetch datos, KPIs y gráfica
```

## Requisitos
- **XAMPP** (para Apache/PHP y MySQL): Descárgalo de [apachefriends.org](https://www.apachefriends.org/) si no lo tienes. Instálalo en `C:\xampp` (por defecto).
- Navegador web moderno (Chrome, Firefox).
- No se necesita Node.js o npm; todo es vanilla.

## Instrucciones de Setup (Paso a Paso)

### 1. Instalar y Configurar XAMPP (si no está instalado)
- Descarga e instala XAMPP para Windows.
- Abre XAMPP Control Panel.
- Inicia **Apache** (para PHP) y **MySQL** (para DB). Deben aparecer como "Running" en verde.
- Nota: Puerto por defecto Apache=80, MySQL=3306. Si hay conflictos, cambia puertos en XAMPP.

### 2. Crear la Base de Datos
- Abre phpMyAdmin: Ve a `http://localhost/phpmyadmin` en tu browser.
- Crea una nueva base de datos llamada `mini_dashboard` (collation: utf8_general_ci).
- En phpMyAdmin, selecciona la DB `mini_dashboard` y ve a la pestaña "SQL".
- Copia y pega el contenido de `backend/database.sql` (todo el script: CREATE y INSERT).
- Haz clic en "Ejecutar". Esto creará las tablas `users`, `apps` y `contracts` con ~5 usuarios, 3 apps y 10 contratos mock.
- Verifica: En phpMyAdmin, revisa las tablas; deberían tener datos (e.g., SELECT * FROM users;).

### 3. Configurar el Backend PHP
- Copia la carpeta `mini-dashboard` a `C:\xampp\htdocs\` (para que sea accesible via `http://localhost/mini-dashboard`).
- Edita `backend/config.php` si tus credenciales MySQL difieren (por defecto: user='root', pass='', host='localhost', db='mini_dashboard').
- Prueba la API:
  - Ve a `http://localhost/mini-dashboard/backend/api.php?action=kpis` en tu browser.
  - Deberías ver JSON como: `{"success":true,"kpis":{"total_users":5,"total_apps":3,"total_contracts":10,"valor_total":1100}}`.
  - Si hay error (e.g., conexión fallida), verifica MySQL corriendo y credenciales en config.php.
  - Prueba otros: `?action=users`, `?action=apps`, `?action=contracts`.

### 4. Ejecutar el Frontend (Dashboard)
- Abre `frontend/index.html` directamente en tu browser (doble clic en el archivo, o arrastra a Chrome).
  - Ruta ejemplo: `file:///C:/Users/santi/Documents/Code/mini-dashboard/frontend/index.html`.
- Si el backend no corre (o fetch falla), verás datos mock (KPIs: 5 usuarios, 3 apps, 10 contratos, $1100; gráfica con 3 barras).
- Para datos reales: Asegúrate de que Apache/MySQL corran, y el fetch en `app.js` apunte correctamente (`../backend/api.php`). Si usas `file://`, CORS podría bloquear; usa un servidor local como Live Server en VSCode o copia a htdocs y accede via `http://localhost/mini-dashboard/frontend/index.html`.
- El dashboard muestra:
  - **KPIs**: Tarjetas con totales actualizados.
  - **Gráfica**: Barras de contratos por app (colores azules/rojos/verdes).

### 5. Testing y Verificación
- **Con Mock (sin servidor)**: Abre index.html; verifica KPIs y gráfica estática.
- **Con Datos Reales**:
  - Corre XAMPP, crea DB, accede via http://localhost/mini-dashboard/frontend/index.html.
  - Verifica en consola del browser (F12 > Console) si hay errores en fetch.
  - KPIs deben coincidir con DB (e.g., 5 usuarios); gráfica debe mostrar ~4/3/3 contratos por app.
- **Troubleshooting**:
  - Error conexión DB: Verifica XAMPP/MySQL, credenciales en config.php.
  - Fetch falla: Usa http:// en lugar de file://; habilita CORS en api.php si es necesario.
  - Gráfica no carga: Verifica CDN de Chart.js en index.html.
- Para demo completo: Usa el comando `start frontend/index.html` en CMD (abre en browser por defecto).

## Notas Adicionales
- **Seguridad**: En producción, usa prepared statements (ya incluidos), hashea contraseñas, y configura HTTPS. No expongas credenciales DB.
- **Mejoras Posibles**: Agregar autenticación (login), filtros en dashboard, o migrar a React real con Create React App.
- **Lenguaje**: Todo el código/comentarios en español como solicitado.
- Si necesitas cambios (e.g., PostgreSQL en lugar de MySQL, o más endpoints), avísame.

¡El proyecto está listo para usar! Si ejecutas los pasos, tendrás un dashboard funcional en minutos.
