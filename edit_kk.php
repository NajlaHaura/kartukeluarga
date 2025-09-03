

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
<?php
     include 'koneksi.php';

     if (isset($_GET['id'])) {
          $id = $_GET['id'];
          $data = mysqli_query($mysqli,"SELECT * FROM kk WHERE id='$id'");
          $d = mysqli_fetch_array($data);
          // var_dump($d);
     
     }
?>



<form action="prosesedit_kk.php" method="post">
     <strong>
          <center>
               <u>
                    <h1>EDIT KARTU KELUARGA</h1>
               </u>
          </center>
     </strong>
     <div class="col-lg-6">
          <div class="p-5">
               <div class="tabular mx-5">
                    <strong>
                         <input type="hidden" name="id" value="<?php echo $d['id']; ?>">
                         
                         <div class="form-group w-20">
                              <p>
                                   <label class="left" for="id_kk">Id Kepala Keluarga</label>
                                   <input disabled type="text" class="form-control" id="id_kk" name="id_kk" value="<?php echo $d['id']; ?>">
                                   
                              </p>
                         </div>

                         <div class="form-group w-20">
                              <p>
                                   <label class="left" for="nama_kepala_keluarga">Nama Kepala Keluarga</label>
                                   <input type="text" class="form-control" id="nama_kepala_keluarga" name="nama_kepala_keluarga" value="<?php echo $d['nama_kepala_keluarga']; ?>">
                              </p>
                         </div>

                         <div class="form-group w-20">
                              <p>
                                   <label class="left" for="rt_rw">RT / RW</label>
                                   <input type="text" class="form-control" id="rt_rw" name="rt_rw" value="<?php echo $d['rt_rw']; ?>">
                              </p>
                         </div>

                         <div class="form-group w-20">     
                              <p>
                                   <label class="left" for="kode_pos">Kode Pos</label>
                                   <input type="text" class="form-control" id="kode_pos" name="kode_pos" value="<?php echo $d['kode_pos']; ?>">
                              </p>
                         </div>

                         <div class="form-group w-20">
                              <p>
                                   <label class="left" for="desa_kelurahan">Desa / Kelurahan</label>
                                   <input type="text" class="form-control" id="desa_kelurahan" name="desa_kelurahan" value="<?php echo $d['desa_kelurahan']; ?>">
                              </p>
                         </div>

                         <div class="form-group w-20">
                              <p>
                                   <label class="left" for="kecamatan">Kecamatan</label>
                                   <input type="text" class="form-control" id="kecamatan" name="kecamatan" value="<?php echo $d['kecamatan']; ?>">
                              </p>
                         </div>

                         <div class="form-group w-20">
                              <p>
                                   <label class="left" for="kabupaten_kota">Kabupaten
                                        / Kota</label>
                                   <input type="text" class="form-control" id="kabupaten_kota" name="kabupaten_kota" value="<?php echo $d['kabupaten_kota']; ?>">
                              </p>
                         </div>

                         <div class="form-group w-20">
                              <p>
                                   <label class="left" for="provinsi">Provinsi</label>
                                   <input type="text" class="form-control" id="provinsi" name="provinsi" value="<?php echo $d['provinsi']; ?>">
                              </p>
                         </div>

                         <div class="form-group w-20">
                              <p>
                                   <label class="left" for="alamat">Alamat</label>
                                   <input type="text" class="form-control" id="alamat" name="alamat" value="<?php echo $d['alamat']; ?>">
                              </p>
                         </div>

                         <!-- <div class="form-group w-20">
                              <th>Alamat</th>
                              <td><textarea required placeholder="Edit Alamat" class="form-control" name="alamat" required></textarea></td>
                         </div><br> -->

                         <button class="btn btn-outline-primary" type="submit">Simpan</button>
                         <button class="btn btn-outline-primary"><a href="kkdata.php?id=<?php echo $d['id']; ?>">Tambah KK Data</a></button>
                         <button class="btn btn-outline-primary"><a href="kkrelasi.php?id=<?php echo $d['id']; ?>">Tambah KK Relasi</a></button>
                         <br><br>
                         

                    </strong>
               </div>
          </div>
     </div>
          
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
                         <th>Edit</th>
                         <th>Delete</th>
                    </tr>
               </thead>
               <tbody>
               <?php 
                    $halaman = 5;
                    $page = isset($_GET["halaman"]) ? (int)$_GET["halaman"] : 1;
                    $mulai = ($page>1) ? ($page * $halaman) - $halaman : 0;
                    $result = mysqli_query($mysqli, "SELECT * FROM kk");
                    $total = mysqli_num_rows($result);
                    $pages = ceil($total/$halaman);            
                    $query = mysqli_query($mysqli, "SELECT * FROM kk_data WHERE id_kk='$id' LIMIT $mulai,$halaman")or die(mysqli_error);
                    $no =$mulai+1;
                    while($r = mysqli_fetch_array($query)){ 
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
                         <td><a href="edit_kkdata.php?id=<?php echo $r['id']?>&id_kk=<?php echo $r['id_kk']?>">Edit</a></td>
                         <td><a href="delete_kkdata.php?id=<?php echo $r['id']?>&id_kk=<?php echo $r['id_kk']?>">Delete</a></td>
                         
                    </tr>
                    <?php ?>
                    <?php } ?>
               </tbody>
          </table> 
          <nav aria-label="Page navigation example">
               <div class="pagination">
                    <?php for ($i=1; $i<=$pages ; $i++){ ?>
                         <li class="page-item"><a class="page-link" href="edit_kk.php?id=<?php echo $d['id']; ?>&halaman=<?php echo $i; ?>"><?php echo $i; ?></a></li>
                    
                    <?php } ?>
               </div>
          </nav><br><br>
          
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
                         <th>Edit</th>
                         <th>Delete</th>
                    </tr>
               </thead>
               <tbody>
               <?php 
                    $halaman = 5;
                    $page = isset($_GET["halaman"]) ? (int)$_GET["halaman"] : 1;
                    $mulai = ($page>1) ? ($page * $halaman) - $halaman : 0;
                    $result = mysqli_query($mysqli, "SELECT * FROM kk");
                    $total = mysqli_num_rows($result);
                    $pages = ceil($total/$halaman);            
                    $query = mysqli_query($mysqli, "SELECT * FROM kk_relasi WHERE id_kk='$id' LIMIT $mulai,$halaman")or die(mysqli_error);
                    $no =$mulai+1;
                    while($r = mysqli_fetch_array($query)){ 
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
                         <td><a href="edit_kkrelasi.php?id=<?php echo $r['id']?>&id_kk=<?php echo $r['id_kk']?>">Edit</a></td>
                         <td><a href="delete_kkrelasi.php?id=<?php echo $r['id']?>&id_kk=<?php echo $r['id_kk']?>">Delete</a></td>
                    </tr>
                    <?php ?>
                    <?php }?>
               </tbody>
          </table>
          <nav aria-label="Page navigation example">
               <div class="pagination">
                    <?php for ($i=1; $i<=$pages ; $i++){ ?>
                         <li class="page-item"><a class="page-link" href="edit_kk.php?id=<?php echo $d['id']; ?>&halaman=<?php echo $i; ?>"><?php echo $i; ?></a></li>
                    
                    <?php } ?>
               </div>
          </nav><br><br>
          
     </div>
</form>
</body>

</html>