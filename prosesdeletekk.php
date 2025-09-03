<!-- <?php 
include 'koneksi.php';

if (isset($_GET['id'])) {
$id = $_GET['id'];
$sql = "DELETE FROM kk WHERE id=$id";
//die($sql);
$result = mysqli_query($mysqli, $sql);
}

///echo "<script>window.alert('Apakah anda ingin menghapus?'); window.location.href='index.php'</script>";

?>

<!DOCTYPE html>
<html lang="en">
<head>
     <meta charset="UTF-8">
     <meta http-equiv="X-UA-Compatible" content="IE=edge">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <title>Kartu Keluarga</title>
</head>


<body>

<div class="modal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">HAPUS KARTU KELUARGA</h5>
      </div>
      <div class="modal-body">
        <p>Apakah anda ingin menghapus kk ini??</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><a href ="index.php">Batal</a></button>
        <button type="button" class="btn btn-primary"><a href="delete_kk.php">Hapus</a></button>
      </div>
    </div>
  </div>
</div>


</body>
</html>

batas -->
