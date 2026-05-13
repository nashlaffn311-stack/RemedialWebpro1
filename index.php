<?php
header("Location: login.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartTraffic Cam</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

    <div class="h-screen bg-cover bg-center"
    style="background-image:url('https://images.unsplash.com/photo-1502877338535-766e1452684a');">

        <div class="h-screen bg-blue-900/70 flex items-center justify-center">

            <div class="text-center text-white">

                <h1 class="text-5xl font-bold mb-5">
                    SmartTraffic Cam
                </h1>

                <p class="mb-8 text-lg">
                    Sistem Monitoring Kemacetan Berbasis CCTV
                </p>

                <a href="login.php"
                class="bg-white text-blue-700 px-6 py-3 rounded-lg font-semibold mr-3">
                    Login
                </a>

                <a href="register.php"
                class="bg-blue-500 px-6 py-3 rounded-lg font-semibold">
                    Register
                </a>

            </div>

        </div>

    </div>

</body>
</html>