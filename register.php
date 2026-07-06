<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | EXOS</title>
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

        .register-shell {
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 48px 18px;
        }

        .register-panel {
            width: min(1060px, 100%);
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1.08fr 0.92fr;
            background: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 28px 80px rgba(33, 55, 49, 0.16);
        }

        .register-visual {
            position: relative;
            min-height: 640px;
            background: var(--exos-green);
            isolation: isolate;
        }

        .register-visual img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .register-visual::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(36, 61, 53, 0.06), rgba(36, 61, 53, 0.42));
            z-index: 1;
        }

        .visual-copy {
            position: absolute;
            left: 32px;
            right: 32px;
            bottom: 30px;
            z-index: 2;
            color: #ffffff;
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
        }

        .brand-mark span {
            color: var(--exos-yellow);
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

        .register-form-wrap {
            padding: 54px 58px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .register-kicker {
            color: var(--exos-yellow);
            font-size: 13px;
            font-weight: 800;
            text-transform: uppercase;
            margin-bottom: 10px;
        }

        .register-form-wrap h1 {
            color: var(--exos-ink);
            font-size: 32px;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .register-subtitle {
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

        .password-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }

        .remember-line {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 18px 0 24px;
            color: var(--exos-muted);
            font-size: 13px;
        }

        .remember-line input {
            width: 18px;
            height: 18px;
            accent-color: var(--exos-yellow);
        }

        .register-btn {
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

        .register-btn:hover {
            background: var(--exos-green);
            transform: translateY(-1px);
        }

        .login-text {
            text-align: center;
            margin-top: 26px;
            color: var(--exos-muted);
            font-size: 13px;
        }

        .login-text a {
            color: var(--exos-green);
            font-weight: 800;
            text-decoration: none;
        }

        .login-text a:hover {
            color: var(--exos-yellow);
        }

        @media (max-width: 900px) {
            .register-panel {
                grid-template-columns: 1fr;
            }

            .register-visual {
                min-height: 320px;
            }

            .register-form-wrap {
                padding: 38px 28px;
            }
        }

        @media (max-width: 560px) {
            .register-shell {
                padding: 18px 12px;
            }

            .password-row {
                grid-template-columns: 1fr;
            }

            .register-form-wrap h1 {
                font-size: 28px;
            }
        }
    </style>
</head>

<body>
    <main class="register-shell">
        <section class="register-panel">
            <div class="register-visual">
                <div class="brand-mark">EXOS<span>.</span></div>
                <img src="images/img-grid-1.jpg" alt="Modern furniture setup">
                <div class="visual-copy">
                    <h2>Bring comfort into every corner.</h2>
                    <p>Create your account to save products, build your cart, and order furniture made for a calmer home.</p>
                </div>
            </div>

            <div class="register-form-wrap">
                <div class="register-kicker">Welcome to EXOS</div>
                <h1>Create your account</h1>
                <p class="register-subtitle">Join us and start exploring modern furniture for your space.</p>

                <form action="registration.php" onsubmit="return check_val();" method="post" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label" for="username">Full Name</label>
                        <input type="text" id="username" class="form-control" placeholder="Enter your name" name="name">
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="email">Email</label>
                        <input type="email" id="email" class="form-control" placeholder="Enter your email" name="email">
                    </div>

                    <div class="password-row">
                        <div class="mb-3">
                            <label class="form-label" for="Password">Password</label>
                            <input type="password" id="Password" class="form-control" placeholder="Password" name="password">
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="cPassword">Confirm</label>
                            <input type="password" id="cPassword" class="form-control" placeholder="Confirm password" name="confirmpassword">
                        </div>
                    </div>

                    <label class="remember-line">
                        <input type="checkbox" checked>
                        <span>Remember me for 30 days</span>
                    </label>

                    <button type="submit" class="register-btn" name="submit" value="register">
                        <span>Sign Up</span>
                        <span>-></span>
                    </button>
                </form>

                <p class="login-text">Already have an account? <a href="login.php">Login here</a></p>
            </div>
        </section>
    </main>

    <script>
        function check_val() {
            let username = document.getElementById('username').value.trim();
            let Email = document.getElementById('email').value.trim();
            let Password = document.getElementById('Password').value;
            let cPassword = document.getElementById('cPassword').value;
            let mail_rgbx = /^([a-zA-Z0-9_.+-])+\@(([a-zA-Z0-9-])+\.)+([a-zA-Z0-9]{2,4})+$/;

            if (username == '') {
                alert('Enter your name');
                return false;
            }
            if (Email == '') {
                alert('Enter your email');
                return false;
            }
            if (!mail_rgbx.test(Email)) {
                alert('Enter a valid email');
                return false;
            }
            if (Password == '') {
                alert('Enter your password');
                return false;
            }
            if (cPassword == '') {
                alert('Enter your confirm password');
                return false;
            }
            if (Password !== cPassword) {
                alert('Password and confirm password do not match');
                return false;
            }

            return true;
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
