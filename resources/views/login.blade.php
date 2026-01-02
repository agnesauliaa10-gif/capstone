<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Academic Portal</title>
    <link rel="stylesheet" href="{{ asset('css/custom-login.css') }}">
</head>
<body>
    <div class="login-container">
        <!-- Left Panel: Branding -->
        <div class="left-panel">
            <div class="logo-container">
                <div class="logo-icon">
                    <!-- Graduation Cap SVG -->
                    <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 3L1 9L12 15L21 10.09V17H23V9M5 13.18V17.18L12 21L19 17.18V13.18L12 17L5 13.18Z" />
                    </svg>
                </div>
            </div>
            
            <h1 class="title">Layanan Administrasi Akademik<br>Fakultas Rekayasa Industri</h1>
            
            <h2 class="subtitle">Gunakan Akun SSO untuk Sign In</h2>
            
            <div class="contact-info">
                <div class="contact-item">
                    <!-- Pin Icon -->
                    <svg viewBox="0 0 24 24">
                        <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
                    </svg>
                    <span>Ruangan : TULT-0105</span>
                </div>
                <div class="contact-item">
                    <!-- Phone Icon -->
                    <svg viewBox="0 0 24 24">
                        <path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/>
                    </svg>
                    <span>Whatsapp : 08xxxxx</span>
                </div>
            </div>
        </div>

        <!-- Right Panel: Login Form -->
        <div class="right-panel">
            <div class="form-header">
                <h2>Sign In</h2>
                <p>Please sign in to your account</p>
            </div>

            <form action="#" method="POST">
                @csrf
                <div class="form-group">
                    <label class="form-label">
                        <!-- User Icon -->
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                            <circle cx="12" cy="7" r="4"></circle>
                        </svg>
                        Username
                    </label>
                    <input type="text" class="form-control" placeholder="example : username SSO">
                </div>

                <div class="form-group">
                    <label class="form-label">
                        <!-- Lock Icon -->
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                        </svg>
                        Password
                    </label>
                    <input type="password" class="form-control" placeholder="enter your password">
                </div>

                <div class="form-group">
                    <label class="form-label">Login as</label>
                    <select class="form-control">
                        <option>Select role</option>
                        <option>Student</option>
                        <option>Lecturer</option>
                        <option>Staff</option>
                    </select>
                </div>

                <a href="#" class="forgot-password">Forgot your password?</a>

                <button type="submit" class="btn-submit">Sign In</button>
            </form>
        </div>
    </div>
</body>
</html>
