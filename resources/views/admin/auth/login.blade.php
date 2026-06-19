<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Login - SIMZO HARDWARE</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            margin: 0;
            display: grid;
            place-items: center;
            padding: 1.5rem;
            font-family: 'Inter', sans-serif;
            background:
                radial-gradient(circle at top left, rgba(226, 179, 71, 0.18), transparent 28%),
                linear-gradient(135deg, #10233f 0%, #17365d 55%, #10233f 100%);
        }

        .login-card {
            width: min(100%, 480px);
            background: rgba(255,255,255,0.97);
            border-radius: 2rem;
            padding: 2.25rem;
            box-shadow: 0 30px 80px rgba(15,23,42,0.3);
        }

        .login-mark {
            margin-bottom: 1rem;
        }

        .login-mark img {
            width: min(100%, 240px);
            height: auto;
        }

        .form-control {
            border-radius: 1rem;
            padding: 0.95rem 1rem;
        }

        .btn-login {
            width: 100%;
            border: none;
            border-radius: 999px;
            padding: 0.95rem 1.25rem;
            font-weight: 800;
            color: white;
            background: linear-gradient(135deg, #efc765, #d7a52f);
            box-shadow: 0 16px 30px rgba(215,165,47,0.28);
        }

        .btn-login:hover {
            background: linear-gradient(135deg, #e4ba52, #c49320);
            color: white;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="login-mark">
            <img src="{{ asset('simzo-logo.svg') }}" alt="SIMZO HARDWARE logo">
        </div>
        <div class="mb-4">
            <div class="text-uppercase text-secondary small fw-bold mb-2">Admin Login</div>
            <h1 class="h3 fw-bold mb-2">Login to Dashboard</h1>
            <p class="text-secondary mb-0">Manage categories, products, and prices from the SIMZO control center.</p>
        </div>

        <form method="POST" action="{{ route('admin.login.store') }}">
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label fw-semibold">Email address</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email', $loginEmail) }}"
                    class="form-control @error('email') is-invalid @enderror"
                    placeholder="{{ $loginEmail }}"
                    required
                    autofocus
                >
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label for="password" class="form-label fw-semibold">Password</label>
                <input
                    id="password"
                    type="password"
                    name="password"
                    class="form-control @error('password') is-invalid @enderror"
                    placeholder="Enter your password"
                    required
                >
                <div class="form-check mt-2">
                    <input class="form-check-input" type="checkbox" id="show-password">
                    <label class="form-check-label text-secondary small fw-semibold" for="show-password">Show password</label>
                </div>
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-login">Sign in</button>
        </form>
    </div>

    <script>
        document.getElementById('show-password')?.addEventListener('change', function () {
            const passwordInput = document.getElementById('password');

            if (passwordInput) {
                passwordInput.type = this.checked ? 'text' : 'password';
            }
        });
    </script>
</body>
</html>
