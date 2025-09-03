<?php  include "koneksi.php"; ?>

<!DOCTYPE html>
<html lang="en">

     <head>
          <meta charset="utf-8">
          <meta name="viewport" content="width=device-width, initial-scale=1">
          <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet">
          <title>Kartu Keluarga</title>

          <style type="text/css">
               label {
                    width: 190px;
                    display: inline-block;
               }
          </style>
     </head>


<body>

<!-- <?php
     include 'koneksi.php';

     if (isset($_GET['id'])) {
          $id = $_GET['id'];
          $data = mysqli_query($mysqli,"SELECT * FROM kk WHERE id='$id'");
          $d = mysqli_fetch_array($data);
     
     }
?> -->


<form id="compose" name="compose" method="post" action="proseskk.php" enctype="multipart/form-data">
     <div class="mt-5">
          <strong>
               <center>
                    <u>
                         <h1>KARTU KELUARGA</h1>
                    </u>
               </center>
          </strong>
     </div>

     <div class="col-lg-6">
          <div class="p-5">
               <div class="tabular mx-5">
                    <strong>
                         <div class="form-group w-20">
                              <p>
                                   <label for="nama_kepala_keluarga">Nama Kepala Keluarga</label>
                                   <input type="text" required placeholder="Add Nama Kepala Keluarga" class="form-control" id="nama_kepala_keluarga" name="nama_kepala_keluarga"
                                        value="">
                              </p>
                         </div>

                         <div class="form-group w-20">
                              <p>
                                   <label class="left" for="rt_rw">RT / RW</label>
                                   <input type="text" required placeholder="Add RT / RW" class="form-control" id="rt_rw" name="rt_rw" value="">
                              </p>
                         </div>

                         <div class="form-group w-20">
                              <p>
                                   <label class="left" for="kode_pos">Kode Pos</label>
                                   <input type="text" required placeholder="Add Kode Pos" class="form-control" id="kode_pos" name="kode_pos" value="">
                              </p>
                         </div>
                         
                         <div class="form-group w-20">
                              <p>
                                   <label class="left" for="desa_kelurahan">Desa / Kelurahan</label>
                                   <input type="text" required placeholder="Add Desa / Kelurahan" class="form-control" id="desa_kelurahan" name="desa_kelurahan" value="">
                              </p>
                         </div>

                         <div class="form-group w-20">
                              <p>
                                   <label class="left" for="kecamatan">Kecamatan</label>
                                   <input type="text" required placeholder="Add Kecamatan" class="form-control" id="kecamatan" name="kecamatan" value="">
                              </p>
                         </div>

                         <div class="form-group w-20">
                              <p>
                                   <label class="left" for="kabupaten_kota">Kabupaten / Kota</label>
                                   <input type="text" required placeholder="Add Kabupaten / Kota" class="form-control" id="kabupaten_kota" name="kabupaten_kota" value="">
                              </p>
                         </div>

                         <div class="form-group w-20">
                              <p>
                                   <label class="left" for="provinsi">Provinsi</label>
                                   <input type="text" required placeholder="Add Provinsi" class="form-control" id="provinsi" name="provinsi" value="">
                              </p>
                         </div>

                         <div class="form-group w-20">
                              <th>Alamat</th>
                              <td><textarea required placeholder="Add Alamat" class="form-control" name="alamat" required></textarea></td>
                         </div>

                    </strong><br>
                    
                    <button class="btn btn-outline-primary" type="submit">Simpan</button>
                    <button class="btn btn-outline-primary"><a href="index.php" class="UIbutton-small">Batal</a></button>

                    <!-- <strong>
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


                              <?php 
                                   $sql =  "SELECT * FROM kkdata ORDER BY id_kk ASC";
                                   $result = mysqli_query($mysqli, $sql);
                                   $no = 1;
                                   while($r = mysqli_fetch_assoc($result)) { 
                              ?>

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
                    <br> <br>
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
                              <?php 
                                   $sql = "SELECT * FROM kk_relasi ORDER BY id_kk ASC";
                                   $result = mysqli_query($mysqli, $sql);
                                   $no = 1;
                                   while($r = mysqli_fetch_assoc($result)) { 
                              ?>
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
                    </table> -->
               </div>
          </div>
     </div>

</form>

     </body>

</html>