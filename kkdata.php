<?php include('koneksi.php'); ?>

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
     <form id="compose" name="compose" method="post" action="proseskkdata.php" enctype="multipart/form-data">
          <strong>
               <center>
                    <u>
                         <h1>DATA KARTU KELUARGA</h1>
                    </u>
               </center>
          </strong>

<!-- <?php
     include 'koneksi.php';

     if (isset($_GET['id_kk'])) {
          $id = $_GET['id_kk'];
          $data = mysqli_query($mysqli,"SELECT * FROM kk_data WHERE id_kk='$id'");
          $d = mysqli_fetch_array($data);
          // var_dump($d);
     
     }
?> -->

          <div class="col-lg-6">
               <div class="p-5">
                    <div class="tabular mx-5">
                         <strong>
                              <div class="form-group w-20">
                                   <p>
                                        <label for="id_kk">ID KK</label>
                                        <input readonly type="text" class="form-control" id="id_kk" name="id_kk" value="<?=$_GET['id'];?>">
                                   </p>
                              </div>

                              <div class="form-group w-20">
                                   <p>
                                        <label for="nama_lengkap">Nama Lengkap</label>
                                        <input type="text" required placeholder="Add Nama Lengkap" class="form-control" id="nama_lengkap" name="nama_lengkap" value="">
                                   </p>
                              </div>

                              <div class="form-group w-20">
                                   <p>
                                        <label for="nik">NIK</label>
                                        <input type="text" required placeholder="Add NIK" class="form-control" id="nik" name="nik" value="">
                                   </p>
                              </div>

                              <th>Jenis Kelamin</th>
                              <td>
                                   <select class="form-control selectpicker" name="jenis_kelamin" required>
                                   <option value="" selected disabled>- pilih -</option>
                                   <option value="L">Laki-laki</option>
                                   <option value="P">Perempuan</option>
                                   </select>
                              </td><br>

                              <div class="form-group w-20">
                                   <p>
                                        <label for="tempat_lahir">Tempat Lahir</label>
                                        <input type="text" required placeholder="Add Tempat Lahir" class="form-control" id="tempat_lahir" name="tempat_lahir" value="">
                                   </p>
                              </div>

                              <p>
                                   <label for="tanggal_lahir">Tanggal
                                        Lahir</label>
                                   <input type="date" name="tanggal_lahir" required class="form-control" class="datepicker required hasDatepicker" id="tanggal_lahir">   
                              </p>

                              <th width="20%">Agama</th>
                              <td>
                                   <select class="form-control selectlive" name="agama" required>
                                   <option value="" selected disabled>- pilih -</option>
                                   <option value="Islam">Islam</option>
                                   <option value="Kristen">Kristen</option>
                                   <option value="Katholik">Katholik</option>
                                   <option value="Hindu">Hindu</option>
                                   <option value="Budha">Budha</option>
                                   <option value="Konghucu">Konghucu</option>
                                   </select>
                              </td><br>

                              <div class="form-group w-20">
                                   <p>
                                        <label for="pendidikan">Pendidikan</label>
                                        <input type="text" required placeholder="Add Pendidikan" class="form-control" id="pendidikan" name="pendidikan" value="">
                                   </p>
                              </div>

                              <div class="form-group w-20">
                                   <p>
                                        <label for="jenis_pekerjaan">Jenis Pekerjaan</label>
                                        <input type="text" required placeholder="Add Jenis Pekerjaan" class="form-control" id="jenis_pekerjaan" name="jenis_pekerjaan" value="">

                                   </p>
                              </div>

                              <th width="20%">Golongan Darah</th>
                              <td>
                                   <select class="form-control selectlive" name="golongan_darah" required>
                                   <option value="" selected disabled>- pilih -</option>
                                   <option value="A">A</option>
                                   <option value="B">B</option>
                                   <option value="AB">AB</option>
                                   <option value="O">O</option>
                              <option value="-">-</option>
                                   </select>
                              </td><br>

                              <button class="btn btn-outline-primary" type="submit">Simpan</button>
                              <button class="btn btn-outline-primary"><a href="index.php" class="UIbutton-small">Batal</a></button>
                         </strong>
                    </div>
               </div>
          </div>
     </form>
</body>
</html>