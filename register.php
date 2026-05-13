<?php
include 'koneksi.php';

if (isset($_POST['register'])) {

    $nama     = $_POST['nama'];
    $email    = $_POST['email'];
    $password = $_POST['password'];

    if (strlen($password) < 6) {
        echo "
        <script>
            alert('Password minimal 6 karakter!');
        </script>
        ";
    } else {
        $cek = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
        if (mysqli_num_rows($cek) > 0) {
            echo "
            <script>
                alert('Email sudah terdaftar!');
            </script>
            ";
        } else {
            mysqli_query($conn,
                "INSERT INTO users(nama, email, password)
                VALUES('$nama', '$email', '$password')"
            );
            echo "
            <script>
                alert('Registrasi berhasil!');
                window.location='login.php';
            </script>
            ";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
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

    <div class="h-screen bg-cover bg-center flex items-center justify-center relative"
        style="background-image:url('https://images.unsplash.com/photo-1477959858617-67f85cf4f1df?q=80&w=2070');">

        <div class="absolute inset-0 bg-gradient-to-br from-blue-950/90 via-blue-900/70 to-black/70"></div>

        <div class="relative z-10 animate-fadeIn bg-white/10 backdrop-blur-xl border border-white/20
            w-full max-w-md p-10 rounded-3xl shadow-[0_20px_60px_rgba(0,0,0,0.4)]">

            <div class="flex justify-center mb-6">
                <div class="bg-white/20 backdrop-blur-md w-20 h-20 rounded-3xl flex items-center
                    justify-center text-white text-3xl font-bold shadow-lg">
                    ST
                </div>
            </div>

            <div class="text-center mb-10">
                <h1 class="text-4xl font-bold text-white mb-3">Register Account</h1>
                <p class="text-blue-100">Smart City Traffic Monitoring System</p>
            </div>

            <form method="POST">

                <div class="mb-5">
                    <label class="block mb-2 text-white font-semibold">Nama Lengkap</label>

                    <input type="text" name="nama" required
                        placeholder="Masukkan nama lengkap"
                        class="w-full bg-white/10 border border-white/20 text-white
                        placeholder:text-gray-300 p-4 rounded-2xl
                        focus:outline-none focus:ring-2 focus:ring-blue-400">
                </div>

                <div class="mb-5">
                    <label class="block mb-2 text-white font-semibold">Email</label>

                    <input type="email" name="email" required
                        placeholder="Masukkan email"
                        class="w-full bg-white/10 border border-white/20 text-white
                        placeholder:text-gray-300 p-4 rounded-2xl
                        focus:outline-none focus:ring-2 focus:ring-blue-400">
                </div>

                <div class="mb-8">
                    <label class="block mb-2 text-white font-semibold">Password</label>

                    <input type="password" name="password" required
                        placeholder="Minimal 6 karakter"
                        class="w-full bg-white/10 border border-white/20 text-white
                        placeholder:text-gray-300 p-4 rounded-2xl
                        focus:outline-none focus:ring-2 focus:ring-blue-400">
                </div>

                <button type="submit" name="register"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white py-4 rounded-2xl
                    font-semibold text-lg transition duration-300 shadow-lg hover:shadow-blue-500/40">
                    Register
                </button>

            </form>

            <p class="text-center text-blue-100 mt-8">
                Sudah punya akun?
                <a href="login.php"
                    class="text-white font-bold hover:text-blue-300 transition duration-300">
                    Login
                </a>
            </p>
        </div>
    </div>
</body>
</html>