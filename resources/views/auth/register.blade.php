<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Daftar - Klinik Sehatt</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            min-height: 100vh;
            background: #000;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .register-page {
            width: 100%;
            min-height: 100vh;
            display: flex;
            background: white;
        }

        /* =========================
           BAGIAN KIRI
        ========================= */

        .register-hero {
            width: 40%;
            background: #07547d;
            color: white;
            padding: 40px 70px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 14px;
            font-size: 18px;
            font-weight: bold;
        }

        .brand-icon {
            width: 34px;
            height: 34px;
            background: white;
            color: #07547d;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            font-weight: bold;
        }

        .hero-content {
            margin-top: 10px;
        }

        .hero-content h1 {
            font-size: 23px;
            line-height: 1.35;
            max-width: 360px;
            margin-bottom: 28px;
        }

        .hero-list {
            list-style: none;
        }

        .hero-list li {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 18px;
            font-size: 13px;
            color: #e8f3f8;
        }

        .check-icon {
            width: 19px;
            height: 19px;
            border-radius: 50%;
            background: rgba(255,255,255,0.15);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
        }

        .copyright {
            font-size: 11px;
            color: #d7e8ef;
        }


        /* =========================
           BAGIAN FORM
        ========================= */

        .register-form-wrapper {
            width: 60%;
            background: #fff;
            display: flex;
            justify-content: center;
            padding: 45px 40px;
            overflow-y: auto;
        }

        .register-card {
            width: 100%;
            max-width: 450px;
        }

        .register-card h2 {
            font-size: 28px;
            color: #1f2933;
            margin-bottom: 7px;
        }

        .subtitle {
            color: #777;
            font-size: 14px;
            line-height: 1.5;
            margin-bottom: 28px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: bold;
            color: #222;
            margin-bottom: 8px;
        }

        .form-control {
            width: 100%;
            height: 40px;
            border: 1px solid #cfcfcf;
            border-radius: 6px;
            padding: 0 13px;
            font-size: 13px;
            outline: none;
            background: white;
        }

        .form-control:focus {
            border-color: #0877aa;
            box-shadow: 0 0 0 2px rgba(8,119,170,0.08);
        }

        select.form-control {
            cursor: pointer;
        }

        .password-wrapper {
            position: relative;
        }

        .password-wrapper .form-control {
            padding-right: 75px;
        }

        .show-password {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: #12658a;
            font-size: 12px;
            font-weight: bold;
            cursor: pointer;
        }

        /* Password indicator */

        .password-strength {
            display: flex;
            gap: 4px;
            margin-top: 8px;
            margin-bottom: 8px;
        }

        .strength-bar {
            height: 5px;
            flex: 1;
            background: #eeeeee;
            border-radius: 5px;
        }

        .password-rules {
            list-style: none;
            font-size: 12px;
            color: #555;
            line-height: 1.7;
        }

        .password-rules li::before {
            content: "○";
            margin-right: 6px;
            color: #555;
        }

        /* Checkbox */

        .agreement {
            display: flex;
            align-items: flex-start;
            gap: 8px;
            margin-top: 5px;
            margin-bottom: 25px;
        }

        .agreement input {
            width: 16px;
            height: 16px;
            margin-top: 1px;
            cursor: pointer;
        }

        .agreement label {
            font-size: 12px;
            color: #444;
            line-height: 1.5;
            cursor: pointer;
        }

        /* Button */

        .btn-register {
            width: 100%;
            height: 40px;
            border: none;
            border-radius: 6px;
            background: #086c9d;
            color: white;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.2s;
        }

        .btn-register:hover {
            background: #075a84;
        }

        /* Login link */

        .login-text {
            text-align: center;
            margin-top: 22px;
            font-size: 13px;
            color: #666;
        }

        .login-text a {
            color: #11678d;
            text-decoration: underline;
            font-weight: 500;
        }

        /* Error */

        .alert-danger {
            background: #ffe5e5;
            color: #b42318;
            border: 1px solid #f5b5b5;
            border-radius: 6px;
            padding: 10px 12px;
            margin-bottom: 18px;
            font-size: 13px;
        }


        /* =========================
           RESPONSIVE
        ========================= */

        @media (max-width: 900px) {

            .register-page {
                flex-direction: column;
            }

            .register-hero {
                width: 100%;
                min-height: 300px;
                padding: 30px;
            }

            .register-form-wrapper {
                width: 100%;
                padding: 35px 25px;
            }
        }

        @media (max-width: 500px) {

            .register-hero {
                padding: 25px;
            }

            .hero-content h1 {
                font-size: 20px;
            }

            .register-card h2 {
                font-size: 24px;
            }
        }
    </style>
