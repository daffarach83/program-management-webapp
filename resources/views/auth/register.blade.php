<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>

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
            background: url('https://i.imgur.com/Vz81GEl.png');
            opacity: .25;
            top: 0;
            left: 0;
        }

        .card {
            width: 400px;
            padding: 40px 35px;
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.15);
            border-radius: 18px;
            border: 1px solid rgba(255, 255, 255, 0.25);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
            z-index: 10;
            color: white;
        }

        .card h2 {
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
            padding: 12px 48px 12px 20px;
            border-radius: 25px;
            border: none;
            outline: none;
            background: rgba(255, 255, 255, 0.25);
            color: white;
        }

        .input-group input::placeholder {
            color: #f0e6ff;
        }

        .input-group i {
            position: absolute;
            right: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: white;
        }

        .register-btn {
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

        .login-text {
            font-size: 13px;
            text-align: center;
            margin-top: 15px;
        }

        .login-text a {
            color: #fff;
            text-decoration: underline;
            font-weight: 500;
        }
    </style>
</head>

<body>

    <div class="bg-stars"></div>

    <div class="card">

        <h2>Register</h2>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <!-- Name -->
            <div class="input-group">
                <input type="text" name="name" placeholder="Full Name" required>
                <i class="fa-solid fa-user"></i>
            </div>

            <!-- Email -->
            <div class="input-group">
                <input type="email" name="email" placeholder="Email Address" required>
                <i class="fa-solid fa-envelope"></i>
            </div>

            <!-- Password -->
            <div class="input-group">
                <input type="password" name="password" placeholder="Password" required>
                <i class="fa-solid fa-lock"></i>
            </div>

            <!-- Confirm Password -->
            <div class="input-group">
                <input type="password" name="password_confirmation" placeholder="Confirm Password" required>
                <i class="fa-solid fa-lock"></i>
            </div>

            <button class="register-btn">Register</button>

            <div class="login-text">
                Already have an account? <a href="{{ route('login') }}">Login</a>
            </div>

        </form>

    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/js/all.min.js"></script>

</body>
</html>
