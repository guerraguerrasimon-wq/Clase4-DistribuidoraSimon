<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Iniciar sesión - Distribuidora Simon</title>
    <meta name="description" content="Inicia sesión en Distribuidora Simon.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Delius&display=swap" rel="stylesheet">
    <style>
        :root {
            --white: #FFFFFF;
            --bg: #FFFCF8;
            --beige: #F6EFE7;
            --beige-2: #EDE3D6;
            --beige-3: #E3D5C3;
            --brown: #5C3A21;
            --brown-2: #7A4E2E;
            --text: #3E2A1C;
            --muted: #7A6A5C;
            --danger: #8B3A2E;
            --danger-bg: #FBF1EF;
            --danger-border: #EBCDC8;
            --radius: 16px;
            --shadow: 0 8px 28px rgba(92, 58, 33, 0.10);
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: 'Delius', cursive;
            background: var(--bg);
            color: var(--text);
            line-height: 1.6;
            min-height: 100vh;
        }
        a { color: inherit; text-decoration: none; }
        .page {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .site-header {
            background: var(--white);
            border-bottom: 1px solid var(--beige-3);
        }
        .container { width: min(1180px, calc(100% - 48px)); margin: 0 auto; }
        .nav-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            padding: 18px 0;
            flex-wrap: wrap;
        }
        .brand {
            display: flex;
            align-items: center;
            gap: 14px;
        }
        .brand-mark {
            width: 46px;
            height: 46px;
            border-radius: 14px;
            background: var(--beige);
            border: 1px solid var(--beige-3);
            color: var(--brown);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            flex-shrink: 0;
        }
        .brand-name {
            font-size: 22px;
            color: var(--brown);
            letter-spacing: 1.5px;
            line-height: 1.1;
            margin: 0;
        }
        .brand-tag {
            margin: 2px 0 0;
            font-size: 13px;
            color: var(--muted);
        }
        .back-link {
            color: var(--brown);
            font-size: 15px;
            padding: 10px 4px;
            border-bottom: 1px solid transparent;
        }
        .back-link:hover { border-color: var(--beige-3); }

        .main {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 16px 56px;
        }
        .login-card {
            width: min(520px, 100%);
            background: var(--white);
            border: 1px solid var(--beige-3);
            border-radius: 24px;
            padding: 36px 32px;
            box-shadow: var(--shadow);
        }
        .eyebrow {
            display: inline-block;
            background: var(--beige);
            color: var(--brown);
            border: 1px solid var(--beige-3);
            padding: 7px 14px;
            border-radius: 999px;
            font-size: 13px;
            margin-bottom: 16px;
        }
        h1 {
            margin: 0 0 8px;
            font-size: 34px;
            color: var(--brown);
            line-height: 1.2;
        }
        .subtitle {
            margin: 0 0 26px;
            color: var(--muted);
            font-size: 15px;
        }
        .alert {
            background: var(--danger-bg);
            color: var(--danger);
            border: 1px solid var(--danger-border);
            border-radius: 12px;
            padding: 12px 14px;
            margin-bottom: 18px;
            font-size: 14px;
        }
        .field { margin-bottom: 18px; }
        label {
            display: block;
            margin-bottom: 8px;
            color: var(--brown);
            font-size: 15px;
        }
        .input-wrap { position: relative; }
        input[type="email"],
        input[type="password"],
        input[type="text"] {
            width: 100%;
            padding: 14px 16px;
            border-radius: 12px;
            border: 1px solid #D9CABB;
            background: #FFFDFC;
            color: var(--text);
            font-family: 'Delius', cursive;
            font-size: 15px;
            outline: none;
            transition: border-color .2s ease, box-shadow .2s ease;
        }
        input:focus {
            border-color: #B89478;
            box-shadow: 0 0 0 4px rgba(92, 58, 33, 0.06);
        }
        .input-password { padding-right: 92px; }
        .toggle-password {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            border: 1px solid var(--beige-3);
            background: var(--beige);
            color: var(--brown);
            font-family: 'Delius', cursive;
            font-size: 13px;
            padding: 7px 10px;
            border-radius: 8px;
            cursor: pointer;
        }
        .toggle-password:hover { background: var(--beige-2); }
        .field-error {
            margin-top: 8px;
            color: var(--danger);
            font-size: 13px;
        }
        .remember-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin: 6px 0 22px;
            flex-wrap: wrap;
        }
        .remember {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: var(--muted);
            font-size: 14px;
            cursor: pointer;
        }
        .remember input[type="checkbox"] {
            width: 18px;
            height: 18px;
            accent-color: #5C3A21;
            cursor: pointer;
        }
        .btn-primary {
            width: 100%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 14px 22px;
            border-radius: 999px;
            border: 1px solid var(--brown);
            background: var(--brown);
            color: var(--white);
            font-family: 'Delius', cursive;
            font-size: 16px;
            cursor: pointer;
            transition: background .2s ease, transform .15s ease;
        }
        .btn-primary:hover { background: var(--brown-2); transform: translateY(-1px); }
        .form-footer {
            margin-top: 22px;
            padding-top: 18px;
            border-top: 1px solid var(--beige-2);
            text-align: center;
        }
        .form-footer a {
            color: var(--brown);
            font-size: 15px;
            border-bottom: 1px solid transparent;
        }
        .form-footer a:hover { border-color: var(--beige-3); }
        .small-note {
            margin-top: 14px;
            font-size: 13px;
            color: #8A7A6A;
            text-align: center;
        }
        .site-footer {
            padding: 20px 0 28px;
            color: #8A7A6A;
            font-size: 13px;
        }
        .footer-inner {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            border-top: 1px solid var(--beige-3);
            padding-top: 20px;
        }
        @media (max-width: 600px) {
            .container { width: min(1180px, calc(100% - 32px)); }
            .login-card { padding: 28px 20px; }
            h1 { font-size: 30px; }
            .nav-bar { align-items: flex-start; }
        }
    </style>
