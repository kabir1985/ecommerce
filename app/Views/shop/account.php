
<?= $this->extend('shoplayout') ?>

<?= $this->section('content') ?>

<style>
/* =====================================
   GHOR SAJI - CUSTOMER ACCOUNT
===================================== */

.account-page {
    background: #f6f8f6;
    padding: 45px 0 70px;
    min-height: 650px;
    color: #25312d;
}

.account-container {
    max-width: 1200px;
    width: 92%;
    margin: auto;
}

.account-heading {
    margin-bottom: 28px;
}

.account-heading .eyebrow {
    color: #638474;
    font-size: 12px;
    font-weight: 800;
    letter-spacing: 2px;
}

.account-heading h1 {
    font-size: 30px;
    margin: 8px 0;
    color: #183c32;
}

.account-heading p {
    color: #77817b;
    margin: 0;
    font-size: 15px;
}

.account-layout {
    display: grid;
    grid-template-columns: 260px minmax(0, 1fr);
    gap: 25px;
    align-items: start;
}

/* =====================================
   SIDEBAR
===================================== */

.account-sidebar {
    background: #fff;
    border: 1px solid #e8ede9;
    border-radius: 14px;
    padding: 22px 15px;
    box-shadow: 0 5px 25px rgba(25, 55, 40, .035);
}

.account-user {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 5px 5px 20px;
    border-bottom: 1px solid #edf0ed;
    margin-bottom: 18px;
}

.account-avatar {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    background: #e8f1eb;
    color: #245640;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 21px;
    flex-shrink: 0;
}

.account-user h3 {
    margin: 0 0 4px;
    font-size: 15px;
    color: #253d32;
}

.account-user p {
    margin: 0;
    font-size: 12px;
    color: #89918c;
    word-break: break-word;
}

.account-menu-title {
    color: #a0a9a3;
    font-size: 10px;
    letter-spacing: 1.4px;
    font-weight: 800;
    padding: 0 12px;
    margin: 20px 0 9px;
}

.account-menu {
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.account-menu a {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px;
    border-radius: 8px;
    color: #68736c;
    text-decoration: none;
    font-size: 14px;
    transition: .2s;
}

.account-menu a i {
    width: 18px;
    text-align: center;
}

.account-menu a:hover,
.account-menu a.active {
    background: #edf5ef;
    color: #245b40;
}

.account-menu a.active {
    font-weight: 700;
}

.account-logout {
    color: #c44f4f !important;
}

.account-logout:hover {
    background: #fff1f0 !important;
}

.account-logout-form {
    width: 100%;
}

.account-logout-form button {
    width: 100%;
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px;
    border: 0;
    border-radius: 8px;
    background: transparent;
    color: #c44f4f;
    text-align: left;
    cursor: pointer;
    font-size: 14px;
    transition: .2s;
}

.account-logout-form button:hover {
    background: #fff1f0;
}

.account-logout-form button i {
    width: 18px;
    text-align: center;
}

/* =====================================
   MAIN CONTENT
===================================== */

.account-main {
    min-width: 0;
}

.account-welcome {
    background: #183c32;
    color: #fff;
    padding: 30px;
    border-radius: 14px;
    position: relative;
    overflow: hidden;
    margin-bottom: 22px;
}

.account-welcome:after {
    content: "";
    position: absolute;
    width: 210px;
    height: 210px;
    border: 35px solid rgba(255,255,255,.055);
    border-radius: 50%;
    right: -55px;
    top: -85px;
    pointer-events: none;
}

.account-welcome .welcome-label {
    font-size: 11px;
    letter-spacing: 2px;
    color: #c0d6c8;
    font-weight: 700;
}

.account-welcome h2 {
    font-size: 25px;
    margin: 9px 0;
    color: #fff;
}

.account-welcome p {
    color: #d5e3d9;
    margin: 0;
    font-size: 14px;
}

/* =====================================
   STATISTICS
===================================== */

.account-stats {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 15px;
    margin-bottom: 25px;
}

.account-stat {
    background: #fff;
    border: 1px solid #e9eeea;
    border-radius: 12px;
    padding: 20px;
}

.stat-icon {
    width: 38px;
    height: 38px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #edf5ef;
    color: #376b4d;
    border-radius: 9px;
    margin-bottom: 14px;
}

.account-stat h3 {
    margin: 0 0 5px;
    font-size: 25px;
    color: #183c32;
}

.account-stat p {
    color: #87918a;
    margin: 0;
    font-size: 13px;
}

/* =====================================
   CONTENT CARDS
===================================== */

.account-card {
    background: #fff;
    border: 1px solid #e9eeea;
    border-radius: 12px;
    padding: 22px;
    margin-bottom: 20px;
}

.account-card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    margin-bottom: 18px;
}

