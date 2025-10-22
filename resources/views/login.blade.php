<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login ke Peta</title>
    @vite(['resources/css/app.css'])
    
    <style>
        body { display: grid; place-items: center; min-height: 100vh; background-color: #f3f4f6; }
        .login-card { background: white; padding: 2rem; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 1rem; }
        .form-group label { display: block; margin-bottom: 0.5rem; }
        .form-group input { width: 300px; padding: 0.5rem; border: 1px solid #ddd; border-radius: 4px; }
        .error { color: red; margin-bottom: 1rem; font-size: 0.9rem; }
        button { width: 100%; padding: 0.75rem; background-color: #3b82f6; color: white; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background-color: #2563eb; }
        button:disabled { background-color: #9ca3af; }
    </style>
</head>
<body>

    <div class="login-card">
        <h2>Login</h2>
        
        <div id="error-message" class="error"></div>

        <form id="login-form">
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required value="johndoe@example.com">
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required value="password">
            </div>
            <button type="submit" id="login-button">Login</button>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const loginForm = document.getElementById('login-form');
            const loginButton = document.getElementById('login-button');
            const errorMessage = document.getElementById('error-message');

            loginForm.addEventListener('submit', function (event) {
                // Hentikan pengiriman form HTML standar
                event.preventDefault();

                // Tampilkan status loading
                loginButton.disabled = true;
                loginButton.textContent = 'Loading...';
                errorMessage.textContent = '';

                // Ambil data dari form
                const email = document.getElementById('email').value;
                const password = document.getElementById('password').value;

                // Panggil API Login Anda
                // Pastikan port :8080 sudah benar
                fetch('http://localhost:8080/api/login', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        email: email,
                        password: password,
                    })
                })
                .then(response => response.json())
                .then(data => {
                    // Cek jika API mengembalikan token (berhasil)
                    if (data.token) {
                        // SUKSES!
                        // 1. Simpan token ke localStorage browser
                        localStorage.setItem('api_token', data.token);

                        // 2. Arahkan (redirect) ke halaman /map
                        window.location.href = '/map';
                        
                    } else {
                        // GAGAL!
                        // Tampilkan pesan error dari API
                        let errorMsg = 'Login gagal. Silakan coba lagi.';
                        if (data.message) {
                             // Error umum (cth: validation exception)
                            errorMsg = data.message;
                        }
                        if (data.errors && data.errors.email) {
                            // Error spesifik dari validasi
                            errorMsg = data.errors.email[0];
                        }
                        errorMessage.textContent = errorMsg;
                        loginButton.disabled = false;
                        loginButton.textContent = 'Login';
                    }
                })
                .catch(error => {
                    // Tangani error jaringan (misal: server mati)
                    console.error('Network error:', error);
                    errorMessage.textContent = 'Tidak dapat terhubung ke server.';
                    loginButton.disabled = false;
                    loginButton.textContent = 'Login';
                });
            });
        });
    </script>
</body>
</html>