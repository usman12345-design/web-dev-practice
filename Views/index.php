'Home Page'
<div>
    <?php if (!empty($invoice)): ?>
        <p>Invoice Amount: <?= htmlspecialchars($invoice['amount'], ENT_QUOTES) ?></p>
        <p>Name: <?= htmlspecialchars($invoice['full_name'], ENT_QUOTES) ?></p>
        <p>id: <?= htmlspecialchars($invoice['invoice_id'], ENT_QUOTES) ?></p>
    <?php endif ?>
</div>