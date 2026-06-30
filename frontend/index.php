<?php
// Session check
session_start();
if (!isset($_SESSION['authenticated'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>منصة إدارة الملاحة الجوية</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-slate-900 text-white">
    <div class="container mx-auto p-4 pt-6 md:p-6 lg:p-12 xl:p-24">
        <div class="flex justify-between">
            <h1 class="text-3xl font-bold">مرحباً!</h1>
            <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="logout()">تسجيل الخروج</button>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mt-6">
            <div class="bg-white bg-opacity-10 rounded-lg p-4 shadow-md glassmorphism">
                <h2 class="text-lg font-bold">إجمالي الرحلات</h2>
                <p id="total-flights" class="text-3xl font-bold">0</p>
            </div>
            <div class="bg-white bg-opacity-10 rounded-lg p-4 shadow-md glassmorphism">
                <h2 class="text-lg font-bold">إجمالي الطائرات</h2>
                <p id="total-planes" class="text-3xl font-bold">0</p>
            </div>
            <div class="bg-white bg-opacity-10 rounded-lg p-4 shadow-md glassmorphism">
                <h2 class="text-lg font-bold">إجمالي الموظفون</h2>
                <p id="total-employees" class="text-3xl font-bold">0</p>
            </div>
            <div class="bg-white bg-opacity-10 rounded-lg p-4 shadow-md glassmorphism">
                <h2 class="text-lg font-bold">إجمالي السجلات</h2>
                <p id="total-records" class="text-3xl font-bold">0</p>
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mt-6">
            <a href="flights.php" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">إدارة الرحلات</a>
            <a href="planes.php" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">إدارة الطائرات</a>
            <a href="employees.php" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">إدارة الموظفون</a>
        </div>
    </div>

    <script>
        // Fetch stats dynamically via Javascript API calls from the backend files
        fetch('api/stats.php')
            .then(response => response.json())
            .then(data => {
                document.getElementById('total-flights').innerHTML = data.totalFlights;
                document.getElementById('total-planes').innerHTML = data.totalPlanes;
                document.getElementById('total-employees').innerHTML = data.totalEmployees;
                document.getElementById('total-records').innerHTML = data.totalRecords;
            });

        // Logout function
        function logout() {
            fetch('api/logout.php')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        window.location.href = 'login.php';
                    }
                });
        }
    </script>
</body>
</html>