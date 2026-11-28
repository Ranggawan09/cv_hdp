<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 - Akses Terbatas | CV Hari Dua Putra</title>

    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
            background-color: #f8fafc;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            color: #1e293b;
        }
        .error-card {
            max-width: 540px;
            width: 100%;
            background: #ffffff;
            border-radius: 1.25rem;
            border: 1px solid #e2e8f0;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.01);
            overflow: hidden;
        }
        .error-header-banner {
            background: linear-gradient(135deg, #0b1736 0%, #102454 50%, #1d4ed8 100%);
            color: #ffffff;
            padding: 2.25rem 2rem 2rem;
            text-align: center;
            position: relative;
        }
        .error-icon-circle {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.12);
            border: 2px solid rgba(255, 255, 255, 0.2);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1rem;
            backdrop-filter: blur(4px);
        }
    </style>
</head>
<body>

<div class="error-card">
    <div class="error-header-banner">
        <div class="error-icon-circle">
            <i class="bi bi-shield-lock-fill text-warning fs-2"></i>
        </div>
        <div class="badge bg-warning text-dark fw-bold rounded-pill px-3 py-1 mb-2">
            Pemisahan Hak Akses Aktif
        </div>
        <h4 class="fw-bold mb-1 text-white">403 &bull; Akses Ditolak</h4>
        <p class="text-white-50 small mb-0">Halaman ini khusus untuk akun Pemilik Toko</p>
    </div>

    <div class="p-4">
        @auth
            <div class="p-3 rounded-3 mb-3" style="background-color: #fef2f2; border: 1px solid #fee2e2;">
                <div class="d-flex align-items-center gap-2 mb-1.5">
                    <i class="bi bi-person-x-fill text-danger fs-5"></i>
                    <strong class="text-dark small">Status Login Saat Ini:</strong>
                </div>
                <div class="small text-secondary mb-1">
                    Anda sedang masuk sebagai: <strong class="text-dark">{{ Auth::user()->name }}</strong> ({{ Auth::user()->email }})
                </div>
                <div class="small">
                    Hak Akses: <span class="badge bg-danger-subtle text-danger border border-danger-subtle fw-semibold">{{ strtoupper(Auth::user()->role) }}</span>
                </div>
            </div>

            <p class="text-muted small leading-relaxed mb-4">
                Sesuai instruksi pemisaha peran kerja, akun <strong>Admin Toko</strong> tidak diizinkan masuk ke <strong>Dashboard Finansial Pemilik Toko</strong>. Untuk melihat laporan omset, silakan ganti akun dan login sebagai <strong>Pemilik Toko</strong>.
            </p>

            <div class="d-grid gap-2">
                <form action="{{ route('logout') }}" method="POST" class="w-100">
                    @csrf
                    <input type="hidden" name="role" value="owner">
                    <button type="submit" class="btn btn-warning text-dark fw-bold w-100 py-2.5 rounded-3 d-flex align-items-center justify-content-center gap-2 shadow-sm">
                        <i class="bi bi-box-arrow-right fs-5"></i>
                        <span>Ganti Akun &amp; Login sebagai Pemilik Toko</span>
                    </button>
                </form>

                <a href="{{ route('admin.dashboard') }}" class="btn btn-light border w-100 py-2.5 rounded-3 fw-semibold text-secondary d-flex align-items-center justify-content-center gap-2">
                    <i class="bi bi-speedometer2"></i>
                    <span>Kembali ke Dashboard Admin Toko</span>
                </a>
            </div>
        @else
            <p class="text-muted small leading-relaxed mb-4 text-center">
                Sesi Anda belum terautentikasi atau telah berakhir. Silakan login menggunakan akun resmi Pemilik Toko.
            </p>

            <div class="d-grid gap-2">
                <a href="{{ route('login') }}" class="btn btn-primary fw-bold w-100 py-2.5 rounded-3">
                    <i class="bi bi-box-arrow-in-right me-1.5"></i> Menuju Halaman Login
                </a>
                <a href="{{ url('/') }}" class="btn btn-light border w-100 py-2.5 rounded-3 text-secondary">
                    <i class="bi bi-house-door me-1.5"></i> Halaman Publik Toko
                </a>
            </div>
        @endauth

        <div class="text-center mt-4 pt-2 border-top">
            <small class="text-muted" style="font-size: 0.75rem;">
                &copy; {{ date('Y') }} CV Hari Dua Putra &bull; Sistem Transaksi &amp; Pelacakan Digital
            </small>
        </div>
    </div>
</div>

</body>
</html>
