<?php
require_once 'config.php';
check_auth('teacher');

$exam_id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if (!$exam_id)
    redirect('teacher_dashboard.php');

// Verify ownership
$stmt = $pdo->prepare("SELECT * FROM exams WHERE id = ? AND teacher_id = ?");
$stmt->execute([$exam_id, $_SESSION['user_id']]);
$exam = $stmt->fetch();

if (!$exam)
    redirect('teacher_dashboard.php');

// Handle new question submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_question') {
    $q_text = trim($_POST['question_text']);
    $opt_a = trim($_POST['option_a']);
    $opt_b = trim($_POST['option_b']);
    $opt_c = trim($_POST['option_c']);
    $opt_d = trim($_POST['option_d']);
    $correct = $_POST['correct_option'];

    if (!empty($q_text) && !empty($opt_a) && !empty($opt_b)) {
        $stmt = $pdo->prepare("INSERT INTO questions (exam_id, question_text, option_a, option_b, option_c, option_d, correct_option) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$exam_id, $q_text, $opt_a, $opt_b, $opt_c, $opt_d, $correct]);
        $success = "Question added successfully.";
    } else {
        $error = "Please fill in the question and at least options A and B.";
    }
}

// Handle question deletion
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete_question') {
    $q_id = (int) $_POST['question_id'];
    $stmt = $pdo->prepare("DELETE FROM questions WHERE id = ? AND exam_id = ?");
    $stmt->execute([$q_id, $exam_id]);
    $success = "Question deleted.";
}

