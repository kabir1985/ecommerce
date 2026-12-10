
<?php
$this->extend('shoplayout');
$this->section('content');
?>

<div class="ghor-auth-wrapper">
    <div class="ghor-auth-card">

        <!-- HEADER -->
        <div class="text-center mb-4">
            <h2>ঘরসাজি</h2>
            <p>আপনার ঘর, আপনার পছন্দ</p>
            <h4>Welcome to GHOR SAJI</h4>
            <small class="text-muted">
                Sign in or create your account
            </small>
        </div>

        <!-- AUTH TABS -->
        <div class="auth-tabs">
            <button type="button" class="active" data-tab="mobile">
                <i class="fas fa-mobile-alt"></i> Mobile
            </button>

            <button type="button" data-tab="email">
                <i class="fas fa-envelope"></i> Email
            </button>
        </div>

        <!-- ================= MOBILE LOGIN ================= -->

        <div id="mobile" class="auth-panel">

            <form id="mobileLoginForm">
                <?= csrf_field() ?>

                <label>Mobile Number</label>

                <input
                    type="tel"
                    name="mobile"
                    class="form-control"
                    placeholder="01XXXXXXXXX"
                    maxlength="14"
                    autocomplete="tel"
                    required
                >

                <button type="submit" class="btn btn-dark w-100 mt-3">
                    Send OTP
                </button>
            </form>

            <form id="mobileVerifyForm" hidden>
                <?= csrf_field() ?>

                <div class="otp-heading">
                    <i class="fas fa-shield-alt"></i>
                    <h5>Verify Mobile Number</h5>
                    <p>আপনার মোবাইলে পাঠানো ৬ সংখ্যার OTP দিন।</p>
                </div>

                <label>Enter OTP</label>

                <input
                    type="text"
                    name="otp"
                    class="form-control otp-input"
                    placeholder="000000"
                    maxlength="6"
                    inputmode="numeric"
                    pattern="[0-9]{6}"
                    autocomplete="one-time-code"
                    required
                >

                <button type="submit" class="btn btn-dark w-100 mt-3">
                    Verify & Login
                </button>

                <button
                    type="button"
                    id="mobileResendBtn"
                    class="btn btn-outline-dark w-100 mt-2"
                    disabled
                >
                    Resend OTP (60s)
                </button>

                <button
                    type="button"
                    class="btn btn-link w-100 mt-2"
                    id="mobileChangeBtn"
                >
                    Change Mobile Number
                </button>
            </form>

        </div>

        <!-- ================= EMAIL LOGIN ================= -->

        <div id="email" class="auth-panel" hidden>

            <form id="emailLoginForm">
                <?= csrf_field() ?>

                <label>Email Address</label>

                <input
                    type="email"
                    name="email"
                    class="form-control"
                    placeholder="example@gmail.com"
                    autocomplete="email"
                    maxlength="150"
                    required
                >

                <button type="submit" class="btn btn-dark w-100 mt-3">
                    Send Email OTP
                </button>
            </form>

            <form id="emailVerifyForm" hidden>

                <?= csrf_field() ?>

                <div class="otp-heading">
                    <i class="fas fa-envelope-open-text"></i>
                    <h5>Verify Email Address</h5>
                    <p>আপনার Email-এ পাঠানো ৬ সংখ্যার OTP দিন।</p>
                </div>

                <label>Enter OTP</label>

                <input
                    type="text"
                    name="otp"
                    class="form-control otp-input"
                    placeholder="000000"
                    maxlength="6"
                    inputmode="numeric"
                    pattern="[0-9]{6}"
                    autocomplete="one-time-code"
                    required
                >

                <button type="submit" class="btn btn-dark w-100 mt-3">
                    Verify & Login
                </button>

                <button
                    type="button"
                    id="emailResendBtn"
                    class="btn btn-outline-dark w-100 mt-2"
                    disabled
                >
                    Resend OTP (60s)
                </button>

                <button
                    type="button"
                    class="btn btn-link w-100 mt-2"
                    id="emailChangeBtn"
                >
                    Change Email Address
                </button>

            </form>

        </div>

        <!-- GOOGLE / FACEBOOK -->
        <div class="social-divider">
            <span>OR CONTINUE WITH</span>
        </div>

        <div class="social-login">

            <button type="button" disabled title="Coming soon">
                <i class="fab fa-google"></i>
                Google
                <small>Coming soon</small>
            </button>

            <button type="button" disabled title="Coming soon">
                <i class="fab fa-facebook-f"></i>
                Facebook
                <small>Coming soon</small>
            </button>

        </div>

        <!-- MESSAGE -->
        <div
            id="authMessage"
            class="mt-3"
            role="status"
            aria-live="polite"
        ></div>

        <div class="auth-footer">
            By continuing, you agree to GHOR SAJI's
            Terms & Conditions and Privacy Policy.
        </div>

    </div>
