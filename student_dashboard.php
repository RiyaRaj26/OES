<?php
require_once 'config.php';
check_auth('student');

$student_id = $_SESSION['user_id'];

// Fetch available exams (active and not yet taken by this student)
$stmt = $pdo->prepare("
    SELECT e.*, u.full_name as teacher_name 
    FROM exams e 
    JOIN users u ON e.teacher_id = u.id 
    WHERE e.is_active = 1 
    AND e.id NOT IN (SELECT exam_id FROM results WHERE student_id = ?)
    ORDER BY e.created_at DESC
");
$stmt->execute([$student_id]);
$available_exams = $stmt->fetchAll();

// Fetch past results
$stmt = $pdo->prepare("
    SELECT r.*, e.title, e.subject, e.passing_score 
    FROM results r 
    JOIN exams e ON r.exam_id = e.id 
    WHERE r.student_id = ? 
    ORDER BY r.submitted_at DESC
");
$stmt->execute([$student_id]);
$past_results = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - OES</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-gray-50 pb-20">
    <nav class="bg-blue-800 text-white p-4 shadow-md sticky top-0 z-50">
        <div class="container mx-auto flex justify-between items-center max-w-6xl">
            <div class="flex items-center gap-3">
                <div class="bg-blue-100 text-blue-800 p-2 rounded-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path d="M12 14l9-5-9-5-9 5 9 5z" />
                        <path
                            d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 14l9-5-9-5-9 5 9 5z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222" />
                    </svg>
                </div>
                <h1 class="text-xl font-bold tracking-tight">OES Student Portal</h1>
            </div>
            <div class="flex items-center gap-4">
                <span class="hidden md:inline text-blue-200">Welcome, <strong class="text-white">
                        <?php echo htmlspecialchars($_SESSION['full_name']); ?>
                    </strong></span>
                <a href="logout.php"
                    class="bg-blue-700 hover:bg-red-500 border border-blue-600 hover:border-red-500 px-4 py-2 rounded-lg text-sm transition font-medium shadow-sm">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mx-auto mt-8 p-4 max-w-6xl">
        <h2 class="text-2xl font-bold text-gray-800 mb-6 border-l-4 border-blue-500 pl-3">Available Exams</h2>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
            <?php if (empty($available_exams)): ?>
                <div class="col-span-full bg-white rounded-2xl p-10 text-center border border-gray-100 shadow-sm">
                    <svg class="mx-auto h-12 w-12 text-gray-300 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <h3 class="text-lg font-medium text-gray-900">All Caught Up!</h3>
                    <p class="text-gray-500 mt-1">There are no pending exams for you to take at the moment.</p>
                </div>
            <?php else: ?>
                <?php foreach ($available_exams as $exam): ?>
                    <div
                        class="bg-white rounded-2xl shadow-sm border border-gray-100 hover:shadow-xl transition-all duration-300 hover:-translate-y-1.5 flex flex-col h-full overflow-hidden relative group">
                        <div class="h-2 bg-blue-500 absolute top-0 left-0 right-0"></div>
                        <div class="p-6 flex-grow">
                            <h3 class="text-xl font-bold text-gray-800 mb-1 leading-tight">
                                <?php echo htmlspecialchars($exam['title']); ?>
                            </h3>
                            <p class="text-blue-600 font-medium text-sm mb-4">
                                <?php echo htmlspecialchars($exam['subject']); ?>
                            </p>

                            <div class="space-y-2 mb-6">
                                <div class="flex items-center text-gray-600 text-sm">
                                    <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    Duration: <span class="font-medium ml-1">
                                        <?php echo $exam['duration_minutes']; ?> mins
                                    </span>
                                </div>
                                <div class="flex items-center text-gray-600 text-sm">
                                    <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                    Teacher: <span class="font-medium ml-1">
                                        <?php echo htmlspecialchars($exam['teacher_name']); ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="p-6 pt-0 mt-auto">
                            <a href="take_exam.php?id=<?php echo $exam['id']; ?>"
                                onclick="return confirm('Ready to start? The timer will begin immediately.');"
                                class="block w-full text-center bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-xl font-medium transition-all duration-300 shadow-sm hover:shadow-md border border-blue-700 transform group-hover:scale-[1.02]">
                                Start Exam
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <h2 class="text-2xl font-bold text-gray-800 mb-6 border-l-4 border-emerald-500 pl-3">My Results</h2>
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50/50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            Exam Title</th>
                        <th class="px-6 py-4 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            Score</th>
                        <th class="px-6 py-4 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            Status</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            Date Taken</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    <?php if (empty($past_results)): ?>
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center text-gray-500">You haven't completed any exams
                                yet.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($past_results as $res): ?>
                            <tr class="hover:bg-gray-50/50 transition">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="font-bold text-gray-900">
                                        <?php echo htmlspecialchars($res['title']); ?>
                                    </div>
                                    <div class="text-xs text-gray-500">
                                        <?php echo htmlspecialchars($res['subject']); ?>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <span
                                        class="font-bold text-lg <?php echo $res['passed'] ? 'text-emerald-600' : 'text-red-600'; ?>">
                                        <?php echo $res['score']; ?>%
                                    </span>
                                    <div class="text-xs text-gray-400 mt-1">
                                        <?php echo $res['correct_answers']; ?>/
                                        <?php echo $res['total_questions']; ?> Correct
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <?php if ($res['passed']): ?>
                                        <span
                                            class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-emerald-100 text-emerald-800 border border-emerald-200">Passed</span>
                                    <?php else: ?>
                                        <span
                                            class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-red-100 text-red-800 border border-red-200">Failed</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <?php echo date('F d, Y \A\T H:i', strtotime($res['submitted_at'])); ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>

</html>