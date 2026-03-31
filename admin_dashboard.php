<?php
require_once 'config.php';
check_auth('admin');

// Fetch some stats
$stmt = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'student'");
$total_students = $stmt->fetchColumn();

$stmt = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'teacher'");
$total_teachers = $stmt->fetchColumn();

$stmt = $pdo->query("SELECT COUNT(*) FROM exams");
$total_exams = $stmt->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - OES</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-gray-50">
    <nav class="bg-blue-900 text-white p-4 shadow-md sticky top-0 z-50">
        <div class="container mx-auto flex justify-between items-center">
            <div class="flex items-center gap-3">
                <div class="bg-blue-100 text-blue-900 p-2 rounded-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h1 class="text-xl font-bold tracking-tight">OES Admin</h1>
            </div>
            <div class="flex items-center gap-4">
                <span class="hidden md:inline text-blue-200">Welcome, <strong class="text-white">
                        <?php echo htmlspecialchars($_SESSION['full_name']); ?>
                    </strong></span>
                <a href="logout.php"
                    class="bg-blue-800 hover:bg-red-500 border border-blue-700 hover:border-red-500 px-4 py-2 rounded-lg text-sm transition font-medium shadow-sm">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mx-auto mt-8 p-4 max-w-6xl">
        <h2 class="text-2xl font-bold mb-6 text-gray-800">System Overview</h2>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div
                class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center gap-6 hover:shadow-md transition">
                <div class="bg-blue-100 p-4 rounded-xl text-blue-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-gray-500 text-sm font-medium uppercase tracking-wider">Total Students</h3>
                    <p class="text-3xl font-bold text-gray-800 mt-1">
                        <?php echo $total_students; ?>
                    </p>
                </div>
            </div>

            <div
                class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center gap-6 hover:shadow-md transition">
                <div class="bg-green-100 p-4 rounded-xl text-green-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-gray-500 text-sm font-medium uppercase tracking-wider">Total Teachers</h3>
                    <p class="text-3xl font-bold text-gray-800 mt-1">
                        <?php echo $total_teachers; ?>
                    </p>
                </div>
            </div>

            <div
                class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center gap-6 hover:shadow-md transition">
                <div class="bg-purple-100 p-4 rounded-xl text-purple-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-gray-500 text-sm font-medium uppercase tracking-wider">Total Exams</h3>
                    <p class="text-3xl font-bold text-gray-800 mt-1">
                        <?php echo $total_exams; ?>
                    </p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-8">
            <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
                <div class="flex items-center gap-4 mb-4">
                    <div class="bg-orange-100 p-3 rounded-full text-orange-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800">Quick Actions</h3>
                </div>
                <p class="text-gray-600 leading-relaxed">
                    Welcome to the Online Examination System administration panel. Currently, user management (adding
                    students and teachers) is handled directly via the database for this project version. As an
                    administrator, you can track overall system statistics above.
                </p>
                <div class="mt-6">
                    <button
                        class="bg-gray-100 text-gray-500 font-medium py-2 px-4 rounded-lg cursor-not-allowed border border-gray-200"
                        disabled>Manage Users (Coming Soon)</button>
                </div>
            </div>

            <!-- User Ratio Chart -->
            <div
                class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition duration-300">
                <h3 class="text-lg font-bold text-gray-800 mb-4 border-l-4 border-blue-500 pl-3">User Distribution</h3>
                <div class="relative h-[250px] w-full flex justify-center">
                    <canvas id="userRatioChart"></canvas>
                </div>
            </div>
        </div>

        <script>
            const ctxPie = document.getElementById('userRatioChart').getContext('2d');
            new Chart(ctxPie, {
                type: 'pie',
                data: {
                    labels: ['Students', 'Teachers'],
                    datasets: [{
                        data: [<?php echo $total_students; ?>, <?php echo $total_teachers; ?>],
                        backgroundColor: ['#3b82f6', '#10b981'], // blue-500, green-500
                        borderWidth: 0,
                        hoverOffset: 8
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'bottom' }
                    },
                    animation: { animateScale: true, animateRotate: true }
                }
            });
        </script>
    </div>
</body>

</html>