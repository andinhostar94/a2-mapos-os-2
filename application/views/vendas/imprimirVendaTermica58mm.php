<!DOCTYPE html>
<html>
<head>
    <title>Venda #<?php echo $result->idVendas; ?></title>
    <meta charset="UTF-8" />
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
            font-size: 10pt;
            color: #000;
        }
        .container {
            width: 57mm;
            margin: 0 auto;
            padding: 1mm;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        @media print {
            body {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
                background-color: #fff;
            }
            @page {
                margin: 0;
                size: 58mm auto;
            }
        }
        hr {
            border: 0;
            border-top: 1px dashed #000;
        }
        th, td {
            padding: 2px 0;
        }
        .header-info {
            font-size: 8pt;
            line-height: 1.3;
        }
        .item-line td {
            vertical-align: top;
        }
        .totals-section {
            margin-top: 5px;
            padding-top: 5px;
            border-top: 1px dashed #000;
        }
        .totals-section div {
            display: flex;
            justify-content: space-between;
        }
        .logo {
            max-width: 45mm;
            height: auto;
            margin-bottom: 5px;
        }
    </style>
</head>
<body onload="window.print();">

    <div class="container">
        <?php if ($emitente): ?>
            <div class="text-center">
                
                <?php if ($emitente->url_logo): ?>
                    <img src="<?php echo $emitente->url_logo; ?>" alt="Logotipo" class="logo">
                <?php endif; ?>

                <div class="header-info">
                    <?php echo $emitente->rua . ', ' . $emitente->numero; ?><br>
                    <?php echo $emitente->bairro; ?><br>
                    <?php echo $emitente->cidade . ' - ' . $emitente->uf; ?><br>
                    CNPJ: <?php echo $emitente->cnpj; ?><br>
                    Fone: <?php echo $emitente->telefone; ?>
                </div>
            </div>
        <?php endif; ?>

        <hr>
        <div class="text-center">
            <strong>CUPOM NAO FISCAL</strong><br>
            Venda #<?php echo $result->idVendas; ?> | <?php echo date('d/m/Y H:i', strtotime($result->dataVenda)); ?>
        </div>
        <hr>

        <div><strong>CLIENTE:</strong> <?php echo $result->nomeCliente; ?></div>

        <hr>
        <table>
            <thead>
                <tr>
                    <th style="text-align:left;">Descricao</th>
                    <th style="text-align:right;">Vl. Un.</th>
                    <th style="text-align:right;">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $totalProdutos = 0;
                foreach ($produtos as $p) {
                    $totalProdutos += $p->subTotal;
                    echo '<tr class="item-line">';
                    echo '<td colspan="3">' . $p->descricao . '</td>';
                    echo '</tr>';
                    echo '<tr class="item-line">';
                    echo '<td style="text-align:left;">' . $p->quantidade . ' Un x</td>';
                    echo '<td class="text-right">R$ ' . number_format($p->preco, 2, ',', '.') . '</td>';
                    echo '<td class="text-right">R$ ' . number_format($p->subTotal, 2, ',', '.') . '</td>';
                    echo '</tr>';
                }
                ?>
            </tbody>
        </table>

        <div class="totals-section">
            <div>
                <span>Subtotal:</span>
                <span>R$ <?php echo number_format($totalProdutos, 2, ',', '.'); ?></span>
            </div>
            <?php if($result->desconto > 0): ?>
                 <div>
                    <span>Desconto:</span>
                    <span>R$ <?php echo number_format($totalProdutos - $result->valorTotal, 2, ',', '.'); ?></span>
                 </div>
            <?php endif; ?>
            <div style="font-weight: bold; font-size: 1.1em; margin-top: 5px;">
                <span>TOTAL:</span>
                <span>R$ <?php echo number_format($result->valorTotal, 2, ',', '.'); ?></span>
            </div>
        </div>

        <hr>
        <div class="text-center">
            Obrigado e volte sempre!
        </div>
    </div>

</body>
</html>