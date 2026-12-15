USE orcamentos;

CREATE TABLE IF NOT EXISTS sequencias_orcamento (
    ano SMALLINT UNSIGNED PRIMARY KEY,
    ultimo_numero INT UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS orcamentos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    numero VARCHAR(20) NOT NULL UNIQUE,
    cliente_cnpj CHAR(14) NULL,
    cliente_nome VARCHAR(180) NOT NULL,
    inscricao_estadual VARCHAR(40) NULL,
    endereco VARCHAR(255) NULL,
    email VARCHAR(160) NULL,
    telefone VARCHAR(30) NULL,
    validade_dias SMALLINT UNSIGNED NOT NULL DEFAULT 15,
    observacoes TEXT NULL,
    subtotal DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    total DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    atualizado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_orcamentos_cliente (cliente_nome),
    INDEX idx_orcamentos_data (criado_em)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS orcamento_itens (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    orcamento_id INT UNSIGNED NOT NULL,
    codigo VARCHAR(60) NULL,
    descricao VARCHAR(255) NOT NULL,
    unidade VARCHAR(15) NOT NULL DEFAULT 'UN',
    quantidade DECIMAL(12,2) NOT NULL,
    valor_unitario DECIMAL(12,2) NOT NULL,
    total DECIMAL(12,2) NOT NULL,
    CONSTRAINT fk_orcamento_itens_orcamento FOREIGN KEY (orcamento_id) REFERENCES orcamentos(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
