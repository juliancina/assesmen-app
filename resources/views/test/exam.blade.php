<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ujian: {{ $subject->name }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #121212; color: #e0e0e0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .question-step { display: none; }
        .question-step.active { display: block; animation: fadeIn 0.5s; }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }

        /* Sidebar Styling */
        .sidebar-card { background-color: #1e1e1e; border: 1px solid #333; }
        .nav-box {
            width: 40px; height: 40px; margin: 4px; border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            cursor: pointer; font-weight: bold; background-color: #2c2c2c; color: #888; border: 1px solid #444;
            transition: all 0.2s;
        }
        .nav-box:hover { border-color: #FFD700; color: #FFD700; }
        .nav-box.active { background-color: #FFD700; color: #000; border-color: #FFD700; box-shadow: 0 0 10px rgba(255, 215, 0, 0.3); }
        .nav-box.answered { background-color: #0f9d58; color: white; border-color: #0f9d58; }

        /* Soal Card Styling */
        .card-question { background-color: #1e1e1e; border: 1px solid #333; border-radius: 15px; }
        .form-check-input:checked { background-color: #FFD700; border-color: #FFD700; }
        .list-group-item { background-color: #252525; border-color: #333; color: #ccc; margin-bottom: 8px; border-radius: 8px !important; transition: 0.2s; }
        .list-group-item:hover { background-color: #333; }
        .list-group-item:has(.form-check-input:checked) { background-color: #332b00; border-color: #FFD700; color: #FFD700; }
        
        .btn-gold { background: #FFD700; color: black; font-weight: bold; border: none; }
        .btn-gold:hover { background: #e6c200; }
        .btn-outline-gold { border: 1px solid #FFD700; color: #FFD700; }
        .btn-outline-gold:hover { background: #FFD700; color: black; }
    </style>
</head>
<body class="py-4">

<div class="container">
    <form action="{{ route('exam.submit') }}" method="POST" id="examForm">
        @csrf
        
        <div class="row">
            <div class="col-lg-3 col-md-4 mb-4 order-md-2">
                <div class="sidebar-card card shadow-lg sticky-top" style="top: 20px;">
                    <div class="card-header border-secondary text-center">
                        <span class="text-uppercase text-secondary" style="font-size: 0.8rem; letter-spacing: 2px;">Navigasi Soal</span>
                    </div>
                    <div class="card-body d-flex flex-wrap justify-content-center">
                        @foreach($questions as $index => $q)
                            <div class="nav-box" id="nav-{{ $index }}" onclick="goToQuestion({{ $index }})">
                                {{ $index + 1 }}
                            </div>
                        @endforeach
                    </div>
                    <div class="card-footer border-secondary text-center p-3">
                        <button type="submit" class="btn btn-success w-100 fw-bold" onclick="return confirm('Yakin ingin menyelesaikan ujian?')">
                            SUBMIT UJIAN
                        </button>
                    </div>
                </div>
            </div>

            <div class="col-lg-9 col-md-8 order-md-1">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="text-warning m-0">{{ $subject->name }}</h4>
                    <span class="badge bg-secondary">Sisa Waktu: --:--</span>
                </div>

                @foreach($questions as $index => $q)
                <div class="card card-question shadow-lg question-step" id="question-{{ $index }}">
                    <div class="card-body p-4 p-md-5">
                        <h5 class="text-secondary mb-4">Pertanyaan No. {{ $index + 1 }}</h5>
                        <p class="fs-5 mb-5 lh-base">{{ $q->question_text }}</p>
                        
                        <div class="list-group">
                            @foreach(['a', 'b', 'c', 'd'] as $opt)
                                <label class="list-group-item p-3 d-flex align-items-center cursor-pointer">
                                    <input class="form-check-input me-3" type="radio" 
                                           name="answers[{{ $q->id }}]" 
                                           value="{{ $opt }}" 
                                           onchange="markAnswered({{ $index }})">
                                    <span>{{ strtoupper($opt) }}. {{ $q->{'option_'.$opt} }}</span>
                                </label>
                            @endforeach
                        </div>

                        <div class="d-flex justify-content-between mt-5">
                            @if($index > 0)
                                <button type="button" class="btn btn-outline-gold px-4" onclick="goToQuestion({{ $index - 1 }})">
                                    &larr; Sebelumnya
                                </button>
                            @else
                                <div></div>
                            @endif

                            @if($index < count($questions) - 1)
                                <button type="button" class="btn btn-gold px-4" onclick="goToQuestion({{ $index + 1 }})">
                                    Selanjutnya &rarr;
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </form>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        goToQuestion(0);
    });

    function goToQuestion(index) {
        document.querySelectorAll('.question-step').forEach(el => el.classList.remove('active'));
        let currentQ = document.getElementById('question-' + index);
        if(currentQ) currentQ.classList.add('active');

        document.querySelectorAll('.nav-box').forEach(el => el.classList.remove('active'));
        let currentNav = document.getElementById('nav-' + index);
        if(currentNav) currentNav.classList.add('active');
    }

    function markAnswered(index) {
        document.getElementById('nav-' + index).classList.add('answered');
    }
</script>

</body>
</html>