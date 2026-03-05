<?php
include "../Config/config.php";
$berhasil = false;
$gagal = false;

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: ../../Index/index.php");
    exit;
}

$query = mysqli_query($koneksi, "SELECT * FROM tbl_donasi WHERE id_donasi = '$id'");
$donasi = mysqli_fetch_assoc($query);



if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_donatur    = $_POST['nama_donatur'];
    $jenis_donasi   = $_POST['jenis_donasi'];
    $jumlah_zakat = $_POST['jumlah_zakat'];
    $jumlah_beras  = $_POST['jumlah_beras'];
    $metode = $_POST['metode'];
    $tanggal = $_POST['tanggal'];
    $keterangan = $_POST['keterangan'];


    $update = mysqli_query($koneksi, "
        UPDATE tbl_donasi SET
            nama_donatur = '$nama_donatur',
            jenis_donasi = '$jenis_donasi',
            jumlah_zakat = '$jumlah_zakat',
            jumlah_beras = '$jumlah_beras',
            metode = '$metode',
            tanggal = '$tanggal',
            keterangan = '$keterangan'
        WHERE id_donasi = '$id'
    ");

    if ($update) {
        $berhasil = true;
    } else {
        $gagal = true;
    }  
}

?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Dashboard - SB Admin</title>
        <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
        <link href="../../../soft-ui-dashboard-main/Asset_admin/css/styles.css" rel="stylesheet" />
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
        <!-- Font -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Playpen+Sans+Arabic:wght@500&display=swap" rel="stylesheet">
        <!-- CSS -->
        <link rel="stylesheet" href="../../CSS/Style.css">
    </head>
    <body class="sb-nav-fixed">
        <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
            <!-- Navbar Brand-->
            <a class="navbar-brand ps-3" href="index.html">Zakat Admin Panel</a>
            <!-- Sidebar Toggle-->
            <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" href="#!"><i class="fas fa-bars"></i></button>
            <!-- Navbar-->
            <ul class="navbar-nav ms-auto ms-md-0 me-3 me-lg-4">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false"><i class="fas fa-user fa-fw"></i></a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                        <li><a class="dropdown-item" href="#!"></a></li>
                        <li><hr class="dropdown-divider" /></li>
                        <li><a class="dropdown-item" href="#!">Logout</a></li>
                    </ul>
                </li>
            </ul>
        </nav>
        <div id="layoutSidenav">
            <div id="layoutSidenav_nav">
                <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                    <div class="sb-sidenav-menu">
                        <div class="nav">
                            <div class="sb-sidenav-menu-heading">Core</div>
                            <a class="nav-link" href="../../Index/index.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-columns"></i></div>
                                Go back?
                            </a>
                            <a class="nav-link" href="../../Index/index.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                                Dashboard
                            </a>
                            <a class="nav-link" href="Tambah_donatur.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-chart-area"></i></div>
                                Tambah
                            <div class="collapse" id="collapsePages" aria-labelledby="headingTwo" data-bs-parent="#sidenavAccordion">
                                <nav class="sb-sidenav-menu-nested nav accordion" id="sidenavAccordionPages">
                                    <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#pagesCollapseAuth" aria-expanded="false" aria-controls="pagesCollapseAuth">
                                        Authentication
                                        <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                                    </a>
                                    <div class="collapse" id="pagesCollapseAuth" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordionPages">
                                        <nav class="sb-sidenav-menu-nested nav">
                                            <a class="nav-link" href="login.html">Login</a>
                                            <a class="nav-link" href="register.html">Register</a>
                                            <a class="nav-link" href="password.html">Forgot Password</a>
                                        </nav>
                                    </div>
                                    <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#pagesCollapseError" aria-expanded="false" aria-controls="pagesCollapseError">
                                        Error
                                        <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                                    </a>
                                    <div class="collapse" id="pagesCollapseError" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordionPages">
                                        <nav class="sb-sidenav-menu-nested nav">
                                            <a class="nav-link" href="401.html">401 Page</a>
                                            <a class="nav-link" href="404.html">404 Page</a>
                                            <a class="nav-link" href="500.html">500 Page</a>
                                        </nav>
                                    </div>
                                </nav>
                            </div>

                        </div>
                    </div>
                </nav>
            </div>
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                        <h1 class="mt-4">Dashboard</h1>
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item active">Dashboard</li>
                         <div class="container-fluid py-4">
                            <div class="row">
                                <div class="col-12">
                                <div class="card mb-4">

                                    <div class="card-body px-0 pt-0 pb-2">
                                    <form method="POST">

                                        <div class="form-group">
                                        <label class="form-control-label">nama donatur</label>
                                        <input
                                            type="text"
                                            class="form-control"
                                            name="nama_donatur"
                                            value="<?= htmlspecialchars($donasi['nama_donatur']) ?>"
                                        >
                                        </div>

                                        <div class="form-group">            
                                        <label for="jenis_donasi">jenis_donasi</label> 
                                        <input list="Jenis_donasi" class="form-control" id="jenis_donasi" name="jenis_donasi" placeholder="<?= htmlspecialchars($donasi['jenis_donasi']) ?>" required>
                                        <datalist id="Jenis_donasi">
                                        <option value="Zakat Mal" />
                                        <option value="Infak" />
                                        <option value="Sedekah" />
                                        </div>

                                        <div class="form-group">
                                        <label class="form-control-label">jumlah zakat</label>
                                        <input
                                            type="text"
                                            class="form-control"
                                            name="jumlah_zakat"
                                            value="<?= htmlspecialchars($donasi['jumlah_zakat']) ?>"
                                        >
                                        </div>

                                        <div class="form-group">
                                        <label class="form-control-label">jumlah beras</label>
                                        <input
                                            type="text"
                                            class="form-control"
                                            name="jumlah_beras"
                                            value="<?= htmlspecialchars($donasi['jumlah_beras']) ?>"
                                        >
                                        </div>


                                        <div class="form-group">            
                                        <label for="metode">metode</label> 
                                        <input list="Metode" class="form-control" id="metode" name="metode" placeholder="<?= htmlspecialchars($donasi['metode']) ?>"required>
                                        <datalist id="Metode">
                                        <option value="Langsung" />
                                        <option value="Transfer" />
                                        </div>


                                        <div class="form-group">
                                        <label class="form-control-label">Tanggal</label>
                                        <input
                                            type="date"
                                            class="form-control"
                                            name="tanggal"
                                            value="<?= htmlspecialchars($donasi['tanggal']) ?>"
                                        >
                                        </div>


                                        <div class="form-group">
                                        <label class="form-control-label">keterangan</label>
                                        <input
                                            type="text"
                                            class="form-control"
                                            name="keterangan"
                                            value="<?= htmlspecialchars($donasi['keterangan']) ?>"
                                        >
                        </div>
                            <button type="submit" class="btn btn-primary mg-2">
                            Update
                            </button>
                        </form>
                        </div>
                    </div>
                    </div>
                </div>
                </div>
            </div>
        </main>
        <footer class="py-4 bg-light mt-auto">
            <div class="container-fluid px-4">
                <div class="d-flex align-items-center justify-content-between small">
                    <div class="text-muted">Copyright &copy; Dzak's Website 2026</div>
                    <div>
                        <a href="#">Privacy Policy</a>
                        &middot;
                        <a href="#">Terms &amp; Conditions</a>
                    </div>
                </div>
            </div>
        </footer>
    </div>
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
