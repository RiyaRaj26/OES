<?php
require_once 'config.php';
check_auth('student');

$result_id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if (!$result_id)
    redirect('student_dashboard.php');

// Fetch result and verify it belongs to this student
$stmt = $pdo->prepare("
    SELECT r.*, e.title, e.subject, e.passing_score 
    FROM results r 
    JOIN exams e ON r.exam_id = e.id 
    WHERE r.id = ? AND r.student_id = ?
");
$stmt->execute([$result_id, $_SESSION['user_id']]);
$result = $stmt->fetch();

if (!$result)
    redirect('student_dashboard.php');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exam Result -
        <?php echo htmlspecialchars($result['title']); ?>
    </title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-gray-50 flex items-center justify-center min-h-screen p-4">

    <div
        class="bg-white rounded-3xl shadow-xl w-full max-w-lg p-8 transform transition-all duration-500 hover:scale-[1.01] relative overflow-hidden">

        <?php if ($result['passed']): ?>
            <div class="absolute top-0 left-0 w-full h-2 bg-gradient-to-r from-emerald-400 to-teal-500"></div>
            <!-- Confetti script -->
            <script>
                window.onload = function () {
                    var duration = 3 * 1000;
                    var animationEnd = Date.now() + duration;
                    var defaults = { startVelocity: 30, spread: 360, ticks: 60, zIndex: 0 };

                    function randomInRange(min, max) {
                        return Math.random() * (max - min) + min;
                    }

                    var interval = setInterval(function () {
                        var timeLeft = animationEnd - Date.now();
                        if (timeLeft <= 0) {
                            return clearInterval(interval);
                        }
                        var particleCount = 50 * (timeLeft / duration);
                        confetti(Object.assign({}, defaults, { particleCount, origin: { x: randomInRange(0.1, 0.3), y: Math.random() - 0.2 } }));
                        confetti(Object.assign({}, defaults, { particleCount, origin: { x: randomInRange(0.7, 0.9), y: Math.random() - 0.2 } }));
                    }, 250);
                };
            </script>
        <?php else: ?>
            <div class="absolute top-0 left-0 w-full h-2 bg-gradient-to-r from-rose-400 to-red-500"></div>
        <?php endif; ?>

        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-gray-800 tracking-tight">Exam Submitted!</h1>
            <p class="text-gray-500 mt-2 font-medium">
                <?php echo htmlspecialchars($result['title']); ?>
            </p>
        </div>

        <div class="flex justify-center mb-8">
            <div
                class="relative w-48 h-48 rounded-full border-[10px] <?php echo $result['passed'] ? 'border-emerald-100 bg-emerald-50 text-emerald-600' : 'border-rose-100 bg-rose-50 text-rose-600'; ?> flex flex-col items-center justify-center shadow-inner">
                <span class="text-5xl font-black">
                    <?php echo number_format($result['score'], 1); ?>%
                </span>
                <span class="text-sm font-semibold uppercase tracking-wider mt-2">
                    <?php echo $result['passed'] ? 'Passed' : 'Failed'; ?>
                </span>

                <!-- Decorative Icon based on result -->
                <div
                    class="absolute -bottom-4 -right-4 w-12 h-12 rounded-full flex items-center justify-center shadow-lg <?php echo $result['passed'] ? 'bg-emerald-500 text-white' : 'bg-rose-500 text-white'; ?>">
                    <?php if ($result['passed']): ?>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                        </svg>
                    <?php else: ?>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="bg-gray-50 rounded-2xl p-6 border border-gray-100 mb-8">
            <div class="grid grid-cols-2 gap-y-4 gap-x-6">
                <div>
                    <p class="text-xs text-gray-500 uppercase font-semibold tracking-wider">Total Questions</p>
                    <p class="text-xl font-bold text-gray-800">
                        <?php echo $result['total_questions']; ?>
                    </p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 uppercase font-semibold tracking-wider">Correct Answers</p>
                    <p
                        class="text-xl font-bold <?php echo $result['passed'] ? 'text-emerald-600' : 'text-gray-800'; ?>">
                        <?php echo $result['correct_answers']; ?>
                    </p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 uppercase font-semibold tracking-wider">Passing Mark</p>
                    <p class="text-lg font-bold text-gray-800">
                        <?php echo $result['passing_score']; ?>%
                    </p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 uppercase font-semibold tracking-wider">Date Taken</p>
                    <p class="text-sm font-semibold text-gray-800 mt-1">
                        <?php echo date('M d, Y', strtotime($result['submitted_at'])); ?>
                    </p>
                </div>
            </div>
        </div>

        <div class="text-center">
            <a href="student_dashboard.php"
                class="inline-flex items-center justify-center w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-3.5 px-8 rounded-xl shadow-lg hover:shadow-xl transition-all duration-200 transform hover:-translate-y-0.5">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                Return to Dashboard
            </a>
        </div>
    </div>

</body>

</html>