.account-card-header h3 {
    color: #253d32;
    font-size: 17px;
    margin: 0;
}

.account-card-header a {
    color: #36734d;
    text-decoration: none;
    font-size: 13px;
    font-weight: 700;
}

.account-empty {
    text-align: center;
    padding: 35px 15px;
    background: #fafcfb;
    border: 1px dashed #dce5de;
    border-radius: 9px;
}

.account-empty i {
    font-size: 32px;
    color: #a2b9a8;
    margin-bottom: 12px;
}

.account-empty h4 {
    font-size: 16px;
    color: #41584a;
    margin: 0 0 7px;
}

.account-empty p {
    font-size: 13px;
    color: #929b94;
    margin: 0 0 16px;
}

.account-shop-btn {
    display: inline-block;
    background: #183c32;
    color: #fff !important;
    text-decoration: none;
    padding: 10px 20px;
    border-radius: 6px;
    font-size: 13px;
    transition: .2s;
}

.account-shop-btn:hover {
    background: #285b46;
}

/* =====================================
   QUICK LINKS
===================================== */

.account-quick-links {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px;
}

.account-quick-link {
    display: flex;
    align-items: center;
    gap: 13px;
    border: 1px solid #edf0ed;
    border-radius: 9px;
    padding: 15px;
    text-decoration: none;
    color: #354b3d;
    transition: .2s;
}

.account-quick-link:hover {
    border-color: #b8d1be;
    background: #f7faf7;
}

.quick-icon {
    width: 38px;
    height: 38px;
    flex-shrink: 0;
    border-radius: 8px;
    background: #edf5ef;
    color: #376b4d;
    display: flex;
    justify-content: center;
    align-items: center;
}

.account-quick-link strong {
    display: block;
    font-size: 13px;
}

.account-quick-link small {
    display: block;
    color: #929b94;
    font-size: 11px;
    margin-top: 3px;
}

/* =====================================
   RECENT ORDERS TABLE
===================================== */

.orders-table-wrapper {
    width: 100%;
    overflow-x: auto;
}

.orders-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 850px;
}

.orders-table th {
    background: #f7faf7;
    color: #77847b;
    font-size: 12px;
    font-weight: 700;
    text-align: left;
    padding: 13px 12px;
    border-bottom: 1px solid #e9eeea;
    white-space: nowrap;
}

.orders-table td {
    padding: 15px 12px;
    border-bottom: 1px solid #edf0ed;
    font-size: 13px;
    color: #526258;
    vertical-align: middle;
}

.orders-table tr:last-child td {
    border-bottom: 0;
}

.order-invoice {
    color: #245b40;
    font-weight: 700;
    white-space: nowrap;
}

.order-status,
.payment-status {
    display: inline-block;
    padding: 5px 9px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
}

/* Order status */

.status-pending {
    background: #fff4dc;
    color: #a66b13;
}

.status-confirmed,
.status-processing,
.status-shipped {
    background: #e9f1ff;
    color: #3766a3;
}

.status-completed {
    background: #e8f5ec;
    color: #287343;
}

.status-cancelled {
    background: #fff0ef;
    color: #bd4949;
}

/* Payment status */

.payment-due {
    background: #fff4dc;
    color: #a66b13;
}

.payment-partial {
    background: #fff4dc;
    color: #a66b13;
}

.payment-paid {
    background: #e8f5ec;
    color: #287343;
}

