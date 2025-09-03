<!DOCTYPE html>
<html lang="en">

<head>
     <meta charset="utf-8">
     <meta name="viewport" content="width=device-width, initial-scale=1">
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet">
     <title>Kartu Keluarga</title>

     <style type="text/css">
          label {
               width: 200px;
               display: inline-block;
          }
     </style>
</head>


<body>
     <form id="compose" name="compose" method="post" action="proseskkrelasi.php" enctype="multipart/form-data">
          <strong>
               <center>
                    <u>
                         <h1> RELASI KARTU KELUARGA</h1>
                    </u>
               </center>
          </strong>
          <div class="col-lg-6">
               <div class="p-5">
                    <div class="tabular mx-5">
                         <strong>
                              <div class="form-group w-20">
                                   <p>
                                        <label for="id_kk">ID KK</label>
                                        <input readonly type="text" class="form-control" id="id_kk" name="id_kk"
                                             value="<?=$_GET['id'];?>">
                                   </p>
                              </div>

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
                                        <input type="text" required placeholder="Add Tanggal Perkawinan" class="form-control" id="tanggal_perkawinan" name="tanggal_perkawinan" value="">
                                   </p>
                              </div>

                              <div class="form-group w-20">
                                   <p>
                                        <label for="status_hub_keluarga">Status Hubungan Dalam Keluarga</label>
                                        <input type="text" required placeholder="Add Status Hubungan Dalam Keluarga" class="form-control" id="status_hub_keluarga" name="status_hub_keluarga" value="">
                                   </p>
                              </div>

                              <div class="form-group w-20">
                                   <p>
                                        <label for="kewarganegaraan">Kewarganegaraan</label>
                                        <input type="text" required placeholder="Add Kewarganegaraan" class="form-control" id="kewarganegaraan" name="kewarganegaraan" value="">
                                   </p>
                              </div>

                              <div class="form-group w-20">
                                   <p>
                                        <label for="no_paspor">No. Paspor</label>
                                        <input type="text" required placeholder="Add No. Paspor" class="form-control" id="no_paspor" name="no_paspor" value="">
                                   </p>
                              </div>

                              <div class="form-group w-20">
                                   <p>
                                        <label for="no_kitap">No. KITAP</label>
                                        <input type="text" required placeholder="Add No. KITAP" class="form-control" id="no_kitap" name="no_kitap" value="">
                                   </p>
                              </div>

                              <div class="form-group w-20">
                                   <p>
                                        <label for="nama_ayah">Nama Ayah</label>
                                        <input type="text" required placeholder="Add Nama Ayah" class="form-control" id="nama_ayah" name="nama_ayah" value="">
                                   </p>
                              </div>

                              <div class="form-group w-20">
                                   <p>
                                        <label for="nama_ibu">Nama Ibu</label>
                                        <input type="text" required placeholder="Add Nama Ibu" class="form-control" id="nama_ibu" name="nama_ibu" value="">
                                   </p>
                              </div><br>

                              <button class="btn btn-outline-primary" type="submit">Simpan</button>
                              <button class="btn btn-outline-primary"><a href="index.php" class="UIbutton-small">Batal</a></button>
                         </strong>
                    </div>
               </div>
          </div>
     </form>
</body>

</html>