<?php  include "koneksi.php"; ?>
<?php


include 'koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $data = mysqli_query($mysqli,"SELECT * FROM kk WHERE id='$id'");
    $d = mysqli_fetch_array($data);
    
}


?>




<!DOCTYPE html>
<html lang="en">

<head>
     <meta charset="utf-8">
     <meta name="viewport" content="width=device-width, initial-scale=1">
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet">
     <title>Kartu Keluarga</title>

     <style type="text/css">
          label {
               width: 170px;
               display: inline-block;
               background-color: dark;
          }
     </style>
</head>


<body>




<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">APLIKASI KARTU KELUARGA</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    
  </div>
     <div class="justify-content-end " id="navbarNav">          
          <div class="navbar-nav">
          <button class="btn btn-outline-light"><a href="kk.php">Tambah Kartu Keluarga</a></button>
          </div>
     </div>
     
</nav>


<div class="mt-5">
     <div class="tabular mx-5">
          <strong>
               <center>
                    <u>
                         <h1>KARTU KELUARGA</h1>
                    </u>
               </center>
          </strong><br>
<table class="table table-bordered w-80">
     <thead>
          <tr>
               <th>No</th>
               <th>Nama Kepala Keluarga</th>
               <th>RT / RW</th>
               <th>Kode Pos</th>
               <th>Desa Kelurahan</th>
               <th>Kecamatan</th>
               <th>Kabupaten Kota</th>
               <th>Provinsi</th>
               <th>Alamat</th>
               <th>Edit</th>
               <th>Hapus</th>
               <th>Tambah KK Data</th>
               <th>Tambah KK Relasi</th>
          </tr>
     </thead>
     <tbody>
 <?php 
          $halaman = 10;
          $page = isset($_GET["halaman"]) ? (int)$_GET["halaman"] : 1;
          $mulai = ($page>1) ? ($page * $halaman) - $halaman : 0;
          $result = mysqli_query($mysqli, "SELECT * FROM kk");
          $total = mysqli_num_rows($result);
          $pages = ceil($total/$halaman);            
          $query = mysqli_query($mysqli, "SELECT * FROM kk LIMIT $mulai, $halaman")or die(mysqli_error);
          $no =$mulai+1;
          while($r = mysqli_fetch_array($query)){ 
          
       
     
     ?>
               <tr>
                    <td>
                         <?php echo $no++?>
                    </td>
                    <td>
                         <?php echo $r['nama_kepala_keluarga']?>
                    </td>
                    <td>
                         <?php echo $r['rt_rw']?>
                    </td>
                    <td>
                         <?php echo $r['kode_pos']?>
                    </td>
                    <td>
                         <?php echo $r['desa_kelurahan']?>
                    </td>
                    <td>
                         <?php echo $r['kecamatan']?>
                    </td>
                    <td>
                         <?php echo $r['kabupaten_kota']?>
                    </td>
                    <td>
                         <?php echo $r['provinsi']?>
                    </td>
                    <td>
                         <?php echo $r['alamat']?>
                    </td>
                    <td><a href="edit_kk.php?id=<?php echo $r['id']?>">Edit</a></td>
                    <td><a href="delete_kk.php?id=<?php echo $r['id']?>">Hapus</a></td>
                    <td><a href="kkdata.php?id=<?php echo $r['id']?>">Tambah KK Data</a></td>
                    <td><a href="kkrelasi.php?id=<?php echo $r['id']?>">Tambah KK Relasi</a></td>
               </tr>
          <?php ?>
          <?php }?>
     </tbody>

     
    
     
     
</table>
<nav aria-label="Page navigation example">
<div class="pagination">
  <?php for ($i=1; $i<=$pages ; $i++){ ?>
     <li class="page-item"><a class="page-link" href="?halaman=<?php echo $i; ?>"><?php echo $i; ?></a></li>
 
  <?php } ?>
 
</div>
</nav>