/* Order type */

.order-type-gift {
    background: #f7eafa;
    color: #89479a;
}

.order-type-normal {
    background: #edf5ef;
    color: #376b4d;
}

.gift-recipient-info {
    margin-top: 6px;
    font-size: 11px;
    line-height: 1.6;
    color: #77847b;
    min-width: 120px;
}

.order-view-link {
    color: #36734d;
    text-decoration: none;
    font-weight: 700;
    white-space: nowrap;
}

.order-view-link:hover {
    text-decoration: underline;
}

/* =====================================
   RESPONSIVE
===================================== */

@media(max-width: 850px) {

    .account-layout {
        grid-template-columns: 1fr;
    }

    .account-sidebar {
        padding: 15px;
    }

    .account-user {
        padding-bottom: 12px;
        margin-bottom: 12px;
    }

    .account-menu {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .account-menu-title {
        margin-top: 12px;
    }
}

@media(max-width: 550px) {

    .account-page {
        padding: 28px 0 45px;
    }

    .account-container {
        width: 94%;
    }

    .account-heading h1 {
        font-size: 24px;
    }

    .account-welcome {
        padding: 23px 19px;
    }

    .account-welcome h2 {
        font-size: 21px;
    }

    .account-stats {
        grid-template-columns: 1fr;
        gap: 10px;
    }

    .account-stat {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 14px;
    }

    .stat-icon {
        margin: 0;
        flex-shrink: 0;
    }

    .account-quick-links {
        grid-template-columns: 1fr;
    }

    .account-card {
        padding: 16px;
    }

    .account-menu {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}
</style>

<div class="account-page">

    <div class="account-container">

        <!-- =================================
             PAGE HEADING
        ================================== -->

        <div class="account-heading">

            <span class="eyebrow">
                MY GHOR SAJI
            </span>

            <h1>My Account</h1>

            <p>
                আপনার অ্যাকাউন্ট ও অর্ডার এক জায়গা থেকে পরিচালনা করুন।
            </p>

        </div>


        <div class="account-layout">

            <!-- =================================
                 SIDEBAR
            ================================== -->

            <aside class="account-sidebar">

                <div class="account-user">

                    <div class="account-avatar">
                        <i class="fas fa-user"></i>
                    </div>

                    <div>

                        <h3>My Account</h3>

                        <p>
                            <?= esc($customer['customer_name'] ?? 'GHOR SAJI Customer') ?>
                        </p>

                    </div>

                </div>


                <div class="account-menu-title">
                    ACCOUNT MENU
                </div>

                <nav class="account-menu">

                    <a href="<?= site_url('shop/account') ?>"
                       class="active">

                        <i class="fas fa-th-large"></i>
                        Overview

                    </a>


                    <a href="<?= site_url('shop/profile') ?>">

                        <i class="fas fa-user-edit"></i>
                        My Profile

                    </a>


                    <a href="#orders">

                        <i class="fas fa-shopping-bag"></i>
                        My Orders

                    </a>


                    <a href="#addresses">

                        <i class="fas fa-map-marker-alt"></i>
                        My Addresses

                    </a>


                    <a href="#security">

                        <i class="fas fa-shield-alt"></i>
                        Account Security

                    </a>

                </nav>


                <div class="account-menu-title">
                    ACCOUNT ACTION
                </div>


                <form action="<?= site_url('shop/logout') ?>"
                      method="post"
                      class="account-logout-form"
                      onsubmit="return confirm('আপনি কি Logout করতে চান?');">

                    <?= csrf_field() ?>

                    <button type="submit">

                        <i class="fas fa-sign-out-alt"></i>

                        Logout

                    </button>

                </form>

            </aside>


            <!-- =================================
                 MAIN DASHBOARD
            ================================== -->

            <main class="account-main">


                <!-- =================================
                     WELCOME SECTION
                ================================== -->

                <section class="account-welcome">

                    <span class="welcome-label">
                        WELCOME TO GHOR SAJI
                    </span>

                    <h2>
                        Welcome Back,
                        <?= esc($customer['customer_name'] ?? 'Customer') ?>!
                    </h2>

                    <p>
                        আপনার ঘরের প্রয়োজনীয় সবকিছু এখন আপনার হাতের নাগালে।
                        আমাদের সাথে থাকার জন্য ধন্যবাদ।
                    </p>

                </section>


                <!-- =================================
                     ORDER STATISTICS
                ================================== -->

                <section class="account-stats">


                    <!-- Total Orders -->

                    <div class="account-stat">

                        <div class="stat-icon">
                            <i class="fas fa-shopping-bag"></i>
                        </div>

                        <div>

                            <h3>
                                <?= (int) ($totalOrders ?? 0) ?>
                            </h3>

                            <p>Total Orders</p>

                        </div>

                    </div>


                    <!-- Pending Orders -->

                    <div class="account-stat">

                        <div class="stat-icon">
                            <i class="fas fa-clock"></i>
                        </div>

                        <div>

                            <h3>
                                <?= (int) ($pendingOrders ?? 0) ?>
                            </h3>

                            <p>Pending Orders</p>

                        </div>

                    </div>


                    <!-- Completed Orders -->

                    <div class="account-stat">

                        <div class="stat-icon">
                            <i class="fas fa-check-circle"></i>
                        </div>

                        <div>

                            <h3>
                                <?= (int) ($completedOrders ?? 0) ?>
                            </h3>

                            <p>Completed Orders</p>

                        </div>

                    </div>

                </section>


                <!-- =================================
                     RECENT ORDERS
                ================================== -->

                <section class="account-card" id="orders">

                    <div class="account-card-header">

                        <h3>Recent Orders</h3>

                        <a href="#orders">
                            View All →
                        </a>

                    </div>


                    <?php if (!empty($recentOrders)): ?>

                        <div class="orders-table-wrapper">

                            <table class="orders-table">

                                <thead>

                                    <tr>

                                        <th>Invoice</th>

                                        <th>Date</th>

                                        <th>Order Type</th>

                                        <th>Total</th>

                                        <th>Order Status</th>

                                        <th>Payment</th>

                                        <th>Action</th>

                                    </tr>

                                </thead>


                                <tbody>

                                    <?php foreach ($recentOrders as $order): ?>

                                        <?php

                                            $orderStatus =
                                                $order['order_status'] ?? 'Pending';

                                            $paymentStatus =
                                                $order['payment_status'] ?? 'Due';

                                            $orderStatusClass = strtolower(
                                                str_replace(' ', '-', $orderStatus)
                                            );

                                            $paymentStatusClass = strtolower(
                                                str_replace(' ', '-', $paymentStatus)
                                            );

                                            $isGift = (
                                                (int) ($order['is_gift'] ?? 0) === 1
                                            );

                                        ?>


                                        <tr>


                                            <!-- Invoice -->

                                            <td>

                                                <span class="order-invoice">

                                                    <?= esc(
                                                        $order['sales_invoice'] ?? ''
                                                    ) ?>

                                                </span>

                                            </td>


                                            <!-- Date -->

                                            <td>

                                                <?= !empty($order['sales_date'])
                                                    ? date(
                                                        'd M Y',
                                                        strtotime($order['sales_date'])
                                                    )
                                                    : '-' ?>

                                            </td>


                                            <!-- Order Type -->

                                            <td>

                                                <?php if ($isGift): ?>

                                                    <span class="order-status order-type-gift">

                                                        <i class="fas fa-gift"></i>

                                                        Gift Order

                                                    </span>


                                                    <div class="gift-recipient-info">

                                                        <strong>To:</strong>

                                                        <?= esc(
                                                            $order['gift_recipient_name'] ?? '-'
                                                        ) ?>

                                                        <br>

                                                        <strong>Phone:</strong>

                                                        <?= esc(
                                                            $order['gift_recipient_phone'] ?? '-'
                                                        ) ?>

                                                    </div>

                                                <?php else: ?>

                                                    <span class="order-status order-type-normal">

                                                        <i class="fas fa-shopping-bag"></i>

                                                        Normal Order

                                                    </span>

                                                <?php endif; ?>

                                            </td>


                                            <!-- Total -->

                                            <td>

                                                <strong>

                                                    ৳<?= number_format(
                                                        (float) ($order['grand_total'] ?? 0),
                                                        2
                                                    ) ?>

                                                </strong>

                                            </td>


                                            <!-- Order Status -->

                                            <td>

                                                <span class="order-status status-<?= esc($orderStatusClass) ?>">

                                                    <?= esc($orderStatus) ?>

                                                </span>

                                            </td>


                                            <!-- Payment Status -->

                                            <td>

                                                <span class="payment-status payment-<?= esc($paymentStatusClass) ?>">

                                                    <?= esc($paymentStatus) ?>

                                                </span>

                                            </td>


                                            <!-- Action -->

                                            <td>

                                                <a
                                                    class="order-view-link"
                                                    href="<?= site_url(
                                                        'online-order/success/' .
                                                        (int) $order['sales_id']
                                                    ) ?>"
                                                >

                                                    View

                                                </a>

                                            </td>


                                        </tr>

                                    <?php endforeach; ?>

                                </tbody>

                            </table>

                        </div>


                    <?php else: ?>


                        <!-- Empty Orders -->

                        <div class="account-empty">

                            <i class="fas fa-shopping-bag"></i>

                            <h4>No Orders Yet</h4>

                            <p>
                                আপনি এখনো কোনো অর্ডার করেননি।
                                আপনার পছন্দের পণ্যটি খুঁজে নিন।
                            </p>

                            <a
                                href="<?= base_url('/') ?>"
                                class="account-shop-btn"
                            >

                                Start Shopping

                                <i class="fas fa-arrow-right"></i>

                            </a>

                        </div>


                    <?php endif; ?>

                </section>



<!-------------Address section---------------->

                <section id="addresses" class="account-section">
    <h3>My Addresses</h3>

    <div class="address-card">
        <h4>Default Delivery Address</h4>

        <p>
            <?= esc($customer['customer_name'] ?? '') ?>
        </p>

        <p>
            <?= esc($customer['phone'] ?? '') ?>
        </p>

        <p>
            <?= esc($customer['address'] ?? '') ?>
        </p>

        <p>
            <?= esc($customer['city'] ?? '') ?>
            <?= esc($customer['postcode'] ?? '') ?>
        </p>
    </div>
                </section>


                <!-- =================================
                     QUICK ACCESS
                ================================== -->

                <section class="account-card">

                    <div class="account-card-header">

                        <h3>Quick Access</h3>

                    </div>


                    <div class="account-quick-links">


                        <!-- Profile -->

                        <a
                            href="<?= site_url('shop/profile') ?>"
                            class="account-quick-link"
                        >

                            <span class="quick-icon">

                                <i class="fas fa-user"></i>

                            </span>

                            <span>

                                <strong>My Profile</strong>

                                <small>Personal information</small>

                            </span>

                        </a>


                        <!-- Addresses -->

                        <a
                            href="#addresses"
                            class="account-quick-link"
                        >

                            <span class="quick-icon">

                                <i class="fas fa-map-marker-alt"></i>

                            </span>

                            <span>

                                <strong>My Addresses</strong>

                                <small>Delivery address management</small>

                            </span>

                        </a>


                        <!-- Orders -->

                        <a
                            href="#orders"
                            class="account-quick-link"
                        >

                            <span class="quick-icon">

                                <i class="fas fa-box"></i>

                            </span>

                            <span>

                                <strong>My Orders</strong>

                                <small>View your order history</small>

                            </span>

                        </a>


                        <!-- Security -->

                        <a
                            href="#security"
                            class="account-quick-link"
                        >

                            <span class="quick-icon">

                                <i class="fas fa-lock"></i>

                            </span>

                            <span>

                                <strong>Account Security</strong>

                                <small>Login and verification</small>

                            </span>

                        </a>


                    </div>

                </section>


            </main>

        </div>

    </div>

</div>


<?= $this->endSection() ?>
