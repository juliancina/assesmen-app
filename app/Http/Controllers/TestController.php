<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Subject;
use App\Models\Question;

class TestController extends Controller
{
    /**
     * Menampilkan Halaman Dashboard (Daftar Mata Pelajaran)
     */
    public function dashboard()
    {
        // Mengambil semua data mata pelajaran
        $subjects = Subject::all();
        
        // Mengirim data ke view dashboard
        return view('test.dashboard', compact('subjects'));
    }

    /**
     * Menampilkan Halaman Ujian berdasarkan Mata Pelajaran yang dipilih
     * Menggunakan Route Model Binding (otomatis cari Subject berdasarkan ID)
     */
    public function exam(Subject $subject)
    {
        $questions = $subject->questions; 
        
        return view('test.exam', compact('subject', 'questions'));
    }

    /**
     * Memproses Jawaban dan Menghitung Skor
     */
    public function submit(Request $request)
    {
        // Mengambil array jawaban dari form
        $userAnswers = $request->input('answers');
        
        $score = 0;
        $total = 0;
        
        // Cek apakah user mengirim jawaban
        if ($userAnswers) {
            foreach ($userAnswers as $question_id => $userAnswer) {
                // Cari soal berdasarkan ID untuk memastikan kunci jawaban valid
                $question = Question::find($question_id);
                
                if ($question) {
                    $total++; // Hitung total soal yang dikerjakan
                    
                    // Bandingkan jawaban user dengan kunci jawaban di database
                    if ($question->correct_answer === $userAnswer) {
                        $score++;
                    }
                }
            }
        }

    
        if ($total === 0) {
            // Fallback jika tidak ada jawaban yg terdeteksi (opsional, tergantung logika bisnis)
             $finalScore = 0;
        } else {
            // Hitung nilai skala 100
            $finalScore = ($score / $total) * 100;
        }

        return view('test.result', compact('score', 'total', 'finalScore'));
    }
}