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
          }
     </style>
</head>

<body>
<?php
     include 'koneksi.php';

     //if (isset($_GET['id'])) {
     $id = $_GET['id'];
     $data = mysqli_query($mysqli,"SELECT * FROM kk_data WHERE id='$id'");
     $d = mysqli_fetch_array($data);
     //}
?>

<form action="prosesedit_kkdata.php" method="post">
     <strong>
          <center>
               <u>
                    <h1>EDIT DATA KARTU KELUARGA</h1>
               </u>
          </center>
     </strong>
     <div class="col-lg-6">
          <div class="p-5">
               <div class="tabular mx-5">
                    <strong>
                         <input type="hidden" name="id" value="<?php echo $d['id']; ?>">
                         <input type="hidden" name="id_kk" value="<?php echo $d['id_kk']; ?>">
                         
                         <div class="form-group w-20">
                              <p>
                                   <label for="nama_lengkap">Nama Lengkap</label>
                                   <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" value="<?php echo $d['nama_lengkap']; ?>">
                              </p>
                         </div>

                         <div class="form-group w-20">
                              <p>
                                   <label for="nik">NIK</label>
                                   <input type="text" class="form-control" id="nik" name="nik" value="<?php echo $d['nik']; ?>">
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
                                   <input type="text" class="form-control id="tempat_lahir" name="tempat_lahir" value="<?php echo $d['tempat_lahir']; ?>">
                              </p>
                         </div>

                         <p>
                              <label for="tanggal_lahir">Tanggal Lahir</label>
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
                                   <input type="text" class="form-control id="pendidikan" name="pendidikan" value="<?php echo $d['pendidikan']; ?>">
                              </p>
                         </div>

                         <div class="form-group w-20">
                              <p>
                                   <label for="jenis_pekerjaan">Jenis
                                        Pekerjaan</label>
                                   <input type="text" class="form-control id="jenis_pekerjaan" name="jenis_pekerjaan" value="<?php echo $d['jenis_pekerjaan']; ?>">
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
                    </strong>
               </div>
          </div>
     </div>
</form>




</body>

</html>