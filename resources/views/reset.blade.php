<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - Notes</title>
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
            max-width: 420px;
            padding: 2rem;
            border-radius: 1rem;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .title {
            text-align: center;
            font-size: 1.75rem;
            font-weight: 700;
            color: #2563eb;
            margin-bottom: 0.5rem;
        }

        .subtitle {
            text-align: center;
            font-size: 0.9rem;
            color: #6b7280;
            margin-bottom: 1.5rem;
        }

        .alert {
            padding: 0.75rem 1rem;
            border-radius: 0.5rem;
            margin-bottom: 1rem;
            font-size: 0.9rem;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
        }

        .alert-danger {
            background: #fee2e2;
            color: #991b1b;
        }

        label {
            font-size: 0.85rem;
            font-weight: 600;
            color: #374151;
        }

        input {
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

        .text-danger {
            font-size: 0.8rem;
            color: #dc2626;
            display: block;
            margin-top: -0.5rem;
            margin-bottom: 0.75rem;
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

        .back-login {
            margin-top: 1.5rem;
            text-align: center;
            font-size: 0.9rem;
            color: #6b7280;
        }

        .back-login a {
            color: #2563eb;
            font-weight: 600;
            text-decoration: none;
        }

        .back-login a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1 class="title">Notes</h1>
        <p class="subtitle">Reset your password</p>
        @if (Session::has('flash_success'))
            <div class="alert alert-success">
                {{ Session::get('flash_success') }}
            </div>
        @endif
        @if (Session::has('flash_error'))
            <div class="alert alert-danger">
                {{ Session::get('flash_error') }}
            </div>
        @endif
        <form action="{{ url('update-password') }}" method="post" id="resetForm">
            @csrf
            <input type="hidden" name="token" value="{{ Request::get('token') }}" />
            <div>
                <label for="email">Email</label>
                <input type="email" name="email" value="{{ Request::get('email') }}" readonly>
            </div>
            @error('email')
                <span class="text-danger">{{ $message }}</span>
            @enderror
            <div>
                <label for="password">New Password</label>
                <input type="password" name="password" placeholder="Enter new password">
            </div>
            @error('password')
                <span class="text-danger">{{ $message }}</span>
            @enderror
            <div>
                <label for="password_confirmation">Confirm Password</label>
                <input type="password" name="password_confirmation" placeholder="Re-enter new password">
            </div>
            <button type="submit">Submit</button>
        </form>
        <p class="back-login">
            Remembered your password?
            <a href="{{ route('user-login') }}">Back to Login</a>
        </p>
    </div>
</body>

</html>
