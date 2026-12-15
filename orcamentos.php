<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/config.php';

function numerosOrcamento(string $valor): string { return preg_replace('/\D/', '', $valor); }
function responder(array $dados, int $status = 200): never { http_response_code($status); echo json_encode($dados, JSON_UNESCAPED_UNICODE); exit; }

function proximoNumero(PDO $pdo): string
{
    $ano = (int) date('Y');
    $pdo->prepare('INSERT IGNORE INTO sequencias_orcamento (ano, ultimo_numero) VALUES (?, 0)')->execute([$ano]);
    $consulta = $pdo->prepare('SELECT ultimo_numero FROM sequencias_orcamento WHERE ano = ? FOR UPDATE');
    $consulta->execute([$ano]);
    $numero = (int) $consulta->fetchColumn() + 1;
    $pdo->prepare('UPDATE sequencias_orcamento SET ultimo_numero = ? WHERE ano = ?')->execute([$numero, $ano]);
    return sprintf('ORC-%d-%04d', $ano, $numero);
}

try {
    $pdo = conexao();
    if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['listar'])) {
        $busca = trim($_GET['busca'] ?? '');
        $consulta = $pdo->prepare('SELECT id, numero, cliente_nome, cliente_cnpj, total, criado_em, atualizado_em FROM orcamentos WHERE numero LIKE :busca OR cliente_nome LIKE :busca OR cliente_cnpj LIKE :busca ORDER BY id DESC LIMIT 200');
        $consulta->execute([':busca' => '%' . $busca . '%']);
        responder(['sucesso' => true, 'orcamentos' => $consulta->fetchAll(PDO::FETCH_ASSOC)]);
    }
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        $id = (int) ($_GET['id'] ?? 0);
        if (!$id) responder(['sucesso' => false, 'mensagem' => 'Orçamento inválido.'], 422);
        $consulta = $pdo->prepare('SELECT * FROM orcamentos WHERE id = ?'); $consulta->execute([$id]);
        $orcamento = $consulta->fetch(PDO::FETCH_ASSOC);
        if (!$orcamento) responder(['sucesso' => false, 'mensagem' => 'Orçamento não encontrado.'], 404);
        $itens = $pdo->prepare('SELECT codigo, descricao, unidade, quantidade, valor_unitario AS valor, total FROM orcamento_itens WHERE orcamento_id = ? ORDER BY id'); $itens->execute([$id]);
        responder(['sucesso' => true, 'orcamento' => $orcamento, 'itens' => $itens->fetchAll(PDO::FETCH_ASSOC)]);
    }
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') responder(['sucesso' => false, 'mensagem' => 'Método não permitido.'], 405);

    $dados = json_decode(file_get_contents('php://input'), true);
    if (!$dados) responder(['sucesso' => false, 'mensagem' => 'Dados inválidos.'], 422);
    $nome = trim($dados['cliente_nome'] ?? ''); $itens = $dados['itens'] ?? [];
    if ($nome === '' || !is_array($itens) || !$itens) responder(['sucesso' => false, 'mensagem' => 'Informe o cliente e ao menos um item.'], 422);
    $subtotal = 0; $itensValidos = [];
    foreach ($itens as $item) {
        $descricao = trim($item['descricao'] ?? ''); $quantidade = (float) ($item['quantidade'] ?? 0); $valor = (float) ($item['valor'] ?? 0);
        if ($descricao === '' || $quantidade <= 0 || $valor < 0) continue;
        $total = round($quantidade * $valor, 2); $subtotal += $total;
        $itensValidos[] = ['codigo' => trim($item['codigo'] ?? ''), 'descricao' => $descricao, 'unidade' => trim($item['unidade'] ?? 'UN'), 'quantidade' => $quantidade, 'valor' => $valor, 'total' => $total];
    }
    if (!$itensValidos) responder(['sucesso' => false, 'mensagem' => 'Inclua ao menos um item válido.'], 422);
    $pdo->beginTransaction();
    try {
        $id = (int) ($dados['id'] ?? 0);
        $campos = [
            ':cnpj' => substr(numerosOrcamento($dados['cliente_cnpj'] ?? ''), 0, 14) ?: null, ':nome' => $nome,
            ':ie' => trim($dados['inscricao_estadual'] ?? ''), ':endereco' => trim($dados['endereco'] ?? ''), ':email' => trim($dados['email'] ?? ''), ':telefone' => trim($dados['telefone'] ?? ''),
            ':validade' => max(1, (int) ($dados['validade_dias'] ?? 15)), ':observacoes' => trim($dados['observacoes'] ?? ''), ':subtotal' => $subtotal, ':total' => $subtotal
        ];
        if ($id) {
            $campos[':id'] = $id;
            $atualizar = $pdo->prepare('UPDATE orcamentos SET cliente_cnpj=:cnpj, cliente_nome=:nome, inscricao_estadual=:ie, endereco=:endereco, email=:email, telefone=:telefone, validade_dias=:validade, observacoes=:observacoes, subtotal=:subtotal, total=:total WHERE id=:id');
            $atualizar->execute($campos);
            if (!$atualizar->rowCount() && !$pdo->query('SELECT 1 FROM orcamentos WHERE id = ' . $id)->fetchColumn()) throw new RuntimeException('Orçamento não encontrado.');
            $pdo->prepare('DELETE FROM orcamento_itens WHERE orcamento_id = ?')->execute([$id]);
            $numero = $pdo->prepare('SELECT numero FROM orcamentos WHERE id = ?'); $numero->execute([$id]); $numero = $numero->fetchColumn();
        } else {
            $numero = proximoNumero($pdo); $campos[':numero'] = $numero;
            $inserir = $pdo->prepare('INSERT INTO orcamentos (numero, cliente_cnpj, cliente_nome, inscricao_estadual, endereco, email, telefone, validade_dias, observacoes, subtotal, total) VALUES (:numero, :cnpj, :nome, :ie, :endereco, :email, :telefone, :validade, :observacoes, :subtotal, :total)');
            $inserir->execute($campos); $id = (int) $pdo->lastInsertId();
        }
        $inserirItem = $pdo->prepare('INSERT INTO orcamento_itens (orcamento_id, codigo, descricao, unidade, quantidade, valor_unitario, total) VALUES (?, ?, ?, ?, ?, ?, ?)');
        foreach ($itensValidos as $item) $inserirItem->execute([$id, $item['codigo'], $item['descricao'], $item['unidade'], $item['quantidade'], $item['valor'], $item['total']]);
        $pdo->commit(); responder(['sucesso' => true, 'id' => $id, 'numero' => $numero, 'mensagem' => 'Orçamento salvo com sucesso.']);
    } catch (Throwable $erro) { $pdo->rollBack(); throw $erro; }
} catch (Throwable $erro) { responder(['sucesso' => false, 'mensagem' => $erro->getMessage()], 500); }
