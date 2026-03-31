<?php
require_once 'config.php';
check_auth('student');

$exam_id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$student_id = $_SESSION['user_id'];

if (!$exam_id)
    redirect('student_dashboard.php');

// Check if exam exists and is active
$stmt = $pdo->prepare("SELECT * FROM exams WHERE id = ? AND is_active = 1");
$stmt->execute([$exam_id]);
$exam = $stmt->fetch();

if (!$exam)
    redirect('student_dashboard.php');

// Check if student already took it
$stmt = $pdo->prepare("SELECT id FROM results WHERE exam_id = ? AND student_id = ?");
$stmt->execute([$exam_id, $student_id]);
if ($stmt->fetch()) {
    redirect('student_dashboard.php'); // Already taken
}

// Fetch questions
$stmt = $pdo->prepare("SELECT id, question_text, option_a, option_b, option_c, option_d FROM questions WHERE exam_id = ? ORDER BY RAND()");
$stmt->execute([$exam_id]);
$questions = $stmt->fetchAll();

if (empty($questions)) {
    die("This exam has no questions setup yet.");
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Take Exam - <?php echo htmlspecialchars($exam['title']); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

        body {
            font-family: 'Inter', sans-serif;
        }

        .animate-fade {
            animation: fadeIn 0.4s ease-out forwards;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(15px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
    <script>
        // Timer Logic
        let durationMinutes = <?php echo $exam['duration_minutes']; ?>;
        let timeRemaining = durationMinutes * 60; // seconds

        function updateTimer() {
            let minutes = Math.floor(timeRemaining / 60);
            let seconds = timeRemaining % 60;

            document.getElementById('timer-display').innerText =
                (minutes < 10 ? '0' : '') + minutes + ':' +
                (seconds < 10 ? '0' : '') + seconds;

            if (timeRemaining <= 300) {
                // Last 5 minutes warning
                document.getElementById('timer-container').classList.replace('bg-blue-100', 'bg-red-100');
                document.getElementById('timer-container').classList.replace('text-blue-800', 'text-red-800');
                document.getElementById('timer-container').classList.replace('border-blue-200', 'border-red-200');
                document.getElementById('timer-container').classList.add('animate-pulse');
            }

            if (timeRemaining <= 0) {
                document.getElementById('exam-form').submit();
            } else {
                timeRemaining--;
                setTimeout(updateTimer, 1000);
            }
        }

        function confirmSubmit() {
            Swal.fire({
                title: 'Submit Exam?',
                text: "Are you sure you want to submit your exam now? You cannot undo this.",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#2563eb',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Yes, submit it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('exam-form').submit();
                }
            });
        }

        // Pagination Logic
        let currentQuestion = 0;
        const totalQuestions = <?php echo count($questions); ?>;

        function showQuestion(index) {
            document.querySelectorAll('.question-card').forEach(card => {
                card.classList.add('hidden');
                card.classList.remove('animate-fade');
            });

            const cardToShow = document.querySelector(`.question-card[data-index="${index}"]`);
            if (cardToShow) {
                cardToShow.classList.remove('hidden');
                // Force reflow
                void cardToShow.offsetWidth;
                cardToShow.classList.add('animate-fade');
            }

            // Update buttons
            document.getElementById('prev-btn').classList.toggle('hidden', index === 0);

            if (index === totalQuestions - 1) {
                document.getElementById('next-btn').classList.add('hidden');
                document.getElementById('submit-btn').classList.remove('hidden');
            } else {
                document.getElementById('next-btn').classList.remove('hidden');
                document.getElementById('submit-btn').classList.add('hidden');
            }

            // Update progress bar
            const progress = ((index) / totalQuestions) * 100;
            const progressTarget = ((index + 1) / totalQuestions) * 100;

            const progressBar = document.getElementById('progress-bar');
            if (progressBar) {
                progressBar.style.width = `${progressTarget}%`;
            }
        }

        function nextQuestion() {
            if (currentQuestion < totalQuestions - 1) {
                currentQuestion++;
                showQuestion(currentQuestion);
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
        }

        function prevQuestion() {
            if (currentQuestion > 0) {
                currentQuestion--;
                showQuestion(currentQuestion);
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
        }

        window.onload = function () {
            updateTimer();
            showQuestion(0);
        };
    </script>
</head>

<body class="bg-gray-100 pb-20 select-none"> <!-- Prevent easy copying -->
    <!-- Progress Bar -->
    <div class="fixed top-0 left-0 w-full h-1.5 bg-gray-200 z-[60]">
        <div id="progress-bar" class="h-full bg-indigo-600 transition-all duration-300 ease-out" style="width: 0%">
        </div>
    </div>

    <!-- Sticky header with Timer -->
    <div class="bg-white shadow-sm border-b border-gray-200 sticky top-1.5 z-50">
        <div class="container mx-auto px-4 py-3 flex justify-between items-center max-w-4xl">
            <div>
                <h1 class="text-xl font-bold text-gray-800"><?php echo htmlspecialchars($exam['title']); ?></h1>
                <p class="text-xs text-gray-500 font-medium"><?php echo htmlspecialchars($exam['subject']); ?></p>
            </div>
            <div id="timer-container"
                class="bg-blue-100 text-blue-800 border border-blue-200 px-4 py-2 rounded-xl flex items-center gap-2 font-bold text-xl shadow-sm transition-colors duration-300">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span id="timer-display">--:--</span>
            </div>
        </div>
    </div>

    <div class="container mx-auto mt-8 p-4 max-w-4xl">
        <form id="exam-form" method="POST" action="submit_exam.php">
            <input type="hidden" name="exam_id" value="<?php echo $exam['id']; ?>">

            <div id="questions-container">
                <?php foreach ($questions as $index => $q): ?>
                    <div class="question-card <?php echo $index === 0 ? 'block' : 'hidden'; ?> animate-fade"
                        data-index="<?php echo $index; ?>">
                        <div
                            class="bg-white rounded-2xl shadow-sm border border-gray-200 p-8 transition-shadow hover:shadow-md">
                            <div class="mb-6 flex justify-between items-end border-b border-gray-100 pb-4">
                                <span
                                    class="bg-indigo-100 text-indigo-700 text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider">
                                    Question <?php echo $index + 1; ?> of <?php echo count($questions); ?>
                                </span>
                            </div>
                            <h3 class="text-xl font-semibold text-gray-800 mb-6 leading-relaxed">
                                <?php echo nl2br(htmlspecialchars($q['question_text'])); ?>
                            </h3>

                            <div class="space-y-3">
                                <label
                                    class="flex items-center p-3 border border-gray-200 rounded-xl hover:bg-blue-50 cursor-pointer transition">
                                    <input type="radio" name="q_<?php echo $q['id']; ?>" value="A"
                                        class="w-5 h-5 text-blue-600 border-gray-300 focus:ring-blue-500">
                                    <span class="ml-3 text-gray-700"><?php echo htmlspecialchars($q['option_a']); ?></span>
                                </label>

                                <label
                                    class="flex items-center p-3 border border-gray-200 rounded-xl hover:bg-blue-50 cursor-pointer transition">
                                    <input type="radio" name="q_<?php echo $q['id']; ?>" value="B"
                                        class="w-5 h-5 text-blue-600 border-gray-300 focus:ring-blue-500">
                                    <span class="ml-3 text-gray-700"><?php echo htmlspecialchars($q['option_b']); ?></span>
                                </label>

                                <?php if (!empty($q['option_c'])): ?>
                                    <label
                                        class="flex items-center p-3 border border-gray-200 rounded-xl hover:bg-blue-50 cursor-pointer transition">
                                        <input type="radio" name="q_<?php echo $q['id']; ?>" value="C"
                                            class="w-5 h-5 text-blue-600 border-gray-300 focus:ring-blue-500">
                                        <span class="ml-3 text-gray-700"><?php echo htmlspecialchars($q['option_c']); ?></span>
                                    </label>
                                <?php endif; ?>

                                <?php if (!empty($q['option_d'])): ?>
                                    <label
                                        class="flex items-center p-3 border border-gray-200 rounded-xl hover:bg-blue-50 cursor-pointer transition">
                                        <input type="radio" name="q_<?php echo $q['id']; ?>" value="D"
                                            class="w-5 h-5 text-blue-600 border-gray-300 focus:ring-blue-500">
                                        <span class="ml-3 text-gray-700"><?php echo htmlspecialchars($q['option_d']); ?></span>
                                    </label>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Navigation Bar -->
                <div
                    class="mt-8 bg-white p-5 rounded-2xl shadow-sm border border-gray-200 flex justify-between items-center z-40 sticky bottom-4">
                    <button type="button" id="prev-btn" onclick="prevQuestion()"
                        class="hidden px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold rounded-xl transition flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7">
                            </path>
                        </svg>
                        Previous
                    </button>
                    <div class="flex-grow"></div>
                    <button type="button" id="next-btn" onclick="nextQuestion()"
                        class="px-8 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-xl shadow border border-indigo-700 transition flex items-center gap-2">
                        Next
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7">
                            </path>
                        </svg>
                    </button>
                    <button type="button" id="submit-btn" onclick="confirmSubmit()"
                        class="hidden px-8 py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl shadow border border-emerald-700 transition transform hover:-translate-y-0.5 flex items-center gap-2">
                        Submit Exam
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7">
                            </path>
                        </svg>
                    </button>
                </div>
        </form>
    </div>
</body>

</html>