// Fetch questions
$stmt = $pdo->prepare("SELECT * FROM questions WHERE exam_id = ? ORDER BY id ASC");
$stmt->execute([$exam_id]);
$questions = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Questions -
        <?php echo htmlspecialchars($exam['title']); ?>
    </title>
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
        <div class="container mx-auto flex justify-between items-center max-w-7xl">
            <div class="flex items-center gap-3">
                <a href="teacher_dashboard.php"
                    class="text-indigo-200 hover:text-white transition bg-indigo-800 p-2 rounded-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                </a>
                <h1 class="text-xl font-bold tracking-tight">Manage Questions</h1>
            </div>
            <div class="text-indigo-200 text-sm hidden md:block">
                Exam: <strong class="text-white">
                    <?php echo htmlspecialchars($exam['title']); ?>
                </strong>
            </div>
        </div>
    </nav>

    <div class="container mx-auto mt-8 p-4 max-w-7xl flex flex-col lg:flex-row gap-8">

        <!-- Left Column: Add Question Form -->
        <div class="lg:w-1/3">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sticky top-24">
                <div class="flex items-center gap-2 mb-6 border-b border-gray-100 pb-4">
                    <div class="bg-indigo-100 text-indigo-600 p-2 rounded-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800">Add Question</h3>
                </div>

                <?php if (isset($success)): ?>
                    <script>
                        document.addEventListener("DOMContentLoaded", function () {
                            Swal.fire({
                                toast: true,
                                position: 'top-end',
                                icon: 'success',
                                title: <?php echo json_encode($success); ?>,
                                showConfirmButton: false,
                                timer: 3000,
                                timerProgressBar: true
                            });
                        });
                    </script>
                <?php endif; ?>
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

                <form method="POST" action="" class="space-y-4">
                    <input type="hidden" name="action" value="add_question">

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Question Text <span
                                class="text-red-500">*</span></label>
                        <textarea name="question_text" rows="3" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none text-sm transition"></textarea>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1">Option A <span
                                    class="text-red-500">*</span></label>
                            <input type="text" name="option_a" required
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none text-sm transition">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1">Option B <span
                                    class="text-red-500">*</span></label>
                            <input type="text" name="option_b" required
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none text-sm transition">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1">Option C</label>
                            <input type="text" name="option_c"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none text-sm transition">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1">Option D</label>
                            <input type="text" name="option_d"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none text-sm transition">
                        </div>
                    </div>

                    <div class="pt-2">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Correct Option <span
                                class="text-red-500">*</span></label>
                        <select name="correct_option"
                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none text-sm bg-white font-medium">
                            <option value="A">Option A</option>
                            <option value="B">Option B</option>
                            <option value="C">Option C</option>
                            <option value="D">Option D</option>
                        </select>
                    </div>

                    <div class="pt-4 border-t border-gray-100">
                        <button type="submit"
                            class="w-full py-3 bg-indigo-600 text-white rounded-xl shadow border border-indigo-700 hover:bg-indigo-700 transition font-medium">Add
                            Question</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Right Column: Existing Questions -->
        <div class="lg:w-2/3">
            <div
                class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 mb-6 flex justify-between items-center">
                <div>
                    <h2 class="text-2xl font-bold text-gray-800 border-l-4 border-indigo-500 pl-3">
                        <?php echo htmlspecialchars($exam['title']); ?>
                    </h2>
                    <div class="flex gap-4 mt-2 text-sm text-gray-500 pl-4">
                        <span class="flex items-center gap-1"><svg class="w-4 h-4" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                                </path>
                            </svg>
                            <?php echo count($questions); ?> Questions
                        </span>
                        <span class="flex items-center gap-1"><svg class="w-4 h-4" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg> Passing Score:
                            <?php echo $exam['passing_score']; ?>%
                        </span>
                    </div>
                </div>
            </div>

            <?php if (empty($questions)): ?>
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-16 text-center">
                    <div
                        class="mx-auto w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mb-4 border border-gray-100">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-gray-300" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">No Questions Yet</h3>
                    <p class="text-gray-500 max-w-sm mx-auto">Use the form on the left to start adding multiple-choice
                        questions to this exam.</p>
                </div>
            <?php else: ?>
                <div class="space-y-5">
                    <?php foreach ($questions as $index => $q): ?>
                        <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm hover:shadow-md transition">
                            <div class="flex justify-between items-start mb-4">
                                <h4 class="font-semibold text-gray-800 text-lg leading-snug pr-4">
                                    <span class="text-indigo-500 mr-1">Q
                                        <?php echo $index + 1; ?>.
                                    </span>
                                    <?php echo nl2br(htmlspecialchars($q['question_text'])); ?>
                                </h4>
                                <div class="flex flex-col items-end gap-2">
                                    <span
                                        class="text-xs bg-emerald-50 text-emerald-700 px-3 py-1 rounded-full font-bold border border-emerald-200 shadow-sm flex items-center gap-1">
                                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                clip-rule="evenodd"></path>
                                        </svg>
                                        Ans:
                                        <?php echo $q['correct_option']; ?>
                                    </span>

                                    <form method="POST" action="" class="delete-question-form">
                                        <input type="hidden" name="action" value="delete_question">
                                        <input type="hidden" name="question_id" value="<?php echo $q['id']; ?>">
                                        <button type="button"
                                            class="text-xs text-red-500 hover:text-red-700 underline delete-btn">Delete</button>
                                    </form>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm text-gray-600">
                                <div
                                    class="px-4 py-3 rounded-xl flex items-start gap-3 <?php echo $q['correct_option'] === 'A' ? 'bg-emerald-50 border-2 border-emerald-400 text-emerald-900 font-medium' : 'bg-gray-50 border border-gray-200'; ?>">
                                    <div
                                        class="w-6 h-6 shrink-0 rounded-full <?php echo $q['correct_option'] === 'A' ? 'bg-emerald-500 text-white' : 'bg-gray-200 text-gray-600'; ?> flex items-center justify-center font-bold text-xs">
                                        A</div>
                                    <div class="pt-0.5">
                                        <?php echo htmlspecialchars($q['option_a']); ?>
                                    </div>
                                </div>
                                <div
                                    class="px-4 py-3 rounded-xl flex items-start gap-3 <?php echo $q['correct_option'] === 'B' ? 'bg-emerald-50 border-2 border-emerald-400 text-emerald-900 font-medium' : 'bg-gray-50 border border-gray-200'; ?>">
                                    <div
                                        class="w-6 h-6 shrink-0 rounded-full <?php echo $q['correct_option'] === 'B' ? 'bg-emerald-500 text-white' : 'bg-gray-200 text-gray-600'; ?> flex items-center justify-center font-bold text-xs">
                                        B</div>
                                    <div class="pt-0.5">
                                        <?php echo htmlspecialchars($q['option_b']); ?>
                                    </div>
                                </div>
                                <?php if ($q['option_c']): ?>
                                    <div
                                        class="px-4 py-3 rounded-xl flex items-start gap-3 <?php echo $q['correct_option'] === 'C' ? 'bg-emerald-50 border-2 border-emerald-400 text-emerald-900 font-medium' : 'bg-gray-50 border border-gray-200'; ?>">
                                        <div
                                            class="w-6 h-6 shrink-0 rounded-full <?php echo $q['correct_option'] === 'C' ? 'bg-emerald-500 text-white' : 'bg-gray-200 text-gray-600'; ?> flex items-center justify-center font-bold text-xs">
                                            C</div>
                                        <div class="pt-0.5">
                                            <?php echo htmlspecialchars($q['option_c']); ?>
                                        </div>
                                    </div>
                                <?php endif; ?>
                                <?php if ($q['option_d']): ?>
                                    <div
                                        class="px-4 py-3 rounded-xl flex items-start gap-3 <?php echo $q['correct_option'] === 'D' ? 'bg-emerald-50 border-2 border-emerald-400 text-emerald-900 font-medium' : 'bg-gray-50 border border-gray-200'; ?>">
                                        <div
                                            class="w-6 h-6 shrink-0 rounded-full <?php echo $q['correct_option'] === 'D' ? 'bg-emerald-500 text-white' : 'bg-gray-200 text-gray-600'; ?> flex items-center justify-center font-bold text-xs">
                                            D</div>
                                        <div class="pt-0.5">
                                            <?php echo htmlspecialchars($q['option_d']); ?>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <script>
        document.querySelectorAll('.delete-btn').forEach(btn => {
            btn.addEventListener('click', function () {
                const form = this.closest('.delete-question-form');
                Swal.fire({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#4f46e5',
                    cancelButtonColor: '#ef4444',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    </script>
</body>

</html>