<style>
    /* Background and Centering */
    body { 
        background-color: #cfe0fa; 
        margin: 0;
        font-family: 'Segoe UI', sans-serif;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
    }

    .login-card {
        background: white;
        padding: 40px;
        border-radius: 15px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        width: 100%;
        max-width: 350px;
        text-align: center;
    }

    h2 { color: #333; margin-bottom: 25px; }

    /* Inputs stack one below another */
    .form-group {
        margin-bottom: 20px;
        text-align: left;
    }

    input {
        width: 100%;
        padding: 12px;
        margin-top: 5px;
        border: 1px solid #ddd;
        border-radius: 8px;
        box-sizing: border-box; /* Important for width */
    }

    button {
        width: 100%;
        padding: 12px;
        background-color: #4CAF50;
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 16px;
        cursor: pointer;
        transition: background 0.3s;
    }
    button:disabled {
    background-color: #bdbdbd;
    cursor: not-allowed;
    opacity: 0.7;
}
    button:hover { background-color: #45a049; }

    .error-msg { color: #f44336; font-size: 14px; margin-bottom: 15px; }
</style>

<div class="login-card">
    <h2>Admin Login</h2>
    
    @if(session('error'))
        <div class="error-msg">{{ session('error') }}</div>
    @endif

    <form action="/admin/login" method="POST">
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