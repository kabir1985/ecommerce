
<?= $this->extend('shoplayout') ?>

<?= $this->section('content') ?>

<?php
$mobile = $customer['mobile'] ?: ($customer['phone'] ?? '');
$email = $customer['email'] ?? '';
?>

<style>
.profile-page {
    background: #f5f8f5;
    padding: 55px 20px 80px;
    min-height: 75vh;
    font-family: "Nunito Sans", "Hind Siliguri", sans-serif;
}

.profile-container {
    max-width: 1000px;
    margin: auto;
}

.profile-heading {
    margin-bottom: 28px;
}

.profile-heading .eyebrow {
    color: #71857a;
    font-size: 12px;
    font-weight: 800;
    letter-spacing: 2px;
}

.profile-heading h1 {
    color: #193d32;
    font-size: 32px;
    margin: 10px 0;
}

.profile-heading p {
    color: #78827c;
    margin: 0;
}

.profile-card {
    background: #fff;
    border: 1px solid #e7ece8;
    border-radius: 16px;
    padding: 32px;
    box-shadow: 0 8px 30px rgba(20, 50, 35, .04);
}

.profile-top {
    display: flex;
    align-items: center;
    gap: 16px;
    padding-bottom: 25px;
    border-bottom: 1px solid #edf0ed;
    margin-bottom: 28px;
}

.profile-avatar {
    width: 65px;
    height: 65px;
    border-radius: 50%;
    background: #eaf3ed;
    color: #23634b;
    display: grid;
    place-items: center;
    font-size: 25px;
}

.profile-top h2 {
    color: #193d32;
    font-size: 20px;
    margin: 0 0 4px;
}

.profile-top p {
    color: #87918b;
    margin: 0;
    font-size: 14px;
}

.profile-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 22px;
}

.profile-field {
    margin-bottom: 5px;
}

.profile-field.full {
    grid-column: 1 / -1;
}

.profile-field label {
    display: block;
    color: #344b40;
    font-size: 14px;
    font-weight: 700;
    margin-bottom: 9px;
}

.profile-field input,
.profile-field textarea {
    width: 100%;
    border: 1px solid #dfe7e1;
    background: #fff;
    padding: 13px 15px;
    border-radius: 9px;
    font: inherit;
    color: #263d32;
    outline: none;
}

.profile-field input:focus,
.profile-field textarea:focus {
    border-color: #347b5c;
    box-shadow: 0 0 0 3px rgba(52, 123, 92, .09);
}

.profile-field input[readonly] {
    background: #f5f7f5;
    color: #78827c;
    cursor: not-allowed;
}

.profile-field textarea {
    min-height: 105px;
    resize: vertical;
}

.profile-hint {
    display: block;
    color: #8b958e;
    font-size: 12px;
    margin-top: 6px;
}

.profile-actions {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    margin-top: 28px;
    padding-top: 23px;
    border-top: 1px solid #edf0ed;
}

.profile-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 12px 23px;
    border: 0;
    border-radius: 9px;
    background: #194638;
    color: #fff;
    text-decoration: none;
    font-weight: 700;
    cursor: pointer;
}

.profile-btn:hover {
    background: #23634b;
    color: #fff;
}

.profile-back {
    color: #476b58;
    text-decoration: none;
    font-weight: 700;
}

.profile-alert {
    padding: 13px 16px;
    border-radius: 9px;
    margin-bottom: 20px;
    font-size: 14px;
}

.profile-alert.success {
    background: #e9f6ed;
    color: #21613b;
}

.profile-alert.error {
    background: #fff0f0;
    color: #a83232;
}

.profile-error {
    color: #c0392b;
    font-size: 13px;
    margin-top: 6px;
}

.verified-status {
    color: #247247;
    font-size: 12px;
    font-weight: 700;
    margin-top: 6px;
}

.unverified-status {
    color: #a56b20;
    font-size: 12px;
    font-weight: 700;
    margin-top: 6px;
}

@media (max-width: 650px) {
    .profile-page {
        padding: 35px 14px 55px;
    }

    .profile-card {
        padding: 22px 17px;
    }

    .profile-grid {
        grid-template-columns: 1fr;
        gap: 17px;
    }

    .profile-field.full {
        grid-column: auto;
    }

    .profile-heading h1 {
        font-size: 27px;
    }

    .profile-actions {
        align-items: stretch;
        flex-direction: column-reverse;
    }

    .profile-btn {
        width: 100%;
    }

    .profile-back {
        text-align: center;
        padding: 8px;
    }
}
</style>

