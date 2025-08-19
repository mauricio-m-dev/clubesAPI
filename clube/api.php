<?php
// Configurações de CORS para permitir requisições de qualquer origem
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Responder a requisições OPTIONS (preflight)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Configurações do banco de dados
$host = 'localhost';
$db   = 'campeonato_futbol';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

/**
 * Função para conectar ao banco de dados
 */
function conectar(): PDO {
    global $dsn, $user, $pass, $options;
    try {
        $pdo = new PDO($dsn, $user, $pass, $options);
        return $pdo;
    } catch (\PDOException $e) {
        http_response_code(500);
        echo json_encode([
            'status' => 'error',
            'message' => 'Erro na conexão com o banco de dados: ' . $e->getMessage()
        ]);
        exit;
    }
}

/**
 * Função para validar dados do clube
 */
function validarClube($dados): array {
    $erros = [];
    
    if (empty($dados['nome'])) {
        $erros[] = 'Nome é obrigatório';
    }
    
    if (empty($dados['cidade'])) {
        $erros[] = 'Cidade é obrigatória';
    }
    
    if (empty($dados['estado'])) {
        $erros[] = 'Estado é obrigatório';
    }
    
    if (!empty($dados['fundacao']) && !DateTime::createFromFormat('Y-m-d', $dados['fundacao'])) {
        $erros[] = 'Data de fundação deve estar no formato YYYY-MM-DD';
    }
    
    if (!empty($dados['capacidade_estadio']) && !is_numeric($dados['capacidade_estadio'])) {
        $erros[] = 'Capacidade do estádio deve ser um número';
    }
    
    if (!empty($dados['site_oficial']) && !filter_var($dados['site_oficial'], FILTER_VALIDATE_URL)) {
        $erros[] = 'Site oficial deve ser uma URL válida';
    }
    
    return $erros;
}

/**
 * CREATE - Criar um novo clube
 */
function criarClube($dados): void {
    $erros = validarClube($dados);
    
    if (!empty($erros)) {
        http_response_code(400);
        echo json_encode([
            'status' => 'error',
            'message' => 'Dados inválidos',
            'errors' => $erros
        ]);
        return;
    }
    
    try {
        $pdo = conectar();
        
        $sql = "INSERT INTO clube (nome, cidade, estado, fundacao, estadio, capacidade_estadio, tecnico, presidente, site_oficial) 
                VALUES (:nome, :cidade, :estado, :fundacao, :estadio, :capacidade_estadio, :tecnico, :presidente, :site_oficial)";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':nome' => $dados['nome'],
            ':cidade' => $dados['cidade'],
            ':estado' => $dados['estado'],
            ':fundacao' => $dados['fundacao'] ?? null,
            ':estadio' => $dados['estadio'] ?? null,
            ':capacidade_estadio' => $dados['capacidade_estadio'] ?? null,
            ':tecnico' => $dados['tecnico'] ?? null,
            ':presidente' => $dados['presidente'] ?? null,
            ':site_oficial' => $dados['site_oficial'] ?? null
        ]);
        
        $id = $pdo->lastInsertId();
        
        http_response_code(201);
        echo json_encode([
            'status' => 'success',
            'message' => 'Clube criado com sucesso',
            'data' => ['id' => $id]
        ]);
        
    } catch (\PDOException $e) {
        http_response_code(500);
        echo json_encode([
            'status' => 'error',
            'message' => 'Erro ao criar clube: ' . $e->getMessage()
        ]);
    }
}

/**
 * READ - Listar clubes com filtro de busca
 */
function listarClubes($search = "", $id = null): void {
    try {
        $pdo = conectar();
        
        if ($id) {
            // Buscar clube específico por ID
            $stmt = $pdo->prepare('SELECT * FROM clube WHERE id = :id');
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            
            if ($stmt->rowCount() > 0) {
                $clube = $stmt->fetch();
                http_response_code(200);
                echo json_encode([
                    'status' => 'success',
                    'data' => $clube
                ]);
            } else {
                http_response_code(404);
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Clube não encontrado'
                ]);
            }
        } else {
            // Listar todos os clubes com filtro de busca
            $sql = 'SELECT * FROM clube';
            $params = [];
            
            if (!empty($search)) {
                $sql .= ' WHERE nome LIKE :search OR cidade LIKE :search OR estado LIKE :search';
                $params[':search'] = "%$search%";
            }
            
            $sql .= ' ORDER BY nome';
            
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            
            $clubes = $stmt->fetchAll();
            
            http_response_code(200);
            echo json_encode([
                'status' => 'success',
                'data' => $clubes,
                'total' => count($clubes)
            ]);
        }
        
    } catch (\PDOException $e) {
        http_response_code(500);
        echo json_encode([
            'status' => 'error',
            'message' => 'Erro ao buscar clubes: ' . $e->getMessage()
        ]);
    }
}

/**
 * UPDATE - Atualizar um clube existente
 */
