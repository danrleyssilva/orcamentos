<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/config.php';

function somenteNumeros(string $valor): string { return preg_replace('/\D/', '', $valor); }

try {
    $pdo = conexao();
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        if (isset($_GET['listar'])) {
            $busca = trim($_GET['busca'] ?? '');
            $consulta = $pdo->prepare('SELECT nome, cnpj, inscricao_estadual, endereco, email, telefone FROM clientes WHERE nome LIKE :busca OR cnpj LIKE :busca ORDER BY nome LIMIT 200');
            $consulta->execute([':busca' => '%' . $busca . '%']);
            echo json_encode(['sucesso' => true, 'clientes' => $consulta->fetchAll(PDO::FETCH_ASSOC)], JSON_UNESCAPED_UNICODE);
            exit;
        }
        $cnpj = somenteNumeros($_GET['cnpj'] ?? '');
        if (strlen($cnpj) !== 14) { http_response_code(422); throw new InvalidArgumentException('Informe um CNPJ com 14 dígitos.'); }
        $consulta = $pdo->prepare('SELECT nome, cnpj, inscricao_estadual, endereco, email, telefone FROM clientes WHERE cnpj = ? LIMIT 1');
        $consulta->execute([$cnpj]);
        $cliente = $consulta->fetch(PDO::FETCH_ASSOC);
        echo json_encode(['encontrado' => (bool) $cliente, 'cliente' => $cliente], JSON_UNESCAPED_UNICODE);
        exit;
    }
    if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
        $cnpj = somenteNumeros($_GET['cnpj'] ?? '');
        if (strlen($cnpj) !== 14) { http_response_code(422); throw new InvalidArgumentException('CNPJ inválido.'); }
        $apagar = $pdo->prepare('DELETE FROM clientes WHERE cnpj = ?');
        $apagar->execute([$cnpj]);
        echo json_encode(['sucesso' => true, 'mensagem' => 'Cliente removido com sucesso.'], JSON_UNESCAPED_UNICODE);
        exit;
    }
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); throw new RuntimeException('Método não permitido.'); }
    $dados = json_decode(file_get_contents('php://input'), true) ?: $_POST;
    $cnpj = somenteNumeros($dados['cnpj'] ?? ''); $nome = trim($dados['nome'] ?? '');
    if (strlen($cnpj) !== 14 || $nome === '') { http_response_code(422); throw new InvalidArgumentException('CNPJ e nome do cliente são obrigatórios.'); }
    $salvar = $pdo->prepare('INSERT INTO clientes (nome, cnpj, inscricao_estadual, endereco, email, telefone) VALUES (:nome, :cnpj, :ie, :endereco, :email, :telefone) ON DUPLICATE KEY UPDATE nome = VALUES(nome), inscricao_estadual = VALUES(inscricao_estadual), endereco = VALUES(endereco), email = VALUES(email), telefone = VALUES(telefone)');
    $salvar->execute([':nome' => $nome, ':cnpj' => $cnpj, ':ie' => trim($dados['inscricao_estadual'] ?? ''), ':endereco' => trim($dados['endereco'] ?? ''), ':email' => trim($dados['email'] ?? ''), ':telefone' => trim($dados['telefone'] ?? '')]);
    echo json_encode(['sucesso' => true, 'mensagem' => 'Cliente salvo com sucesso.'], JSON_UNESCAPED_UNICODE);
} catch (Throwable $erro) {
    if (http_response_code() === 200) http_response_code(500);
    echo json_encode(['sucesso' => false, 'mensagem' => $erro->getMessage()], JSON_UNESCAPED_UNICODE);
}
