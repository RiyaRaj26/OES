<?php
require_once 'config.php';
check_auth('teacher');

$exam_id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if (!$exam_id)
    redirect('teacher_dashboard.php');

// Ensure this teacher owns the exam
$stmt = $pdo->prepare("SELECT * FROM exams WHERE id = ? AND teacher_id = ?");
$stmt->execute([$exam_id, $_SESSION['user_id']]);
$exam = $stmt->fetch();
if (!$exam)
    redirect('teacher_dashboard.php');

// Fetch results
$stmt = $pdo->prepare("SELECT r.*, u.full_name, u.username FROM results r JOIN users u ON r.student_id = u.id WHERE r.exam_id = ? ORDER BY r.score DESC");
$stmt->execute([$exam_id]);
$results = $stmt->fetchAll();

// Analytics Calculations
$passCount = 0;
$failCount = 0;
$scoreDistribution = ['0-20' => 0, '21-40' => 0, '41-60' => 0, '61-80' => 0, '81-100' => 0];

foreach ($results as $r) {
    if ($r['passed'])
        $passCount++;
    else
        $failCount++;

    $score = (float) $r['score'];
    if ($score <= 20)
        $scoreDistribution['0-20']++;
    elseif ($score <= 40)
        $scoreDistribution['21-40']++;
    elseif ($score <= 60)
        $scoreDistribution['41-60']++;
    elseif ($score <= 80)
        $scoreDistribution['61-80']++;
    else
        $scoreDistribution['81-100']++;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exam Results -
        <?php echo htmlspecialchars($exam['title']); ?>
    </title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
                <a href="teacher_dashboard.php"
                    class="text-indigo-200 hover:text-white transition bg-indigo-800 p-2 rounded-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                </a>
                <h1 class="text-xl font-bold tracking-tight">OES Teacher - Exam Results</h1>
            </div>
            <div class="text-indigo-200 text-sm hidden md:block">
                Exam: <strong class="text-white">
                    <?php echo htmlspecialchars($exam['title']); ?>
                </strong>
            </div>
        </div>
    </nav>

    <div class="container mx-auto mt-8 p-4 max-w-5xl">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 mb-6 flex justify-between items-center">
            <div>
                <h2 class="text-2xl font-bold text-gray-800 border-l-4 border-emerald-500 pl-3">
                    <?php echo htmlspecialchars($exam['title']); ?>
                </h2>
                <div class="flex gap-4 mt-2 text-sm text-gray-500 pl-4">
                    <span class="flex items-center gap-1"><svg class="w-4 h-4" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                            </path>
                        </svg> Subject:
                        <?php echo htmlspecialchars($exam['subject']); ?>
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
            <div
                class="bg-emerald-50 text-emerald-700 px-4 py-2 rounded-xl border border-emerald-200 font-bold flex flex-col items-center">
                <span class="text-xs uppercase tracking-wider text-emerald-600">Total Submissions</span>
                <span class="text-2xl">
                    <?php echo count($results); ?>
                </span>
            </div>
        </div>

        <?php if (!empty($results)): ?>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- Score Distribution Bar Chart -->
                <div
                    class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition duration-300">
                    <h3 class="text-lg font-bold text-gray-800 mb-4 border-l-4 border-indigo-500 pl-3">Score Distribution
                    </h3>
                    <div class="relative h-[200px] w-full">
                        <canvas id="scoreChart"></canvas>
                    </div>
                </div>
                <!-- Pass/Fail Pie Chart -->
                <div
                    class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition duration-300">
                    <h3 class="text-lg font-bold text-gray-800 mb-4 border-l-4 border-emerald-500 pl-3">Pass vs Fail Ratio
                    </h3>
                    <div class="relative h-[200px] w-full flex justify-center">
                        <canvas id="passFailChart"></canvas>
                    </div>
                </div>
            </div>

            <script>
                // Pass/Fail Doughnut Chart
                const ctxPie = document.getElementById('passFailChart').getContext('2d');
                new Chart(ctxPie, {
                    type: 'doughnut',
                    data: {
                        labels: ['Passed', 'Failed'],
                        datasets: [{
                            data: [<?php echo $passCount; ?>, <?php echo $failCount; ?>],
                            backgroundColor: ['#10b981', '#ef4444'], // emerald-500, red-500
                            borderWidth: 0,
                            hoverOffset: 4
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { position: 'bottom' }
                        },
                        cutout: '70%',
                        animation: { animateScale: true, animateRotate: true }
                    }
                });

                // Score Distribution Bar Chart
                const ctxBar = document.getElementById('scoreChart').getContext('2d');
                new Chart(ctxBar, {
                    type: 'bar',
                    data: {
                        labels: ['0-20%', '21-40%', '41-60%', '61-80%', '81-100%'],
                        datasets: [{
                            label: 'Students',
                            data: [
                                <?php echo $scoreDistribution['0-20']; ?>,
                                <?php echo $scoreDistribution['21-40']; ?>,
                                <?php echo $scoreDistribution['41-60']; ?>,
                                <?php echo $scoreDistribution['61-80']; ?>,
                                <?php echo $scoreDistribution['81-100']; ?>
                            ],
                            backgroundColor: '#6366f1', // indigo-500
                            borderRadius: 6,
                            barPercentage: 0.6
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: { precision: 0 }
                            },
                            x: {
                                grid: { display: false }
                            }
                        },
                        plugins: {
                            legend: { display: false }
                        },
                        animation: {
                            y: { duration: 1500, easing: 'easeOutQuart' }
                        }
                    }
                });
            </script>
        <?php endif; ?>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50/50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            Student Name</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            Username</th>
                        <th class="px-6 py-4 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            Score</th>
                        <th class="px-6 py-4 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            Status</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            Submitted At</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    <?php if (empty($results)): ?>
                        <tr>
                            <td colspan="5" class="px-6 py-16 text-center">
                                <div
                                    class="mx-auto w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mb-4 border border-gray-100">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-gray-300" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                    </svg>
                                </div>
                                <h3 class="text-lg font-bold text-gray-800 mb-1">No Results Yet</h3>
                                <p class="text-gray-500 text-sm">No students have taken this exam yet.</p>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($results as $row): ?>
                            <tr class="hover:bg-gray-50/50 transition">
                                <td class="px-6 py-5 whitespace-nowrap">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="w-10 h-10 rounded-full bg-indigo-100 text-indigo-700 flex items-center justify-center font-bold">
                                            <?php echo substr(htmlspecialchars($row['full_name']), 0, 1); ?>
                                        </div>
                                        <div class="font-medium text-gray-900">
                                            <?php echo htmlspecialchars($row['full_name']); ?>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-5 whitespace-nowrap text-gray-500 text-sm">
                                    <?php echo htmlspecialchars($row['username']); ?>
                                </td>
                                <td class="px-6 py-5 whitespace-nowrap text-center">
                                    <span
                                        class="font-bold text-xl <?php echo $row['passed'] ? 'text-emerald-600' : 'text-red-600'; ?>">
                                        <?php echo $row['score']; ?>%
                                    </span>
                                    <div class="text-xs text-gray-400 font-medium mt-0.5">
                                        <?php echo $row['correct_answers']; ?> /
                                        <?php echo $row['total_questions']; ?>
                                    </div>
                                </td>
                                <td class="px-6 py-5 whitespace-nowrap text-center">
                                    <?php if ($row['passed']): ?>
                                        <span
                                            class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-emerald-100 text-emerald-800 border border-emerald-200">
                                            Passed
                                        </span>
                                    <?php else: ?>
                                        <span
                                            class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-red-100 text-red-800 border border-red-200">
                                            Failed
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-5 whitespace-nowrap text-sm text-gray-500">
                                    <div class="flex items-center gap-2">
                                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        <?php echo date('M d, Y H:i', strtotime($row['submitted_at'])); ?>
                                    </div>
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