<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>

<nav class="bg-white shadow-md px-8 py-4 flex justify-between items-center sticky top-0 z-50">

    <!-- LOGO -->
    <div class="flex items-center gap-3">

        <div class="bg-blue-700 text-white
        w-10 h-10 rounded-xl
        flex items-center justify-center
        font-bold text-lg shadow">

            ST

        </div>

        <div>

            <h1 class="font-bold text-xl text-gray-800">
                SmartTraffic Cam
            </h1>

            <p class="text-xs text-gray-400">
                Smart City Monitoring System
            </p>

        </div>

    </div>

    <!-- MENU -->
    <div class="flex items-center gap-3">

        <!-- DASHBOARD -->
        <a href="dashboard.php"

        class="<?php
        echo ($current_page == 'dashboard.php')
        ? 'bg-blue-700 text-white'
        : 'text-gray-600 hover:bg-blue-50 hover:text-blue-700';
        ?>

        px-5 py-2 rounded-xl
        font-semibold transition duration-300">

            Dashboard

        </a>

        <!-- MONITORING -->
        <a href="monitoring.php"

        class="<?php
        echo ($current_page == 'monitoring.php'
        || $current_page == 'tambah_monitoring.php'
        || $current_page == 'edit_monitoring.php')
        ? 'bg-blue-700 text-white'
        : 'text-gray-600 hover:bg-blue-50 hover:text-blue-700';
        ?>

        px-5 py-2 rounded-xl
        font-semibold transition duration-300">

            Monitoring

        </a>

        <!-- USER -->
        <div class="flex items-center gap-3 ml-4">

            <div class="text-right">

                <p class="text-sm font-semibold text-gray-700">
                    <?= $_SESSION['nama']; ?>
                </p>

                <p class="text-xs text-gray-400">
                    Operator
                </p>

            </div>

            <div class="w-10 h-10 rounded-full
            bg-blue-700 text-white
            flex items-center justify-center
            font-bold shadow">

                <?= strtoupper(substr($_SESSION['nama'],0,1)); ?>

            </div>

        </div>

        <!-- LOGOUT -->
        <a href="logout.php"

        class="ml-3 bg-red-500 hover:bg-red-600
        text-white px-5 py-2 rounded-xl
        font-semibold transition duration-300">

            Logout

        </a>

    </div>

</nav>