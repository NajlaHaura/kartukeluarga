
<?php


include 'koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $data = mysqli_query($mysqli,"SELECT * FROM kk WHERE id='$id'");
    while($d = mysqli_fetch_array($data)){
    
}


?>
<?php 
}
?>

<?php

include 'koneksi.php';

    $id = $_POST['id'];
    $nama_kepala_keluarga = $_POST['nama_kepala_keluarga'];
    $rt_rw = $_POST['rt_rw'];
    $kode_pos = $_POST['kode_pos'];
    $desa_kelurahan = $_POST['desa_kelurahan'];
    $kecamatan = $_POST['kecamatan'];
    $kabupaten_kota = $_POST['kabupaten_kota'];
    $provinsi = $_POST['provinsi'];
    $alamat = $_POST['alamat'];
  
   

    $sql = mysqli_query($mysqli,  "UPDATE kk SET nama_kepala_keluarga='$nama_kepala_keluarga', rt_rw='$rt_rw', kode_pos='$kode_pos', desa_kelurahan='$desa_kelurahan', kecamatan='$kecamatan', kabupaten_kota='$kabupaten_kota', provinsi='$provinsi',  alamat='$alamat' WHERE id='$id'");

    // $result = mysqli_query( $sql);

    header("location:index.php");




?>









