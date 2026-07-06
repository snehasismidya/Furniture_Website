<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | EXOS</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        :root {
            --exos-green: #3b5d50;
            --exos-green-dark: #243d35;
            --exos-yellow: #f9bf29;
            --exos-soft: #eff2f1;
            --exos-ink: #1f2d2a;
            --exos-muted: #6a7773;
        }

        body {
            min-height: 100vh;
            margin: 0;
            background:
                linear-gradient(120deg, rgba(59, 93, 80, 0.08), rgba(249, 191, 41, 0.12)),
                var(--exos-soft);
            color: var(--exos-ink);
            font-family: "Inter", Arial, sans-serif;
        }

        .login-shell {
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 48px 18px;
        }

        .login-panel {
            width: min(1060px, 100%);
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1.08fr 0.92fr;
            background: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 28px 80px rgba(33, 55, 49, 0.16);
        }

        .login-visual {
            position: relative;
            min-height: 610px;
            background: var(--exos-green);
            isolation: isolate;
        }

        .login-visual img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .login-visual::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(36, 61, 53, 0.06), rgba(36, 61, 53, 0.45));
            z-index: 1;
        }

        .brand-mark {
            position: absolute;
            top: 28px;
            left: 32px;
            z-index: 2;
            color: #ffffff;
            font-size: 28px;
            font-weight: 800;
            letter-spacing: 0;
            text-decoration: none;
        }

        .brand-mark span {
            color: var(--exos-yellow);
        }

        .visual-copy {
            position: absolute;
            left: 32px;
            right: 32px;
            bottom: 30px;
            z-index: 2;
            color: #ffffff;
        }

        .visual-copy h2 {
            margin: 0 0 10px;
            font-size: clamp(28px, 4vw, 46px);
            line-height: 1.05;
            font-weight: 800;
        }

        .visual-copy p {
            margin: 0;
            max-width: 430px;
            color: rgba(255, 255, 255, 0.86);
            font-size: 15px;
            line-height: 1.7;
        }

        .login-form-wrap {
            padding: 54px 58px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-kicker {
            color: var(--exos-yellow);
            font-size: 13px;
            font-weight: 800;
            text-transform: uppercase;
            margin-bottom: 10px;
        }

        .login-form-wrap h1 {
            color: var(--exos-ink);
            font-size: 32px;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .login-subtitle {
            color: var(--exos-muted);
            font-size: 14px;
            margin-bottom: 30px;
        }

        .form-label {
            color: var(--exos-ink);
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .form-control {
            min-height: 52px;
            border-radius: 999px;
            border: 1px solid #d9e1de;
            padding: 12px 20px;
            color: var(--exos-ink);
            background: #fbfcfc;
            box-shadow: none;
        }

        .form-control:focus {
            border-color: var(--exos-green);
            box-shadow: 0 0 0 4px rgba(59, 93, 80, 0.12);
            background: #ffffff;
        }

        .login-options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin: 18px 0 24px;
            color: var(--exos-muted);
            font-size: 13px;
        }

        .remember-line {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 0;
        }

        .remember-line input {
            width: 18px;
            height: 18px;
            accent-color: var(--exos-yellow);
        }

        .login-options a {
            color: var(--exos-green);
            font-weight: 800;
            text-decoration: none;
            white-space: nowrap;
        }

        .login-options a:hover {
            color: var(--exos-yellow);
        }

        .login-btn {
            width: 100%;
            min-height: 54px;
            border: 0;
            border-radius: 999px;
            background: var(--exos-green-dark);
            color: #ffffff;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            transition: transform 0.2s ease, background 0.2s ease, box-shadow 0.2s ease;
            box-shadow: 0 14px 30px rgba(36, 61, 53, 0.18);
        }

        .login-btn:hover {
            background: var(--exos-green);
            transform: translateY(-1px);
        }

        .signup-text {
            text-align: center;
            margin-top: 26px;
            color: var(--exos-muted);
            font-size: 13px;
        }

        .signup-text a {
            color: var(--exos-green);
            font-weight: 800;
            text-decoration: none;
        }

        .signup-text a:hover {
            color: var(--exos-yellow);
        }

        @media (max-width: 900px) {
            .login-panel {
                grid-template-columns: 1fr;
            }

            .login-visual {
                min-height: 320px;
            }

            .login-form-wrap {
                padding: 38px 28px;
            }
        }

        @media (max-width: 560px) {
            .login-shell {
                padding: 18px 12px;
            }

            .login-options {
                align-items: flex-start;
                flex-direction: column;
                gap: 12px;
            }

            .login-form-wrap h1 {
                font-size: 28px;
            }
        }
    </style>
</head>

<body>
    <main class="login-shell">
        <section class="login-panel">
            <div class="login-visual">
                <a class="brand-mark" href="index.php">EXOS<span>.</span></a>
                <img src="images/why-choose-us-img.jpg" alt="Comfortable modern furniture">
                <div class="visual-copy">
                    <h2>Welcome back to your home edit.</h2>
                    <p>Sign in to continue shopping, manage your cart, and keep your favorite furniture close.</p>
                </div>
            </div>

            <div class="login-form-wrap">
                <div class="login-kicker">Good to see you</div>
                <h1>Login to EXOS</h1>
                <p class="login-subtitle">Access your account and continue where you left off.</p>

                <form action="loginaction.php" method="POST">
                    <div class="mb-3">
                        <label class="form-label" for="email">Email</label>
                        <input type="email" id="email" class="form-control" placeholder="Enter your email" name="email" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="password">Password</label>
                        <input type="password" id="password" class="form-control" placeholder="Enter your password" name="password" required>
                    </div>

                    <div class="login-options">
                        <label class="remember-line">
                            <input type="checkbox" checked>
                            <span>Remember me</span>
                        </label>
                        <a href="register.php">Create account</a>
                    </div>

                    <button type="submit" class="login-btn" name="submit" value="LOGIN">
                        <span>Login</span>
                        <span>-></span>
                    </button>
                </form>

                <p class="signup-text">Don't have an account? <a href="register.php">Sign up here</a></p>
            </div>
        </section>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
