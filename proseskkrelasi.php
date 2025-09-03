<?php

    include "koneksi.php";
   
    $id_kk=$_POST['id_kk'];
    $status_perkawinan = $_POST['status_perkawinan'];
    $tanggal_perkawinan = $_POST['tanggal_perkawinan'];
    $status_hub_keluarga = $_POST['status_hub_keluarga'];
    $kewarganegaraan = $_POST['kewarganegaraan'];
    $no_paspor = $_POST['no_paspor'];
    $no_kitap = $_POST['no_kitap'];
    $nama_ayah = $_POST['nama_ayah'];
    $nama_ibu = $_POST['nama_ibu'];
   
     

    $insert = mysqli_query($mysqli, "INSERT INTO kk_relasi SET status_perkawinan ='$status_perkawinan', tanggal_perkawinan ='$tanggal_perkawinan', status_hub_keluarga='$status_hub_keluarga', kewarganegaraan='$kewarganegaraan', no_paspor='$no_paspor', no_kitap='$no_kitap', nama_ayah='$nama_ayah', nama_ibu='$nama_ibu', id_kk='$id_kk'");
    //header ("location:index.php");
    header("location:edit_kk.php?id=$id_kk");

    

	

    


    
    
?>