
<?php
    include 'koneksi.php';

    if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $data = mysqli_query($mysqli,"SELECT * FROM kk_data WHERE id='$id'");
    $d = mysqli_fetch_array($data);
    
    }
?>


<?php

include 'koneksi.php';

    $id = $_POST['id'];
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
   

    $sql = mysqli_query($mysqli,  "UPDATE kk_data SET nama_lengkap='$nama_lengkap', nik='$nik', jenis_kelamin='$jenis_kelamin', tempat_lahir='$tempat_lahir', tanggal_lahir='$tanggal_lahir', agama='$agama', pendidikan='$pendidikan',  jenis_pekerjaan='$jenis_pekerjaan', golongan_darah='$golongan_darah' WHERE id='$id'");

    // header("location:index.php");

    header("location:edit_kk.php?id=$id_kk");
    




?>









