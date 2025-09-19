<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Notes</title>
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #2563eb, #4f46e5);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            color: #111827;
        }

        .container {
            background: #fff;
            width: 100%;
            max-width: 400px;
            padding: 2rem;
            border-radius: 1rem;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .title {
            text-align: center;
            font-size: 1.75rem;
            font-weight: 700;
            color: #2563eb;
        }

        .subtitle {
            text-align: center;
            font-size: 0.9rem;
            color: #6b7280;
            margin-bottom: 1.5rem;
        }

        label {
            font-size: 0.85rem;
            font-weight: 600;
            color: #374151;
        }

        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 0.75rem 1rem;
            margin-top: 0.5rem;
            margin-bottom: 1rem;
            border: 1px solid #d1d5db;
            border-radius: 0.5rem;
            font-size: 0.95rem;
            outline: none;
            transition: border 0.2s ease;
        }

        input:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.2);
        }

        .checkbox-group {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.25rem;
            font-size: 0.85rem;
        }

        .checkbox-group label {
            display: flex;
            align-items: center;
            cursor: pointer;
        }

        .checkbox-group input {
            margin-right: 0.4rem;
        }

        .checkbox-group a {
            color: #2563eb;
            text-decoration: none;
        }

        .checkbox-group a:hover {
            text-decoration: underline;
        }

        button {
            width: 100%;
            padding: 0.9rem;
            background: #2563eb;
            border: none;
            border-radius: 0.5rem;
            color: white;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s ease;
        }

        button:hover {
            background: #1d4ed8;
        }

        .register {
            margin-top: 1.5rem;
            text-align: center;
            font-size: 0.9rem;
            color: #6b7280;
        }

        .register a {
            color: #2563eb;
            font-weight: 600;
            text-decoration: none;
        }

        .register a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1 class="title">Notes</h1>
        <p class="subtitle">Login to manage your notes</p>
        @if (Session::has('flash_success'))
            <div class="alert alert-success">
                {{-- <button type="button" class="close" data-dismiss="alert">×</button> --}}
                {{ Session::get('flash_success') }}
            </div>
        @endif
        @if (Session::has('flash_error'))
            <div class="alert alert-danger m-2">
                {{-- <button type="button" class="close" data-dismiss="alert">×</button> --}}
                {{ Session::get('flash_error') }}
            </div>
        @endif
        <form method="POST" action="{{ route('user-login') }}" enctype="multipart/form-data">
            @csrf
            <div>
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required autofocus>
                @error('email')
                    <span role="alert" style="color: red">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
            <div>
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
                @error('password')
                    <span role="alert" style="color: red">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
            <div class="checkbox-group">
                <label>
                    <input type="checkbox" name="remember"> Remember me
                </label>
                <a href="{{route('forget-password')}}">Forgot Password?</a>
            </div>
            <button type="submit">Sign In</button>
        </form>
        <p class="register">
            Don’t have an account?
            <a href="{{ route('user-register') }}">Register</a>
        </p>
    </div>
</body>

</html>
