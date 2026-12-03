<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0"><title>Masuk - Klinik Sehat</title><link rel="stylesheet" href="{{ asset('css/clinic.css') }}"></head>
<body class="login-body">
<div class="login-page">
    <section class="login-hero">
        <div class="brand login-brand"><span class="brand-icon white">✚</span><span>Klinik Sehat</span></div>
        <h1>Rekam medis digital untuk<br>pelayanan yang lebih cepat<br>dan aman</h1>
        <ul><li>Pendaftaran dan antrean terpusat</li><li>Riwayat dan alergi pasien dalam satu layar</li><li>E-resep langsung terkirim ke apotek</li></ul>
        <p class="copyright">© 2026 Klinik Sehat · Data pasien dienkripsi dan hanya dapat diakses staf berwenang</p>
    </section>
    <section class="login-form-wrap">
        <div class="login-card">
            <h2>Masuk ke sistem</h2><p class="subtitle">Gunakan akun yang terdaftar di klinik Anda.</p>
            @if(session('error')) <div class="alert danger">{{ session('error') }}</div> @endif
            <form method="POST" action="{{ route('login.process') }}">
                @csrf
                <label>Masuk sebagaii</label>
                <div class="role-grid">
                 @foreach ([
                        'resepsionis' => 'Resepsionis',
                        'dokter' => 'Dokter',
                        'perawat' => 'Perawat',
                        'apoteker' => 'Apoteker'
                        ] as $value => $label)

                    <label class="role-option">
                        <input type="radio"
                            name="role"
                            value="{{ $value }}"

                    {{ old('role', 'resepsionis') === $value ? 'checked' : '' }}>

                    <span>{{ $label }}</span>

                </label>

                    @endforeach

                </div>
                <label>Email</label><input type="email" name="email"  placeholder="nama@kliniksihat.id" required>
                <label>Kata sandi</label><div class="password-wrap"><input type="password" name="password" id="password" placeholder="Masukkan kata sandi" required><button type="button" onclick="togglePassword()">Tampilkan</button></div>
                <div class="login-options"><label class="check"><input type="checkbox" name="remember"> Ingat saya</label><a href="{{ route ('password.request')}}">Lupa kata sandi?</a></div>
                <button class="btn primary full" type="submit">Masuk</button>
                {{-- <div class="demo-box">Akun demo: <b>resepsionis@kliniksihat.id</b> · kata sandi <b>Sehat2026</b></div> --}}
            </form>
            <p class="register-text">Belum punya akun?<a href="{{ route('register') }}">register</a></p>
        </div>
    </section>
</div>
<script>function togglePassword(){const x=document.getElementById('password');x.type=x.type==='password'?'text':'password';event.target.textContent=x.type==='password'?'Tampilkan':'Sembunyikan';}</script>
</body></html>
