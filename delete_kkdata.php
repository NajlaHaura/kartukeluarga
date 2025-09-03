<?php 
include 'koneksi.php';


$id = $_GET['id'];
$id_kk = $_GET['id_kk'];
$sql = "DELETE FROM kk_data WHERE id=$id";
//die($sql);
$result = mysqli_query($mysqli, $sql);
//die($id);
//header("location:index.php");
header("location:edit_kk.php?id=$id_kk");

echo "<script>window.alert('Apakah anda ingin menghapus?'); window.location.href='index.php'</script>";
?>