<?php
ob_start();

include "../Config/config.php";

// ambil id dari URL
$id = $_GET['id'] ?? null;

// proses delete
mysqli_query(
    $koneksi,
    "DELETE FROM tbl_donasi WHERE id_donasi ='$id'"
);

// redirect
header("Location: ../../Index/index.php");
exit;


?>