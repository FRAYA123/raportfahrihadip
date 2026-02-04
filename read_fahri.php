
<?php
include 'koneksi_fahri.php';

// 1. Ambil Parameter Filter
$keyword = isset($_GET['cari']) ? mysqli_real_escape_string($conn, $_GET['cari']) : '';
$filter_mapel = isset($_GET['filter_mapel']) ? mysqli_real_escape_string($conn, $_GET['filter_mapel']) : '';

// 2. Bangun Query Pencarian Dinamis
$query_sql = "SELECT nilai_fahri.*, mapel_fahri.nama_mapel, siswa_fahri.nama_siswa
              FROM nilai_fahri
              JOIN mapel_fahri ON nilai_fahri.id_mapel = mapel_fahri.id_mapel
              JOIN siswa_fahri ON nilai_fahri.nis = siswa_fahri.nis";

$conditions = [];
if ($keyword != '') {
    $conditions[] = "(siswa_fahri.nama_siswa LIKE '%$keyword%' OR nilai_fahri.nis LIKE '%$keyword%')";
}
if ($filter_mapel != '') {
    $conditions[] = "nilai_fahri.id_mapel = '$filter_mapel'";
}

if (count($conditions) > 0) {
    $query_sql .= " WHERE " . implode(' AND ', $conditions);
}

$query_sql .= " ORDER BY nilai_fahri.id_nilai DESC";
$data = mysqli_query($conn, $query_sql);

// 3. Ambil data mapel untuk dropdown filter
$mapels = mysqli_query($conn, "SELECT * FROM mapel_fahri");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Nilai</title>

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
<div class="container">
  <div class="header-action">
    <h2>📊 Data Nilai Siswa</h2>
    <div>
        <a href="create_fahri.php" class="btn btn-add">+ Tambah Nilai</a>
        <a href="print_pdf_fahri.php" target="_blank" class="btn" style="background: #e74c3c;">🖨️ Cetak PDF</a>
    </div>
  </div>

  <!-- BAGIAN FILTER PENCARIAN -->
  <form method="GET" action="">
    <div class="filter-container">
        <input type="text" name="cari" class="search-box" placeholder="Cari Nama Siswa atau NIS..." value="<?= htmlspecialchars($keyword) ?>">
        
        <select name="filter_mapel">
            <option value="">-- Semua Mata Pelajaran --</option>
            <?php while($m = mysqli_fetch_assoc($mapels)): ?>
                <option value="<?= $m['id_mapel'] ?>" <?= ($filter_mapel == $m['id_mapel']) ? 'selected' : '' ?>>
                    <?= $m['nama_mapel'] ?>
                </option>
            <?php endwhile; ?>
        </select>

        <button type="submit" class="btn btn-add" style="padding: 10px 25px;">Cari</button>
        
        <?php if($keyword != '' || $filter_mapel != ''): ?>
            <a href="read_fahri.php" style="color: #ff4b2b; text-decoration: none; font-weight: bold;">Reset</a>
        <?php endif; ?>
    </div>
  </form>

  <div class="table-wrapper">
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>NIS</th>
                <th>Nama Siswa</th>
                <th>Mapel</th>
                <th>Tugas</th>
                <th>UTS</th>
                <th>UAS</th>
                <th>Akhir</th>
                <th>Semester</th>
                <th>Tahun</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; while($d = mysqli_fetch_assoc($data)): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($d['nis']) ?></td>
                <td style="text-align: left;"><?= htmlspecialchars($d['nama_siswa']) ?></td>
                <td><?= htmlspecialchars($d['nama_mapel']) ?></td>
                <td><?= $d['nilai_tugas'] ?></td>
                <td><?= $d['nilai_uts'] ?></td>
                <td><?= $d['nilai_uas'] ?></td>
                <td><span class="badge-nilai"><?= $d['nilai_akhir'] ?></span></td>
                <td><?= htmlspecialchars($d['semester']) ?></td>
                <td><?= htmlspecialchars($d['tahun_ajaran']) ?></td>
                <td>
                    <a href="update_fahri.php?id=<?= $d['id_nilai'] ?>" class="btn btn-edit">Edit</a>
                    <a href="delete_fahri.php?id=<?= $d['id_nilai'] ?>" class="btn btn-delete" onclick="return confirm('Hapus data ini?')">Hapus</a>
                </td>
            </tr>
            <?php endwhile; ?>
            
            <?php if(mysqli_num_rows($data) == 0): ?>
            <tr>
                <td colspan="11" style="padding: 40px; color: #999;">Data tidak ditemukan.</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
  </div>
</div>

</body>
</html>