</div>
          <!-- <div>
               <div>
                    <div class="tabular mx-5">
                         

                         <strong>
                              <center>
                                   <u>
                                        <h1>DATA KARTU KELUARGA</h1>
                                   </u>
                              </center>
                         </strong><br>
                         <table class="table table-bordered w-80">
                              <thead>
                                   <tr>
                                        <th>No</th>
                                        <th>Nama Lengkap</th>
                                        <th>NIK</th>
                                        <th>Jenis Kelamin</th>
                                        <th>Tempat Lahir</th>
                                        <th>Tanggal Lahir</th>
                                        <th>Agama</th>
                                        <th>Pendidikan</th>
                                        <th>Jenis Pekerjaan</th>
                                        <th>Golongan Darah</th>
                                        <th>Delete</th>
                                        <th>Edit</th>
                                   </tr>
                              </thead>
                              <tbody>


                                   <?php $sql =  "SELECT * FROM kk_data ORDER BY id_kk ASC";
                                                                                $result = mysqli_query($mysqli, $sql);
                                                                                // $jumlah_record=mysqli_num_rows($result);
                                                                                
                                                                                // var_dump( $rows);
                                                                                // die();
                                                                      //     if(!empty($rows)) {
                                                                      $no = 1;
                                                                      while($r = mysqli_fetch_assoc($result)) { ?>
                                   <tr>
                                        <td>
                                             <?php echo $no++?>
                                        </td>
                                        <td>
                                             <?php echo $r['nama_lengkap']?>
                                        </td>
                                        <td>
                                             <?php echo $r['nik']?>
                                        </td>
                                        <td>
                                             <?php echo $r['jenis_kelamin']?>
                                        </td>
                                        <td>
                                             <?php echo $r['tempat_lahir']?>
                                        </td>
                                        <td>
                                             <?php echo $r['tanggal_lahir']?>
                                        </td>
                                        <td>
                                             <?php echo $r['agama']?>
                                        </td>
                                        <td>
                                             <?php echo $r['pendidikan']?>
                                        </td>
                                        <td>
                                             <?php echo $r['jenis_pekerjaan']?>
                                        </td>
                                        <td>
                                             <?php echo $r['golongan_darah']?>
                                        </td>
                                        <td><a href="delete_kkdata.php?id=<?php echo $r['id']?>">Delete</a></td>
                                        <td><a href="edit_kkdata.php?id=<?php echo $r['id']?>">Edit</a></td>
                                   </tr>
                                   <?php ?>
                                   <?php } ?>
                              </tbody>
                         </table>
                         <strong>
                              <center>
                                   <u>
                                        <h1>RELASI KARTU KELUARGA</h1>
                                   </u>
                              </center>
                         </strong><br>
                         <table class="table table-bordered w-80">
                              <thead>
                                   <tr>
                                        <th>No</th>
                                        <th>Status Perkawinan</th>
                                        <th>Tanggal Perkawinan</th>
                                        <th>Status Hubungan Dalam Keluarga</th>
                                        <th>Kewarganegaraan</th>
                                        <th>No. Paspor</th>
                                        <th>No. KITAP</th>
                                        <th>Nama Ayah</th>
                                        <th>Nama Ibu</th>
                                        <th>Delete</th>
                                        <th>Edit</th>
                                   </tr>
                              </thead>
                              <tbody>
                                   <?php $sql = "SELECT * FROM kkrelasi ORDER BY id_kk ASC";
                                                                                $result = mysqli_query($mysqli, $sql);
                                                                                // $jumlah_record=mysqli_num_rows($result);
                                                                                
                                                                      //     if(!empty($rows)) {
                                                                           $no = 1;
                                                                           while($r = mysqli_fetch_assoc($result)) { ?>
                                   <tr>
                                        <td>
                                             <?php echo $no++?>
                                        </td>
                                        <td>
                                             <?php echo $r['status_perkawinan']?>
                                        </td>
                                        <td>
                                             <?php echo $r['tanggal_perkawinan']?>
                                        </td>
                                        <td>
                                             <?php echo $r['status_hub_keluarga']?>
                                        </td>
                                        <td>
                                             <?php echo $r['kewarganegaraan']?>
                                        </td>
                                        <td>
                                             <?php echo $r['no_paspor']?>
                                        </td>
                                        <td>
                                             <?php echo $r['no_kitap']?>
                                        </td>
                                        <td>
                                             <?php echo $r['nama_ayah']?>
                                        </td>
                                        <td>
                                             <?php echo $r['nama_ibu']?>
                                        </td>
                                        <td><a href="delete_kkrelasi.php?id=<?php echo $r['id']?>">Delete</a></td>
                                        <td><a href="edit_kkrelasi.php?id=<?php echo $r['id']?>">Edit</a></td>
                                   </tr>
                                   <?php ?>
                                   <?php }?>
                              </tbody>
                         </table><br><br> -->
                    </div>
               </div>
          </div>
</body>

</html>