<section class="profile-page">
    <div class="profile-container">

        <div class="profile-heading">
            <span class="eyebrow">MY GHOR SAJI</span>
            <h1>My Profile</h1>
            <p>আপনার ব্যক্তিগত তথ্য দেখুন এবং প্রয়োজন অনুযায়ী Update করুন।</p>
        </div>

        <div class="profile-card">

            <div class="profile-top">
                <div class="profile-avatar">
                    <i class="fas fa-user"></i>
                </div>

                <div>
                    <h2><?= esc($customer['customer_name']) ?></h2>
                    <p>GHOR SAJI Customer</p>
                </div>
            </div>

            <?php if (session()->getFlashdata('success')): ?>
                <div class="profile-alert success">
                    <?= esc(session()->getFlashdata('success')) ?>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="profile-alert error">
                    <?= esc(session()->getFlashdata('error')) ?>
                </div>
            <?php endif; ?>

            <?php $errors = session()->getFlashdata('errors') ?? []; ?>

            <?php if (!empty($errors)): ?>
                <div class="profile-alert error">
                    <?php foreach ($errors as $error): ?>
                        <div><?= esc($error) ?></div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form
                action="<?= site_url('shop/profile/update') ?>"
                method="post"
            >

                <?= csrf_field() ?>

                <div class="profile-grid">

                    <div class="profile-field">
                        <label>Customer Name *</label>

                        <input
                            type="text"
                            name="customer_name"
                            value="<?= esc(old('customer_name', $customer['customer_name'])) ?>"
                            maxlength="100"
                            required
                        >
                    </div>

                    <div class="profile-field">
                        <label>Customer ID</label>

                        <input
                            type="text"
                            value="<?= esc($customer['customer_id']) ?>"
                            readonly
                        >
                    </div>

                    <div class="profile-field">
                        <label>Mobile Number</label>

                        <input
                            type="text"
                            value="<?= esc($mobile ?: 'Not added yet') ?>"
                            readonly
                        >

                        <?php if ((int) ($customer['mobile_verified'] ?? 0) === 1): ?>
                            <div class="verified-status">
                                <i class="fas fa-check-circle"></i>
                                Verified Mobile
                            </div>
                        <?php elseif ($mobile): ?>
                            <div class="unverified-status">
                                Not verified
                            </div>
                        <?php endif; ?>

                        <small class="profile-hint">
                            Mobile পরিবর্তনের জন্য OTP Verification প্রয়োজন।
                        </small>
                    </div>

                    <div class="profile-field">
                        <label>Email Address</label>

                        <input
                            type="email"
                            value="<?= esc($email ?: 'Not added yet') ?>"
                            readonly
                        >

                        <?php if ((int) ($customer['email_verified'] ?? 0) === 1): ?>
                            <div class="verified-status">
                                <i class="fas fa-check-circle"></i>
                                Verified Email
                            </div>
                        <?php elseif ($email): ?>
                            <div class="unverified-status">
                                Not verified
                            </div>
                        <?php endif; ?>

                        <small class="profile-hint">
                            Email পরিবর্তনের জন্য OTP Verification প্রয়োজন।
                        </small>
                    </div>

                    <div class="profile-field full">
                        <label>Delivery Address</label>

                        <textarea
                            name="address"
                            maxlength="255"
                            placeholder="আপনার সম্পূর্ণ ঠিকানা লিখুন"
                        ><?= esc(old('address', $customer['address'] ?? '')) ?></textarea>
                    </div>

                    <div class="profile-field full">
                        <label>Account Created</label>

                        <input
                            type="text"
                            value="<?= esc(
                                !empty($customer['created_at'])
                                    ? date('d M Y', strtotime($customer['created_at']))
                                    : 'N/A'
                            ) ?>"
                            readonly
                        >
                    </div>

                </div>

                <div class="profile-actions">

                    <a
                        href="<?= site_url('shop/account') ?>"
                        class="profile-back"
                    >
                        <i class="fas fa-arrow-left"></i>
                        Back to Dashboard
                    </a>

                    <button type="submit" class="profile-btn">
                        <i class="fas fa-save"></i>
                        &nbsp; Save Changes
                    </button>

                </div>

            </form>

        </div>

    </div>
</section>

<?= $this->endSection() ?>
