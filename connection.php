<?php
// Mendefinisikan variabel untuk nama host database. Dalam kasus ini, database berjalan di server yang sama (localhost).
$dbhost = "localhost";
// Mendefinisikan variabel untuk nama pengguna database. "root" adalah nama pengguna default untuk MySQL.
$dbuser = "root";
// Mendefinisikan variabel untuk kata sandi database. Dalam kasus ini, kata sandi kosong.
$dbpass = "";
// Mendefinisikan variabel untuk nama database yang akan dihubungkan.
$dbname = "login_sample_db";

// Memulai blok kondisional. Ini akan mencoba untuk terhubung ke database.
// mysqli_connect() adalah fungsi yang digunakan untuk membuat koneksi ke server MySQL.
// Fungsi ini membutuhkan 4 parameter: host, username, password, dan nama database.
// Tanda seru (!) di depan berarti "JIKA koneksi GAGAL".
if(!$con = mysqli_connect($dbhost,$dbuser,$dbpass,$dbname))
{
	// Jika koneksi gagal, fungsi die() akan dieksekusi.
	// Fungsi die() akan mencetak pesan yang diberikan dan menghentikan eksekusi skrip PHP.
	die("failed to connect!");
}