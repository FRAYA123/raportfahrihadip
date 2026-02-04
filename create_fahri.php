<?php
include 'koneksi_fahri.php';

$siswa = mysqli_query($conn, "SELECT nis, nama_siswa FROM siswa_fahri");
$mapel = mysqli_query($conn, "SELECT id_mapel, nama_mapel FROM mapel_fahri");

if (isset($_POST['simpan'])) {
    $id_nilai     = $_POST['id_nilai'];

    $nis          = $_POST['nis'];
    $id_mapel     = $_POST['id_mapel'];
    $nilai_tugas  = (int) $_POST['nilai_tugas'];
    $nilai_uts    = (int) $_POST['nilai_uts'];
    $nilai_uas    = (int) $_POST['nilai_uas'];
    $semester     = $_POST['semester'];
    $tahun_ajaran = $_POST['tahun_ajaran'];

    $nilai_akhir = round(($nilai_tugas + $nilai_uts + $nilai_uas) / 3);

 
    $deskripsi = ($nilai_akhir >= 75)
        ? "Lulus / Tidak Remedial"
        : "Tidak Lulus / Remedial";

  
    $cek = mysqli_query($conn, "SELECT MAX(id_nilai) AS max_id FROM nilai_fahri");
    $data = mysqli_fetch_assoc($cek);

    if (!$data['max_id']) {
        $id_nilai = "NP001";
    } else {
        $no = (int) substr($data['max_id'], 2);
        $no++;
        $id_nilai = "NP" . str_pad($no, 3, "0", STR_PAD_LEFT);
    }

    
    mysqli_query($conn, "
        INSERT INTO nilai_fahri
        (id_nilai, nis, id_mapel, nilai_tugas, nilai_uts, nilai_uas,
         nilai_akhir, deskripsi, semester, tahun_ajaran)
        VALUES
        ('$id_nilai','$nis','$id_mapel','$nilai_tugas','$nilai_uts',
         '$nilai_uas','$nilai_akhir','$deskripsi','$semester','$tahun_ajaran')
    ");

    header("Location: read_fahri.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Nilai - Fahri</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { min-height: 100vh; background: linear-gradient(135deg, #667eea, #764ba2); display: flex; justify-content: center; align-items: center; padding: 20px; }
        
        .form-box { width: 100%; max-width: 550px; background: #ffffff; padding: 35px; border-radius: 20px; box-shadow: 0 20px 50px rgba(0,0,0,0.3); animation: fadeIn 0.6s ease-out; }
        @keyframes fadeIn { from { opacity: 0; transform: scale(0.9); } to { opacity: 1; transform: scale(1); } }
        
        h2 { text-align: center; color: #333; margin-bottom: 25px; font-weight: 700; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 8px; font-weight: 600; color: #444; font-size: 14px; }
        
        input, select { width: 100%; padding: 12px; border-radius: 10px; border: 1.5px solid #ddd; outline: none; transition: 0.3s; background: #f9f9f9; }
        input:focus, select:focus { border-color: #667eea; background: #fff; box-shadow: 0 0 8px rgba(102,126,234,0.3); }
        
        .button-group { display: flex; gap: 10px; margin-top: 25px; }
        .btn { flex: 1; padding: 12px; border-radius: 10px; border: none; font-weight: 600; cursor: pointer; text-align: center; text-decoration: none; color: white; transition: 0.3s; }
        
        .btn-save { background: linear-gradient(135deg, #43cea2, #185a9d); }
        .btn-back { background: #6c757d; }
        .btn:hover { transform: translateY(-3px); box-shadow: 0 5px 15px rgba(0,0,0,0.2); opacity: 0.9; }
    </style>
</head>
<body>

<div class="form-box">
    <h2>➕ Tambah Nilai Siswa</h2>

    <form method="POST">
        <div class="form-group">
            <label>Siswa (NIS - Nama)</label>
            <select name="nis" required>
                <option value="">-- Pilih Siswa --</option>
                <?php while ($s = mysqli_fetch_assoc($siswa)): ?>
                    <option value="<?= $s['nis']; ?>"><?= $s['nis']; ?> - <?= $s['nama_siswa']; ?></option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Mata Pelajaran</label>
            <select name="id_mapel" required>
                <option value="">-- Pilih Mapel --</option>
                <?php while ($m = mysqli_fetch_assoc($mapel)): ?>
                    <option value="<?= $m['id_mapel']; ?>"><?= $m['nama_mapel']; ?></option>
                <?php endwhile; ?>
            </select>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 10px;">
            <div class="form-group">
                <label>Tugas</label>
                <input type="number" name="nilai_tugas" min="0" max="100" required>
            </div>
            <div class="form-group">
                <label>UTS</label>
                <input type="number" name="nilai_uts" min="0" max="100" required>
            </div>
            <div class="form-group">
                <label>UAS</label>
                <input type="number" name="nilai_uas" min="0" max="100" required>
            </div>
        </div>

        <div class="form-group">
            <label>Semester</label>
            <select name="semester">
                <option value="1">1 (Ganjil)</option>
                <option value="2">2 (Genap)</option>
            </select>
        </div>

        <div class="form-group">
            <label>Tahun Ajaran</label>
            <select name="tahun_ajaran">
                <?php for($i=2024; $i<=2027; $i++): $th = $i . " - " . ($i+1); ?>
                    <option value="<?= $th ?>"><?= $th ?></option>
                <?php endfor; ?>
            </select>
        </div>

        <div class="button-group">
            <button type="submit" name="simpan" class="btn btn-save">💾 Simpan Data</button>
            <a href="read_fahri.php" class="btn btn-back">⬅ Kembali</a>
        </div>
    </form>
</div>

</body>
</html>
