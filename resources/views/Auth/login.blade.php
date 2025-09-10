<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Portal IDP KARYAWAN</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;

            /* Background image elegan */
            background: url("{{ asset('images/3.jpg') }}") no-repeat center center fixed;
            background-size: cover;
            position: relative;
        }
        /* Overlay gelap transparan */
        body::before {
            content: "";
            position: absolute;
            inset: 0;
            background: rgba(255, 255, 255, 0.62);
            backdrop-filter: blur(2px);
            z-index: 0;
        }
        .login-box {
            width: 380px;
            padding: 30px;
            background: rgba(255, 255, 255, 1);
            border-radius: 15px;
            box-shadow: 0px 6px 18px rgba(0,0,0,0.25);
            animation: fadeIn 1s ease-in-out;
            position: relative;
            z-index: 1;
        }
        .login-box img {
            display: block;
            margin: 0 auto 15px;
            width: 90px;
        }
        .login-box h3 {
            font-weight: 600;
            color: #3d4dc9;
        }
        .form-control {
            border-radius: 10px;
        }
        .btn-custom {
            background: #3d4dc9;
            color: #fff;
            font-weight: 600;
            border-radius: 10px;
            transition: 0.3s;
        }
        .btn-custom:hover {
            background: #2c38a5;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <div class="login-box">
        <!-- Logo perusahaan -->
        <img src="{{ asset('images/logo.png') }}" alt="Company Logo"> 
        
        <h3 class="text-center mb-3">Portal IDP KARYAWAN</h3>
        <p class="text-center text-muted">Sign in with your badge (ex : 5122023)</p>

        <form method="POST" action="{{ route('login.post') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" required autofocus>
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            @error('username')
                <p class="text-danger">{{ $message }}</p>
            @enderror
            <button type="submit" class="btn btn-custom w-100">SIGN IN</button>
        </form>
    </div>
</body>
</html>
