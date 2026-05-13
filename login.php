<?php
session_start();
include 'koneksi.php';

if (isset($_POST['login'])) {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = mysqli_query($conn,
        "SELECT * FROM users
        WHERE email='$email'
        AND password='$password'"
    );

    $data = mysqli_fetch_assoc($query);

    if ($data) {

        $_SESSION['id'] = $data['id'];
        $_SESSION['nama'] = $data['nama'];

        header("Location: dashboard.php");

    } else {

        echo "
        <script>
            alert('Email atau password salah!');
        </script>
        ";

    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Login Admin</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fadeIn {
            animation: fadeIn 0.8s ease;
        }
    </style>

</head>

<body class="h-screen overflow-hidden">

    <!-- BACKGROUND -->
    <div class="h-screen bg-cover bg-center flex items-center justify-center relative"
        style="">

        <!-- OVERLAY -->
        <div class="absolute inset-0 bg-gradient-to-br from-blue-950/90 via-blue-900/70 to-black/70"></div>

        <!-- LOGIN CARD -->
        <div class="relative z-10 animate-fadeIn bg-white/10 backdrop-blur-xl border border-white/20
            w-full max-w-md p-10 rounded-3xl shadow-[0_20px_60px_rgba(0,0,0,0.4)]">

            <!-- LOGO -->
            <div class="flex justify-center mb-6">

                <div class="bg-white/20 backdrop-blur-md w-20 h-20 rounded-3xl
                    flex items-center justify-center text-white text-3xl font-bold shadow-lg">

                    ST

                </div>

            </div>

            <!-- TITLE -->
            <div class="text-center mb-10">

                <h1 class="text-4xl font-bold text-white mb-3">
                    SmartTraffic Cam
                </h1>

                <p class="text-blue-100">
                    Smart City Traffic Monitoring System
                </p>

            </div>

            <!-- FORM -->
            <form method="POST">

                <!-- EMAIL -->
                <div class="mb-5">

                    <label class="block mb-2 text-white font-semibold">
                        Email
                    </label>

                    <input type="email" name="email" required
                        placeholder="Masukkan email"
                        class="w-full bg-white/10 border border-white/20 text-white
                        placeholder:text-gray-300 p-4 rounded-2xl
                        focus:outline-none focus:ring-2 focus:ring-blue-400">

                </div>

                <!-- PASSWORD -->
                <div class="mb-8">

                    <label class="block mb-2 text-white font-semibold">
                        Password
                    </label>

                    <input type="password" name="password" required
                        placeholder="Masukkan password"
                        class="w-full bg-white/10 border border-white/20 text-white
                        placeholder:text-gray-300 p-4 rounded-2xl
                        focus:outline-none focus:ring-2 focus:ring-blue-400">

                </div>

                <!-- BUTTON -->
                <button type="submit" name="login"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white py-4 rounded-2xl
                    font-semibold text-lg transition duration-300
                    shadow-lg hover:shadow-blue-500/40">

                    Login

                </button>

            </form>

            <!-- REGISTER -->
            <p class="text-center text-blue-100 mt-8">

                Belum punya akun?

                <a href="register.php"
                    class="text-white font-bold hover:text-blue-300 transition duration-300">

                    Register

                </a>

            </p>

        </div>

    </div>

</body>

</html>