<style>
    body {
        margin: 0;
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        font-family: 'Poppins', sans-serif;
       background: linear-gradient(135deg, #858383 0%, #a8e6f1 30%, #46b8da 70%, #2094b3 100%) no-repeat center center fixed !important;
    }

    .login-card {
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(15px);
        -webkit-backdrop-filter: blur(15px);
        border-radius: 20px;
        padding: 45px 35px;
        width: 100%;
        max-width: 380px;
        border: 1px solid rgba(255, 255, 255, 0.25);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
        color: white;
        text-align: center;
        animation: fadeIn 0.8s ease-in-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    h2 {
        margin-bottom: 30px;
        font-weight: 600;
        letter-spacing: 1px;
    }

    .form-group {
        margin-bottom: 22px;
        text-align: left;
    }

    label {
        font-size: 14px;
        opacity: 0.9;
    }

    input {
        width: 100%;
        padding: 12px;
        margin-top: 6px;
        border-radius: 10px;
        border: none;
        outline: none;
        font-size: 14px;
        background: rgba(255, 255, 255, 0.25);
        color: black;
    }

    input::placeholder {
        color: rgba(255, 255, 255, 0.7);
    }

    input:focus {
        box-shadow: 0 0 0 2px rgba(255,255,255,0.4);
    }

    button {
        width: 100%;
        padding: 13px;
        border-radius: 12px;
        border: none;
        font-size: 16px;
        font-weight: 600;
        background: white;
        color: #5a4fcf;
        cursor: pointer;
        transition: 0.3s ease;
    }

    button:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }

    button:disabled {
        background: rgba(255,255,255,0.4);
        cursor: not-allowed;
        color: #eee;
    }

    .error-msg {
        color: #ffdddd;
        background: rgba(255, 0, 0, 0.2);
        padding: 8px;
        border-radius: 8px;
        margin-bottom: 15px;
        font-size: 14px;
    }
    /* ==========================================
   MOBILE RESPONSIVE DESIGN
========================================== */

@media (max-width: 768px) {

    body {
        padding: 20px;
        align-items: flex-start; /* Prevent vertical cut on small screens */
    }

    .login-card {
        max-width: 100%;
        padding: 30px 20px;
        border-radius: 18px;
    }

    h2 {
        font-size: 20px;
        margin-bottom: 20px;
    }

    .form-group {
        margin-bottom: 18px;
    }

    label {
        font-size: 13px;
    }

    input {
        padding: 10px;
        font-size: 14px;
    }

    button {
        padding: 12px;
        font-size: 15px;
    }

    /* Disable hover lift on touch */
    button:hover {
        transform: none;
        box-shadow: none;
    }
}


/* EXTRA SMALL DEVICES */
@media (max-width: 480px) {

    .login-card {
        padding: 25px 15px;
    }

    h2 {
        font-size: 18px;
    }

    input {
        font-size: 13px;
    }

    button {
        font-size: 14px;
        padding: 11px;
    }
}

</style>
<div class="login-card">
    <h2>Login</h2>
    
    @if(session('error'))
        <div class="error-msg">{{ session('error') }}</div>
    @endif

    <form action="/login" method="POST">
        @csrf
        <div class="form-group">
            <label>Email Address</label>
            <input type="email" name="email" placeholder="Enter your email" required>
        </div>

        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" placeholder="Enter your password" required>
        </div>

        <button type="submit" id="loginBtn" disabled>Login Now</button>
    </form>
</div>


<script>
    const email = document.querySelector('input[name="email"]');
    const password = document.querySelector('input[name="password"]');
    const button = document.getElementById('loginBtn');

    function toggleButton() {
        if (email.value.trim() !== "" && password.value.trim() !== "") {
            button.disabled = false;
        } else {
            button.disabled = true;
        }
    }

    email.addEventListener('input', toggleButton);
    password.addEventListener('input', toggleButton);
</script>