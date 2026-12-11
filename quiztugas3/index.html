<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz Seru Sejarah Indonesia</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-gradient-to-br from-orange-400 to-purple-600 min-h-screen flex items-center justify-center p-4">

    <div class="bg-white w-full max-w-xl rounded-2xl shadow-2xl p-6 md:p-8">

        <!-- HEADER -->
        <div class="flex justify-between items-center mb-6 border-b pb-4">
            <h1 class="text-2xl font-bold text-orange-600">
                🇮🇩 Quiz Sejarah Indonesia
            </h1>

            <div id="score-board" class="text-sm font-semibold bg-orange-50 text-orange-700 px-3 py-1 rounded-full">
                Skor: <span id="score">0</span>
            </div>
        </div>

        <!-- QUIZ -->
        <div id="quiz-screen">

            <div class="flex justify-between text-xs font-semibold text-gray-400 mb-3 uppercase">
                <span>Pengetahuan Sejarah</span>
                <span>Soal <span id="current-question-num">1</span> dari 10</span>
            </div>

            <h2 id="question-text" class="text-lg md:text-xl font-semibold mb-6 text-gray-800">
                Pertanyaan akan muncul di sini.
            </h2>

            <div id="answer-buttons" class="grid grid-cols-1 gap-3">
            </div>

        </div>

        <!-- HASIL -->
        <div id="result-screen" class="hidden text-center py-8">

            <h2 class="text-3xl font-bold text-gray-800 mb-2">
                Quiz Selesai!
            </h2>

            <p class="text-gray-600 mb-6">
                Terima kasih sudah belajar sejarah Indonesia.
            </p>

            <div class="bg-orange-50 p-6 rounded-xl mb-6">
                <p class="text-sm text-gray-500 uppercase">
                    Skor Akhir Anda
                </p>

                <p id="final-score" class="text-4xl font-extrabold text-orange-600 mt-2">
                    0 / 10
                </p>

                <p id="result-message" class="mt-3 font-semibold text-gray-700">
                </p>
            </div>

            <button onclick="startQuiz()"
                class="w-full bg-orange-600 hover:bg-orange-700 text-white font-semibold py-3 px-6 rounded-xl">
                Main Lagi 🔄
            </button>

        </div>

    </div>

