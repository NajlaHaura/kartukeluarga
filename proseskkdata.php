
<?php

    include "koneksi.php";
   

    $id_kk = $_POST['id_kk'];
    $nama_lengkap = $_POST['nama_lengkap'];
    $nik = $_POST['nik'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $tempat_lahir = $_POST['tempat_lahir'];
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $agama = $_POST['agama'];
    $pendidikan = $_POST['pendidikan'];
    $jenis_pekerjaan = $_POST['jenis_pekerjaan'];
    $golongan_darah = $_POST['golongan_darah'];
   
     
    $insert = mysqli_query($mysqli, "INSERT INTO kk_data SET nama_lengkap ='$nama_lengkap', nik='$nik',  jenis_kelamin='$jenis_kelamin', tempat_lahir='$tempat_lahir', tanggal_lahir='$tanggal_lahir', agama='$agama', pendidikan='$pendidikan', jenis_pekerjaan='$jenis_pekerjaan', golongan_darah='$golongan_darah', id_kk='$id_kk'");
  
  
    //header ("location:index.php");
    header("location:edit_kk.php?id=$id_kk");

    
?>

