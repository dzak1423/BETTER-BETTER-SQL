<?php
include "../Config/config.php";
$berhasil = false;
$gagal = false;

$current_page = basename($_SERVER['PHP_SELF']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_donatur = $_POST['nama_donatur'];
    $jenis_donasi = $_POST['jenis_donasi'];
    $jumlah_zakat = $_POST['jumlah_zakat'];
    $jumlah_beras = $_POST['jumlah_beras'];
    $metode       = $_POST['metode'];
    $tanggal      = $_POST['tanggal'];
    $keterangan  = $_POST['keterangan'];

    $sql = "INSERT INTO tbl_donasi 
            (nama_donatur, jenis_donasi, jumlah_zakat, jumlah_beras, metode, tanggal, keterangan)
            VALUES ('$nama_donatur', '$jenis_donasi', '$jumlah_zakat', '$jumlah_beras', '$metode', '$tanggal', '$keterangan')";
    
    $result = mysqli_query($koneksi, $sql);

    if ($result) {
        $berhasil = true;
    } else {
        $gagal = true;
    }
}
?>

<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Buku Tamu</title>
  
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous"/>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"/>
  <!-- Font -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playpen+Sans+Arabic:wght@500&display=swap" rel="stylesheet">
  <!-- CSS -->
  <link rel="stylesheet" href="../../CSS/Style.css">
  <style>
    body {
        background: linear-gradient(135deg, #00331F 0%, #004421 50%, #365D3B 100%);
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: system-ui, -apple-system, sans-serif;
        padding: 1.5rem 0.75rem;
        background-attachment: fixed;
        color: #e8f5e9; /* light green-white for text readability */
    }

    .form-card {
        backdrop-filter: blur(18px) saturate(180%);
        background: linear-gradient(145deg, rgba(54, 93, 59, 0.22), rgba(137, 154, 91, 0.12));
        border: 1px solid rgba(189, 185, 139, 0.35); /* #BDB98B with opacity */
        border-radius: 1.5rem;
        box-shadow: 0 10px 35px rgba(0, 51, 31, 0.45), inset 0 1px 1px rgba(255,255,255,0.08);
        max-width: 480px;
        width: 100%;
        transition: all 0.4s ease;
        position: relative;
        overflow: hidden;
    }

    .form-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 55px rgba(189, 185, 139, 0.35); /* warm beige glow */
    }

    .form-floating > label {
        color: rgba(189, 185, 139, 0.9); /* #BDB98B light warm tone */
        font-size: 0.9rem;
        font-weight: 500;
    }

    .form-control {
        background: rgba(255, 255, 255, 0.06);
        border: 1px solid rgba(137, 154, 91, 0.45); /* #899A5B */
        color: #e8f5e9;
        border-radius: 0.85rem;
        padding: 1.1rem 0.9rem 0.6rem;
        font-size: 0.95rem;
        box-shadow: inset 0 1.5px 6px rgba(0,0,0,0.15);
        transition: all 0.25s ease;
    }

    .form-control:focus {
        background: rgba(255, 255, 255, 0.11);
        border-color: #899A5B;
        box-shadow: 0 0 0 0.25rem rgba(137, 154, 91, 0.35), inset 0 1.5px 6px rgba(0,0,0,0.12);
    }

    .form-control::placeholder {
        color: rgba(189, 185, 139, 0.5);
        font-size: 0.9rem;
    }

    .btn-submit {
        background: linear-gradient(90deg, #004421, #365D3B);
        border: none;
        border-radius: 0.85rem;
        padding: 0.75rem;
        font-weight: 600;
        font-size: 1rem;
        color: #e8f5e9;
        transition: all 0.35s ease;
    }

    .btn-submit:hover {
        transform: scale(1.04) translateY(-3px);
        box-shadow: 0 12px 30px rgba(189, 185, 139, 0.5);
        background: linear-gradient(90deg, #004421, #365D3B);
        filter: brightness(1.15);
    }

    h2 {
        font-weight: 800;
        font-size: 2rem;
        letter-spacing: -0.8px;
        background: linear-gradient(90deg, #899A5B, #BDB98B);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        margin-bottom: 0.5rem;
    }

    .text-muted {
        color: rgba(189, 185, 139, 0.8) !important;
        font-size: 0.9rem;
    }

    .form-check-input:checked {
        background-color: #899A5B;
        border-color: #899A5B;
    }

    .form-label.text-white {
        font-size: 0.9rem;
        font-weight: 500;
        color: #e8f5e9;
    }
</style>

</head>
<body>

  <div class="form-card p-4 m-2">
    <div class="text-center mb-4">
      <h2>Tambah Donatur</h2>
      <p class="text-muted">Isi data kunjungan</p>
    </div>

    <form method="POST">
      <div class="mb-3">
      </div>

      <div class="row g-3">
        <div class="col-md-6">
          <div class="form-floating">
            <input type="text" class="form-control"maxlength="25" id="nama_donatur" name="nama_donatur" required>
            <label for="nama_donatur">nama donator</label>
          </div>
        </div>

        <div class="col-md-6">
          <div class="form-floating">
            <input list="Jenis" class="form-control" id="jenis_donasi" name="jenis_donasi"  required>
            <label for="jenis_donasi">jenis donasi</label>
            <datalist id="Jenis">
            <option value="Zakat Mal" />
            <option value="Infak" />
            <option value="Sedekah" />
        </datalist>
          </div>
        </div>


    
        <div class="col-12">
          <div class="form-floating">
            <input type="text" class="form-control" id="jumlah_zakat" name="jumlah_zakat"  required>
            <label for="jumlah_zakat">jumlah zakat</label>
          </div>
        </div>

        <div class="col-12">
          <div class="form-floating">
            <input type="text" maxlength="3" class="form-control" id="jumlah_beras" name="jumlah_beras" required>
            <label for="jumlah_beras">jumlah beras(KG)</label>
          </div>
        </div>

        <div class="col-12">
          <div class="form-floating">
            <input list="Metode" class="form-control" id="metode" name="metode"  required>
            <label for="metode">metode</label>
            <datalist id="Metode">
            <option value="Langsung" />
            <option value="Transfer" />
          </div>
        </div>

        <div class="col-md-6">
          <div class="form-floating">
            <input type="date" class="form-control" id="tanggal" name="tanggal" required>
            <label for="tanggal">tanggal</label>
          </div>
        </div>

        <div class="col-md-6">
          <div class="form-floating">
              <input type="text" class="form-control" id="keterangan" name="keterangan" required>
            <label for="keterangan">keterangan</label>
          </div>
        </div>
      </div>

      <div class="d-flex justify-content-between align-items-center mt-4 mb-3">
        <div class="form-check">
          <input class="form-check-input" type="checkbox" id="konfirmasi" required>
          <label class="form-check-label text-muted small" for="konfirmasi">Data sudah benar?</label>
        </div>
      </div>

      <button type="submit" class="btn btn-submit w-100">Daftar Tamu</button>

      <div class="text-center mt-4">
        <p class="text-muted small">Terima kasih • Dzak, 2026</p>
      </div>
    </form>

    <?php
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $nama_donatur   = $_POST['nama_donatur'];
                $jenis_donasi = $_POST['jenis_donasi'];
                $jumlah_zakat  = $_POST['jumlah_zakat'];
                $jumlah_beras = $_POST['jumlah_beras'];
                $metode = $_POST['metode'];
                $tanggal  = $_POST['tanggal'];
                $keterangan = $_POST['keterangan'];
            
                $query =
                    "INSERT INTO tbl_donasi (nama_donatur, jenis_donasi, jumlah_zakat, jumlah_beras, metode, tanggal, keterangan)
                     VALUES ('$nama_donatur', '$jenis_donasi', '$jumlah_zakat', '$jumlah_beras', '$metode', '$tanggal', '$keterangan')";
            }

            ?>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <?php if($berhasil){ ?>
      <script>
          Swal.fire({
          title: "Berhasil!",
          text: "Data berhasil disimpan",
          icon: "success",
          ShowConfirmaButton : false,
          timer: 2500 
          }).then(() => {
              window.location.href = "../../Index/index.php";
          })
          ;
      </script>
  <?php } ?>
  <?php if($gagal){ ?>
      <script>
        Swal.fire({
          icon: "error",
          title: "Error!",
          text: "Coba lagi",
          ShowConfirmaButton : false,
          timer: 2500 
          }).then(() => {
              window.location.href = "";
          })
          ;
      </script>
  <?php } ?>

</body>
</html>