<script>

    // DATA SOAL SEJARAH INDONESIA
    const questionBank = [
        {
            question: "Kapan Indonesia memproklamasikan kemerdekaannya?",
            answers: ["17 Agustus 1945", "10 November 1945", "1 Juni 1945", "28 Oktober 1928"],
            correct: "17 Agustus 1945"
        },
        {
            question: "Siapa yang membacakan teks Proklamasi Kemerdekaan Indonesia?",
            answers: ["Mohammad Hatta", "Soekarno", "Sutan Sjahrir", "Ki Hajar Dewantara"],
            correct: "Soekarno"
        },
        {
            question: "Siapa wakil presiden pertama Indonesia?",
            answers: ["Soeharto", "Mohammad Yamin", "Mohammad Hatta", "Sutan Sjahrir"],
            correct: "Mohammad Hatta"
        },
        {
            question: "Apa nama organisasi yang didirikan pada 20 Mei 1908?",
            answers: ["Sarekat Islam", "Budi Utomo", "Indische Partij", "Perhimpunan Indonesia"],
            correct: "Budi Utomo"
        },
        {
            question: "Kapan peristiwa Sumpah Pemuda terjadi?",
            answers: ["17 Agustus 1945", "1 Juni 1945", "28 Oktober 1928", "20 Mei 1908"],
            correct: "28 Oktober 1928"
        },
        {
            question: "Siapa tokoh yang dikenal sebagai Bapak Pendidikan Nasional?",
            answers: ["Ki Hajar Dewantara", "Soekarno", "Mohammad Hatta", "Jenderal Sudirman"],
            correct: "Ki Hajar Dewantara"
        },
        {
            question: "Apa nama badan yang dibentuk untuk mempersiapkan kemerdekaan Indonesia pada tahun 1945?",
            answers: ["VOC", "BPUPKI", "KNIP", "ASEAN"],
            correct: "BPUPKI"
        },
        {
            question: "Siapa tokoh yang menjahit bendera Merah Putih pertama?",
            answers: ["R.A. Kartini", "Dewi Sartika", "Fatmawati", "Cut Nyak Dien"],
            correct: "Fatmawati"
        },
        {
            question: "Di kota manakah Konferensi Asia Afrika dilaksanakan pada tahun 1955?",
            answers: ["Jakarta", "Yogyakarta", "Surabaya", "Bandung"],
            correct: "Bandung"
        },
        {
            question: "Tanggal 10 November diperingati sebagai hari apa di Indonesia?",
            answers: ["Hari Pahlawan", "Hari Kemerdekaan", "Hari Pendidikan Nasional", "Hari Kebangkitan Nasional"],
            correct: "Hari Pahlawan"
        }
    ];

    let questions = [];
    let currentQuestion = 0;
    let score = 0;
    let answered = false;

    // MEMULAI QUIZ
    function startQuiz() {

        questions = [...questionBank];

        // Acak soal
        questions.sort(() => Math.random() - 0.5);

        currentQuestion = 0;
        score = 0;

        document.getElementById("score").textContent = score;

        document.getElementById("quiz-screen").classList.remove("hidden");
        document.getElementById("result-screen").classList.add("hidden");
        document.getElementById("score-board").classList.remove("hidden");

        showQuestion();
    }

    // MENAMPILKAN SOAL
    function showQuestion() {

        answered = false;

        const q = questions[currentQuestion];

        document.getElementById("question-text").textContent = q.question;

        document.getElementById("current-question-num").textContent = currentQuestion + 1;

        const buttons = document.getElementById("answer-buttons");

        buttons.innerHTML = "";

        // Acak jawaban
        const answers = [...q.answers].sort(() => Math.random() - 0.5);

        answers.forEach(answer => {

            const button = document.createElement("button");

            button.textContent = answer;

            button.className =
                "w-full text-left p-4 rounded-xl border-2 border-gray-200 hover:border-orange-500 hover:bg-orange-50 font-medium transition";

            button.onclick = function() {
                checkAnswer(button, answer);
            };

            buttons.appendChild(button);

        });
    }

    // MEMERIKSA JAWABAN
    function checkAnswer(button, answer) {

        if (answered) return;

        answered = true;

        const correctAnswer = questions[currentQuestion].correct;

        const buttons = document.getElementById("answer-buttons").children;

        if (answer === correctAnswer) {

            score += 10;

            document.getElementById("score").textContent = score;

        }

        // Menampilkan jawaban benar dan salah
        Array.from(buttons).forEach(btn => {

            btn.disabled = true;

            if (btn.textContent === correctAnswer) {

                btn.classList.add(
                    "bg-green-100",
                    "border-green-500",
                    "text-green-800"
                );

            } else if (btn === button) {

                btn.classList.add(
                    "bg-red-100",
                    "border-red-500",
                    "text-red-800"
                );

            }

        });

        // Lanjut ke soal berikutnya
        setTimeout(function() {

            currentQuestion++;

            if (currentQuestion < questions.length) {

                showQuestion();

            } else {

                showResult();

            }

        }, 1000);

    }

    // MENAMPILKAN HASIL
    function showResult() {

        document.getElementById("quiz-screen").classList.add("hidden");

        document.getElementById("score-board").classList.add("hidden");

        document.getElementById("result-screen").classList.remove("hidden");

        document.getElementById("final-score").textContent =
            (score / 10) + " / 10";

        if (score >= 80) {

            document.getElementById("result-message").textContent =
                "Hebat! Kamu menguasai sejarah Indonesia!";

        } else if (score >= 50) {

            document.getElementById("result-message").textContent =
                "Bagus! Terus tingkatkan pengetahuan sejarahmu!";

        } else {

            document.getElementById("result-message").textContent =
                "Tetap semangat belajar sejarah Indonesia!";

        }

    }

    // JALANKAN QUIZ
    startQuiz();

</script>

</body>
</html>
