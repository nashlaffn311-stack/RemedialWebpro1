<?php
session_start();
include 'koneksi.php';

if(!isset($_SESSION['id'])){
    header("Location: login.php");
}

$id_user = $_SESSION['id'];

$total = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) as total FROM monitoring
WHERE user_id='$id_user'"));

$lancar = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) as total FROM monitoring
WHERE status_kemacetan='Lancar'
AND user_id='$id_user'"));

$padat = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) as total FROM monitoring
WHERE status_kemacetan='Padat'
AND user_id='$id_user'"));

$macet = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) as total FROM monitoring
WHERE status_kemacetan='Macet'
AND user_id='$id_user'"));

$recent = mysqli_query($conn,
"SELECT * FROM monitoring
WHERE user_id='$id_user'
ORDER BY id DESC LIMIT 5");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>

        @keyframes fadeIn{
            from{
                opacity:0;
                transform:translateY(20px);
            }

            to{
                opacity:1;
                transform:translateY(0);
            }
        }

        .animate-fadeIn{
            animation:fadeIn 0.7s ease;
        }

    </style>

</head>

<body class="bg-gray-100 min-h-screen flex flex-col">
<?php include 'navbar.php'; ?>

<div class="p-10 flex-grow animate-fadeIn">

    <!-- WELCOME -->
    <div class="bg-gradient-to-r from-blue-700 via-blue-600 to-blue-500
    rounded-3xl p-10 text-white mb-10 shadow-2xl relative overflow-hidden">

        <div class="absolute right-0 top-0 opacity-10 text-[180px] font-bold mr-5">
            ST
        </div>

        <div class="relative z-10">

            <h1 class="text-4xl font-bold mb-3">
                Selamat Datang,
                <?= $_SESSION['nama']; ?> 👋
            </h1>

            <p class="text-blue-100 text-lg">
                Sistem Monitoring Kemacetan Berbasis CCTV Smart City
            </p>

        </div>

    </div>

    <!-- CARD STATISTIK -->
    <div class="grid grid-cols-4 gap-6 mb-10">

        <!-- TOTAL -->
        <div class="bg-white rounded-3xl p-6
        shadow-lg hover:shadow-2xl
        hover:-translate-y-1
        transition duration-300">

            <div class="flex justify-between items-center mb-5">

                <div>

                    <p class="text-gray-500 mb-1">
                        Total Monitoring
                    </p>

                    <h1 class="text-4xl font-bold text-blue-700">
                        <?= $total['total']; ?>
                    </h1>
                </div>
                <div class="bg-blue-100 text-blue-700
                w-16 h-16 rounded-2xl
                flex items-center justify-center text-3xl">
                    📊
                </div>
            </div>
        </div>

        <!-- LANCAR -->
        <div class="bg-white rounded-3xl p-6
        shadow-lg hover:shadow-2xl
        hover:-translate-y-1
        transition duration-300">

            <div class="flex justify-between items-center mb-5">
                <div>
                    <p class="text-gray-500 mb-1">
                        Status Lancar
                    </p>
                    <h1 class="text-4xl font-bold text-green-600">
                        <?= $lancar['total']; ?>
                    </h1>
                </div>
                <div class="bg-green-100 text-green-700
                w-16 h-16 rounded-2xl
                flex items-center justify-center text-3xl">
                    🚗
                </div>
            </div>
        </div>

        <!-- PADAT -->
        <div class="bg-white rounded-3xl p-6
        shadow-lg hover:shadow-2xl
        hover:-translate-y-1
        transition duration-300">

            <div class="flex justify-between items-center mb-5">
                <div>
                    <p class="text-gray-500 mb-1">
                        Status Padat
                    </p>
                    <h1 class="text-4xl font-bold text-yellow-500">
                        <?= $padat['total']; ?>
                    </h1>
                </div>
                <div class="bg-yellow-100 text-yellow-700
                w-16 h-16 rounded-2xl
                flex items-center justify-center text-3xl">
                    🚦
                </div>
            </div>
        </div>
        <!-- MACET -->
        <div class="bg-white rounded-3xl p-6
        shadow-lg hover:shadow-2xl
        hover:-translate-y-1
        transition duration-300">
            <div class="flex justify-between items-center mb-5">
                <div>
                    <p class="text-gray-500 mb-1">
                        Status Macet
                    </p>
                    <h1 class="text-4xl font-bold text-red-600">
                        <?= $macet['total']; ?>
                    </h1>
                </div>
                <div class="bg-red-100 text-red-700
                w-16 h-16 rounded-2xl
                flex items-center justify-center text-3xl">
                    🚨
                </div>
            </div>
        </div>
    </div>
    <!-- CONTENT -->
    <div class="grid grid-cols-3 gap-6">
        <!-- RECENT -->
        <div class="col-span-2 bg-white rounded-3xl p-8 shadow-lg">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-gray-800">
                    Monitoring Terbaru
                </h2>
                <a href="monitoring.php"
                class="text-blue-700 font-semibold
                hover:text-blue-900 transition duration-300">
                    Lihat Semua →
                </a>
            </div>
            <table class="w-full">
                <tr class="text-left border-b border-gray-200">
                    <th class="pb-4">Lokasi</th>
                    <th class="pb-4">Status</th>
                    <th class="pb-4">Jumlah</th>
                </tr>
                <?php while($row = mysqli_fetch_assoc($recent)){ ?>
                <tr class="border-b border-gray-100
                hover:bg-blue-50 transition duration-200">
                    <td class="py-5 font-medium text-gray-700">
                        <?= $row['lokasi_cctv']; ?>
                    </td>
                    <td>
                    <?php if($row['status_kemacetan'] == 'Lancar'){ ?>
                       <span class="bg-green-100 text-green-700
                        px-3 py-1 rounded-full text-sm font-semibold">
                            Lancar
                        </span>
                    <?php }elseif($row['status_kemacetan'] == 'Padat'){ ?>
                        <span class="bg-yellow-100 text-yellow-700
                        px-3 py-1 rounded-full text-sm font-semibold">
                            Padat
                        </span>
                    <?php }else{ ?>
                        <span class="bg-red-100 text-red-700
                        px-3 py-1 rounded-full text-sm font-semibold">
                            Macet
                        </span>
                    <?php } ?>
                    </td>
                    <td class="font-semibold text-gray-700">
                        <?= $row['jumlah_kendaraan']; ?>
                    </td>
                </tr>
                <?php } ?>
            </table>
        </div>
        <!-- INFO PANEL -->
        <div class="bg-white rounded-3xl p-8 shadow-lg">

            <h2 class="text-2xl font-bold mb-6 text-gray-800">
                Informasi Sistem
            </h2>

            <div class="space-y-5">

                <div class="bg-blue-50 p-5 rounded-2xl
                hover:shadow-md transition duration-300">

                    <p class="text-blue-700 font-bold mb-1">
                        🌐 Smart City Monitoring
                    </p>

                    <p class="text-gray-600 text-sm">
                        Sistem membantu operator memantau
                        kondisi lalu lintas kota secara realtime.
                    </p>

                </div>

                <div class="bg-yellow-50 p-5 rounded-2xl
                hover:shadow-md transition duration-300">

                    <p class="text-yellow-600 font-bold mb-1">
                        🚦 Status Kemacetan
                    </p>

                    <p class="text-gray-600 text-sm">
                        Status otomatis dihitung berdasarkan
                        jumlah kendaraan yang terdeteksi.
                    </p>

                </div>

                <div class="bg-red-50 p-5 rounded-2xl
                hover:shadow-md transition duration-300">

                    <p class="text-red-600 font-bold mb-1">
                        📷 Monitoring CCTV
                    </p>

                    <p class="text-gray-600 text-sm">
                        Operator dapat mengunggah bukti
                        foto hasil pemantauan CCTV.
                    </p>

                </div>

            </div>

        </div>

    </div>

</div>

<?php include 'footer.php'; ?>

</body>
</html>