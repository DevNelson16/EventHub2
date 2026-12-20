<?php

declare(strict_types=1);

function renderReceiptHtml(array $purchase, array $items, bool $forEmail = false): string
{
    $verificationCode = $purchase['verification_code'] ?? '';
    $qrData = urlencode($verificationCode);
    $qrUrl  = "https://api.qrserver.com/v1/create-qr-code/?size=180x180&data={$qrData}";

    ob_start();
    ?>
    <div style="text-align:center; margin-bottom: 24px;">
        <?php if ($forEmail): ?>
            <h2 style="margin-bottom:4px;">Obrigado pela tua compra, <?= htmlspecialchars($purchase['customer_name']) ?>!</h2>
            <p style="color:#6c757d; margin-top:0;">Aqui está o comprovativo e o(s) bilhete(s) do teu evento.</p>
        <?php else: ?>
            <h1 class="h4 mb-1">Comprovativo de Compra</h1>
        <?php endif; ?>
    </div>

    <table style="width:100%; border-collapse:collapse; margin-bottom:16px;" <?= $forEmail ? '' : 'class="table table-sm"' ?>>
        <tr>
            <td style="padding:4px 0; color:#6c757d;">Nº de compra</td>
            <td style="padding:4px 0; text-align:right; font-weight:bold;">#<?= (int) $purchase['id'] ?></td>
        </tr>
        <tr>
            <td style="padding:4px 0; color:#6c757d;">Cliente</td>
            <td style="padding:4px 0; text-align:right;"><?= htmlspecialchars($purchase['customer_name']) ?></td>
        </tr>
        <tr>
            <td style="padding:4px 0; color:#6c757d;">Data da compra</td>
            <td style="padding:4px 0; text-align:right;"><?= date('d/m/Y H:i', strtotime($purchase['purchased_at'])) ?></td>
        </tr>
        <tr>
            <td style="padding:4px 0; color:#6c757d;">Código de verificação</td>
            <td style="padding:4px 0; text-align:right; font-family: monospace;"><?= htmlspecialchars($verificationCode ?: 'Indisponível') ?></td>
        </tr>
    </table>

    <hr>

    <?php foreach ($items as $item): ?>
        <div style="margin-bottom:16px; padding-bottom:16px; border-bottom:1px solid #e9ecef;">
            <h3 style="font-size:16px; margin-bottom:6px;"><?= htmlspecialchars($item['event_title_snapshot']) ?></h3>
            <p style="margin:2px 0; color:#495057;">
                📅 <?= date('d/m/Y', strtotime($item['event_date_snapshot'])) ?>
                às <?= date('H:i', strtotime($item['event_time_snapshot'])) ?>
            </p>
            <p style="margin:2px 0; color:#495057;">📍 <?= htmlspecialchars($item['event_location_snapshot']) ?></p>
            <p style="margin:2px 0; color:#495057;">
                🎫 <?= (int) $item['quantity'] ?> bilhete(s) ×
                <?= number_format((float) $item['event_price_snapshot'], 2, ',', '.') ?> € =
                <strong><?= number_format((float) $item['subtotal'], 2, ',', '.') ?> €</strong>
            </p>
        </div>
    <?php endforeach; ?>

    <p style="text-align:right; font-size:18px; font-weight:bold; margin-bottom:24px;">
        Total pago: <?= number_format((float) $purchase['total_amount'], 2, ',', '.') ?> €
    </p>

    <div style="text-align:center; margin-bottom:24px;">
        <img src="<?= htmlspecialchars($qrUrl) ?>" alt="QR Code do bilhete" style="width:150px; height:150px;">
        <p style="color:#6c757d; font-size:12px; margin-top:8px;">
            Apresenta este código à entrada do evento.
        </p>
    </div>

    <p style="text-align:center; color:#495057;">
        Obrigado por escolheres a EventHub. Esperamos ver-te no evento! 🎉
    </p>
    <?php
    return (string) ob_get_clean();
}