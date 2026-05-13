<?php
session_start();
include 'koneksi.php';

if(!isset($_SESSION['id'])){
    header("Location: login.php");
}

$id = $_GET['id'];

if(!$id){
    header("Location: monitoring.php");
}

$data = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT * FROM monitoring WHERE id='$id'"));

if(isset($_POST['update'])){

    $lokasi = $_POST['lokasi_cctv'];
    $waktu = $_POST['waktu_monitoring'];
    $jumlah = $_POST['jumlah_kendaraan'];
    $deskripsi = $_POST['deskripsi'];

    // STATUS
    if($jumlah <= 20){
        $status = "Lancar";
    }elseif($jumlah <= 50){
        $status = "Padat";
    }else{
        $status = "Macet";
    }

    $nama_file = $_FILES['foto_bukti']['name'];
    $tmp = $_FILES['foto_bukti']['tmp_name'];

    // JIKA UPLOAD FILE BARU
    if($nama_file != ""){

        move_uploaded_file($tmp, "uploads/".$nama_file);

    }else{

        $nama_file = $data['foto_bukti'];

    }

    mysqli_query($conn,
    "UPDATE monitoring SET

    lokasi_cctv='$lokasi',
    waktu_monitoring='$waktu',
    jumlah_kendaraan='$jumlah',
    status_kemacetan='$status',
    deskripsi='$deskripsi',
    foto_bukti='$nama_file'

    WHERE id='$id'
    ");

    header("Location: monitoring.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Monitoring</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen flex flex-col">

<?php include 'navbar.php'; ?>

<div class="p-10 flex-grow">

    <div class="bg-white p-8 rounded-xl shadow max-w-2xl mx-auto">

        <h1 class="text-3xl font-bold text-yellow-500 mb-8">
            Edit Monitoring
        </h1>

        <form method="POST"
        enctype="multipart/form-data">

            <div class="mb-5">

                <label class="block mb-2 font-semibold">
                    Lokasi CCTV
                </label>

                <input type="text"
                name="lokasi_cctv"
                value="<?= $data['lokasi_cctv']; ?>"
                required
                class="w-full border p-3 rounded">

            </div>

            <div class="mb-5">

                <label class="block mb-2 font-semibold">
                    Waktu Monitoring
                </label>

                <input type="datetime-local"
                name="waktu_monitoring"
                value="<?= date('Y-m-d\TH:i',
                strtotime($data['waktu_monitoring'])); ?>"
                required
                class="w-full border p-3 rounded">

            </div>

            <div class="mb-5">

                <label class="block mb-2 font-semibold">
                    Jumlah Kendaraan
                </label>

                <input type="number"
                name="jumlah_kendaraan"
                value="<?= $data['jumlah_kendaraan']; ?>"
                required
                class="w-full border p-3 rounded">

            </div>

            <div class="mb-5">

                <label class="block mb-2 font-semibold">
                    Deskripsi
                </label>

                <textarea
                name="deskripsi"
                rows="4"
                required
                class="w-full border p-3 rounded"><?= $data['deskripsi']; ?></textarea>

            </div>

            <div class="mb-5">

                <label class="block mb-2 font-semibold">
                    Foto Lama
                </label>

                <img src="uploads/<?= $data['foto_bukti']; ?>"
                width="200"
                class="rounded">

            </div>

            <div class="mb-8">

                <label class="block mb-2 font-semibold">
                    Upload Foto Baru
                </label>

                <input type="file"
                name="foto_bukti"
                class="w-full border p-3 rounded">

            </div>

            <button type="submit"
            name="update"
            class="bg-yellow-500 text-white px-6 py-3 rounded-lg">
                Update Data
            </button>

        </form>

    </div>

</div>

<?php include 'footer.php'; ?>

</body>
</html>