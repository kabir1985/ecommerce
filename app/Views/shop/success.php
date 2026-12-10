
<?php
$this->extend('shoplayout');
$this->section('content');
?>

<style>
/* ================================
   ORDER SUCCESS PAGE
================================ */

.order-success-section {
    min-height: 75vh;
    padding: 65px 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f7f9f8;
}

.success-card {
    width: 100%;
    max-width: 650px;
    background: #ffffff;
    border-radius: 22px;
    padding: 45px 40px;
    text-align: center;
    box-shadow: 0 10px 45px rgba(0,0,0,0.07);
    border: 1px solid #edf0ee;
}

/* Success Icon */

.success-icon {
    width: 85px;
    height: 85px;
    margin: 0 auto 22px;
    border-radius: 50%;
    background: #e7f8ee;
    color: #16a34a;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 43px;
    font-weight: bold;
}

.success-card h2 {
    color: #183b2a;
    font-size: 27px;
    font-weight: 700;
    margin-bottom: 12px;
}

.success-message {
    color: #777;
    font-size: 15px;
    line-height: 1.8;
    margin-bottom: 30px;
}

/* Invoice Box */

.invoice-box {
    background: #f8faf9;
    border: 1px dashed #cbd8d0;
    border-radius: 14px;
    padding: 22px;
    margin-bottom: 20px;
}

.invoice-label {
    font-size: 12px;
    color: #888;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    margin-bottom: 7px;
}

.invoice-number {
    font-size: 21px;
    font-weight: 700;
    color: #183b2a;
    letter-spacing: 1px;
    word-break: break-word;
}

/* Order Details */

.order-details {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
    margin: 25px 0;
}

.detail-item {
    background: #fff;
    border: 1px solid #edf0ee;
    border-radius: 13px;
    padding: 18px 12px;
}

.detail-item span {
    display: block;
    color: #888;
    font-size: 13px;
    margin-bottom: 8px;
}

.detail-item strong {
    color: #183b2a;
    font-size: 19px;
    font-weight: 700;
}

.payment-badge {
    display: inline-block;
    padding: 6px 13px;
    border-radius: 30px;
    background: #e8f5ed;
    color: #168044;
    font-size: 13px !important;
    text-transform: capitalize;
}

/* Button */

.success-actions {
    margin-top: 30px;
}

.continue-btn {
    display: inline-block;
    width: 100%;
    padding: 15px 25px;
    background: #183b2a;
    color: #fff !important;
    border-radius: 10px;
    text-decoration: none !important;
    font-weight: 600;
    font-size: 15px;
    transition: all .3s ease;
}

.continue-btn:hover {
    background: #28613f;
    transform: translateY(-2px);
    box-shadow: 0 7px 18px rgba(24,59,42,.18);
}

.success-footer {
    margin-top: 23px;
    font-size: 13px;
    color: #999;
}

/* Mobile */

@media(max-width:576px) {
    .order-success-section {
        padding: 35px 12px;
    }

    .success-card {
        padding: 35px 20px;
        border-radius: 17px;
    }

    .success-card h2 {
        font-size: 22px;
    }

    .success-icon {
        width: 72px;
        height: 72px;
        font-size: 36px;
    }

    .invoice-number {
        font-size: 18px;
    }

    .detail-item strong {
        font-size: 16px;
    }
}
</style>

<main class="order-success-section">

    <div class="success-card">

        <!-- Success Icon -->
        <div class="success-icon">
            ✓
        </div>

        <h2>অভিনন্দন! অর্ডার সফল হয়েছে</h2>

        <p class="success-message">
            ধন্যবাদ আমাদের সাথে কেনাকাটা করার জন্য। 
            আপনার অর্ডারটি সফলভাবে গ্রহণ করা হয়েছে।
            আমরা খুব শীঘ্রই আপনার সাথে যোগাযোগ করব।
        </p>

        <!-- Invoice -->
        <div class="invoice-box">

            <div class="invoice-label">
                Your Order Invoice
            </div>

            <div class="invoice-number">
                <?= esc($order['sales_invoice']) ?>
            </div>

        </div>

        <!-- Order Details -->
        <div class="order-details">

            <div class="detail-item">

                <span>মোট অর্ডার মূল্য</span>

                <strong>
                    ৳<?= number_format((float)$order['grand_total'], 2) ?>
                </strong>

            </div>

            <div class="detail-item">

                <span>Payment Status</span>

                <strong class="payment-badge">
                    <?= esc(ucwords(str_replace('_', ' ', $order['payment_status']))) ?>
                </strong>

            </div>

        </div>

        <!-- Actions -->
        <div class="success-actions">

            <a href="<?= base_url('/') ?>" class="continue-btn">
                ← Continue Shopping
            </a>

        </div>

        <div class="success-footer">
            Thank you for shopping with
            <strong>GHOR SAJI</strong> ❤️
            <br>
            আপনার ঘর, আপনার পছন্দ।
        </div>

    </div>

</main>

<?php
echo $this->endSection();
?>
