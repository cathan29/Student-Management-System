<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../../app/core/autoload.php';

$db = (new Database())->connect();
$dbHelper = new DbHelper($db);
$validator = new Validator($dbHelper);
$model = new StudentModel($dbHelper);
$controller = new StudentController($model, $validator);

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    echo json_encode($controller->paginate($_GET));
    exit;
}

if ($method === 'POST') {
    $action = $_POST['action'] ?? 'create';

    switch ($action) {
        case 'create':
            echo json_encode($controller->store($_POST));
            break;
        case 'update':
            echo json_encode($controller->update((int)$_POST['id'], $_POST));
            break;
        case 'delete':
            echo json_encode($controller->destroy((int)$_POST['id']));
            break;
        default:
            echo json_encode(['status' => 'error', 'message' => 'Invalid action']);
    }
    exit;
}

http_response_code(405);
echo json_encode(['status' => 'error', 'message' => 'Method not allowed']);
?>