</div>

<style>
.ghor-auth-wrapper {
    min-height: 75vh;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 35px 15px;
}

.ghor-auth-card {
    width: 100%;
    max-width: 440px;
    padding: 30px;
    border-radius: 16px;
    background: #fff;
    box-shadow: 0 5px 30px rgba(0,0,0,.08);
}

.ghor-auth-card h2 {
    font-weight: 800;
    color: #222;
}

.ghor-auth-card h4 {
    font-size: 19px;
    margin-top: 18px;
}

.auth-tabs {
    display: flex;
    gap: 8px;
    margin: 25px 0;
}

.auth-tabs button {
    flex: 1;
    border: 0;
    padding: 12px 5px;
    background: #f2f2f2;
    border-radius: 7px;
    font-size: 14px;
}

.auth-tabs button.active {
    background: #222;
    color: white;
}

.auth-panel label {
    display: block;
    font-size: 14px;
    font-weight: 600;
    margin-bottom: 7px;
}

.auth-panel input {
    min-height: 46px;
}

.auth-panel .btn {
    min-height: 46px;
}

.otp-input {
    text-align: center;
    font-size: 23px;
    letter-spacing: 9px;
    font-weight: 700;
}

.otp-heading {
    text-align: center;
    margin-bottom: 22px;
}

.otp-heading i {
    font-size: 30px;
    margin-bottom: 12px;
    color: #333;
}

.otp-heading h5 {
    font-weight: 700;
}

.otp-heading p {
    color: #777;
    font-size: 13px;
}

#authMessage {
    font-size: 14px;
    text-align: center;
}

.social-divider {
    display: flex;
    align-items: center;
    gap: 12px;
    margin: 25px 0 15px;
    color: #888;
    font-size: 11px;
    font-weight: 600;
}

.social-divider::before,
.social-divider::after {
    content: "";
    flex: 1;
    height: 1px;
    background: #eee;
}

.social-login {
    display: flex;
    gap: 10px;
}

.social-login button {
    flex: 1;
    min-height: 55px;
    border: 1px solid #ddd;
    background: #fafafa;
    border-radius: 8px;
    font-size: 13px;
    opacity: .65;
    cursor: not-allowed;
}

.social-login button i {
    margin-right: 5px;
}

.social-login small {
    display: block;
    font-size: 10px;
    color: #888;
}

.auth-footer {
    margin-top: 25px;
    padding-top: 15px;
    border-top: 1px solid #eee;
    text-align: center;
    font-size: 11px;
    color: #888;
}

