<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notes - Home</title>
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f9fafb;
            color: #1f2937;
        }

        /* Navbar */
        nav {
            background: #ffffff;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        nav h1 {
            font-size: 1.5rem;
            font-weight: bold;
            color: #2563eb;
        }

        nav a {
            background: #2563eb;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            font-size: 0.875rem;
            text-decoration: none;
            transition: background 0.2s;
        }

        nav a:hover {
            background: #1e40af;
        }

        /* Hero Section */
        .hero {
            background: linear-gradient(90deg, #2563eb, #4f46e5);
            color: white;
            text-align: center;
            padding: 5rem 1.5rem;
        }

        .hero h2 {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 1rem;
        }

        .hero p {
            font-size: 1.125rem;
            color: #e0e7ff;
            margin-bottom: 2rem;
        }

        .hero a {
            display: inline-block;
            background: white;
            color: #2563eb;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            font-weight: 600;
            text-decoration: none;
            transition: background 0.2s;
        }

        .hero a:hover {
            background: #f3f4f6;
        }

        /* Features Section */
        .features {
            background: #f9fafb;
            padding: 4rem 1.5rem;
            display: grid;
            gap: 2rem;
            max-width: 1100px;
            margin: auto;
        }

        @media (min-width: 768px) {
            .features {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        .feature-box {
            background: white;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
            transition: transform 0.2s, box-shadow 0.2s;
            text-align: center;
        }

        .feature-box:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
        }

        .feature-box h3 {
            font-size: 1.25rem;
            margin-bottom: 0.75rem;
        }

        .feature-box p {
            font-size: 0.95rem;
            color: #4b5563;
        }

        /* Footer */
        footer {
            background: #ffffff;
            border-top: 1px solid #e5e7eb;
            padding: 1.5rem;
            text-align: center;
            color: #6b7280;
            font-size: 0.9rem;
        }
    </style>
</head>
<?php
$user = Auth::User();
?>

<body>

    <nav>
        <h1>Notes</h1>
        <div>
            @if ($user)
                <a href="{{ route('user-logout') }}">Logout</a>
            @else
                <a href="{{ route('user-login') }}">Login</a>
            @endif
        </div>
    </nav>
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
    <section class="hero">
        <h2>Welcome to Your Notes</h2>
        <p>Organize your thoughts, tasks, and ideas all in one place.</p>

        @if ($user)
            <a href="{{ route('note-create')}}">➕ Create Notes</a>
              <a href="{{ route('note-index') }}">
                📒 View All Notes
            </a>
        @else
            <a href="{{ route('user-login') }}">➕ Create Notes</a>
        @endif
    </section>

    <section class="features">
        <div class="feature-box">
            <h3>📝 Easy Notes</h3>
            <p>Quickly create, edit, and organize your notes with a simple interface.</p>
        </div>
        <div class="feature-box">
            <h3>🔒 Secure</h3>
            <p>All your notes are safe and private, accessible only after login.</p>
        </div>
        <div class="feature-box">
            <h3>📱 Accessible</h3>
            <p>Access your notes anytime, anywhere on any device.</p>
        </div>
    </section>

    <footer>
        <p>&copy; 2025 Notes. All rights reserved.</p>
    </footer>

</body>

</html>
