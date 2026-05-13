<?php
session_start();
include 'koneksi.php';

if(!isset($_SESSION['id'])){
    header("Location: login.php");
}
$id_user = $_SESSION['id'];

$data = mysqli_query($conn,
"SELECT * FROM monitoring
WHERE user_id='$id_user'
ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Monitoring</title>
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
<div class="p-10 w-full flex-grow animate-fadeIn">
    <!-- HEADER -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-4xl font-bold text-gray-800 mb-2">
                Data Monitoring
            </h1>
            <p class="text-gray-500">
                Monitoring kondisi lalu lintas berdasarkan CCTV
            </p>
        </div>
        <a href="tambah_monitoring.php"
        class="bg-blue-700 hover:bg-blue-800
        transition duration-300
        text-white px-6 py-3 rounded-2xl
        font-semibold shadow-lg">
            + Tambah Data
        </a>
    </div>
    <!-- TABLE -->
    <div class="bg-white p-8 rounded-3xl shadow-xl overflow-x-auto w-full">
        <table class="w-full">
           <!-- HEADER TABLE -->
            <tr class="bg-blue-50 text-blue-700">
                <th class="py-5 px-4 rounded-l-2xl">Lokasi</th>
                <th class="py-5 px-4">Waktu</th>
                <th class="py-5 px-4">Jumlah</th>
                <th class="py-5 px-4">Status</th>
                <th class="py-5 px-4"> Deskripsi</th>
                <th class="py-5 px-4"> Foto</th>
                <th class="py-5 px-4 rounded-r-2xl"> Aksi</th>
            </tr>
            <!-- DATA -->
            <?php while($row = mysqli_fetch_assoc($data)){ ?>
            <tr class="text-center border-b border-gray-100
            hover:bg-blue-50 transition duration-200">
                <!-- LOKASI -->
                <td class="py-8 px-4 align-middle font-semibold text-gray-700">
                    <?= $row['lokasi_cctv']; ?>
                </td>
                <!-- WAKTU -->
                <td class="py-8 px-4 align-middle text-gray-600">
                    <?= $row['waktu_monitoring']; ?>
                </td>
                <!-- JUMLAH -->
                <td class="py-8 px-4 align-middle">
                    <span class="bg-gray-100 text-gray-700
                    px-4 py-2 rounded-xl font-semibold">
                        <?= $row['jumlah_kendaraan']; ?>
                    </span>
                </td>
                <!-- STATUS -->
                <td class="py-8 px-4 align-middle">
                <?php if($row['status_kemacetan'] == 'Lancar'){ ?>
                    <span class="bg-green-100 text-green-700
                    px-4 py-2 rounded-full
                    text-sm font-semibold">
                        Lancar
                    </span>
                <?php }elseif($row['status_kemacetan'] == 'Padat'){ ?>
                    <span class="bg-yellow-100 text-yellow-700
                    px-4 py-2 rounded-full
                    text-sm font-semibold"> Padat</span>
                <?php }else{ ?>
                    <span class="bg-red-100 text-red-700
                    px-4 py-2 rounded-full
                    text-sm font-semibold">Macet </span>
                <?php } ?>
                </td>
                <!-- DESKRIPSI -->
                <td class="py-8 px-4 align-middle text-gray-600 max-w-xs">
                    <?= $row['deskripsi']; ?>
                </td>
                <!-- FOTO -->
                <td class="py-8 px-4 align-middle">
                    <img
                    src="uploads/<?php echo $row['foto_bukti']; ?>"
                    class="w-36 h-24 object-cover
                    rounded-2xl mx-auto shadow-md
                    hover:scale-105 transition duration-300">
                </td>
                <!-- AKSI -->
                <td class="py-8 px-4 align-middle">
                    <div class="flex justify-center gap-3">
                        <!-- EDIT -->
                        <a href="edit_monitoring.php?id=<?= $row['id']; ?>"
                        class="bg-yellow-500 hover:bg-yellow-600
                        transition duration-300
                        text-white px-4 py-2 rounded-xl
                        font-semibold shadow">
                            Edit
                        </a>
                       <!-- HAPUS -->
                        <a href="hapus_monitoring.php?id=<?= $row['id']; ?>"
                        onclick="return confirm('Yakin ingin menghapus data ini?')"
                        class="bg-red-600 hover:bg-red-700
                        transition duration-300
                        text-white px-4 py-2 rounded-xl
                        font-semibold shadow">
                            Hapus
                        </a>
                    </div>
                </td>
            </tr>
            <?php } ?>
        </table>
    </div>
</div>
<?php include 'footer.php'; ?>
</body>
</html>