@media(max-width:480px) {
    .ghor-auth-card {
        padding: 22px 18px;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const message = document.getElementById('authMessage');

    const csrfName = <?= json_encode(csrf_token()) ?>;

    const mobileSendUrl =
        <?= json_encode(site_url('shop/login/send-otp')) ?>;

    const mobileVerifyUrl =
        <?= json_encode(site_url('shop/login/verify-otp')) ?>;

    const emailSendUrl =
        <?= json_encode(site_url('shop/login/send-email-otp')) ?>;

    const emailVerifyUrl =
        <?= json_encode(site_url('shop/login/verify-email-otp')) ?>;

    let mobileTimer = null;
    let emailTimer = null;

    function showMessage(text, success = false) {
        message.textContent = text;
        message.style.color = success ? 'green' : 'red';
    }

    function updateCsrf(hash) {
        if (!hash) return;

        document.querySelectorAll(
            'input[name="' + csrfName + '"]'
        ).forEach(input => {
            input.value = hash;
        });
    }

    // Tab switching
    document.querySelectorAll('[data-tab]').forEach(button => {

        button.addEventListener('click', function () {

            document.querySelectorAll('[data-tab]')
                .forEach(btn => btn.classList.remove('active'));

            this.classList.add('active');

            document.querySelectorAll('.auth-panel')
                .forEach(panel => panel.hidden = true);

            document.getElementById(this.dataset.tab).hidden = false;

            message.textContent = '';
        });

    });

    // AJAX helper
    async function submitForm(form, url, callback) {

        const button = form.querySelector('button[type="submit"]');
        const oldText = button.textContent;

        button.disabled = true;
        button.textContent = 'Please wait...';

        message.textContent = '';

        try {

            const response = await fetch(url, {
                method: 'POST',
                body: new FormData(form),
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            const data = await response.json();

            updateCsrf(data.csrfHash);

            showMessage(
                data.message || 'Request failed',
                data.status === true
            );

            if (data.status) {

                if (data.redirect) {
                    window.location.href = data.redirect;
                    return;
                }

                if (callback) {
                    callback(data);
                }
            }

        } catch (error) {

            showMessage('Network error. আবার চেষ্টা করুন।');

        } finally {

            button.disabled = false;
            button.textContent = oldText;
        }
    }

    // Countdown
    function startCountdown(button, timerType) {

        let remaining = 60;

        button.disabled = true;
        button.textContent = 'Resend OTP (' + remaining + 's)';

        const timer = setInterval(function () {

            remaining--;

            if (remaining <= 0) {

                clearInterval(timer);

                button.disabled = false;
                button.textContent = 'Resend OTP';

                if (timerType === 'mobile') mobileTimer = null;
                if (timerType === 'email') emailTimer = null;

                return;
            }

            button.textContent = 'Resend OTP (' + remaining + 's)';

        }, 1000);

        if (timerType === 'mobile') mobileTimer = timer;
        if (timerType === 'email') emailTimer = timer;
    }

    // ================= MOBILE =================

    const mobileForm = document.getElementById('mobileLoginForm');
    const mobileVerify = document.getElementById('mobileVerifyForm');
    const mobileResend = document.getElementById('mobileResendBtn');

    mobileForm.addEventListener('submit', function (e) {

        e.preventDefault();

        submitForm(this, mobileSendUrl, function () {

            mobileForm.hidden = true;
            mobileVerify.hidden = false;

            mobileVerify.querySelector('[name="otp"]').focus();

            startCountdown(mobileResend, 'mobile');
        });
    });

    mobileVerify.addEventListener('submit', function (e) {

        e.preventDefault();

        submitForm(this, mobileVerifyUrl);
    });

    mobileResend.addEventListener('click', function () {

        submitForm(mobileForm, mobileSendUrl, function () {
            startCountdown(mobileResend, 'mobile');
        });
    });

    document.getElementById('mobileChangeBtn')
        .addEventListener('click', function () {

            if (mobileTimer) clearInterval(mobileTimer);

            mobileVerify.hidden = true;
            mobileForm.hidden = false;

            mobileResend.disabled = true;
            mobileResend.textContent = 'Resend OTP (60s)';

            mobileVerify.reset();
            message.textContent = '';
        });

    // ================= EMAIL =================

    const emailForm = document.getElementById('emailLoginForm');
    const emailVerify = document.getElementById('emailVerifyForm');
    const emailResend = document.getElementById('emailResendBtn');

    emailForm.addEventListener('submit', function (e) {

        e.preventDefault();

        submitForm(this, emailSendUrl, function () {

            emailForm.hidden = true;
            emailVerify.hidden = false;

            emailVerify.querySelector('[name="otp"]').focus();

            startCountdown(emailResend, 'email');
        });
    });

    emailVerify.addEventListener('submit', function (e) {

        e.preventDefault();

        submitForm(this, emailVerifyUrl);
    });

    emailResend.addEventListener('click', function () {

        submitForm(emailForm, emailSendUrl, function () {
            startCountdown(emailResend, 'email');
        });
    });

    document.getElementById('emailChangeBtn')
        .addEventListener('click', function () {

            if (emailTimer) clearInterval(emailTimer);

            emailVerify.hidden = true;
            emailForm.hidden = false;

            emailResend.disabled = true;
            emailResend.textContent = 'Resend OTP (60s)';

            emailVerify.reset();
            message.textContent = '';
        });

});
</script>

<?php $this->endSection(); ?>
