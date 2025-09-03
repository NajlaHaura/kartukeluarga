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
     $data = mysqli_query($mysqli,"SELECT * FROM kk_relasi WHERE id='$id'");
     $d = mysqli_fetch_array($data);
     
     //}
?>

<form action="prosesedit_kkrelasi.php" method="post">
     <strong>
          <center>
               <u>
                    <h1>EDIT RELASI KARTU KELUARGA</h1>
               </u>
          </center>
     </strong>
     <div class="col-lg-6">
          <div class="p-5">
               <div class="tabular mx-5">
                    <input type="hidden" name="id" value="<?php echo $d['id']; ?>">
                    <input type="hidden" name="id_kk" value="<?php echo $d['id_kk']; ?>">
                    <strong>
                         <th>Status Perkawinan</th>
                         <td>
                              <select class="form-control selectpicker" name="status_perkawinan" required>
                              <option value="" selected disabled>- pilih -</option>
                                   <option value="Kawin Tercatat">Kawin Tercatat</option>
                                   <option value="Kawin Belum Tercatat">Kawin Belum Tercatat</option>
                                   <option value="Cerai Hidup">Cerai Hidup</option>
                                   <option value="Cerai Mati">Cerai Mati</option>
                                   <option value="Belum Kawin">Belum Kawin</option>
                              </select>
                         </td><br>

                         <div class="form-group w-20">
                              <p>
                                   <label for="tanggal_perkawinan">Tanggal Perkawinan</label>
                                   <input type="text" class="form-control" id="tanggal_perkawinan" name="tanggal_perkawinan"
                                        value="<?php echo $d['tanggal_perkawinan']; ?>">
                              </p>
                         </div>

                         <div class="form-group w-20">
                              <p>
                                   <label class="left" for="status_hub_keluarga">Status Hubungan Dalam Keluarga</label>
                                   <input type="text" class="form-control" id="status_hub_keluarga" name="status_hub_keluarga" value="<?php echo $d['status_hub_keluarga']; ?>">
                              </p>
                         </div>

                         <div class="form-group w-20">
                              <p>
                                   <label class="left" for="kewarganegaraan">Kewarganegaraan</label>
                                   <input type="text" class="form-control" id="kewarganegaraan" name="kewarganegaraan" value="<?php echo $d['kewarganegaraan']; ?>">
                              </p>
                         </div>
                         
                         <div class="form-group w-20">
                              <p>
                                   <label class="left" for="no_paspor">No. Paspor</label>
                                   <input type="text" class="form-control" id="no_paspor" name="no_paspor" value="<?php echo $d['no_paspor']; ?>">
                              </p>
                         </div>

                         <div class="form-group w-20">
                              <p>
                                   <label class="left" for="no_kitap">No. KITAP</label>
                                   <input type="text" class="form-control" id="no_kitap" name="no_kitap" value="<?php echo $d['no_kitap']; ?>">
                              </p>
                         </div>

                         <div class="form-group w-20">
                              <p>
                                   <label class="left" for="nama_ayah">Nama Ayah</label>
                                   <input type="text" class="form-control" id="nama_ayah" name="nama_ayah" value="<?php echo $d['nama_ayah']; ?>">
                              </p>
                         </div>

                         <div class="form-group w-20">
                              <p>
                                   <label class="left" for="nama_ibu">Nama Ibu</label>
                                   <input type="text" class="form-control" id="nama_ibu" name="nama_ibu" value="<?php echo $d['nama_ibu']; ?>">
                              </p>
                         </div><br>
                         
                         <button class="btn btn-outline-primary" type="submit">Simpan</button>
                    </strong>
               </div>
          </div>
     </div>
</form>
</body>
</html>