<?php
// Memulai sesi PHP. Ini harus dipanggil di awal setiap halaman yang menggunakan sesi.
session_start();

	// Menginclude file 'connection.php' yang berisi detail koneksi database.
	include("connection.php");
	// Menginclude file 'functions.php' yang berisi fungsi-fungsi yang digunakan di aplikasi, seperti check_login.
	include("functions.php");

	// Memanggil fungsi check_login() untuk memverifikasi apakah pengguna sudah login.
	// Jika pengguna login, data pengguna akan dikembalikan dan disimpan dalam $user_data.
	// Jika tidak, pengguna akan diarahkan ke halaman login.
	$user_data = check_login($con);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"> <meta name="viewport" content="width=device-width, initial-scale=1.0"> <title>BaliWeather</title> <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Custom CSS untuk memastikan font Inter digunakan di seluruh body halaman. */
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f3f4f6; /* Mengatur warna latar belakang halaman menjadi abu-abu terang. */
        }
        /* Styling khusus untuk kontainer widget cuaca, menambahkan margin bawah. */
        .weather-widget-container {
            margin-bottom: 1.5rem; /* Setara dengan kelas Tailwind mb-6. */
        }
    </style>
</head>
<body class="flex flex-col min-h-screen">
    <div class="flex-grow flex flex-col items-center p-4 sm:p-6 md:p-8">
        <header class="w-full max-w-5xl bg-gray-700 text-white p-4 rounded-lg shadow-md flex flex-col sm:flex-row items-center justify-between mb-6">
            <div class="flex items-center space-x-3 mb-4 sm:mb-0">
                <img src="baliweather.png" alt="BaliWeather Logo" class="w-20 h-20 rounded-lg object-cover">
                <div class="text-left">
                    <p class="text-lg font-semibold">We Provide Real-Time</p>
                    <p class="text-sm">Web Based Weather Forecast</p>
                    <p class="text-xs">On Bali For Tourist And Foreigners</p>
                    </div>
            </div>
            <a href="logout.php" class="bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-4 rounded-md shadow transition duration-300 ease-in-out">
                Logout
            </a>
        </header>

        <main class="w-full max-w-5xl bg-gray-400 p-6 rounded-lg shadow-md flex-grow flex flex-col items-center pt-10 mb-6 overflow-y-auto">
            <h1 class="text-white text-2xl sm:text-3xl font-bold mb-8">
                Welcome Back, <?php echo htmlspecialchars($user_data['user_name'] ?? 'User'); ?>!
                </h1>

            <div class="weather-widget-container w-full max-w-sm sm:max-w-md md:max-w-lg lg:max-w-xl xl:max-w-2xl mx-auto rounded-lg overflow-hidden shadow-lg">
                <a class="weatherwidget-io" href="https://forecast7.com/en/n8d67115d21/denpasar-city/" data-label_1="DENPASAR" data-label_2="WEATHER" data-icons="Climacons Animated" data-theme="original">DENPASAR WEATHER</a>
                </div>

            <div class="weather-widget-container w-full max-w-sm sm:max-w-md md:max-w-lg lg:max-w-xl xl:max-w-2xl mx-auto rounded-lg overflow-hidden shadow-lg">
                <a class="weatherwidget-io" href="https://forecast7.com/en/n8d51115d26/ubud/" data-label_1="UBUD" data-label_2="WEATHER" data-icons="Climacons Animated" data-theme="original">UBUD WEATHER</a>
                </div>

            <div class="weather-widget-container w-full max-w-sm sm:max-w-md md:max-w-lg lg:max-w-xl xl:max-w-2xl mx-auto rounded-lg overflow-hidden shadow-lg">
                <a class="weatherwidget-io" href="https://forecast7.com/en/n8d22114d95/buleleng-regency/" data-label_1="BULELENG" data-label_2="WEATHER" data-icons="Climacons Animated" data-theme="original">BULELENG WEATHER</a>
                </div>

            <script>
                // Script Widget Cuaca - PENTING: Script ini harus diletakkan SETELAH semua tag <a> widget cuaca.
                // Fungsi ini (Immediately Invoked Function Expression - IIFE) bertanggung jawab untuk memuat
                // script eksternal dari weatherwidget.io.
                // d: document, s: 'script', id: 'weatherwidget-io-js'
                !function(d,s,id){
                    var js,fjs=d.getElementsByTagName(s)[0]; // Mendapatkan elemen script pertama di dokumen.
                    if(!d.getElementById(id)){ // Memeriksa apakah script widget sudah ada berdasarkan ID-nya.
                        js=d.createElement(s); // Jika belum ada, buat elemen script baru.
                        js.id=id; // Atur ID untuk elemen script baru.
                        js.src='https://weatherwidget.io/js/widget.min.js'; // Atur sumber (source) script.
                        fjs.parentNode.insertBefore(js,fjs); // Sisipkan script baru sebelum script pertama yang ditemukan.
                    }
                }(document,'script','weatherwidget-io-js'); // Panggil fungsi dengan parameter document, 'script', dan ID.
            </script>
        </main>
    </div>

    <footer class="w-full bg-gray-700 text-white p-4 text-center mt-auto">
        <p class="text-sm">@ 2025 BaliWeather. Created by Gedesky Pte. Ltd.</p> </footer>
</body>
</html>