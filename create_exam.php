<?php
require_once 'config.php';
check_auth('teacher');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $subject = trim($_POST['subject']);
    $duration = (int) $_POST['duration'];
    $passing_score = (int) $_POST['passing_score'];
    $teacher_id = $_SESSION['user_id'];

    if (!empty($title) && !empty($subject) && $duration > 0) {
        $stmt = $pdo->prepare("INSERT INTO exams (title, subject, teacher_id, duration_minutes, passing_score) VALUES (?, ?, ?, ?, ?)");
        if ($stmt->execute([$title, $subject, $teacher_id, $duration, $passing_score])) {
            $exam_id = $pdo->lastInsertId();
            redirect("manage_questions.php?id=$exam_id");
        }
    } else {
        $error = "Please fill in all required fields correctly.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Exam - OES</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-gray-50 pb-20">
    <nav class="bg-indigo-900 text-white p-4 shadow-md sticky top-0 z-50">
        <div class="container mx-auto flex justify-between items-center max-w-6xl">
            <div class="flex items-center gap-3">
                <a href="teacher_dashboard.php" class="text-indigo-200 hover:text-white transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                </a>
                <h1 class="text-xl font-bold tracking-tight">OES Teacher - Create Exam</h1>
            </div>
        </div>
    </nav>

    <div class="container mx-auto mt-8 p-4 max-w-3xl">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
            <div class="flex items-center gap-3 mb-6">
                <div class="bg-indigo-100 p-2.5 rounded-lg text-indigo-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </div>
                <h2 class="text-2xl font-bold text-gray-800">Exam Details</h2>
            </div>

            <?php if (isset($error)): ?>
                <script>
                    document.addEventListener("DOMContentLoaded", function () {
                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: 'error',
                            title: <?php echo json_encode($error); ?>,
                            showConfirmButton: false,
                            timer: 3000,
                            timerProgressBar: true
                        });
                    });
                </script>
            <?php endif; ?>

            <form method="POST" action="" id="create-exam-form" class="space-y-6"
                onsubmit="document.getElementById('save-btn').innerHTML = '<svg class=\'animate-spin h-5 w-5 mr-3 text-white inline\' xmlns=\'http://www.w3.org/2000/svg\' fill=\'none\' viewBox=\'0 0 24 24\'><circle class=\'opacity-25\' cx=\'12\' cy=\'12\' r=\'10\' stroke=\'currentColor\' stroke-width=\'4\'></circle><path class=\'opacity-75\' fill=\'currentColor\' d=\'M4 12a8 8 0 018-8v8H4z\'></path></svg> Saving...'; document.getElementById('save-btn').disabled = true;">
                <div class="group">
                    <label
                        class="block text-sm font-semibold text-gray-700 mb-2 transition-colors group-focus-within:text-indigo-600">Exam
                        Title <span class="text-red-500">*</span></label>
                    <input type="text" name="title" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-4 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all duration-300 outline-none shadow-sm hover:border-indigo-400 group-focus-within:shadow-md group-focus-within:-translate-y-0.5"
                        placeholder="e.g. Midterm Examination 2026">
                </div>

                <div class="group">
                    <label
                        class="block text-sm font-semibold text-gray-700 mb-2 transition-colors group-focus-within:text-indigo-600">Subject
                        <span class="text-red-500">*</span></label>
                    <input type="text" name="subject" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-4 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all duration-300 outline-none shadow-sm hover:border-indigo-400 group-focus-within:shadow-md group-focus-within:-translate-y-0.5"
                        placeholder="e.g. Computer Science 101">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="group">
                        <label
                            class="block text-sm font-semibold text-gray-700 mb-2 transition-colors group-focus-within:text-indigo-600">Duration
                            (minutes) <span class="text-red-500">*</span></label>
                        <input type="number" name="duration" min="5" max="300" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-4 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all duration-300 outline-none shadow-sm hover:border-indigo-400 group-focus-within:shadow-md group-focus-within:-translate-y-0.5"
                            placeholder="60">
                    </div>
                    <div class="group">
                        <label
                            class="block text-sm font-semibold text-gray-700 mb-2 transition-colors group-focus-within:text-indigo-600">Passing
                            Score (%) <span class="text-red-500">*</span></label>
                        <input type="number" name="passing_score" min="1" max="100" value="50" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-4 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all duration-300 outline-none shadow-sm hover:border-indigo-400 group-focus-within:shadow-md group-focus-within:-translate-y-0.5">
                    </div>
                </div>

                <div class="pt-6 flex justify-end gap-4 border-t border-gray-100">
                    <a href="teacher_dashboard.php"
                        class="px-6 py-3 border border-gray-300 text-gray-700 rounded-xl hover:bg-gray-50 transition font-medium">Cancel</a>
                    <button type="submit" id="save-btn"
                        class="px-8 py-3 bg-indigo-600 text-white rounded-xl shadow border border-indigo-700 hover:bg-indigo-700 hover:shadow-lg transition-all duration-300 font-medium transform hover:-translate-y-0.5 disabled:opacity-75 disabled:cursor-not-allowed">
                        Save & Add Questions</button>
                </div>
            </form>
        </div>
    </div>
</body>

</html>