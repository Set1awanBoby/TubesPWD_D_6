<?php
session_start();
session_unset(); // menghapus semua variabel session
session_destroy(); // menghapus session sampai ke penyimpanan
header("Location: login.php"); // direct ke login page
exit;
