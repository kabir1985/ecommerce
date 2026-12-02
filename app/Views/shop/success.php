<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <title>Order Successful</title>
</head>
<body>

    <h2>ধন্যবাদ! আপনার অর্ডার সফলভাবে গ্রহণ করা হয়েছে।</h2>

    <p>Invoice: <?= esc($order['sales_invoice']) ?></p>

    <p>Total: ৳<?= number_format($order['grand_total'], 2) ?></p>

    <p>Payment Status: <?= esc($order['payment_status']) ?></p>

    <a href="<?= base_url('/') ?>">Continue Shopping</a>

</body>
</html>