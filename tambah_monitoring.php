<?php
session_start();
include 'koneksi.php';

if(!isset($_SESSION['id'])){
    header("Location: login.php");
}

if(isset($_POST['simpan'])){

    $user_id = $_SESSION['id'];

    $lokasi = $_POST['lokasi_cctv'];
    $waktu = $_POST['waktu_monitoring'];
    $jumlah = $_POST['jumlah_kendaraan'];
    $deskripsi = $_POST['deskripsi'];

    // LOGIKA STATUS
    if($jumlah <= 20){
        $status = "Lancar";
    }elseif($jumlah <= 50){
        $status = "Padat";
    }else{
        $status = "Macet";
    }

    // UPLOAD FOTO
    $nama_asli = $_FILES['foto_bukti']['name'];
    $tmp = $_FILES['foto_bukti']['tmp_name'];
    $format = ['jpg','jpeg','png'];
    $ext = strtolower(pathinfo($nama_asli, PATHINFO_EXTENSION));
    $nama_file = time().'.'.$ext;
    if(!in_array($ext, $format)){

        echo "
        <script>
            alert('Format file harus jpg, jpeg, png');
        </script>
        ";
    }else{
        move_uploaded_file($tmp, "uploads/".$nama_file);
        mysqli_query($conn,
        "INSERT INTO monitoring
        (user_id,lokasi_cctv,waktu_monitoring,
        jumlah_kendaraan,status_kemacetan,
        deskripsi,foto_bukti)

        VALUES
        ('$user_id','$lokasi','$waktu',
        '$jumlah','$status',
        '$deskripsi','$nama_file')
        ");
        echo "
        <script>
            alert('Data monitoring berhasil ditambahkan!');
            window.location='monitoring.php';
        </script>
        ";

    }

}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Monitoring</title>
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
<div class="flex-grow p-10 animate-fadeIn">
    <!-- HEADER -->
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-800 mb-2">
            Tambah Monitoring
        </h1>
        <p class="text-gray-500">
            Tambahkan data monitoring kemacetan berdasarkan CCTV
        </p>
    </div>
    <!-- FORM -->
    <div class="bg-white p-10 rounded-3xl shadow-xl w-full">
        <form method="POST"
        enctype="multipart/form-data">
            <!-- GRID -->
            <div class="grid grid-cols-2 gap-6">
                <!-- LOKASI -->
                <div>
                    <label class="block mb-3 font-semibold text-gray-700">
                        Lokasi CCTV
                    </label>
                    <input type="text"
                    name="lokasi_cctv"
                    required
                    placeholder="Contoh: Simpang Lima"
                    class="w-full border border-gray-300
                    p-4 rounded-2xl
                    focus:outline-none
                    focus:ring-2
                    focus:ring-blue-500">
                </div>
                <!-- WAKTU -->
                <div>
                    <label class="block mb-3 font-semibold text-gray-700">
                        Waktu Monitoring
                    </label>
                    <input type="datetime-local"
                    name="waktu_monitoring"
                    required
                    class="w-full border border-gray-300
                    p-4 rounded-2xl
                    focus:outline-none
                    focus:ring-2
                    focus:ring-blue-500">
                </div>
                <!-- JUMLAH -->
                <div>
                    <label class="block mb-3 font-semibold text-gray-700">
                        Jumlah Kendaraan
                    </label>
                    <input type="number"
                    name="jumlah_kendaraan"
                    required
                    placeholder="Masukkan jumlah kendaraan"
                    class="w-full border border-gray-300
                    p-4 rounded-2xl
                    focus:outline-none
                    focus:ring-2
                    focus:ring-blue-500">
                </div>
                <!-- STATUS AUTO -->
                <div>
                    <label class="block mb-3 font-semibold text-gray-700">
                        Status Kemacetan
                    </label>
                    <div class="bg-blue-50 border border-blue-100
                    p-4 rounded-2xl text-blue-700 font-semibold">
                        Status otomatis berdasarkan jumlah kendaraan
                    </div>
                </div>
            </div>
            <!-- DESKRIPSI -->
            <div class="mt-6">
                <label class="block mb-3 font-semibold text-gray-700">Deskripsi</label>
                <textarea
                name="deskripsi"
                rows="5"
                required
                placeholder="Contoh: Lalu lintas padat di sekitar pasar pada jam sibuk"
                class="w-full border border-gray-300
                p-4 rounded-2xl
                focus:outline-none
                focus:ring-2
                focus:ring-blue-500"></textarea>
            </div>
            <!-- FOTO -->
            <div class="mt-6">
                <label class="block mb-3 font-semibold text-gray-700">
                    Upload Foto Bukti
                </label>
                <input type="file"
                name="foto_bukti"
                required
                class="w-full border border-gray-300
                p-4 rounded-2xl bg-gray-50">
                <p class="text-sm text-gray-400 mt-2">
                    Format file: JPG, JPEG, PNG
                </p>
            </div>
            <!-- BUTTON -->
            <div class="mt-10 flex gap-4">
                <button type="submit"
                name="simpan"
                class="bg-blue-700 hover:bg-blue-800
                transition duration-300
                text-white px-8 py-4 rounded-2xl
                font-semibold shadow-lg">
                    Simpan Data
                </button>
                <a href="monitoring.php"
                class="bg-gray-200 hover:bg-gray-300
                transition duration-300
                text-gray-700 px-8 py-4 rounded-2xl
                font-semibold">
                    Kembali
                </a>
            </div>
        </form>
    </div>
</div>
<?php include 'footer.php'; ?>
</body>
</html>