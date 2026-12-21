
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk — Wisata Buken</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body>

<div class="login-container">

    <!-- BAGIAN KIRI: FORM LOGIN -->
    <section class="login-section">

        <div class="brand">
            <div class="brand-logo">
                <img src="{{ asset('images/logo-buken.jpg') }}" alt="Logo Wisata Buken">
            </div>

            <div class="brand-text">
                <span class="brand-name">Wisata Buken</span>
                <span class="brand-tagline">ALAM • AIR • ISTIRAHAT</span>
            </div>
        </div>

        <div class="login-content">

            <div class="welcome-text">
                <span class="portal-label">PORTAL MASUK</span>

                <h1>Selamat datang<br>kembali.</h1>

                <p>
                    Kelola keseruan di kolam dan kenyamanan menginap,
                    dalam satu ruang yang tenang.
                </p>
            </div>

            @if (session('status'))
                <div class="alert alert-success">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-error">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('login.store') }}" method="POST" class="login-form">
                @csrf

                <div class="form-group">
                    <label for="email">Email Admin/Pekerja</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Masukkan email Anda"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="username"
                    >
                </div>

                <div class="form-group">
                    <label for="password">Kata sandi Admin/Pekerja</label>

                    <div class="password-wrapper">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Masukkan kata sandi"
                            required
                            autocomplete="current-password"
                        >

                        <button
                            type="button"
                            class="toggle-password"
                            id="togglePassword"
                            aria-label="Tampilkan kata sandi"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg"
                                width="19" height="19" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor"
                                stroke-width="1.7" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="form-options">
                    <label class="remember-option">
                        <input
                            type="checkbox"
                            name="remember"
                            value="1"
                            @checked(old('remember'))
                        >
                        <span>Ingat saya</span>
                    </label>
                </div>

                <button type="submit" class="login-button">
                    <span>MASUK</span>

                    <svg xmlns="http://www.w3.org/2000/svg"
                        width="18" height="18" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor"
                        stroke-width="1.8" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="M5 12h14"/>
                        <path d="m12 5 7 7-7 7"/>
                    </svg>
                </button>
            </form>

            <div class="security-info">
                <svg xmlns="http://www.w3.org/2000/svg"
                    width="16" height="16" viewBox="0 0 24 24"
                    fill="none" stroke="currentColor"
                    stroke-width="1.8" stroke-linecap="round"
                    stroke-linejoin="round">
                    <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11z"/>
                    <path d="m9 12 2 2 4-4"/>
                </svg>

                <span>Akses aman, khusus pengguna terdaftar.</span>
            </div>

        </div>

        <footer class="login-footer">
            <span>© 2026 Wisata Buken</span>
            <span>Butuh bantuan? Hubungi pengelola</span>
        </footer>

    </section>

    <!-- BAGIAN KANAN: FOTO WISATA -->
    <section class="visual-section">

        <div class="visual-image"></div>
        <div class="visual-overlay"></div>

        <div class="visual-content">
            <h2>Dekat dengan alam.<br>Hangat dalam pelayanan.</h2>

            <p>
                Dari riak air yang menyegarkan hingga istirahat
                yang menyenangkan. Setiap kunjungan punya cerita.
            </p>
        </div>

    </section>

</div>

<script>
    const passwordInput = document.getElementById('password');
    const togglePassword = document.getElementById('togglePassword');

    togglePassword.addEventListener('click', function () {
        const isPassword = passwordInput.type === 'password';

        passwordInput.type = isPassword ? 'text' : 'password';

        this.setAttribute(
            'aria-label',
            isPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'
        );

        this.innerHTML = isPassword
            ? `<svg xmlns="http://www.w3.org/2000/svg" width="19" height="19"
                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 3l18 18"/>
                <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
                <path d="M9.9 5.2A10.6 10.6 0 0 1 12 5c6.4 0 10 7 10 7a15 15 0 0 1-4 4.8"/>
                <path d="M6.2 6.2A16 16 0 0 0 2 12s3.6 7 10 7c1 0 2-.2 2.9-.5"/>
                </svg>`
            : `<svg xmlns="http://www.w3.org/2000/svg" width="19" height="19"
                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7z"/>
                <circle cx="12" cy="12" r="3"/>
                </svg>`;
    });
</script>

</body>
</html>