function atualizarClube($id, $dados): void {
    $erros = validarClube($dados);
    
    if (!empty($erros)) {
        http_response_code(400);
        echo json_encode([
            'status' => 'error',
            'message' => 'Dados inválidos',
            'errors' => $erros
        ]);
        return;
    }
    
    try {
        $pdo = conectar();
        
        // Verificar se o clube existe
        $stmt = $pdo->prepare('SELECT id FROM clube WHERE id = :id');
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        
        if ($stmt->rowCount() === 0) {
            http_response_code(404);
            echo json_encode([
                'status' => 'error',
                'message' => 'Clube não encontrado'
            ]);
            return;
        }
        
        $sql = "UPDATE clube SET 
                nome = :nome, 
                cidade = :cidade, 
                estado = :estado, 
                fundacao = :fundacao, 
                estadio = :estadio, 
                capacidade_estadio = :capacidade_estadio, 
                tecnico = :tecnico, 
                presidente = :presidente, 
                site_oficial = :site_oficial,
                updated_at = CURRENT_TIMESTAMP
                WHERE id = :id";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':id' => $id,
            ':nome' => $dados['nome'],
            ':cidade' => $dados['cidade'],
            ':estado' => $dados['estado'],
            ':fundacao' => $dados['fundacao'] ?? null,
            ':estadio' => $dados['estadio'] ?? null,
            ':capacidade_estadio' => $dados['capacidade_estadio'] ?? null,
            ':tecnico' => $dados['tecnico'] ?? null,
            ':presidente' => $dados['presidente'] ?? null,
            ':site_oficial' => $dados['site_oficial'] ?? null
        ]);
        
        http_response_code(200);
        echo json_encode([
            'status' => 'success',
            'message' => 'Clube atualizado com sucesso'
        ]);
        
    } catch (\PDOException $e) {
        http_response_code(500);
        echo json_encode([
            'status' => 'error',
            'message' => 'Erro ao atualizar clube: ' . $e->getMessage()
        ]);
    }
}

/**
 * DELETE - Excluir um clube
 */
function excluirClube($id): void {
    try {
        $pdo = conectar();
        
        // Verificar se o clube existe
        $stmt = $pdo->prepare('SELECT id FROM clube WHERE id = :id');
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        
        if ($stmt->rowCount() === 0) {
            http_response_code(404);
            echo json_encode([
                'status' => 'error',
                'message' => 'Clube não encontrado'
            ]);
            return;
        }
        
        $stmt = $pdo->prepare('DELETE FROM clube WHERE id = :id');
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        
        http_response_code(200);
        echo json_encode([
            'status' => 'success',
            'message' => 'Clube excluído com sucesso'
        ]);
        
    } catch (\PDOException $e) {
        http_response_code(500);
        echo json_encode([
            'status' => 'error',
            'message' => 'Erro ao excluir clube: ' . $e->getMessage()
        ]);
    }
}

/**
 * Função para obter dados do corpo da requisição
 */
function obterDadosRequisicao(): array {
    $input = file_get_contents('php://input');
    $dados = json_decode($input, true);
    return $dados ?? [];
}

/**
 * Função para extrair ID da URL
 */
function obterIdDaUrl(): ?int {
    $uri = $_SERVER['REQUEST_URI'];
    $path = parse_url($uri, PHP_URL_PATH);
    $segments = explode('/', trim($path, '/'));
    
    // Procurar por um número no final da URL
    $lastSegment = end($segments);
    if (is_numeric($lastSegment)) {
        return (int)$lastSegment;
    }
    
    return null;
}

// Definir o tipo de conteúdo como JSON
header('Content-Type: application/json');

// Roteamento baseado no método HTTP
switch ($_SERVER['REQUEST_METHOD']) {
    case 'GET':
        $search = $_GET['search'] ?? '';
        $id = $_GET['id'] ?? obterIdDaUrl();
        listarClubes($search, $id);
        break;
        
    case 'POST':
        $dados = obterDadosRequisicao();
        criarClube($dados);
        break;
        
    case 'PUT':
        $id = $_GET['id'] ?? obterIdDaUrl();
        if (!$id) {
            http_response_code(400);
            echo json_encode([
                'status' => 'error',
                'message' => 'ID do clube é obrigatório para atualização'
            ]);
            break;
        }
        $dados = obterDadosRequisicao();
        atualizarClube($id, $dados);
        break;
        
    case 'DELETE':
        $id = $_GET['id'] ?? obterIdDaUrl();
        if (!$id) {
            http_response_code(400);
            echo json_encode([
                'status' => 'error',
                'message' => 'ID do clube é obrigatório para exclusão'
            ]);
            break;
        }
        excluirClube($id);
        break;
        
    default:
        http_response_code(405);
        echo json_encode([
            'status' => 'error',
            'message' => 'Método não permitido'
        ]);
        break;
}
?>