</head>
<body>
    <div class="page">
        <header class="site-header">
            <div class="container nav-bar">
                <a class="brand" href="{{ route('catalogo') }}" aria-label="Distribuidora Simon inicio">
                    <div class="brand-mark" aria-hidden="true">&#9670;</div>
                    <div>
                        <p class="brand-name">DISTRIBUIDORA SIMON</p>
                        <p class="brand-tag">Chocolates seleccionados con calidad</p>
                    </div>
                </a>
                <a class="back-link" href="{{ route('catalogo') }}">Volver al catálogo</a>
            </div>
        </header>

        <main class="main">
            <section class="login-card" aria-labelledby="login-title">
                <span class="eyebrow">Acceso</span>
                <h1 id="login-title">Iniciar sesión</h1>
                <p class="subtitle">Ingresa con tu correo y contraseña para acceder a tu sesión en Distribuidora Simon.</p>

                @if ($errors->any())
                    <div class="alert" role="alert">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.store') }}" novalidate>
                    @csrf

                    <div class="field">
                        <label for="email">Correo electrónico</label>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autocomplete="email"
                            autofocus
                            placeholder="tucorreo@ejemplo.com"
                        >
                        @error('email')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="field">
                        <label for="password">Contraseña</label>
                        <div class="input-wrap">
                            <input
                                id="password"
                                class="input-password"
                                type="password"
                                name="password"
                                required
                                autocomplete="current-password"
                                placeholder="Ingresa tu contraseña"
                            >
                            <button type="button" class="toggle-password" id="togglePassword" aria-controls="password" aria-pressed="false">
                                Mostrar
                            </button>
                        </div>
                        @error('password')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="remember-row">
                        <label class="remember" for="remember">
                            <input id="remember" type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                            <span>Recordarme</span>
                        </label>
                    </div>

                    <button type="submit" class="btn-primary">Iniciar sesión</button>

                    <div class="form-footer">
                        <a href="{{ route('catalogo') }}">&#8592; Regresar al catálogo</a>
                    </div>
                    <p class="small-note">Acceso para usuarios registrados.</p>
                </form>
            </section>
        </main>

        <footer class="site-footer">
            <div class="container footer-inner">
                <span>&copy; {{ date('Y') }} Distribuidora Simon.</span>
                <span>Acceso seguro</span>
            </div>
        </footer>
    </div>

    <script>
        (function () {
            const btn = document.getElementById('togglePassword');
            const input = document.getElementById('password');
            if (!btn || !input) return;
            btn.addEventListener('click', function () {
                const isHidden = input.type === 'password';
                input.type = isHidden ? 'text' : 'password';
                btn.textContent = isHidden ? 'Ocultar' : 'Mostrar';
                btn.setAttribute('aria-pressed', String(isHidden));
            });
        })();
    </script>
</body>
</html>
