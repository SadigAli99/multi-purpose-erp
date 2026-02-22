<!DOCTYPE html>
<html lang="az">

<head>
    <meta charset="UTF-8">
    <title>Daxil ol - Admin Panel</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">
    <style>
        /* Login Page Specific Styles */
        .login-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 20px;
        }

        .login-container {
            width: 100%;
            max-width: 420px;
        }

        .login-card {
            background: var(--bg-white);
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
            overflow: hidden;
        }

        .login-header {
            text-align: center;
            padding: 32px 32px 0;
        }

        .login-logo {
            width: 56px;
            height: 56px;
            background: linear-gradient(135deg, #6b4eff, #8f7bff);
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
        }

        .login-logo i,
        .login-logo svg {
            width: 28px;
            height: 28px;
            color: #fff;
        }

        .login-title {
            font-size: 24px;
            font-weight: 700;
            color: var(--text-main);
            margin-bottom: 8px;
        }

        .login-subtitle {
            font-size: 14px;
            color: var(--text-muted);
        }

        .login-body {
            padding: 32px;
        }

        .login-form .form-group {
            margin-bottom: 20px;
        }

        .login-form .form-label {
            font-weight: 500;
        }

        .login-options {
            margin-bottom: 24px;
        }

        .login-btn {
            width: 100%;
            padding: 14px;
            font-size: 15px;
            font-weight: 600;
        }

        /* Alert in login */
        .login-alert {
            display: none;
            margin-bottom: 20px;
        }

        .login-alert.show {
            display: flex;
        }
    </style>
    <script src="https://unpkg.com/lucide@latest"></script>
</head>

<body>

    <div class="login-page">
        <div class="login-container">

            <div class="login-card">

                <!-- Header -->
                <div class="login-header">
                    <div class="login-logo">
                        <i data-lucide="layout-dashboard"></i>
                    </div>
                    <h1 class="login-title">Xoş gəldiniz!</h1>
                    <p class="login-subtitle">Davam etmək üçün hesabınıza daxil olun</p>
                </div>

                <!-- Body -->
                <div class="login-body">

                    <!-- Error Alert -->
                    <div class="alert alert-danger login-alert" id="errorAlert">
                        <i data-lucide="alert-circle"></i>
                        <span class="loginAlertText"></span>
                    </div>

                    <div class="alert alert-success login-alert" id="successAlert">
                        <i data-lucide="check-circle"></i>
                        <span class="loginAlertText"></span>
                    </div>

                    <!-- Login Form -->
                    <form class="login-form" id="loginForm">
                        @csrf
                        <!-- Email -->
                        <div class="form-group">
                            <label class="form-label">Email</label>
                            <div class="form-input-icon icon-left">
                                <span class="input-icon">
                                    <i data-lucide="mail"></i>
                                </span>
                                <input type="email" class="form-control" name="email"
                                    placeholder="admin@example.com" required>
                            </div>
                        </div>

                        <!-- Password -->
                        <div class="form-group">
                            <label class="form-label">Şifrə</label>
                            <div class="form-input-icon icon-left">
                                <span class="input-icon">
                                    <i data-lucide="lock"></i>
                                </span>
                                <input type="password" class="form-control" name="password" placeholder="••••••••"
                                    required>
                                <button type="button" class="input-icon-btn" data-toggle="password">
                                    <i data-lucide="eye"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Options -->
                        <div class="login-options">
                            <label class="form-check">
                                <input type="checkbox" name="remember">
                                <span class="check-box">
                                    <i data-lucide="check"></i>
                                </span>
                                <span class="check-label">Məni xatırla</span>
                            </label>
                        </div>

                        <!-- Submit -->
                        <button type="submit" class="btn btn-primary login-btn">
                            <i data-lucide="log-in"></i>
                            Daxil ol
                        </button>

                    </form>

                </div>

            </div>

        </div>
    </div>

    <script>
        // Init Lucide icons
        lucide.createIcons();

        // Password toggle
        document.querySelectorAll('[data-toggle="password"]').forEach(btn => {
            btn.addEventListener('click', function() {
                const wrap = this.closest('.form-input-icon');
                const input = wrap.querySelector('input');

                const isPassword = input.type === 'password';
                input.type = isPassword ? 'text' : 'password';

                // Update icon
                const icon = this.querySelector('i');
                icon.setAttribute('data-lucide', isPassword ? 'eye-off' : 'eye');
                lucide.createIcons();
            });
        });

        // Form submit
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const email = this.email.value;
            const password = this.password.value;
            const remember = this.remember.checked;
            const errorAlert = document.getElementById('errorAlert');
            const successAlert = document.getElementById('successAlert');

            fetch("/login", {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        '_token': document.querySelector('[name="_token"]').value,
                        'email': email,
                        'password': password,
                        'remember_me': remember
                    })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        errorAlert.classList.remove('show');
                        successAlert.classList.add('show');
                        successAlert.querySelector('.loginAlertText').innerText = data.message;
                        setTimeout(() => {
                            window.location.href = '/dashboard';
                        }, 1000);
                    } else {
                        errorAlert.classList.add('show');
                        errorAlert.querySelector('.loginAlertText').innerText = data.message;
                        errorAlert.style.animation = 'shake 0.5 ease';

                        setTimeout(() => {
                            errorAlert.style.animation = '';
                        });
                    }
                });
        });
    </script>

    <style>
        @keyframes shake {

            0%,
            100% {
                transform: translateX(0);
            }

            10%,
            30%,
            50%,
            70%,
            90% {
                transform: translateX(-5px);
            }

            20%,
            40%,
            60%,
            80% {
                transform: translateX(5px);
            }
        }
    </style>

</body>

</html>
