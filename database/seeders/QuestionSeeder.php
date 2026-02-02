<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Subject;
use App\Models\Question;

class QuestionSeeder extends Seeder
{
    public function run(): void
    {
        // Data Soal Lengkap (SMA Kelas 10)
        $dataMapel = [
            'Bahasa Indonesia' => [
                [
                    'text' => 'Teks laporan hasil observasi adalah teks yang berisi penjabaran umum mengenai sesuatu yang didasarkan pada hasil kegiatan...',
                    'a' => 'Penelitian', 'b' => 'Observasi', 'c' => 'Wawancara', 'd' => 'Studi Pustaka',
                    'key' => 'b'
                ],
                [
                    'text' => 'Berikut ini yang merupakan struktur teks laporan hasil observasi adalah...',
                    'a' => 'Pernyataan umum, deskripsi bagian, deskripsi manfaat',
                    'b' => 'Orientasi, komplikasi, resolusi',
                    'c' => 'Tesis, argumentasi, penegasan ulang',
                    'd' => 'Abstraksi, orientasi, krisis',
                    'key' => 'a'
                ],
                [
                    'text' => 'Bacalah kalimat berikut: "Wayang adalah seni pertunjukan yang telah ditetapkan sebagai warisan budaya asli Indonesia." Kalimat tersebut termasuk dalam bagian...',
                    'a' => 'Deskripsi bagian', 'b' => 'Deskripsi manfaat', 'c' => 'Pernyataan umum/definisi', 'd' => 'Penutup',
                    'key' => 'c'
                ],
                [
                    'text' => 'Kata "menetralisir" dalam kalimat "Hutan bakau dapat menetralisir racun" memiliki makna...',
                    'a' => 'Membuat menjadi beracun', 'b' => 'Menawarkan atau menghilangkan sifat racun', 'c' => 'Menyebarkan racun', 'd' => 'Menyerap air laut',
                    'key' => 'b'
                ],
                [
                    'text' => 'Teks anekdot merupakan cerita singkat yang menarik karena lucu dan mengesankan. Tujuan utama teks anekdot adalah...',
                    'a' => 'Menghibur semata', 'b' => 'Mengkritik atau menyindir', 'c' => 'Menjelaskan berita', 'd' => 'Menggambarkan objek',
                    'key' => 'b'
                ]
            ],
            'Bahasa Inggris' => [
                [
                    'text' => 'The Eiffel Tower is an iconic landmark in Paris. It was built for the 1889 World\'s Fair. The text above is an example of...',
                    'a' => 'Narrative Text', 'b' => 'Recount Text', 'c' => 'Descriptive Text', 'd' => 'Procedure Text',
                    'key' => 'c'
                ],
                [
                    'text' => 'Which of the following is the social function of Descriptive Text?',
                    'a' => 'To amuse the reader', 'b' => 'To describe a particular person, place, or thing', 'c' => 'To explain how to make something', 'd' => 'To retell past events',
                    'key' => 'b'
                ],
                [
                    'text' => '"Peter is the youngest in our family. He is fourteen years old." The antonym of the word "youngest" is...',
                    'a' => 'Oldest', 'b' => 'Smallest', 'c' => 'Tallest', 'd' => 'Smartest',
                    'key' => 'a'
                ],
                [
                    'text' => 'Read the sentence: "The classroom is clean and tidy." The adjective in the sentence is...',
                    'a' => 'Classroom', 'b' => 'Is', 'c' => 'Clean', 'd' => 'The',
                    'key' => 'c'
                ],
                [
                    'text' => 'What is the generic structure of Descriptive Text?',
                    'a' => 'Orientation - Complication - Resolution',
                    'b' => 'Identification - Description',
                    'c' => 'Goal - Materials - Steps',
                    'd' => 'Thesis - Arguments - Recommendation',
                    'key' => 'b'
                ]
            ],
            'Pendidikan Pancasila' => [
                [
                    'text' => 'Badan yang dibentuk untuk menyelidiki usaha-usaha persiapan kemerdekaan Indonesia disebut...',
                    'a' => 'PPKI', 'b' => 'BPUPKI', 'c' => 'Panitia Sembilan', 'd' => 'KNIP',
                    'key' => 'b'
                ],
                [
                    'text' => 'Salah satu usulan dasar negara yang disampaikan oleh Ir. Soekarno pada tanggal 1 Juni 1945 adalah...',
                    'a' => 'Peri Kebangsaan', 'b' => 'Kesejahteraan Sosial', 'c' => 'Mufakat atau Demokrasi', 'd' => 'Persatuan',
                    'key' => 'c'
                ],
                [
                    'text' => 'Pancasila sebagai dasar negara tertuang dalam Pembukaan UUD 1945 alinea ke...',
                    'a' => 'Satu', 'b' => 'Dua', 'c' => 'Tiga', 'd' => 'Empat',
                    'key' => 'd'
                ],
                [
                    'text' => 'Sikap yang mencerminkan sila ketiga "Persatuan Indonesia" adalah...',
                    'a' => 'Menghormati orang yang sedang beribadah',
                    'b' => 'Menggunakan produk dalam negeri',
                    'c' => 'Melakukan musyawarah untuk mufakat',
                    'd' => 'Bersikap adil kepada sesama',
                    'key' => 'b'
                ],
                [
                    'text' => 'Pancasila sebagai pandangan hidup bangsa mengandung arti bahwa...',
                    'a' => 'Pancasila adalah hukum tertinggi',
                    'b' => 'Pancasila menjadi pedoman tingkah laku sehari-hari',
                    'c' => 'Pancasila hanya untuk pejabat negara',
                    'd' => 'Pancasila adalah simbol negara semata',
                    'key' => 'b'
                ]
            ],
            'Sejarah Indonesia' => [
                [
                    'text' => 'Kata sejarah berasal dari bahasa Arab "Syajaratun" yang berarti...',
                    'a' => 'Akar', 'b' => 'Batang', 'c' => 'Pohon', 'd' => 'Daun',
                    'key' => 'c'
                ],
                [
                    'text' => 'Cara berpikir sejarah yang memanjang dalam waktu tetapi terbatas dalam ruang disebut...',
                    'a' => 'Sinkronik', 'b' => 'Diakronik', 'c' => 'Kronologis', 'd' => 'Anakronisme',
                    'key' => 'b'
                ],
                [
                    'text' => 'Sumber sejarah yang berupa benda-benda peninggalan masa lampau disebut...',
                    'a' => 'Sumber tertulis', 'b' => 'Sumber lisan', 'c' => 'Artefak', 'd' => 'Fosil',
                    'key' => 'c'
                ],
                [
                    'text' => 'Manusia purba yang ditemukan di Sangiran dan paling banyak ditemukan di Indonesia adalah jenis...',
                    'a' => 'Meganthropus Paleojavanicus',
                    'b' => 'Pithecanthropus Erectus',
                    'c' => 'Homo Sapiens',
                    'd' => 'Homo Wajakensis',
                    'key' => 'b'
                ],
                [
                    'text' => 'Salah satu ciri kehidupan manusia pada masa berburu dan meramu tingkat awal adalah...',
                    'a' => 'Menetap di gua (Abris Sous Roche)',
                    'b' => 'Bercocok tanam',
                    'c' => 'Nomaden (berpindah-pindah)',
                    'd' => 'Mengenal sistem kepercayaan',
                    'key' => 'c'
                ]
            ],
            'Seni Budaya' => [
                [
                    'text' => 'Karya seni rupa yang memiliki ukuran panjang, lebar, dan tinggi, serta dapat dilihat dari segala arah disebut seni rupa...',
                    'a' => 'Dua Dimensi', 'b' => 'Tiga Dimensi', 'c' => 'Murni', 'd' => 'Terapan',
                    'key' => 'b'
                ],
                [
                    'text' => 'Unsur seni rupa yang paling dasar dan terbentuk dari hubungan antar titik adalah...',
                    'a' => 'Bidang', 'b' => 'Warna', 'c' => 'Garis', 'd' => 'Tekstur',
                    'key' => 'c'
                ],
                [
                    'text' => 'Warna primer atau warna pokok terdiri dari...',
                    'a' => 'Merah, Kuning, Hijau',
                    'b' => 'Merah, Kuning, Biru',
                    'c' => 'Putih, Hitam, Abu-abu',
                    'd' => 'Merah, Biru, Ungu',
                    'key' => 'b'
                ],
                [
                    'text' => 'Karya seni yang dibuat dengan tujuan utama untuk dinikmati keindahannya saja disebut seni rupa...',
                    'a' => 'Terapan (Applied Art)',
                    'b' => 'Murni (Fine Art)',
                    'c' => 'Desain',
                    'd' => 'Kriya',
                    'key' => 'b'
                ],
                [
                    'text' => 'Teknik melukis dengan sapuan warna tipis sehingga hasilnya transparan disebut teknik...',
                    'a' => 'Plakat', 'b' => 'Aquarel', 'c' => 'Pointilis', 'd' => 'Arsir',
                    'key' => 'b'
                ]
            ]
        ];

        // Eksekusi Simpan ke Database
        foreach ($dataMapel as $namaMapel => $soalSoal) {
            $subject = Subject::firstOrCreate(['name' => $namaMapel]);

            foreach ($soalSoal as $soal) {
                Question::create([
                    'subject_id' => $subject->id,
                    'question_text' => $soal['text'],
                    'option_a' => $soal['a'],
                    'option_b' => $soal['b'],
                    'option_c' => $soal['c'],
                    'option_d' => $soal['d'],
                    'correct_answer' => $soal['key']
                ]);
            }
        }
    }
}