<?php
include 'koneksi_fahri.php';

if (!isset($_GET['id'])) {
    die("ID tidak ditemukan");
}

$id = mysqli_real_escape_string($conn, $_GET['id']);

$q = mysqli_query($conn, "SELECT * FROM nilai_fahri WHERE id_nilai='$id'");
$d = mysqli_fetch_assoc($q);

if (!$d) {
    die("Data tidak ditemukan");
}

$siswa = mysqli_query($conn, "SELECT nis, nama_siswa FROM siswa_fahri");
$mapel = mysqli_query($conn, "SELECT id_mapel, nama_mapel FROM mapel_fahri");

if (isset($_POST['update'])) {

    $nis          = $_POST['nis'];
    $id_mapel     = $_POST['id_mapel'];
    $nilai_tugas  = (int)$_POST['nilai_tugas'];
    $nilai_uts    = (int)$_POST['nilai_uts'];
    $nilai_uas    = (int)$_POST['nilai_uas'];
    $semester     = $_POST['semester'];
    $tahun_ajaran = $_POST['tahun_ajaran'];

    $nilai_akhir = round(($nilai_tugas + $nilai_uts + $nilai_uas) / 3, 2);

    $deskripsi = ($nilai_akhir >= 75)
        ? "Lulus / Tidak Remedial"
        : "Tidak Lulus / Remedial";

    mysqli_query($conn, "
        UPDATE nilai_fahri SET
            nis='$nis',
            id_mapel='$id_mapel',
            nilai_tugas='$nilai_tugas',
            nilai_uts='$nilai_uts',
            nilai_uas='$nilai_uas',
            nilai_akhir='$nilai_akhir',
            deskripsi='$deskripsi',
            semester='$semester',
            tahun_ajaran='$tahun_ajaran'
        WHERE id_nilai='$id'
    ");

    header("Location: read_fahri.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Nilai</title>

<style>
/* ===== RESET & BASE ===== */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', 'Segoe UI', sans-serif;
}

body {
    min-height: 100vh;
    background: linear-gradient(135deg, #667eea, #764ba2);
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 30px;
}

/* ===== CONTAINER ===== */
.container {
    width: 100%;
    max-width: 1100px;
    background: #ffffff;
    border-radius: 18px;
    padding: 30px;
    box-shadow: 0 25px 60px rgba(0, 0, 0, 0.25);
    animation: fadeIn 0.8s ease-in-out;
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(25px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* ===== TITLE ===== */
h1, h2 {
    text-align: center;
    color: #333;
    margin-bottom: 25px;
    letter-spacing: 1px;
}

/* ===== BUTTON ===== */
.btn {
    display: inline-block;
    padding: 12px 20px;
    border-radius: 10px;
    text-decoration: none;
    color: #fff;
    font-weight: 600;
    transition: 0.3s ease;
    border: none;
    cursor: pointer;
}

.btn-add {
    background: linear-gradient(135deg, #43cea2, #185a9d);
}

.btn-edit {
    background: linear-gradient(135deg, #f7971e, #ffd200);
    color: #333;
}

.btn-delete {
    background: linear-gradient(135deg, #ff416c, #ff4b2b);
}

.btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.25);
}

/* ===== TABLE ===== */
.table-wrapper {
    overflow-x: auto;
    margin-top: 20px;
}

table {
    width: 100%;
    border-collapse: collapse;
    background: #fdfdfd;
    border-radius: 12px;
    overflow: hidden;
}

thead {
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: #fff;
}

th, td {
    padding: 14px 16px;
    text-align: center;
}

th {
    font-size: 14px;
    text-transform: uppercase;
    letter-spacing: 0.8px;
}

tbody tr {
    transition: background 0.3s ease;
}

tbody tr:nth-child(even) {
    background: #f6f7fb;
}

tbody tr:hover {
    background: #e9ecff;
}

/* ===== FORM ===== */
.form-box {
    max-width: 500px;
    margin: auto;
    background: #ffffff;
    padding: 25px;
    border-radius: 16px;
    box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
}

.form-group {
    margin-bottom: 18px;
}

label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: #555;
}

input, select {
    width: 100%;
    padding: 12px;
    border-radius: 10px;
    border: 1.5px solid #ddd;
    outline: none;
    transition: 0.3s ease;
}

input:focus, select:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.25);
}

/* ===== FORM BUTTON ===== */
.form-btn {
    width: 100%;
    margin-top: 10px;
    background: linear-gradient(135deg, #667eea, #764ba2);
}

/* ===== BACK LINK ===== */
.back-link {
    display: inline-block;
    margin-top: 20px;
    color: #667eea;
    font-weight: 600;
    text-decoration: none;
}

.back-link:hover {
    text-decoration: underline;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 768px) {
    th, td {
        font-size: 13px;
        padding: 10px;
    }

    .container {
        padding: 20px;
    }
}

</style>
</head>
<body>

<div class="card">
<h2>✏️ Edit Nilai Siswa</h2>

<form method="POST">

  <div class="form-group">
    <label>NIS - Nama Siswa</label>
    <select name="nis" required>
      <?php while ($s = mysqli_fetch_assoc($siswa)) { ?>
        <option value="<?= htmlspecialchars($s['nis']) ?>"
          <?= $s['nis'] == $d['nis'] ? 'selected' : '' ?>>
          <?= htmlspecialchars($s['nis']) ?> - <?= htmlspecialchars($s['nama_siswa']) ?>
        </option>
      <?php } ?>
    </select>
  </div>

  <div class="form-group">
    <label>Mata Pelajaran</label>
    <select name="id_mapel" required>
      <?php while ($m = mysqli_fetch_assoc($mapel)) { ?>
        <option value="<?= $m['id_mapel'] ?>"
          <?= $m['id_mapel'] == $d['id_mapel'] ? 'selected' : '' ?>>
          <?= htmlspecialchars($m['nama_mapel']) ?>
        </option>
      <?php } ?>
    </select>
  </div>

  <div class="form-group">
    <label>Nilai Tugas</label>
    <input type="number" name="nilai_tugas" min="0" max="100" value="<?= $d['nilai_tugas'] ?>" required>
  </div>

  <div class="form-group">
    <label>Nilai UTS</label>
    <input type="number" name="nilai_uts" min="0" max="100" value="<?= $d['nilai_uts'] ?>" required>
  </div>

  <div class="form-group">
    <label>Nilai UAS</label>
    <input type="number" name="nilai_uas" min="0" max="100" value="<?= $d['nilai_uas'] ?>" required>
  </div>

  <div class="form-group">
    <label>Semester</label>
    <select name="semester" required>
        <option value="1" <?= $d['semester'] == 1 ? 'selected' : '' ?>>1</option>
        <option value="2" <?= $d['semester'] == 2 ? 'selected' : '' ?>>2</option>
    </select>
  </div>

  <div class="form-group">
    <label>Tahun Ajaran</label>
    <select name="tahun_ajaran" required>
        <?php
        $tahun = [
            "2020 - 2021",
            "2021 - 2022",
            "2022 - 2023",
            "2023 - 2024",
            "2024 - 2025",
            "2025 - 2026",
            "2026 - 2027"
        ];
        foreach ($tahun as $t) {
            $selected = ($t == $d['tahun_ajaran']) ? 'selected' : '';
            echo "<option value='$t' $selected>$t</option>";
        }
        ?>
    </select>
  </div>

  <div class="info">
    <b>Nilai Akhir:</b> <?= $d['nilai_akhir'] ?><br>
    <b>Deskripsi:</b> <?= $d['deskripsi'] ?>
  </div>

  <button name="update" class="btn btn-save">💾 Update</button>
  <a href="read_fahri.php" class="btn btn-back">⬅ Kembali</a>

  <?php
include 'koneksi_fahri.php';

if (!isset($_GET['id'])) {
    die("ID tidak ditemukan");
}

$id = mysqli_real_escape_string($conn, $_GET['id']);

$q = mysqli_query($conn, "SELECT * FROM nilai_fahri WHERE id_nilai='$id'");
$d = mysqli_fetch_assoc($q);

if (!$d) {
    die("Data tidak ditemukan");
}

$siswa = mysqli_query($conn, "SELECT nis, nama_siswa FROM siswa_fahri");
$mapel = mysqli_query($conn, "SELECT id_mapel, nama_mapel FROM mapel_fahri");

if (isset($_POST['update'])) {

    $nis          = mysqli_real_escape_string($conn, $_POST['nis']);
    $id_mapel     = mysqli_real_escape_string($conn, $_POST['id_mapel']);
    $nilai_tugas  = (int) $_POST['nilai_tugas'];
    $nilai_uts    = (int) $_POST['nilai_uts'];
    $nilai_uas    = (int) $_POST['nilai_uas'];
    $semester     = mysqli_real_escape_string($conn, $_POST['semester']);
    $tahun_ajaran = mysqli_real_escape_string($conn, $_POST['tahun_ajaran']);

    $nilai_akhir = round(($nilai_tugas + $nilai_uts + $nilai_uas) / 3, 2);

    $deskripsi = ($nilai_akhir >= 75)
        ? "Lulus / Tidak Remedial"
        : "Tidak Lulus / Remedial";

    mysqli_query($conn, "
        UPDATE nilai_fahri SET
            nis='$nis',
            id_mapel='$id_mapel',
            nilai_tugas='$nilai_tugas',
            nilai_uts='$nilai_uts',
            nilai_uas='$nilai_uas',
            nilai_akhir='$nilai_akhir',
            deskripsi='$deskripsi',
            semester='$semester',
            tahun_ajaran='$tahun_ajaran'
        WHERE id_nilai='$id'
    ");

    header("Location: read_fahri.php");
    exit;
}
?>

</form>
</div>

</body>
</html>
