<?php
/**
 * Template para geração de PDF de orçamentos
 * Este arquivo será processado para gerar PDFs
 */

// Verificar se o orçamento foi passado
if (!isset($orcamento) || !$orcamento) {
    wp_die('Orçamento não encontrado');
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orçamento #<?php echo $orcamento->id; ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            font-size: 12px;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #333;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .company-info {
            text-align: left;
            margin-bottom: 30px;
        }
        .client-info {
            margin-bottom: 30px;
        }
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        .items-table th,
        .items-table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        .items-table th {
            background-color: #f5f5f5;
            font-weight: bold;
        }
        .total-section {
            text-align: right;
            margin-bottom: 30px;
        }
        .total-row {
            margin: 5px 0;
        }
        .total-label {
            font-weight: bold;
            display: inline-block;
            width: 150px;
        }
        .observations {
            margin-top: 30px;
            padding: 15px;
            border: 1px solid #ddd;
            background-color: #f9f9f9;
        }
        .footer {
            margin-top: 50px;
            text-align: center;
            font-size: 10px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>ORÇAMENTO</h1>
        <h2>Nº <?php echo str_pad($orcamento->id, 6, '0', STR_PAD_LEFT); ?></h2>
        <p>Data: <?php echo date('d/m/Y', strtotime($orcamento->created_at)); ?></p>
    </div>

    <div class="company-info">
        <h3>Car Drive Transportes LTDA</h3>
        <p>CNPJ: 12.345.678/0001-90</p>
        <p>Endereço: Rua das Empresas, 123 - Centro</p>
        <p>Telefone: (11) 99999-9999</p>
        <p>Email: contato@cardrive.com.br</p>
    </div>

    <div class="client-info">
        <h3>Dados do Cliente</h3>
        <p><strong>Nome:</strong> <?php echo esc_html($orcamento->cliente_nome); ?></p>
        <?php if ($orcamento->cliente_email): ?>
        <p><strong>Email:</strong> <?php echo esc_html($orcamento->cliente_email); ?></p>
        <?php endif; ?>
        <?php if ($orcamento->cliente_telefone): ?>
        <p><strong>Telefone:</strong> <?php echo esc_html($orcamento->cliente_telefone); ?></p>
        <?php endif; ?>
    </div>

    <table class="items-table">
        <thead>
            <tr>
                <th>Descrição</th>
                <th>Quantidade</th>
                <th>Valor Unitário</th>
                <th>Valor Total</th>
            </tr>
        </thead>
        <tbody>
            <?php if (isset($items) && $items): ?>
                <?php foreach ($items as $item): ?>
                <tr>
                    <td><?php echo esc_html($item->descricao); ?></td>
                    <td><?php echo $item->quantidade; ?></td>
                    <td>R$ <?php echo number_format($item->valor_unitario, 2, ',', '.'); ?></td>
                    <td>R$ <?php echo number_format($item->valor_total, 2, ',', '.'); ?></td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" style="text-align: center;">Nenhum item encontrado</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="total-section">
        <div class="total-row">
            <span class="total-label">Valor Total:</span>
            <span>R$ <?php echo number_format($orcamento->valor_total, 2, ',', '.'); ?></span>
        </div>
        <div class="total-row">
            <span class="total-label">Status:</span>
            <span><?php echo ucfirst($orcamento->status); ?></span>
        </div>
    </div>

    <?php if ($orcamento->observacoes): ?>
    <div class="observations">
        <h3>Observações</h3>
        <p><?php echo nl2br(esc_html($orcamento->observacoes)); ?></p>
    </div>
    <?php endif; ?>

    <div class="footer">
        <p>Este orçamento é válido por 30 dias a partir da data de emissão.</p>
        <p>Para dúvidas, entre em contato conosco.</p>
    </div>
</body>
</html> 