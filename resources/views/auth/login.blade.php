<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Sistem Monitoring Divisi</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Font & Bootstrap --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            margin: 0;
            background:
                radial-gradient(circle at top left, #22c55e33, transparent 45%),
                radial-gradient(circle at bottom right, #3b82f633, transparent 40%),
                radial-gradient(circle at top right, #eab30833, transparent 48%),
                #020617;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #e5e7eb;
        }

        .login-shell {
            max-width: 960px;
            width: 100%;
            padding: 24px;
        }

        .card-glass {
            background: linear-gradient(135deg, rgba(15,23,42,0.95), rgba(15,23,42,0.9));
            border-radius: 24px;
            box-shadow:
                0 30px 80px rgba(15,23,42,0.9),
                0 0 0 1px rgba(148,163,184,0.5);
            border: 1px solid rgba(148,163,184,0.4);
            overflow: hidden;
        }

        .left-panel {
            background: radial-gradient(circle at top, #3b82f6, #1d4ed8);
            padding: 32px;
            color: #eff6ff;
            position: relative;
        }

        .glow-dot {
            position: absolute;
            width: 180px;
            height: 180px;
            border-radius: 50%;
            filter: blur(40px);
            opacity: 0.7;
        }

        .glow-dot.dot1 {
            top: -40px;
            right: -50px;
            background: #22c55e;
        }

        .glow-dot.dot2 {
            bottom: -60px;
            left: -40px;
            background: #facc15;
        }

        .right-panel {
            padding: 32px 28px;
            background: radial-gradient(circle at top, rgba(15,23,42,1), rgba(15,23,42,0.96));
        }

        .brand-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 14px;
            border-radius: 999px;
            background: rgba(15,23,42,0.25);
            border: 1px solid rgba(219,234,254,0.5);
            font-size: 0.76rem;
            letter-spacing: .08em;
            text-transform: uppercase;
        }

        .btn-gradient {
            background: linear-gradient(135deg, #22c55e, #14b8a6);
            border: none;
            color: #f9fafb;
            box-shadow: 0 14px 35px rgba(34,197,94,0.45);
            transition: all .18s ease;
            border-radius: 999px;
            padding-top: 10px;
            padding-bottom: 10px;
        }

        .btn-gradient:hover {
            transform: translateY(-1px) scale(1.01);
            box-shadow: 0 18px 45px rgba(34,197,94,0.55);
            color: #ecfeff;
        }

        .input-soft {
            background: rgba(15,23,42,0.9);
            border-radius: 999px;
            border: 1px solid rgba(148,163,184,0.7);
            color: #f9fafb;
            padding-left: 16px;
        }

        .input-soft:focus {
            border-color: #22c55e;
            box-shadow: 0 0 0 1px rgba(34,197,94,0.7);
            background: rgba(15,23,42,0.95);
            color: #f9fafb;
        }

        .floating-badge {
            position: absolute;
            top: 24px;
            right: 24px;
            background: rgba(15,23,42,0.9);
            border-radius: 999px;
            padding: 6px 14px;
            font-size: .7rem;
            border: 1px solid rgba(191,219,254,0.7);
        }

        @media (max-width: 768px) {
            .left-panel {
                display: none;
            }
            .right-panel {
                padding: 28px 22px;
            }
        }
    </style>
</head>
<body>

<div class="login-shell">
    <div class="card-glass row g-0">
        <div class="col-md-6 left-panel position-relative">
            <div class="glow-dot dot1"></div>
            <div class="glow-dot dot2"></div>

            <div class="brand-pill mb-4">
                <span>PT MBI</span>
                <span class="badge bg-light text-dark border-0">Live</span>
            </div>

            <h2 class="fw-semibold mb-2">
                Monitoring Divisi<br>yang rapi & elegan.
            </h2>
            <p class="mb-4" style="max-width: 260px;">
                Lihat performa setiap divisi dalam satu dashboard.
                Satu laporan per hari, terstruktur dan terdokumentasi.
            </p>

            <ul class="small ps-3 mb-0">
                <li>Ringkasan kegiatan, kendala, & tindak lanjut</li>
                <li>Upload berkas: foto, PDF, Word, Excel</li>
                <li>Akses penuh untuk Komisaris, privat untuk Divisi</li>
            </ul>

            <div class="floating-badge">
                <span class="fw-semibold">MBI Monitor</span> · v1.0
            </div>
        </div>

        <div class="col-md-6 right-panel">
            <h5 class="fw-semibold mb-1">Selamat datang kembali 👋</h5>
            <p class="text-muted mb-4" style="color:#9ca3af !important;">
                Masuk dengan akun Komisaris atau akun Divisi.
            </p>

            @if(session('error'))
                <div class="alert alert-danger py-2 px-3 rounded-pill small">
                    {{ session('error') }}
                </div>
            @endif
            @if(session('success'))
                <div class="alert alert-success py-2 px-3 rounded-pill small">
                    {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.process') }}" class="mt-3">
                @csrf

                <div class="mb-3">
                    <label class="form-label small text-uppercase text-secondary mb-1">Username</label>
                    <input type="text"
                           name="username"
                           value="{{ old('username') }}"
                           class="form-control input-soft"
                           placeholder="Username"
                           required>
                </div>

                <div class="mb-2">
                    <label class="form-label small text-uppercase text-secondary mb-1">Password</label>
                    <input type="password"
                           name="password"
                           class="form-control input-soft"
                           placeholder="••••••••"
                           required>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <small class="text-secondary">
                        {{-- Password default: <code>Janganlupa!99</code> --}}
                    </small>
                </div>

                <button class="btn btn-gradient w-100 mb-3">
                    Masuk ke Sistem
                </button>

                <div class="text-center small text-secondary">
                    Sistem internal PT MBI · Daily report berbasis web.
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>
