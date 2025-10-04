<?php include 'header.php'; ?>

<style>
    body {
        background: #0e0e0e;
        font-family: 'Poppins', sans-serif;
    }

    .payment-container {
        max-width: 500px;
        background: rgba(255, 255, 255, 0.03);
        backdrop-filter: blur(15px);
        border-radius: 16px;
        margin: 120px auto;
        padding: 30px;
        box-shadow: 0 0 25px rgba(0, 255, 255, 0.08);
        color: white;
    }

    .tab-buttons {
        display: flex;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 25px;
        flex-wrap: wrap;
    }

    .tab-btn {
        flex: 1 1 calc(50% - 10px);
        background: transparent;
        border: 2px solid #444;
        color: white;
        padding: 10px;
        border-radius: 8px;
        text-align: center;
        font-weight: 600;
        cursor: pointer;
        transition: 0.3s;
        position: relative;
        z-index: 1;
        overflow: hidden;
    }

    .tab-btn:hover {
        border-color: #00ffff;
        box-shadow: 0 0 12px #00ffff;
        background: rgba(0, 255, 255, 0.05);
    }

    .tab-btn.active {
        border-color: #00ffff;
        background: rgba(0, 255, 255, 0.08);
        box-shadow: 0 0 15px #00ffff;
    }

    .form-group {
        margin-bottom: 18px;
    }

    .form-control {
        width: 100%;
        padding: 12px;
        border: 1px solid #666;
        border-radius: 8px;
        background: rgba(255, 255, 255, 0.05);
        color: white;
        font-size: 14px;
        outline: none;
    }

    .form-control::placeholder {
        color: #aaa;
    }

    .pay-btn {
        width: 100%;
        padding: 14px;
        border: none;
        border-radius: 8px;
        background: linear-gradient(90deg, #00ffff, #1e90ff, #7f00ff);
        color: white;
        font-size: 16px;
        font-weight: bold;
        letter-spacing: 1px;
        cursor: pointer;
        transition: 0.3s ease;
    }

    .pay-btn:hover {
        opacity: 0.9;
    }

    .payment-form {
        display: none;
    }

    .payment-form.active {
        display: block;
    }

    .qr-img {
        display: block;
        margin: 0 auto;
        max-width: 200px;
        border-radius: 12px;
        box-shadow: 0 0 15px rgba(0, 255, 255, 0.3);
    }

    @media(max-width: 500px) {
        .tab-btn {
            width: 100%;
            flex: 1 1 100%;
        }
    }
</style>

<div class="payment-container">
    <div class="tab-buttons">
        <button class="tab-btn active" onclick="switchTab('card')">Card</button>
        <button class="tab-btn" onclick="switchTab('ach')">ACH</button>
        <button class="tab-btn" onclick="switchTab('sepa')">SEPA</button>
        <button class="tab-btn" onclick="switchTab('google')">Google Pay</button>
        <button class="tab-btn" onclick="switchTab('apple')">Apple Pay</button>
    </div>

    <!-- Card Payment Form -->
    <div class="payment-form active" id="card">
        <div class="form-group"><input type="text" class="form-control" placeholder="1234 5678 9012 3456"></div>
        <div class="form-group"><input type="text" class="form-control" placeholder="MM/YY"></div>
        <div class="form-group"><input type="text" class="form-control" placeholder="123"></div>
        <div class="form-group"><input type="text" class="form-control" placeholder="Full name on card"></div>
        <button class="pay-btn">Pay with Card</button>
    </div>

    <!-- ACH Form -->
    <div class="payment-form" id="ach">
        <div class="form-group"><input type="text" class="form-control" placeholder="Bank Account Number"></div>
        <div class="form-group"><input type="text" class="form-control" placeholder="Routing Number"></div>
        <div class="form-group"><input type="text" class="form-control" placeholder="Account Holder Name"></div>
        <button class="pay-btn">Pay with ACH</button>
    </div>

    <!-- SEPA Form -->
    <div class="payment-form" id="sepa">
        <div class="form-group"><input type="text" class="form-control" placeholder="IBAN"></div>
        <div class="form-group"><input type="text" class="form-control" placeholder="Account Holder Name"></div>
        <button class="pay-btn">Pay with SEPA</button>
    </div>

    <!-- Google Pay QR -->
    <div class="payment-form" id="google">
        <p class="text-center mb-3">Scan QR to pay with Google Pay</p>
        <img src="img/AI Tools/Pyement QR.png" alt="Google Pay QR" class="qr-img">
    </div>

    <!-- Apple Pay QR -->
    <div class="payment-form" id="apple">
        <p class="text-center mb-3">Scan QR to pay with Apple Pay</p>
        <img src="img/AI Tools/Pyement QR.png" alt="Apple Pay QR" class="qr-img">
    </div>
</div>

<script>
    function switchTab(tabId) {
        document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
        document.querySelectorAll('.payment-form').forEach(form => form.classList.remove('active'));

        document.getElementById(tabId).classList.add('active');

        const tabButton = [...document.querySelectorAll('.tab-btn')]
            .find(btn => btn.innerText.toLowerCase().includes(tabId));
        if (tabButton) tabButton.classList.add('active');
    }
</script>

<?php include 'footer.php'; ?>
