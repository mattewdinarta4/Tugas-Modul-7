<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lupa kata sandi · Klinik Sehat</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --ink: #0f2433;
            --muted: #4a5a68;
            --primary: #0a5a8f;
            --primary-dark: #084a76;
            --border: #b9c5d1;
            --panel-top: #08344f;
            --panel-bottom: #0a5a8f;
        }
        *, *::before, *::after { box-sizing: border-box; }
        html, body { height: 100%; margin: 0; }
        body {
            font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
            color: var(--ink);
            background: #fff;
            -webkit-font-smoothing: antialiased;
        }

        .layout { display: flex; min-height: 100vh; }

        /* ===== Panel kiri ===== */
        .brand-panel {
            flex: 0 0 42%;
            background: linear-gradient(170deg, var(--panel-top) 0%, #0a4a73 55%, var(--panel-bottom) 100%);
            color: #fff;
            padding: 38px;
        }
        .brand { display: flex; align-items: center; gap: 13px; }
        .brand-logo {
            width: 32px; height: 32px; border-radius: 7px;
            background: #fff; color: var(--primary);
            display: grid; place-items: center;
            font-size: 22px; font-weight: 700; line-height: 1;
        }
        .brand-name { font-size: 16px; font-weight: 600; }
        .brand-title {
            margin: 26px 0 0;
            max-width: 290px;
            font-size: 20px; line-height: 1.3; font-weight: 700;
        }
        .features { list-style: none; margin: 26px 0 0; padding: 0; }
        .features li {
            display: flex; align-items: center; gap: 10px;
            font-size: 11.5px; margin-bottom: 12px;
        }
        .features .tick {
            width: 20px; height: 20px; border-radius: 50%;
            background: rgba(255, 255, 255, .22);
            display: grid; place-items: center; flex: none;
        }
        .features .tick svg { width: 11px; height: 11px; }
        .brand-footer { margin-top: 28px; font-size: 10px; color: rgba(255,255,255,.85); }

        /* ===== Panel kanan ===== */
        .form-panel {
            flex: 1;
            display: flex; align-items: center; justify-content: center;
            padding: 32px;
        }
        .form-box { width: 100%; max-width: 352px; }
        .form-box h1 { margin: 0; font-size: 24px; line-height: 1.2; font-weight: 700; }
        .form-box .lead { margin: 4px 0 0; font-size: 13px; line-height: 1.5; color: var(--muted); }

        .field { margin-top: 28px; }
        .field label { display: block; margin-bottom: 7px; font-size: 11px; font-weight: 600; }
        .input {
            width: 100%; height: 38px; padding: 0 13px;
            font: inherit; font-size: 13px; color: var(--ink);
            border: 1px solid var(--border); border-radius: 7px; background: #fff;
            outline: none; transition: border-color .15s, box-shadow .15s;
        }
        .input::placeholder { color: #7b8794; }
        .input:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(10, 90, 143, .18); }
        .input.is-invalid { border-color: #c0392b; }
        .error { margin: 6px 0 0; font-size: 11.5px; color: #c0392b; }

        .alert {
            margin-top: 18px; padding: 10px 12px; border-radius: 7px;
            font-size: 12.5px; line-height: 1.45;
            background: #e8f4ec; color: #1d5b34; border: 1px solid #bfe0c9;
        }

        .btn {
            display: flex; align-items: center; justify-content: center; gap: 6px;
            width: 100%; height: 38px; border-radius: 7px;
            font: inherit; font-size: 13px; font-weight: 600;
            text-decoration: none; cursor: pointer;
            transition: background .15s;
        }
        .btn-primary { margin-top: 20px; border: 0; background: var(--primary); color: #fff; }
        .btn-primary:hover { background: var(--primary-dark); }
        .btn-outline {
            margin-top: 20px; background: #fff;
            border: 1px solid var(--primary); color: var(--primary);
        }
        .btn-outline:hover { background: #f1f7fb; }
        .btn:focus-visible { outline: 3px solid rgba(10, 90, 143, .35); outline-offset: 2px; }

        @media (max-width: 860px) {
            .layout { flex-direction: column; }
            .brand-panel { flex: none; padding: 28px 24px; }
            .form-panel { padding: 40px 24px; }
        }
    </style>
</head>
<body>
<div class="layout">

    {{-- Panel kiri --}}
    <aside class="brand-panel">
        <div class="brand">
            <div class="brand-logo" aria-hidden="true">+</div>
            <span class="brand-name">Klinik Sehatt</span>
        </div>

        <h2 class="brand-title">Rekam medis digital untuk pelayanan yang lebih cepat dan aman</h2>

        <ul class="features">
            @foreach (['Pendaftaran dan antrean terpusat', 'Riwayat dan alergi pasien dalam satu layar', 'E-resep langsung terkirim ke apotek'] as $item)
                <li>
                    <span class="tick" aria-hidden="true">
                        <svg viewBox="0 0 12 12" fill="none" stroke="#fff" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M2.5 6.3l2.4 2.4 4.6-5"/>
                        </svg>
                    </span>
                    {{ $item }}
                </li>
            @endforeach
        </ul>

        <p class="brand-footer">© {{ date('Y') }} Klinik Sehat · Data pasien dienkripsi dan hanya dapat diakses staf berwenang</p>
    </aside>

    {{-- Panel kanan --}}
    <main class="form-panel">
        <div class="form-box">
            <h1>Lupa kata sandi?</h1>
            <p class="lead">Masukkan email akun Anda. Kami kirim tautan untuk membuat kata sandi baru.</p>

            @if (session('status'))
                <div class="alert" role="status">{{ session('status') }}</div>
            @endif

            <form method="POST" action="{{ route('password.email') }}" novalidate>
                @csrf

                <div class="field">
                    <label for="email">Email</label>
                    <input
                        id="email" name="email" type="email"
                        class="input @error('email') is-invalid @enderror"
                        placeholder="nama@kliniksehat.id"
                        value="{{ old('email') }}"
                        autocomplete="email" autofocus required>
                    @error('email')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">Kirim tautan reset</button>
            </form>

            <a href="{{ Route::has('login') ? route('login') : url('/login') }}" class="btn btn-outline">
                &larr; Kembali ke halaman masuk
            </a>
        </div>
    </main>

</div>
</body>
</html>