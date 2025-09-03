
<?php
    include 'koneksi.php';

    if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $data = mysqli_query($mysqli,"SELECT * FROM kk_relasi WHERE id='$id'");
    $d = mysqli_fetch_array($data);
    
    }
?>

<?php

include 'koneksi.php';

    $id = $_POST['id'];
    $id_kk = $_POST['id_kk'];
    $status_perkawinan = $_POST['status_perkawinan'];
    $tanggal_perkawinan = $_POST['tanggal_perkawinan'];
    $status_hub_keluarga = $_POST['status_hub_keluarga'];
    $kewarganegaraan = $_POST['kewarganegaraan'];
    $no_paspor = $_POST['no_paspor'];
    $no_kitap = $_POST['no_kitap'];
    $nama_ayah = $_POST['nama_ayah'];
    $nama_ibu = $_POST['nama_ibu'];
   

    $sql = mysqli_query($mysqli,  "UPDATE kk_relasi SET status_perkawinan='$status_perkawinan', tanggal_perkawinan='$tanggal_perkawinan', status_hub_keluarga='$status_hub_keluarga', kewarganegaraan='$kewarganegaraan', no_paspor='$no_paspor', no_kitap='$no_kitap', nama_ayah='$nama_ayah',  nama_ibu='$nama_ibu' WHERE id='$id'");

    // $result = mysqli_query( $sql);

    // header("location:index.php");
    header("location:edit_kk.php?id=$id_kk");




?>









