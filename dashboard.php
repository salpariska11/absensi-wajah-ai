<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

$conn = mysqli_connect("localhost", "root", "", "absensi_wajah");

// 1. Data Absensi
$result = mysqli_query($conn, "SELECT * FROM absen ORDER BY waktu DESC");

// 2. Grafik per nama
$count_per_name = mysqli_query($conn, "
    SELECT nama, COUNT(*) AS jumlah 
    FROM absen 
    GROUP BY nama
");
$names = [];
$counts = [];
while ($r = mysqli_fetch_assoc($count_per_name)) {
    $names[] = $r['nama'];
    $counts[] = $r['jumlah'];
}

// 3. Grafik per hari
$count_per_day = mysqli_query($conn, "
    SELECT DATE(waktu) AS tanggal, COUNT(*) AS jumlah
    FROM absen
    GROUP BY DATE(waktu)
    ORDER BY DATE(waktu)
");
$dates = [];
$day_counts = [];
while ($d = mysqli_fetch_assoc($count_per_day)) {
    $dates[] = $d['tanggal'];
    $day_counts[] = $d['jumlah'];
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
<meta charset="UTF-8">
<title>Dashboard Absensi Wajah</title>

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- DataTables -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">

<!-- Sweetalert -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
    body {
        font-family: 'Poppins', sans-serif;
        background: #f3f3f3;
        padding-bottom: 50px;
    }

    /* NAVBAR GOLD PREMIUM */
    .navbar {
        background: #ff9800 !important;
        box-shadow: 0px 3px 10px rgba(0, 0, 0, .25);
    }

    .navbar-brand, .nav-link, .navbar-text {
        color: #fff !important;
        font-weight: 600;
    }

    /* CARD */
    .card {
        border-radius: 12px;
        box-shadow: 0px 4px 12px rgba(0,0,0,.1);
        margin-bottom: 25px;
    }

    /* FOTO */
    .profile-img {
        width: 50px;
        height: 50px;
        object-fit: cover;
        border-radius: 50%;
        border: 2px solid #ffb74d;
    }

    /* BUTTON GOLD */
    .btn-gold {
        background-color: #ff9800;
        color: #fff;
        font-weight: 600;
    }

    .btn-gold:hover {
        background-color: #e68900;
        color: #fff;
    }
</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="#">📌 Absensi Wajah Kelompok</a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a href="#data" class="nav-link">Data</a></li>
                <li class="nav-item"><a href="#grafik" class="nav-link">Grafik</a></li>
                <li class="nav-item"><a href="logout.php" class="nav-link">Logout</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container mt-4">

    <!-- JUDUL -->
    <h2 class="mb-2 fw-bold">Data Absensi</h2>
    <p>Kelompok: Salva • Adit • Ishaq • Reza • Riswan</p>

    <!-- TOMBOL TAMBAH -->
    <button class="btn btn-gold mb-3" data-bs-toggle="modal" data-bs-target="#addModal">+ Tambah Absensi</button>

    <!-- CARD TABEL -->
    <div class="card p-4">
        <table id="tabelAbsensi" class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Foto</th>
                    <th>Nama</th>
                    <th>Waktu</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?= $row['id']; ?></td>
                    <td><img src="foto/<?= strtolower($row['nama']); ?>.jpg"
                             class="profile-img"
                             onerror="this.src='https://via.placeholder.com/50';"></td>
                    <td><?= $row['nama']; ?></td>
                    <td><?= $row['waktu']; ?></td>
                    <td>
                        <button class="btn btn-warning btn-sm editBtn"
                                data-id="<?= $row['id']; ?>"
                                data-nama="<?= $row['nama']; ?>">Edit</button>

                        <button class="btn btn-danger btn-sm delBtn"
                                data-id="<?= $row['id']; ?>">Hapus</button>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <!-- GRAFIK -->
    <h3 class="mt-5 fw-bold">📊 Grafik Kehadiran Per Nama</h3>
    <div class="card p-3">
        <canvas id="chartAbsensi"></canvas>
    </div>

    <h3 class="mt-5 fw-bold">📆 Grafik Kehadiran Per Hari</h3>
    <div class="card p-3">
        <canvas id="chartHari"></canvas>
    </div>

</div>

<!-- MODAL TAMBAH -->
<div class="modal fade" id="addModal">
  <div class="modal-dialog">
    <form id="addForm" class="modal-content">
      <div class="modal-header"><h5>Tambah Absensi</h5></div>
      <div class="modal-body">
        <input type="text" name="nama" class="form-control" placeholder="Nama" required>
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button class="btn btn-gold">Simpan</button>
      </div>
    </form>
  </div>
</div>

<!-- MODAL EDIT -->
<div class="modal fade" id="editModal">
  <div class="modal-dialog">
    <form id="editForm" class="modal-content">
      <div class="modal-header"><h5>Edit Data</h5></div>
      <div class="modal-body">
        <input type="hidden" name="id" id="edit_id">
        <input type="text" name="nama" id="edit_nama" class="form-control" required>
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button class="btn btn-warning">Update</button>
      </div>
    </form>
  </div>
</div>

<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
// DataTables
$(document).ready(function () {
    $('#tabelAbsensi').DataTable();
});

// ADD DATA
$('#addForm').on('submit', function(e){
    e.preventDefault();
    $.post("add_absen.php", $(this).serialize(), function(res){
        Swal.fire("Berhasil!", "Data berhasil ditambahkan!", "success").then(()=>{
            location.reload();
        });
    });
});

// EDIT BUTTON
$('.editBtn').click(function(){
    $('#edit_id').val($(this).data('id'));
    $('#edit_nama').val($(this).data('nama'));
    $('#editModal').modal('show');
});

// UPDATE DATA
$('#editForm').on('submit', function(e){
    e.preventDefault();
    $.post("update_absen.php", $(this).serialize(), function(res){
        Swal.fire("Berhasil!", "Data telah diperbarui!", "success").then(()=>{
            location.reload();
        });
    });
});

// DELETE
$('.delBtn').click(function(){
    let id = $(this).data('id');

    Swal.fire({
        title: "Hapus data?",
        text: "Data tidak dapat dikembalikan!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#d33",
        cancelButtonColor: "#aaa",
        confirmButtonText: "Ya, hapus!"
    }).then((result)=>{
        if(result.isConfirmed){
            $.post("delete_absen.php", {id:id}, function(res){
                Swal.fire("Terhapus!", "Data berhasil dihapus.", "success").then(()=>{
                    location.reload();
                });
            });
        }
    });
});

// GRAFIK PER NAMA
new Chart(document.getElementById("chartAbsensi"), {
    type: "bar",
    data: {
        labels: <?= json_encode($names); ?>,
        datasets: [{
            label: "Jumlah Kehadiran",
            data: <?= json_encode($counts); ?>,
            backgroundColor: "#ff9800"
        }]
    }
});

// GRAFIK PER HARI
new Chart(document.getElementById("chartHari"), {
    type: "line",
    data: {
        labels: <?= json_encode($dates); ?>,
        datasets: [{
            label: "Jumlah Kehadiran Per Hari",
            data: <?= json_encode($day_counts); ?>,
            borderColor: "#e65100",
            backgroundColor: "rgba(255,152,0,.3)",
            borderWidth: 3,
            tension: .4
        }]
    }
});
</script>

</body>
</html>
