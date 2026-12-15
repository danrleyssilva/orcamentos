<!doctype html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerador de Orçamentos | D&M Technology Solutions</title>
    <style>
        :root {
            --azul: #0a56d4;
            --azul-escuro: #073d98;
            --cinza: #f3f6fb;
            --borda: #dbe2ef;
            --texto: #172033;
        }

        * {
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            margin: 0;
            background: var(--cinza);
            color: var(--texto);
        }

        .barra-acoes {
            position: sticky;
            top: 0;
            z-index: 5;
            background: #fff;
            border-bottom: 1px solid var(--borda);
            padding: 14px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
        }

        .marca {
            font-weight: 700;
            color: var(--azul);
        }

        .acoes {
            display: flex;
            gap: 10px;
        }

        button {
            border: 0;
            border-radius: 7px;
            padding: 11px 16px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 700;
            transition: .2s;
        }

        button:hover {
            transform: translateY(-1px);
            filter: brightness(.96);
        }

        .primario {
            background: var(--azul);
            color: #fff;
        }

        .secundario {
            background: #e9effa;
            color: var(--azul-escuro);
        }

        .perigo {
            color: #b42318;
            background: transparent;
            padding: 6px;
        }

        .pagina {
            width: min(210mm, calc(100% - 32px));
            min-height: 297mm;
            margin: 24px auto;
            padding: 15mm;
            background: #fff;
            box-shadow: 0 5px 28px #17345b1a;
        }

        .topo {
            display: flex;
            align-items: center;
            gap: 18px;
            padding-bottom: 18px;
            border-bottom: 3px solid var(--azul);
        }

        .logo {
            width: 86px;
            max-height: 72px;
            object-fit: contain;
        }

        .titulo {
            flex: 1;
            text-align: right;
        }

        .titulo h1 {
            margin: 0;
            color: var(--azul);
            font-size: 22px;
            letter-spacing: .5px;
        }

        .titulo h2 {
            margin: 4px 0;
            font-size: 19px;
            font-weight: 500;
        }

        .alerta {
            color: #64748b;
            font-size: 10px;
        }

        .grade-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
            margin: 18px 0;
        }

        .box {
            border: 1px solid var(--borda);
            border-radius: 8px;
            overflow: hidden;
        }

        .box h3 {
            margin: 0;
            padding: 8px 10px;
            background: var(--azul);
            color: #fff;
            font-size: 13px;
        }

        .dados {
            padding: 10px;
            font-size: 12px;
            line-height: 1.65;
        }

        .dados p {
            margin: 0;
        }

        .dados strong {
            color: #475569;
        }

        .tabela-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #edf3ff;
            color: #164da7;
            font-size: 11px;
            text-align: left;
            padding: 10px 8px;
        }

        td {
            padding: 10px 8px;
            border-bottom: 1px solid #e7ebf2;
            font-size: 12px;
            vertical-align: top;
        }

        th:nth-child(1),
        td:nth-child(1) {
            width: 12%;
        }

        th:nth-child(3),
        td:nth-child(3) {
            width: 8%;
            text-align: center;
        }

        th:nth-child(4),
        td:nth-child(4) {
            width: 8%;
            text-align: center;
        }

        th:nth-child(5),
        td:nth-child(5),
        th:nth-child(6),
        td:nth-child(6) {
            width: 15%;
            text-align: right;
        }

        .vazio {
            text-align: center;
            padding: 28px;
            color: #64748b;
        }

        .rodape-total {
            display: flex;
            justify-content: flex-end;
            margin-top: 18px;
        }

        .total {
            min-width: 280px;
            border: 1px solid var(--borda);
            border-radius: 7px;
            overflow: hidden;
        }

        .total div {
            display: flex;
            justify-content: space-between;
            padding: 12px;
            font-size: 14px;
        }

        .total div:last-child {
            background: var(--azul);
            color: #fff;
            font-weight: 700;
            font-size: 17px;
        }

        .observacao {
            margin-top: 24px;
            border-top: 1px solid var(--borda);
            padding-top: 12px;
            color: #475569;
            font-size: 11px;
        }

        .assinatura {
            width: 250px;
            margin: 100px 0 0 auto;
            border-top: 1px solid #334155;
            padding-top: 8px;
            text-align: center;
            font-size: 11px;
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 10;
            inset: 0;
            background: #0f172a99;
            padding: 20px;
            overflow-y: auto;
        }

        .modal.aberto {
            display: grid;
            place-items: start center;
        }

        .modal-conteudo {
            width: min(760px, 100%);
            margin: 28px 0;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 16px 50px #0005;
            overflow: hidden;
        }

        .modal-conteudo.lista-clientes { width: min(980px, 100%); }
        .lista-acoes { display: flex; gap: 6px; justify-content: flex-end; }
        .lista-acoes button { padding: 7px 10px; font-size: 12px; }
        .tabela-clientes td { font-size: 12px; }
        .tabela-clientes th:last-child, .tabela-clientes td:last-child { text-align: right; width: 155px; }
        .busca-clientes { display: flex; gap: 10px; margin-bottom: 15px; }
        .lista-orcamentos th:last-child, .lista-orcamentos td:last-child { text-align: right; width: 110px; }

        .modal-cabecalho,
        .modal-rodape {
            padding: 16px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .modal-cabecalho {
            border-bottom: 1px solid var(--borda);
        }

        .modal-cabecalho h2 {
            margin: 0;
            font-size: 19px;
        }

        .modal-corpo {
            padding: 20px;
        }

        .modal-rodape {
            border-top: 1px solid var(--borda);
            justify-content: flex-end;
        }

        .form-grade {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 13px;
        }

        .form-grupo {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .form-grupo.amplo {
            grid-column: 1 / -1;
        }

        label {
            font-size: 12px;
            font-weight: 700;
            color: #475569;
        }

        input,
        textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 14px;
        }

        textarea {
            resize: vertical;
            min-height: 70px;
        }

        .campo-consulta { display: flex; gap: 8px; }
        .campo-consulta input { flex: 1; }
        .campo-consulta button { padding: 9px 11px; white-space: nowrap; }
        .status-cliente { min-height: 16px; margin: 5px 0 0; color: #64748b; font-size: 11px; }
        .status-cliente.sucesso { color: #14804a; }
        .status-cliente.erro { color: #b42318; }

        .separador {
            border: 0;
            border-top: 1px solid var(--borda);
            margin: 22px 0 16px;
        }

        .secao-titulo {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
        }

        .secao-titulo h3 {
            margin: 0;
            font-size: 16px;
        }

        .item-form {
            position: relative;
            padding: 14px;
            margin-bottom: 10px;
            border: 1px solid var(--borda);
            border-radius: 8px;
            background: #f8faff;
        }

        .item-form .form-grade {
            grid-template-columns: 1fr 3fr .7fr .7fr 1fr;
        }

        .remover-item {
            position: absolute;
            top: 7px;
            right: 7px;
        }

        @media (max-width: 600px) {
            .barra-acoes {
                padding: 12px;
            }

            .marca {
                display: none;
            }

            .acoes {
                width: 100%;
            }

            .acoes button {
                flex: 1;
                padding: 10px;
            }

            .pagina {
                width: 100%;
                margin: 0;
                padding: 22px 16px;
            }

            .grade-info {
                grid-template-columns: 1fr;
            }

            .titulo h1 {
                font-size: 16px;
            }

            .item-form .form-grade,
            .form-grade {
                grid-template-columns: 1fr 1fr;
            }

            .item-form .form-grupo:nth-child(2) {
                grid-column: 1 / -1;
            }
        }

        @media print {
            @page {
                size: A4;
                margin: 10mm;
            }

            body {
                background: #fff;
            }

            .barra-acoes,
            .modal {
                display: none !important;
            }

            .pagina {
                width: 100%;
                min-height: auto;
                padding: 0;
                margin: 0;
                box-shadow: none;
            }
        }
    </style>
</head>

<body>
    <div class="barra-acoes">
        <div class="marca">D&M Technology Solutions</div>
        <div class="acoes"><button class="secundario" id="novoOrcamentoBtn">Novo orçamento</button><button class="secundario" id="editarBtn">Editar orçamento</button><button class="secundario" id="orcamentosBtn">Orçamentos</button><button class="secundario" id="clientesBtn">Clientes</button><button class="secundario" id="cadastroClienteBtn">Cadastrar cliente</button><button class="primario" id="pdfBtn">Gerar PDF</button></div>
    </div>
    <main class="pagina" id="orcamento">
        <header class="topo"><img src="logo.png" class="logo" alt="Logo D&M">
            <div class="titulo">
                <h1>DOCUMENTO AUXILIAR DE VENDA</h1>
                <h2>ORÇAMENTO</h2>
                <div class="alerta">NÃO É DOCUMENTO FISCAL • NÃO É VÁLIDO COMO RECIBO</div>
            </div>
        </header>
        <section class="grade-info">
            <div class="box">
                <h3>EMPRESA</h3>
                <div class="dados">
                    <p><strong>CNPJ:</strong> 54.851.309/0001-14</p>
                    <p><strong>D&M Technology Solutions</strong></p>
                    <p><strong>E-mail:</strong> contato@dmtechnologysolutions.com</p>
                    <p><strong>Telefone:</strong> (92) 98464-8187</p>
                    <p><strong>Orçamento:</strong> <span id="numeroExibido"></span> &nbsp; <strong>Validade:</strong> <span id="validadeExibida"></span> dias</p>
                </div>
            </div>
            <div class="box">
                <h3>CLIENTE</h3>
                <div class="dados">
                    <p><strong id="nomeExibido">Cliente não informado</strong></p>
                    <p><strong>CPF/CNPJ:</strong> <span id="documentoExibido">—</span></p>
                    <p><strong>Inscrição Estadual:</strong> <span id="ieExibida">—</span></p>
                    <p><strong>Endereço:</strong> <span id="enderecoExibido">—</span></p>
                </div>
            </div>
        </section>
        <div class="tabela-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Descrição</th>
                        <th>UN</th>
                        <th>Qtd.</th>
                        <th>Valor unit.</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody id="itensExibidos"></tbody>
            </table>
        </div>
        <div class="rodape-total">
            <div class="total">
                <div><span>Subtotal</span><strong id="subtotalExibido">R$ 0,00</strong></div>
                <div><span>TOTAL</span><span id="totalExibido">R$ 0,00</span></div>
            </div>
        </div>
        <div class="observacao"><strong>Observações:</strong><br><span id="observacoesExibidas">—</span></div>
        <div class="assinatura">Assinatura do Cliente</div>
    </main>
    <div class="modal aberto" id="modal">
        <div class="modal-conteudo">
            <div class="modal-cabecalho">
                <h2>Preencher orçamento</h2><button class="perigo" id="fecharBtn" title="Fechar">✕</button>
            </div>
            <form id="formOrcamento">
                <div class="modal-corpo">
                    <div class="form-grade">
                        <div class="form-grupo amplo"><label for="cliente">Nome / Razão social</label><input id="cliente" required placeholder="Nome do cliente"></div>
                        <div class="form-grupo"><label for="documento">CNPJ</label><div class="campo-consulta"><input id="documento" inputmode="numeric" maxlength="18" placeholder="00.000.000/0000-00"><button type="button" class="secundario" id="buscarClienteBtn">Buscar</button></div><p class="status-cliente" id="statusCliente"></p></div>
                        <div class="form-grupo"><label for="ie">Inscrição Estadual</label><input id="ie" placeholder="Opcional"></div>
                        <div class="form-grupo amplo"><label for="endereco">Endereço</label><input id="endereco" placeholder="Rua, número, bairro, cidade - UF"></div>
                        <div class="form-grupo"><label for="email">E-mail</label><input id="email" type="email" placeholder="cliente@empresa.com"></div>
                        <div class="form-grupo"><label for="telefone">Telefone</label><input id="telefone" placeholder="(00) 00000-0000"></div>
                        <div class="form-grupo"><label for="numero">Número do orçamento</label><input id="numero" value="ORC-2026-001" required></div>
                        <div class="form-grupo"><label for="validade">Validade (dias)</label><input id="validade" type="number" min="1" value="15" required></div>
                        <div class="form-grupo amplo"><label for="observacoes">Observações</label><textarea id="observacoes" placeholder="Condições de pagamento, prazo de entrega ou outras informações."></textarea></div>
                    </div>
                    <hr class="separador">
                    <div class="secao-titulo">
                        <h3>Itens do orçamento</h3><button type="button" class="secundario" id="adicionarItem">+ Adicionar item</button>
                    </div>
                    <div id="itensFormulario"></div>
                </div>
                <div class="modal-rodape"><button type="button" class="secundario" id="cancelarBtn">Cancelar</button><button type="submit" class="primario">Atualizar orçamento</button></div>
            </form>
        </div>
    </div>
    <div class="modal" id="modalCliente">
        <div class="modal-conteudo">
            <div class="modal-cabecalho"><h2>Cadastro de cliente</h2><button type="button" class="perigo" id="fecharCadastroClienteBtn" title="Fechar">✕</button></div>
            <form id="formCliente">
                <div class="modal-corpo">
                    <div class="form-grade">
                        <div class="form-grupo amplo"><label for="cadastroNome">Nome / Razão social</label><input id="cadastroNome" required placeholder="Nome do cliente ou empresa"></div>
                        <div class="form-grupo"><label for="cadastroCnpj">CNPJ</label><div class="campo-consulta"><input id="cadastroCnpj" inputmode="numeric" maxlength="18" required placeholder="00.000.000/0000-00"><button type="button" class="secundario" id="buscarCadastroClienteBtn">Buscar</button></div><p class="status-cliente" id="statusCadastroCliente"></p></div>
                        <div class="form-grupo"><label for="cadastroIe">Inscrição Estadual</label><input id="cadastroIe" placeholder="Opcional"></div>
                        <div class="form-grupo amplo"><label for="cadastroEndereco">Endereço</label><input id="cadastroEndereco" placeholder="Rua, número, bairro, cidade - UF"></div>
                        <div class="form-grupo"><label for="cadastroEmail">E-mail</label><input id="cadastroEmail" type="email" placeholder="cliente@empresa.com"></div>
                        <div class="form-grupo"><label for="cadastroTelefone">Telefone</label><input id="cadastroTelefone" placeholder="(00) 00000-0000"></div>
                    </div>
                </div>
                <div class="modal-rodape"><button type="button" class="secundario" id="cancelarCadastroClienteBtn">Cancelar</button><button type="submit" class="primario">Salvar cliente</button></div>
            </form>
        </div>
    </div>
    <div class="modal" id="modalListaClientes">
        <div class="modal-conteudo lista-clientes">
            <div class="modal-cabecalho"><h2>Clientes cadastrados</h2><button type="button" class="perigo" id="fecharListaClientesBtn" title="Fechar">✕</button></div>
            <div class="modal-corpo">
                <div class="busca-clientes"><input id="buscaClientes" placeholder="Buscar por nome ou CNPJ"><button type="button" class="secundario" id="buscarListaClientesBtn">Buscar</button><button type="button" class="primario" id="novoClienteListaBtn">+ Novo cliente</button></div>
                <div class="tabela-wrap"><table class="tabela-clientes"><thead><tr><th>Cliente</th><th>CNPJ</th><th>Telefone</th><th>E-mail</th><th>Ações</th></tr></thead><tbody id="listaClientesExibida"><tr><td class="vazio" colspan="5">Carregando clientes...</td></tr></tbody></table></div>
            </div>
        </div>
    </div>
    <div class="modal" id="modalListaOrcamentos">
        <div class="modal-conteudo lista-clientes">
            <div class="modal-cabecalho"><h2>Orçamentos salvos</h2><button type="button" class="perigo" id="fecharListaOrcamentosBtn" title="Fechar">✕</button></div>
            <div class="modal-corpo">
                <div class="busca-clientes"><input id="buscaOrcamentos" placeholder="Buscar por número, cliente ou CNPJ"><button type="button" class="secundario" id="buscarListaOrcamentosBtn">Buscar</button></div>
                <div class="tabela-wrap"><table class="tabela-clientes lista-orcamentos"><thead><tr><th>Número</th><th>Cliente</th><th>CNPJ</th><th>Total</th><th>Atualizado em</th><th>Ação</th></tr></thead><tbody id="listaOrcamentosExibida"><tr><td class="vazio" colspan="6">Carregando orçamentos...</td></tr></tbody></table></div>
            </div>
        </div>
    </div>
    <template id="itemTemplate">
        <div class="item-form"><button type="button" class="perigo remover-item" title="Remover item">Remover</button>
            <div class="form-grade">
                <div class="form-grupo"><label>Código</label><input class="item-codigo" placeholder="Ex.: 001"></div>
                <div class="form-grupo"><label>Descrição</label><input class="item-descricao" required placeholder="Produto ou serviço"></div>
                <div class="form-grupo"><label>Un.</label><input class="item-unidade" value="UN"></div>
                <div class="form-grupo"><label>Qtd.</label><input class="item-quantidade" type="number" min="0.01" step="0.01" value="1" required></div>
                <div class="form-grupo"><label>Valor unit. (R$)</label><input class="item-valor" type="number" min="0" step="0.01" value="0" required></div>
            </div>
        </div>
    </template>
    <script>
        const modal = document.getElementById('modal'),
            itensFormulario = document.getElementById('itensFormulario');
        let orcamentoId = null;
        const moeda = valor => new Intl.NumberFormat('pt-BR', {
            style: 'currency',
            currency: 'BRL'
        }).format(valor);

        const somenteNumeros = valor => valor.replace(/\D/g, '');
        const statusCliente = document.getElementById('statusCliente');

        function informarCliente(mensagem = '', tipo = '') {
            statusCliente.textContent = mensagem;
            statusCliente.className = 'status-cliente' + (tipo ? ' ' + tipo : '');
        }

        function preencherCliente(cliente) {
            document.getElementById('cliente').value = cliente.nome || '';
            document.getElementById('documento').value = cliente.cnpj || '';
            document.getElementById('ie').value = cliente.inscricao_estadual || '';
            document.getElementById('endereco').value = cliente.endereco || '';
            document.getElementById('email').value = cliente.email || '';
            document.getElementById('telefone').value = cliente.telefone || '';
        }

        async function buscarCliente() {
            const cnpj = somenteNumeros(document.getElementById('documento').value);
            if (cnpj.length !== 14) {
                informarCliente('Informe um CNPJ válido, com 14 dígitos.', 'erro');
                return;
            }
            informarCliente('Buscando cliente...');
            try {
                const resposta = await fetch(`clientes.php?cnpj=${cnpj}`);
                const dados = await resposta.json();
                if (!resposta.ok) throw new Error(dados.mensagem || 'Não foi possível consultar o cliente.');
                if (dados.encontrado) {
                    preencherCliente(dados.cliente);
                    informarCliente('Cliente encontrado e dados preenchidos.', 'sucesso');
                } else {
                    informarCliente('Cliente não cadastrado. Preencha os dados para salvá-lo.');
                }
            } catch (erro) {
                informarCliente(erro.message || 'Erro ao consultar o banco de dados.', 'erro');
            }
        }

        async function salvarCliente() {
            const cnpj = somenteNumeros(document.getElementById('documento').value);
            if (!cnpj) return;
            if (cnpj.length !== 14) throw new Error('O CNPJ precisa ter 14 dígitos para salvar o cliente.');
            const resposta = await fetch('clientes.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    nome: document.getElementById('cliente').value,
                    cnpj,
                    inscricao_estadual: document.getElementById('ie').value,
                    endereco: document.getElementById('endereco').value,
                    email: document.getElementById('email').value,
                    telefone: document.getElementById('telefone').value
                })
            });
            const dados = await resposta.json();
            if (!resposta.ok || !dados.sucesso) throw new Error(dados.mensagem || 'Não foi possível salvar o cliente.');
            informarCliente('Cliente salvo no cadastro.', 'sucesso');
        }

        const modalCliente = document.getElementById('modalCliente');
        function informarCadastro(mensagem = '', tipo = '') {
            const status = document.getElementById('statusCadastroCliente');
            status.textContent = mensagem;
            status.className = 'status-cliente' + (tipo ? ' ' + tipo : '');
        }
        function dadosCadastro() {
            return {
                nome: document.getElementById('cadastroNome').value,
                cnpj: somenteNumeros(document.getElementById('cadastroCnpj').value),
                inscricao_estadual: document.getElementById('cadastroIe').value,
                endereco: document.getElementById('cadastroEndereco').value,
                email: document.getElementById('cadastroEmail').value,
                telefone: document.getElementById('cadastroTelefone').value
            };
        }
        function preencherCadastro(cliente) {
            document.getElementById('cadastroNome').value = cliente.nome || '';
            document.getElementById('cadastroCnpj').value = cliente.cnpj || '';
            document.getElementById('cadastroIe').value = cliente.inscricao_estadual || '';
            document.getElementById('cadastroEndereco').value = cliente.endereco || '';
            document.getElementById('cadastroEmail').value = cliente.email || '';
            document.getElementById('cadastroTelefone').value = cliente.telefone || '';
        }
        async function buscarClienteCadastro() {
            const cnpj = dadosCadastro().cnpj;
            if (cnpj.length !== 14) return informarCadastro('Informe um CNPJ válido, com 14 dígitos.', 'erro');
            informarCadastro('Buscando cliente...');
            try {
                const resposta = await fetch(`clientes.php?cnpj=${cnpj}`);
                const dados = await resposta.json();
                if (!resposta.ok) throw new Error(dados.mensagem);
                if (dados.encontrado) { preencherCadastro(dados.cliente); informarCadastro('Cliente encontrado. Você pode editar e salvar.', 'sucesso'); }
                else informarCadastro('Cliente não cadastrado. Preencha os dados e salve.');
            } catch (erro) { informarCadastro(erro.message || 'Erro ao consultar o cliente.', 'erro'); }
        }
        async function salvarClienteCadastro() {
            const cliente = dadosCadastro();
            if (cliente.cnpj.length !== 14) throw new Error('O CNPJ precisa ter 14 dígitos.');
            const resposta = await fetch('clientes.php', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(cliente) });
            const dados = await resposta.json();
            if (!resposta.ok || !dados.sucesso) throw new Error(dados.mensagem || 'Não foi possível salvar o cliente.');
        }

        const modalListaClientes = document.getElementById('modalListaClientes');
        function abrirCadastroNovo() {
            document.getElementById('formCliente').reset();
            informarCadastro();
            modalCliente.classList.add('aberto');
        }
        async function carregarClientes() {
            const tabela = document.getElementById('listaClientesExibida');
            tabela.innerHTML = '<tr><td class="vazio" colspan="5">Carregando clientes...</td></tr>';
            try {
                const busca = document.getElementById('buscaClientes').value.trim();
                const resposta = await fetch(`clientes.php?listar=1&busca=${encodeURIComponent(busca)}`);
                const dados = await resposta.json();
                if (!resposta.ok || !dados.sucesso) throw new Error(dados.mensagem || 'Não foi possível carregar os clientes.');
                tabela.innerHTML = dados.clientes.length ? dados.clientes.map(cliente => `<tr><td><strong>${escapar(cliente.nome)}</strong><br><small>${escapar(cliente.endereco || '')}</small></td><td>${escapar(cliente.cnpj)}</td><td>${escapar(cliente.telefone || '—')}</td><td>${escapar(cliente.email || '—')}</td><td><div class="lista-acoes"><button type="button" class="secundario editar-cliente-lista" data-cnpj="${cliente.cnpj}">Editar</button><button type="button" class="perigo apagar-cliente-lista" data-cnpj="${cliente.cnpj}" data-nome="${escapar(cliente.nome)}">Apagar</button></div></td></tr>`).join('') : '<tr><td class="vazio" colspan="5">Nenhum cliente encontrado.</td></tr>';
            } catch (erro) {
                tabela.innerHTML = `<tr><td class="vazio" colspan="5">${escapar(erro.message || 'Erro ao carregar clientes.')}</td></tr>`;
            }
        }
        async function editarClienteLista(cnpj) {
            try {
                const resposta = await fetch(`clientes.php?cnpj=${cnpj}`);
                const dados = await resposta.json();
                if (!resposta.ok || !dados.encontrado) throw new Error(dados.mensagem || 'Cliente não encontrado.');
                preencherCadastro(dados.cliente);
                informarCadastro('Editando cliente selecionado.', 'sucesso');
                modalListaClientes.classList.remove('aberto');
                modalCliente.classList.add('aberto');
            } catch (erro) { alert(erro.message || 'Não foi possível abrir o cliente.'); }
        }
        async function apagarClienteLista(cnpj, nome) {
            if (!confirm(`Apagar o cliente “${nome}”? Esta ação não pode ser desfeita.`)) return;
            try {
                const resposta = await fetch(`clientes.php?cnpj=${cnpj}`, { method: 'DELETE' });
                const dados = await resposta.json();
                if (!resposta.ok || !dados.sucesso) throw new Error(dados.mensagem || 'Não foi possível apagar o cliente.');
                carregarClientes();
            } catch (erro) { alert(erro.message || 'Não foi possível apagar o cliente.'); }
        }

        const modalListaOrcamentos = document.getElementById('modalListaOrcamentos');
        async function salvarOrcamento() {
            const itens = obterItens().filter(item => item.descricao);
            const resposta = await fetch('orcamentos.php', {
                method: 'POST', headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    id: orcamentoId,
                    cliente_nome: document.getElementById('cliente').value,
                    cliente_cnpj: document.getElementById('documento').value,
                    inscricao_estadual: document.getElementById('ie').value,
                    endereco: document.getElementById('endereco').value,
                    email: document.getElementById('email').value,
                    telefone: document.getElementById('telefone').value,
                    validade_dias: document.getElementById('validade').value,
                    observacoes: document.getElementById('observacoes').value,
                    itens
                })
            });
            const dados = await resposta.json();
            if (!resposta.ok || !dados.sucesso) throw new Error(dados.mensagem || 'Não foi possível salvar o orçamento.');
            orcamentoId = dados.id;
            document.getElementById('numero').value = dados.numero;
            return dados;
        }
        function novoOrcamento() {
            orcamentoId = null;
            document.getElementById('formOrcamento').reset();
            document.getElementById('numero').value = 'Será gerado ao salvar';
            document.getElementById('validade').value = 15;
            itensFormulario.innerHTML = '';
            novoItem();
            informarCliente();
            atualizar();
            abrirModal();
        }
        async function carregarListaOrcamentos() {
            const tabela = document.getElementById('listaOrcamentosExibida');
            tabela.innerHTML = '<tr><td class="vazio" colspan="6">Carregando orçamentos...</td></tr>';
            try {
                const busca = document.getElementById('buscaOrcamentos').value.trim();
                const resposta = await fetch(`orcamentos.php?listar=1&busca=${encodeURIComponent(busca)}`);
                const dados = await resposta.json();
                if (!resposta.ok || !dados.sucesso) throw new Error(dados.mensagem || 'Não foi possível carregar os orçamentos.');
                tabela.innerHTML = dados.orcamentos.length ? dados.orcamentos.map(orcamento => `<tr><td><strong>${escapar(orcamento.numero)}</strong></td><td>${escapar(orcamento.cliente_nome)}</td><td>${escapar(orcamento.cliente_cnpj || '—')}</td><td>${moeda(Number(orcamento.total))}</td><td>${new Date(orcamento.atualizado_em).toLocaleDateString('pt-BR')}</td><td><button type="button" class="secundario abrir-orcamento-lista" data-id="${orcamento.id}">Abrir</button></td></tr>`).join('') : '<tr><td class="vazio" colspan="6">Nenhum orçamento encontrado.</td></tr>';
            } catch (erro) { tabela.innerHTML = `<tr><td class="vazio" colspan="6">${escapar(erro.message || 'Erro ao carregar orçamentos.')}</td></tr>`; }
        }
        async function abrirOrcamentoSalvo(id) {
            try {
                const resposta = await fetch(`orcamentos.php?id=${id}`);
                const dados = await resposta.json();
                if (!resposta.ok || !dados.sucesso) throw new Error(dados.mensagem || 'Não foi possível abrir o orçamento.');
                const orcamento = dados.orcamento;
                orcamentoId = Number(orcamento.id);
                document.getElementById('cliente').value = orcamento.cliente_nome || '';
                document.getElementById('documento').value = orcamento.cliente_cnpj || '';
                document.getElementById('ie').value = orcamento.inscricao_estadual || '';
                document.getElementById('endereco').value = orcamento.endereco || '';
                document.getElementById('email').value = orcamento.email || '';
                document.getElementById('telefone').value = orcamento.telefone || '';
                document.getElementById('numero').value = orcamento.numero;
                document.getElementById('validade').value = orcamento.validade_dias;
                document.getElementById('observacoes').value = orcamento.observacoes || '';
                itensFormulario.innerHTML = '';
                dados.itens.forEach(item => novoItem(item));
                atualizar();
                modalListaOrcamentos.classList.remove('aberto');
                abrirModal();
            } catch (erro) { alert(erro.message || 'Não foi possível abrir o orçamento.'); }
        }

        function novoItem(dados = {}) {
            const no = document.getElementById('itemTemplate').content.cloneNode(true);
            const el = no.querySelector('.item-form');
            Object.entries(dados).forEach(([chave, valor]) => {
                const campo = el.querySelector('.item-' + chave);
                if (campo) campo.value = valor;
            });
            el.querySelector('.remover-item').onclick = () => {
                if (itensFormulario.children.length > 1) el.remove();
                else alert('Inclua pelo menos um item no orçamento.');
            };
            itensFormulario.appendChild(no);
        }

        function abrirModal() {
            modal.classList.add('aberto');
        }

        function fecharModal() {
            modal.classList.remove('aberto');
        }

        function escapar(texto) {
            const div = document.createElement('div');
            div.textContent = texto;
            return div.innerHTML;
        }

        function obterItens() {
            return [...document.querySelectorAll('.item-form')].map(el => ({
                codigo: el.querySelector('.item-codigo').value,
                descricao: el.querySelector('.item-descricao').value,
                unidade: el.querySelector('.item-unidade').value || 'UN',
                quantidade: Number(el.querySelector('.item-quantidade').value),
                valor: Number(el.querySelector('.item-valor').value)
            }));
        }

        function atualizar() {
            const itens = obterItens();
            const total = itens.reduce((soma, item) => soma + item.quantidade * item.valor, 0);
            document.getElementById('nomeExibido').textContent = document.getElementById('cliente').value || 'Cliente não informado';
            document.getElementById('documentoExibido').textContent = document.getElementById('documento').value || '—';
            document.getElementById('ieExibida').textContent = document.getElementById('ie').value || '—';
            document.getElementById('enderecoExibido').textContent = document.getElementById('endereco').value || '—';
            document.getElementById('numeroExibido').textContent = document.getElementById('numero').value;
            document.getElementById('validadeExibida').textContent = document.getElementById('validade').value;
            document.getElementById('observacoesExibidas').textContent = document.getElementById('observacoes').value || '—';
            document.getElementById('itensExibidos').innerHTML = itens.filter(i => i.descricao).map(i => `<tr><td>${escapar(i.codigo || '—')}</td><td>${escapar(i.descricao)}</td><td>${escapar(i.unidade)}</td><td>${i.quantidade}</td><td>${moeda(i.valor)}</td><td><strong>${moeda(i.quantidade * i.valor)}</strong></td></tr>`).join('') || '<tr><td colspan="6" class="vazio">Nenhum item adicionado.</td></tr>';
            document.getElementById('subtotalExibido').textContent = moeda(total);
            document.getElementById('totalExibido').textContent = moeda(total);
        }
        document.getElementById('adicionarItem').onclick = () => novoItem();
        document.getElementById('buscarClienteBtn').onclick = buscarCliente;
        document.getElementById('documento').addEventListener('blur', () => {
            if (somenteNumeros(document.getElementById('documento').value).length === 14) buscarCliente();
        });
        document.getElementById('editarBtn').onclick = abrirModal;
        document.getElementById('novoOrcamentoBtn').onclick = novoOrcamento;
        document.getElementById('orcamentosBtn').onclick = () => {
            modalListaOrcamentos.classList.add('aberto');
            carregarListaOrcamentos();
        };
        document.getElementById('fecharListaOrcamentosBtn').onclick = () => modalListaOrcamentos.classList.remove('aberto');
        document.getElementById('buscarListaOrcamentosBtn').onclick = carregarListaOrcamentos;
        document.getElementById('buscaOrcamentos').addEventListener('keydown', e => { if (e.key === 'Enter') { e.preventDefault(); carregarListaOrcamentos(); } });
        document.getElementById('listaOrcamentosExibida').addEventListener('click', e => {
            const abrir = e.target.closest('.abrir-orcamento-lista');
            if (abrir) abrirOrcamentoSalvo(abrir.dataset.id);
        });
        document.getElementById('cadastroClienteBtn').onclick = abrirCadastroNovo;
        document.getElementById('clientesBtn').onclick = () => {
            modalListaClientes.classList.add('aberto');
            carregarClientes();
        };
        document.getElementById('fecharListaClientesBtn').onclick = () => modalListaClientes.classList.remove('aberto');
        document.getElementById('buscarListaClientesBtn').onclick = carregarClientes;
        document.getElementById('buscaClientes').addEventListener('keydown', e => { if (e.key === 'Enter') { e.preventDefault(); carregarClientes(); } });
        document.getElementById('novoClienteListaBtn').onclick = () => { modalListaClientes.classList.remove('aberto'); abrirCadastroNovo(); };
        document.getElementById('listaClientesExibida').addEventListener('click', e => {
            const editar = e.target.closest('.editar-cliente-lista');
            const apagar = e.target.closest('.apagar-cliente-lista');
            if (editar) editarClienteLista(editar.dataset.cnpj);
            if (apagar) apagarClienteLista(apagar.dataset.cnpj, apagar.dataset.nome);
        });
        document.getElementById('fecharCadastroClienteBtn').onclick = () => modalCliente.classList.remove('aberto');
        document.getElementById('cancelarCadastroClienteBtn').onclick = () => modalCliente.classList.remove('aberto');
        document.getElementById('buscarCadastroClienteBtn').onclick = buscarClienteCadastro;
        document.getElementById('cadastroCnpj').addEventListener('blur', () => {
            if (somenteNumeros(document.getElementById('cadastroCnpj').value).length === 14) buscarClienteCadastro();
        });
        document.getElementById('formCliente').onsubmit = async e => {
            e.preventDefault();
            try {
                await salvarClienteCadastro();
                modalCliente.classList.remove('aberto');
            } catch (erro) {
                informarCadastro(erro.message || 'Não foi possível salvar o cliente.', 'erro');
            }
        };
        document.getElementById('fecharBtn').onclick = fecharModal;
        document.getElementById('cancelarBtn').onclick = fecharModal;
        document.getElementById('pdfBtn').onclick = () => window.print();
        document.getElementById('formOrcamento').onsubmit = async e => {
            e.preventDefault();
            try {
                await salvarCliente();
                const salvo = await salvarOrcamento();
                document.getElementById('numero').value = salvo.numero;
            } catch (erro) {
                informarCliente(erro.message || 'Não foi possível salvar o cliente.', 'erro');
                return;
            }
            atualizar();
            fecharModal();
            alert(`Orçamento ${document.getElementById('numero').value} salvo com sucesso.`);
        };
        modal.addEventListener('click', e => {
            if (e.target === modal) fecharModal();
        });
        modalCliente.addEventListener('click', e => {
            if (e.target === modalCliente) modalCliente.classList.remove('aberto');
        });
        modalListaClientes.addEventListener('click', e => {
            if (e.target === modalListaClientes) modalListaClientes.classList.remove('aberto');
        });
        modalListaOrcamentos.addEventListener('click', e => {
            if (e.target === modalListaOrcamentos) modalListaOrcamentos.classList.remove('aberto');
        });
        novoItem();
        atualizar();
    </script>
</body>

</html>