</head>

<body>

<div class="register-page">

    <!-- =========================
         BAGIAN KIRI
    ========================== -->

    <section class="register-hero">

        <div>
            <div class="brand">
                <div class="brand-icon">+</div>
                <span>Klinik Sehat</span>
            </div>

            <div class="hero-content">

                <h1>
                    Rekam medis digital untuk
                    pelayanan yang lebih cepat
                    dan aman
                </h1>

                <ul class="hero-list">

                    <li>
                        <span class="check-icon">✓</span>
                        <span>Pendaftaran dan antrean terpusat</span>
                    </li>

                    <li>
                        <span class="check-icon">✓</span>
                        <span>Riwayat dan alergi pasien dalam satu layar</span>
                    </li>

                    <li>
                        <span class="check-icon">✓</span>
                        <span>E-resep langsung terkirim ke apotek</span>
                    </li>

                </ul>

            </div>
        </div>

        <p class="copyright">
            © 2026 Klinik Sehat · Data pasien dienkripsi dan hanya dapat diakses staf berwenang
        </p>

    </section>


    <!-- =========================
         BAGIAN FORM
    ========================== -->

    <section class="register-form-wrapper">

        <div class="register-card">

            <h2>Ajukan akun staf</h2>

            <p class="subtitle">
                Akun aktif setelah email terverifikasi dan disetujui admin klinik.
            </p>


            <!-- {{-- Menampilkan error jika ada --}}
            @if(session('error'))
                <div class="alert-danger">
                    {{ session('error') }}
                </div>
            @endif -->


            <!-- {{-- Form register --}} -->
            <form action="/register" method="POST">
                @csrf

                <!-- @csrf -->


                <!-- Nama -->

                <div class="form-group">

                    <label for="nama">
                        Nama lengkap
                    </label>

                    <input
                        type="text"
                        id="nama"
                        name="nama"
                        class="form-control"
                        required
                    >

                </div>


                <!-- Role -->

                <div class="form-group">

                    <label for="role">
                        Peran
                    </label>

                    <select
                        id="role"
                        name="role"
                        class="form-control"
                        required
                    >

                        <option value="" selected disabled>
                            Pilih peran
                        </option>

                        <option value="resepsionis">
                            Resepsionis
                        </option>

                        <option value="dokter">
                            Dokter
                        </option>

                        <option value="perawat">
                            Perawat
                        </option>

                        <option value="apoteker">
                            Apoteker
                        </option>

                    </select>

                </div>


                <!-- Email -->

                <div class="form-group">

                    <label for="email">
                        Email
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="form-control"
                        required
                    >

                </div>


                <!-- Nomor HP -->

                <div class="form-group">

                    <label for="no_hp">
                        Nomor HP
                    </label>

                    <input
                        type="text"
                        id="no_hp"
                        name="no_hp"
                        class="form-control"
                    >

                </div>


                <!-- Password -->

                <div class="form-group">

                    <label for="password">
                        Kata sandi
                    </label>

                    <div class="password-wrapper">

                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-control"
                            required
                        >

                        <button
                            type="button"
                            class="show-password"
                            onclick="togglePassword('password', this)"
                        >
                            Tampilkan
                        </button>

                    </div>


                    <div class="password-strength">

                        <div class="strength-bar"></div>
                        <div class="strength-bar"></div>
                        <div class="strength-bar"></div>
                        <div class="strength-bar"></div>

                    </div>

                </div>


                <!-- Konfirmasi Password -->

                <div class="form-group">

                    <label for="password_confirmation">
                        Ulangi kata sandi
                    </label>

                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        class="form-control"
                        placeholder="Ketik ulang kata sandi"
                        required
                    >

                </div>


                <!-- Persetujuan -->

                <div class="agreement">

                    <input
                        type="checkbox"
                        id="agreement"
                        name="agreement"
                        required
                    >

                    <label for="agreement">
                        Saya menyetujui kebijakan privasi dan menjaga kerahasiaan data pasien.
                    </label>

                </div>


                <!-- Button -->

                <button 
                type="submit"class="btn-register">
                </button>

                


            </form>


            <!-- Link Login -->

            <div class="login-text">

                Sudah punya akun?

                <a href="{{ route('login') }}">
                    Masuk
                </a>

            </div>

        </div>

    </section>

</div>


<script>

    function togglePassword(inputId, button) {

        const input = document.getElementById(inputId);

        if (input.type === "password") {

            input.type = "text";
            button.innerText = "Sembunyikan";

        } else {

            input.type = "password";
            button.innerText = "Tampilkan";

        }

    }

</script>

</body>
</html>