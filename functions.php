<?php

// Mendefinisikan sebuah fungsi bernama check_login yang menerima satu parameter: $con (koneksi database).
function check_login($con)
{
	// Memulai blok kondisional: memeriksa apakah sesi 'user_id' telah diatur (yaitu, pengguna sudah login).
	if(isset($_SESSION['user_id']))
	{
		// Mengambil nilai 'user_id' dari sesi dan menyimpannya dalam variabel $id.
		$id = $_SESSION['user_id'];
		// Membuat query SQL untuk memilih semua kolom dari tabel 'users' di mana 'user_id' cocok dengan $id, dan membatasi hasilnya menjadi satu baris.
		$query = "select * from users where user_id = '$id' limit 1";

		// Menjalankan query SQL pada koneksi database ($con) dan menyimpan hasilnya dalam variabel $result.
		$result = mysqli_query($con,$query);
		// Memulai blok kondisional: memeriksa apakah query berhasil ($result tidak false) dan apakah ada baris yang dikembalikan (jumlah baris lebih dari 0).
		if($result && mysqli_num_rows($result) > 0)
		{
			// Mengambil baris hasil sebagai array asosiatif dan menyimpannya dalam variabel $user_data.
			$user_data = mysqli_fetch_assoc($result);
			// Mengembalikan data pengguna.
			return $user_data;
		}
	}

	// Komentar: Mengarahkan pengguna ke halaman login jika sesi 'user_id' tidak diatur atau pengguna tidak ditemukan di database.
	header("Location: login.php");
	// Menghentikan eksekusi skrip setelah pengalihan.
	die;
}

// Mendefinisikan sebuah fungsi bernama random_num yang menerima satu parameter: $length (panjang yang diinginkan).
function random_num($length)
{
	// Menginisialisasi variabel $text sebagai string kosong. Ini akan digunakan untuk menyimpan angka acak yang dihasilkan.
	$text = "";
	// Memulai blok kondisional: jika panjang yang diminta kurang dari 5, atur panjang menjadi 5.
	if($length < 5)
	{
		$length = 5;
	}

	// Menghasilkan panjang acak antara 4 dan nilai $length yang diberikan atau diubah.
	$len = rand(4,$length);

	// Memulai loop for: akan berjalan dari 0 hingga $len-1.
	for ($i=0; $i < $len; $i++) {
		// Komentar: Ini adalah placeholder untuk kode di masa mendatang, atau sering digunakan saat membuat kerangka fungsi.
		# code...

		// Menambahkan angka acak antara 0 dan 9 ke variabel $text.
		$text .= rand(0,9);
	}

	// Mengembalikan string angka acak yang telah dibuat.
	return $text;
}