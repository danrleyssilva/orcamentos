<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Orçamento</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        @page{size:A4;margin:10mm;}
html,body{width:210mm;min-height:297mm;margin:0;padding:0;}
body{background:#ececec;display:flex;justify-content:center;padding:20px;}

        .orcamento {

            width:190mm;
            margin: auto;
            background: #FFF;
            border:1px solid #cfcfcf;
            border-radius: 15px;
            padding:18px;

        }

        .topo {

            display: flex;
            align-items: center;
            gap: 20px;
            border-bottom:3px solid #0A56D4;
            padding-bottom: 15px;
            margin-bottom: 20px;

        }

        .logo {

            width:90px;
            height:auto;

        }

        .titulo {

            flex: 1;
            text-align:right;

        }

        .titulo h1 {

            margin: 0;
            font-size:24px;
            color:#0A56D4;
            letter-spacing:1px;

        }

        .titulo h2 {

            margin: 5px 0;
            font-size:22px;
            font-weight: normal;

        }

        .alerta {

            color: #555;
            font-size: 13px;

        }

        .box {

            border:1px solid #cfcfcf;
            overflow:hidden;
            border-radius: 8px;
            margin-bottom: 15px;

        }

        .box h3 {

            margin: 0;
            padding: 8px;
            background: #0A56D4;
            color: #FFF;
            border-radius: 8px 8px 0 0;
            font-size: 16px;

        }

        .box table {

            width: 100%;
            border-collapse: collapse;

        }

        .box td {

            padding: 8px;
            border: 1px solid #DDD;

        }

        .produtos {

            width: 100%;
            border-collapse: collapse;

        }

        .produtos th {

            background: #0A56D4;
            color: #FFF;
            padding: 8px;
            border: 1px solid #DDD;

        }

        .produtos td {

            padding: 8px;
            border: 1px solid #DDD;

        }

        .produtos tr:nth-child(even){background:#f8f8f8;}

        .total {

            width: 300px;
            float: right;
            margin-top: 20px;

        }

        .total table {

            width: 100%;
            border-collapse: collapse;

        }

        .total td {

            padding: 10px;
            border: 1px solid #DDD;
            text-align:right;

        }

        .total tr:last-child {

            background:#0A56D4;
            font-weight: bold;
            font-size:22px;

        }

        .assinaturas {

            clear: both;
            margin-top:140px;
            display: flex;
            justify-content:space-around;

        }

        .assinaturas div {

            width: 250px;
            text-align:right;
            border-top: 1px solid #000;
            padding-top: 10px;

        }

        @media print {

    body{
        background:#FFF !important;
        padding:0;
        margin:0;
    }

    .orcamento{

        width:100%;
        border:none;
        border-radius:0;
        box-shadow:none;
        margin:0;

    }

}
    </style>

</head>

<body>

    <div class="orcamento">

        <div class="topo">

            <img src="logo.png" class="logo">

            <div class="titulo">

                <h1>DOCUMENTO AUXILIAR DE VENDA</h1>

                <h2>ORÇAMENTO</h2>

                <div class="alerta">

                    NÃO É DOCUMENTO FISCAL • NÃO É VÁLIDO COMO RECIBO

                </div>

            </div>

        </div>

        <div class="box">

            <h3>EMPRESA</h3>

            <table>

                <tr>

                    <td>CNPJ: 54.851.309/0001-14</td>
                    <td><b>D&M Technology Solutions</b></td>

                </tr>

                <tr>

                    <td>Email:</td>
                    <td>contato@dmsolutions.com.br</td>

                    <td>Telefone:</td>
                    <td>(92) 98464-8187</td>

                </tr>

                <tr>

                    <td>Orçamento Nº ORC-2026-001</td>

                    <td>Validade: 15 dias</td>

                </tr>

            </table>

        </div>

        <div class="box">

            <h3>CLIENTE</h3>

            <table>

                <tr>

                    <td>CNPJ: 05.326.555/0001-41</td>

                    <td><b>ROYAL MAX DO BRASIL INDUSTRIA E COMERCIO LTDA.</b> </td>

                </tr>
                <tr>

                    <td>Inscrição Estadual: </td>
                    <td>06.300.053-9</td>

                </tr>

                <tr>


                <tr>

                    <td>

                        Endereço:

                    </td>
                    <td>

                        R. Acará, 350 - Distrito Industrial I, Manaus - AM, 69075-030

                    </td>

                </tr>

            </table>

        </div>

        <table class="produtos">

            <tr>

                <th>Código</th>

                <th>Descrição</th>

                <th>UN</th>

                <th>Qtd</th>

                <th>Valor Unit.</th>

                <th>Total</th>

            </tr>

            <tr>

                <td>23421</td>

                <td>Memória RAM DDR4 8GB 2666MHz Notebook Adata</td>

                <td>UN</td>

                <td>1</td>

                <td>620,00</td>

                <td>620,00</td>

            </tr>

        </table>

        <div class="total">

            <table>
<!--
                <tr>

                    <td>Subtotal</td>

                    <td>620,00</td>

                </tr> -->

                <tr>

                    <td>Total</td>

                    <td >620,00</td>

                </tr>

            </table>

        </div>

        <div class="assinaturas">

            <!-- <div>

                Carimbo da Empresa

            </div> -->

            <div>

                Assinatura do Cliente

            </div>

        </div>

    </div>

</body>

</html>