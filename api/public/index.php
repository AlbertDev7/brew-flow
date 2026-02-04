<?php
// 1. Configuração de CORS (Atualizado com PUT)
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// 2. Variáveis de Ambiente e Conexão
$method = $_SERVER['REQUEST_METHOD'];
$path   = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

$host = 'db'; $db = 'minha_app'; $user = 'usuario_php'; $pass = 'senha_secreta';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["erro" => "Falha na conexão: " . $e->getMessage()]);
    exit;
}

if ($path === '/login' && $method === 'POST') {
    require_once '../src/Controllers/LoginController.php';
    $controller = new LoginController($pdo);
    $data = json_decode(file_get_contents("php://input"), true);
    echo json_encode($controller->autenticar($data));
    exit;
}

// 3. Roteamento de Usuários (Admin)
if (str_contains($path, '/usuarios')) {
    require_once '../src/Controllers/UsuarioController.php';
    $controller = new UsuarioController($pdo);

    if ($method === 'GET') {
        echo json_encode($controller->listar());
    } 
    elseif ($method === 'POST') {
        $data = json_decode(file_get_contents("php://input"), true);
        echo json_encode($controller->criar($data));
    } 
    elseif ($method === 'PUT') {
        $id = $_GET['id'] ?? null;
        $data = json_decode(file_get_contents("php://input"), true);
        echo json_encode($controller->atualizar($id, $data));
    } 
    elseif ($method === 'DELETE') {
        echo json_encode($controller->deletar($_GET['id']));
    }
    exit; // Importante para não cair no 404 abaixo
}

// 4. Roteamento de Tarefas
if ($path === '/tarefas') {
    if ($method === 'GET') {
        $stmt = $pdo->query("SELECT * FROM tarefas ORDER BY criado_em DESC");
        echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    } 
    elseif ($method === 'POST') {
        $data = json_decode(file_get_contents("php://input"), true);
        if (!empty($data['titulo'])) {
            $stmt = $pdo->prepare("INSERT INTO tarefas (titulo) VALUES (?)");
            $stmt->execute([$data['titulo']]);
            echo json_encode(["status" => "sucesso", "id" => $pdo->lastInsertId()]);
        } else {
            http_response_code(400);
            echo json_encode(["erro" => "Titulo obrigatorio"]);
        }
    }
    elseif ($method === 'DELETE') {
        $id = $_GET['id'] ?? null;
        if ($id) {
            $stmt = $pdo->prepare("DELETE FROM tarefas WHERE id = ?");
            $stmt->execute([$id]);
            echo json_encode(["status" => "deletado"]);
        } else {
            http_response_code(400);
            echo json_encode(["erro" => "ID nao fornecido"]);
        }
    }
    exit;
}

// 5. Rota não encontrada
http_response_code(404);
echo json_encode(["erro" => "Rota nao encontrada", "path" => $path]);