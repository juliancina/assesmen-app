<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Ujian Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@700&family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #121212; }
        h1, h4 { family: 'Cinzel', serif; }
        .hero-title { background: linear-gradient(45deg, #FFD700, #FDB931); -webkit-background-clip: text; -webkit-text-fill-color: transparent; font-weight: bold; }
        .card { background-color: #1e1e1e; border: 1px solid #333; transition: all 0.3s; }
        .card:hover { transform: translateY(-5px); border-color: #FFD700; box-shadow: 0 4px 20px rgba(255, 215, 0, 0.2); }
        .btn-gold { background: linear-gradient(45deg, #FFD700, #FDB931); color: #000; font-weight: bold; border: none; }
        .btn-gold:hover { background: linear-gradient(45deg, #FDB931, #FFD700); color: #000; box-shadow: 0 0 10px #FFD700; }
    </style>
</head>
<body>

<div class="container mt-5">
    <div class="text-center mb-5">
        <h1 class="display-4 hero-title">TEST UJIAN ONLINE</h1>
        <p class="text-secondary fs-5">Platform Ujian Berbasis Komputer</p>
        <hr class="w-25 mx-auto border-secondary">
    </div>

    <div class="row justify-content-center">
        @foreach($subjects as $subject)
        <div class="col-md-4 col-sm-6 mb-4">
            <div class="card h-100 p-3">
                <div class="card-body text-center d-flex flex-column justify-content-center">
                    <div class="mb-3 text-warning">
                        <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="currentColor" class="bi bi-book-half" viewBox="0 0 16 16">
                            <path d="M8.5 2.687c.654-.689 1.782-.886 3.112-.752 1.234.124 2.503.523 3.388.893v9.923c-.918-.35-2.107-.692-3.287-.81-1.094-.111-2.278-.039-3.213.492V2.687zM8 1.783C7.015.936 5.587.81 4.287.94c-1.514.153-3.042.672-3.994 1.105A.5.5 0 0 0 0 2.5v11a.5.5 0 0 0 .707.455c.882-.4 2.303-.881 3.68-1.02 1.409-.142 2.59.087 3.223.877a.5.5 0 0 0 .78 0c.633-.79 1.814-1.019 3.222-.877 1.378.139 2.8.62 3.681 1.02A.5.5 0 0 0 16 13.5v-11a.5.5 0 0 0-.293-.455c-.952-.433-2.48-.952-3.994-1.105C10.413.809 8.985.936 8 1.783z"/>
                        </svg>
                    </div>
                    <h4 class="card-title text-light mb-3">{{ $subject->name }}</h4>
                    <p class="card-text text-secondary mb-4">Ujian Tengah Semester<br>Kelas 10</p>
                    <a href="{{ route('exam.show', $subject->id) }}" class="btn btn-gold w-100 rounded-pill">Mulai Ujian</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

</body>
</html>