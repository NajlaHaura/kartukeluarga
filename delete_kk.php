

<?php 
include 'koneksi.php';


$id = $_GET['id'];
$sql = "DELETE FROM kk WHERE id=$id";
//die($sql);
$result = mysqli_query($mysqli, $sql);

echo "<script>window.alert('Apakah anda ingin menghapus?'); window.location.href='index.php'</script>";

?>

