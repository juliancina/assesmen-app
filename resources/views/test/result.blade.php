<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <title>Hasil Ujian</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #121212; font-family: 'Inter', sans-serif; }
        .score-circle {
            width: 150px; height: 150px; border-radius: 50%;
            background: conic-gradient(#FFD700 {{ $finalScore }}%, #333 0);
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto; box-shadow: 0 0 30px rgba(255, 215, 0, 0.2);
        }
        .score-inner {
            width: 130px; height: 130px; border-radius: 50%;
            background-color: #1e1e1e;
            display: flex; align-items: center; justify-content: center;
            flex-direction: column;
        }
        .card { background-color: #1e1e1e; border: 1px solid #333; }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center vh-100">

    <div class="card shadow-lg p-4" style="max-width: 450px; width: 100%; border-radius: 20px;">
        <div class="card-body text-center">
            <h3 class="text-secondary mb-4">Hasil Evaluasi</h3>
            
            <div class="score-circle mb-4">
                <div class="score-inner">
                    <span class="display-4 fw-bold text-warning">{{ round($finalScore) }}</span>
                    <small class="text-muted">Skor</small>
                </div>
            </div>
            
            <div class="row text-center mb-4">
                <div class="col-6 border-end border-secondary">
                    <h5 class="text-success m-0">{{ $score }}</h5>
                    <small class="text-secondary">Benar</small>
                </div>
                <div class="col-6">
                    <h5 class="text-danger m-0">{{ $total - $score }}</h5>
                    <small class="text-secondary">Salah</small>
                </div>
            </div>

            <a href="{{ route('dashboard') }}" class="btn btn-outline-light w-100 rounded-pill py-2">
                Kembali ke Dashboard
            </a>
        </div>
    </div>

</body>
</html>