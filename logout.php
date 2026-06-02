<?php

// Memulai sesi PHP. Ini penting untuk mengakses dan memanipulasi variabel sesi.
session_start();

// Memeriksa apakah variabel sesi 'user_id' telah diatur (yaitu, pengguna saat ini login).
if(isset($_SESSION['user_id']))
{
	// Jika 'user_id' diatur, hapus (unset) variabel sesi tersebut.
	// Ini secara efektif menghapus data login pengguna dari sesi mereka.
	unset($_SESSION['user_id']);

}

// Mengarahkan (redirect) pengguna ke halaman 'login.php'.
// Ini akan terjadi setelah sesi dihapus, baik pengguna sebelumnya login atau tidak.
header("Location: login.php");
// Menghentikan eksekusi skrip PHP untuk memastikan pengalihan segera terjadi.
die;