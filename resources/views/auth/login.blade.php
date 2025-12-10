<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(to bottom, #6a1b9a, #9c27b0, #ce93d8);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background-size: cover;
            background-position: center;
            position: relative;
        }

        .bg-stars {
            position: absolute;
            width: 100%;
            height: 100%;
            background: url('https://i.imgur.com/Vz81GEl.png'); /* texture stars */
            opacity: .25;
            top: 0;
            left: 0;
        }

        .login-card {
            width: 380px;
            padding: 40px 35px;
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.15);
            border-radius: 18px;
            border: 1px solid rgba(255, 255, 255, 0.25);
            box-shadow: 0 10px 25px rgba(0,0,0,0.3);
            z-index: 10;
            color: white;
        }

        .login-card h2 {
            text-align: center;
            font-weight: 600;
            margin-bottom: 25px;
        }

        .input-group {
            position: relative;
            margin-bottom: 20px;
        }

        .input-group input {
            width: 100%;
            padding: 12px 45px 12px 20px;
            border-radius: 25px;
            border: none;
            outline: none;
            background: rgba(255, 255, 255, 0.25);
            color: #fff;
        }

        .input-group input::placeholder {
            color: #f0e6ff;
        }

        .input-group i {
            position: absolute;
            right: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: #fff;
        }

        .options {
            display: flex;
            justify-content: space-between;
            font-size: 13px;
            margin-bottom: 15px;
        }

        .options a {
            color: #fff;
            text-decoration: underline;
        }

        .login-btn {
            width: 100%;
            padding: 12px;
            border-radius: 25px;
            background: #fff;
            border: none;
            color: #5a2e83;
            font-weight: 600;
            cursor: pointer;
            margin-top: 10px;
        }

        .register-text {
            font-size: 13px;
            text-align: center;
            margin-top: 15px;
        }

        .register-text a {
            color: #fff;
            font-weight: 500;
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <div class="bg-stars"></div>

    <div class="login-card">

        <h2>Login</h2>

        <!-- FORM -->
        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Username -->
            <div class="input-group">
                <input type="text" name="email" placeholder="Email" required>
                <i class="fa-solid fa-user"></i>
            </div>

            <!-- Password -->
            <div class="input-group">
                <input type="password" name="password" placeholder="Password" required>
                <i class="fa-solid fa-lock"></i>
            </div>

            <div class="options">
                <label>
                    <input type="checkbox" name="remember"> Remember me
                </label>

                <a href="{{ route('password.request') }}">Forgot password?</a>
            </div>

            <button class="login-btn">Login</button>

            <div class="register-text">
                Don’t have an account? <a href="{{ route('register') }}">Register</a>
            </div>
        </form>

    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/js/all.min.js"></script>

</body>
</html>
