<?php
// API simple para el mini-dashboard
// Requiere: backend/config.php (conexión PDO)
// Endpoints: ?action=users | apps | contracts | kpis
// Retorna JSON. Ejecuta en servidor PHP (e.g., XAMPP Apache)

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *'); // Para CORS en testing local
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Content-Type');

require_once 'config.php'; // Incluir conexión PDO

$action = $_GET['action'] ?? '';

try {
    switch ($action) {
        case 'users':
            // Obtener lista de usuarios y total
            $stmt = $pdo->query("SELECT id, nombre, email, fecha_registro FROM users ORDER BY fecha_registro DESC");
            $users = $stmt->fetchAll();
            $total_users = $pdo->query("SELECT COUNT(*) as total FROM users")->fetch()['total'];
            echo json_encode(['success' => true, 'total' => $total_users, 'data' => $users]);
            break;

        case 'apps':
            // Obtener lista de apps y total (con JOIN para nombre de usuario)
            $stmt = $pdo->query("
                SELECT a.id, a.nombre, a.descripcion, a.fecha_creacion, u.nombre as usuario 
                FROM apps a 
                JOIN users u ON a.usuario_id = u.id 
                ORDER BY a.fecha_creacion DESC
            ");
            $apps = $stmt->fetchAll();
            $total_apps = $pdo->query("SELECT COUNT(*) as total FROM apps")->fetch()['total'];
            echo json_encode(['success' => true, 'total' => $total_apps, 'data' => $apps]);
            break;

        case 'contracts':
            // Obtener lista de contratos y total (con JOIN para app y tipo)
            $stmt = $pdo->query("
                SELECT c.id, c.app_id, c.tipo, c.valor, c.fecha_inicio, c.fecha_fin, a.nombre as app 
                FROM contracts c 
                JOIN apps a ON c.app_id = a.id 
                ORDER BY c.fecha_inicio DESC
            ");
            $contracts = $stmt->fetchAll();
            $total_contracts = $pdo->query("SELECT COUNT(*) as total FROM contracts")->fetch()['total'];
            echo json_encode(['success' => true, 'total' => $total_contracts, 'data' => $contracts]);
            break;

        case 'kpis':
            // KPIs agregados para dashboard
            $total_users = $pdo->query("SELECT COUNT(*) as total FROM users")->fetch()['total'];
            $total_apps = $pdo->query("SELECT COUNT(*) as total FROM apps")->fetch()['total'];
            $total_contracts = $pdo->query("SELECT COUNT(*) as total FROM contracts")->fetch()['total'];
            $valor_total = $pdo->query("SELECT SUM(valor) as total FROM contracts")->fetch()['total'] ?? 0;
            echo json_encode([
                'success' => true,
                'kpis' => [
                    'total_users' => $total_users,
                    'total_apps' => $total_apps,
                    'total_contracts' => $total_contracts,
                    'valor_total' => $valor_total
                ]
            ]);
            break;

        default:
            echo json_encode(['success' => false, 'error' => 'Acción no válida. Usa: users, apps, contracts, kpis']);
    }
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'error' => 'Error en la consulta: ' . $e->getMessage()]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => 'Error general: ' . $e->getMessage()]);
}
?>
