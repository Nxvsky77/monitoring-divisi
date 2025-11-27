<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $title ?? 'Sistem Monitoring Divisi' }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Google Font --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    {{-- Bootstrap --}}
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

    {{-- AOS --}}
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css"/>

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            background: radial-gradient(circle at top left, #1f2937, #020617);
            color: #f9fafb;

            /* supaya footer nempel bawah */
            display: flex;
            flex-direction: column;
        }

        .nav-glass {
            backdrop-filter: blur(18px);
            background: linear-gradient(90deg, rgba(15,23,42,0.85), rgba(30,64,175,0.7));
            border-bottom: 1px solid rgba(148,163,184,0.3);
        }

        .card-glass {
            background: radial-gradient(circle at top left, rgba(15,23,42,0.9), rgba(15,23,42,0.96));
            border: 1px solid rgba(148,163,184,0.3);
            box-shadow:
                0 18px 40px rgba(15,23,42,0.7),
                0 0 0 1px rgba(148,163,184,0.2);
            border-radius: 18px;
        }

        .badge-soft {
            background: rgba(56,189,248,0.1);
            color: #7dd3fc;
            border: 1px solid rgba(56,189,248,0.4);
        }

        .btn-gradient {
            background: linear-gradient(135deg, #22c55e, #14b8a6);
            border: none;
            color: #f9fafb;
            box-shadow: 0 12px 25px rgba(34,197,94,0.35);
            transition: all .2s ease;
        }

        .btn-gradient:hover {
            transform: translateY(-1px) scale(1.01);
            box-shadow: 0 18px 40px rgba(34,197,94,0.4);
            color: #ecfeff;
        }

        .btn-outline-soft {
            border-radius: 999px;
            border: 1px solid rgba(148,163,184,0.7);
            color: #e5e7eb;
            font-weight: 500;
            transition: all .2s ease;
        }

        .btn-outline-soft:hover {
            background: rgba(148,163,184,0.15);
            border-color: rgba(148,163,184,1);
            color: #f9fafb;
        }

        .page-shell {
            padding-top: 80px;
            padding-bottom: 32px;
            flex: 1; /* isi konten yang flexible */
        }

        .stat-card {
            border-radius: 18px;
            background: linear-gradient(145deg, rgba(15,23,42,0.9), rgba(30,64,175,0.85));
            border: 1px solid rgba(129,140,248,0.4);
            box-shadow: 0 22px 50px rgba(30,64,175,0.6);
        }

        .stat-card .value {
            font-size: 2.4rem;
            font-weight: 600;
        }

        .stat-label {
            text-transform: uppercase;
            letter-spacing: .12em;
            font-size: .7rem;
            color: #9ca3af;
        }

        table.table-dark-soft {
            color: #e5e7eb;
            border-color: rgba(75,85,99,0.8);
        }
        table.table-dark-soft thead {
            background: rgba(15,23,42,0.98);
        }
        table.table-dark-soft tbody tr {
            background: rgba(15,23,42,0.92);
        }
        table.table-dark-soft tbody tr:hover {
            background: rgba(31,41,55,0.95);
        }

        .pill-role {
            border-radius: 999px;
            padding: 4px 12px;
            font-size: .75rem;
            background: rgba(56,189,248,0.12);
            border: 1px solid rgba(56,189,248,0.5);
            color: #7dd3fc;
        }

        .footer-bar {
            backdrop-filter: blur(18px);
            background: linear-gradient(90deg, rgba(15,23,42,0.9), rgba(15,23,42,0.96));
            border-top: 1px solid rgba(148,163,184,0.3);

            /* lebih besar */
            padding: 16px 0;
            font-size: 0.9rem;

            color: #9ca3af;
        }

        .footer-left {
            flex: 0 0 auto;
        }

        .footer-center {
            flex: 1 1 auto;
            text-align: center;
        }
    </style>

    @stack('styles')
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark fixed-top nav-glass">
    <div class="container-fluid px-4">
        <a class="navbar-brand fw-semibold d-flex align-items-center gap-2" href="{{ route('dashboard') }}">
            <span class="badge-soft px-3 py-1 rounded-pill">MBI Monitor</span>
            <span>Monitoring Divisi</span>
        </a>

        <ul class="navbar-nav ms-auto align-items-center gap-3">
            @php
                $username = session('username');
                $role = session('role');
            @endphp
            @if($username)
                <li class="nav-item text-end">
                    <div class="small text-secondary">Login sebagai</div>
                    <div class="fw-semibold text-white">{{ $username }}</div>
                </li>
                <li class="nav-item">
                    <span class="pill-role">
                        {{ $role === 'komisaris' ? 'Komisaris' : 'Divisi' }}
                    </span>
                </li>
                <li class="nav-item">
                    <a href="{{ route('logout') }}" class="btn btn-outline-soft btn-sm">
                        Logout
                    </a>
                </li>
            @endif
        </ul>
    </div>
</nav>

<main class="page-shell">
    <div class="container" data-aos="fade-up" data-aos-duration="600">
        @yield('content')
    </div>
</main>

<footer class="footer-bar mt-auto">
    <div class="container d-flex align-items-center">
        <span class="footer-left">MBI Monitor · v1.0</span>
        <span class="footer-center">
            &copy; {{ date('Y') }} Sistem Monitoring Divisi PT MBI.
        </span>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
<script>
    AOS.init({
        once: true,
        offset: 30
    });
</script>

@stack('scripts')
</body>
</html>
