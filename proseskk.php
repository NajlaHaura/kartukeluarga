<?php

    include "koneksi.php";
   

    $nama_kepala_keluarga = $_POST['nama_kepala_keluarga'];
    $alamat = $_POST['alamat'];
    $rt_rw = $_POST['rt_rw'];
    $kode_pos = $_POST['kode_pos'];
    $desa_kelurahan = $_POST['desa_kelurahan'];
    $kecamatan = $_POST['kecamatan'];
    $kabupaten_kota = $_POST['kabupaten_kota'];
    $provinsi = $_POST['provinsi'];
   
     

    $insert = mysqli_query($mysqli, "INSERT INTO kk SET nama_kepala_keluarga ='$nama_kepala_keluarga', alamat='$alamat',  rt_rw='$rt_rw', kode_pos='$kode_pos', desa_kelurahan='$desa_kelurahan', kecamatan='$kecamatan', kabupaten_kota='$kabupaten_kota', provinsi='$provinsi'");
   
    header ("location:index.php");
    
    
?>