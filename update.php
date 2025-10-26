<?php 
include 'config.php';
$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM anggota WHERE id_anggota = $id");
$row = mysqli_fetch_assoc($data);

if (isset($_POST['update'])) {
  $nama   = $_POST['nama'];
  $gender = $_POST['gender'];
  $hobi   = $_POST['hobi'];
  $ekstra = isset($_POST['ekstra']) ? implode(", ", $_POST['ekstra']) : "-";
  $pesan  = $_POST['pesan'];

  mysqli_query($conn, "UPDATE anggota SET 
      nama='$nama', gender='$gender', hobi='$hobi', ekstra='$ekstra', pesan='$pesan' 
      WHERE id_anggota=$id");
  header("Location: aksi.php");
  exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Data</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <div class="container mt-4">
    <div class="card p-4 shadow-sm">
      <h2>Edit Data Anggota</h2>
      <form method="POST">
        <div class="mb-3">
          <label>Nama</label>
          <input type="text" name="nama" value="<?= $row['nama'] ?>" class="form-control">
        </div>
        <label>Jenis Kelamin</label><br>
        <div class="form-check form-check-inline">
          <input type="radio" name="gender" value="Laki-laki" class="form-check-input" <?= ($row['gender']=='Laki-laki')?'checked':'' ?>>
          <label class="form-check-label">Laki-laki</label>
        </div>
        <div class="form-check form-check-inline">
          <input type="radio" name="gender" value="Perempuan" class="form-check-input" <?= ($row['gender']=='Perempuan')?'checked':'' ?>>
          <label class="form-check-label">Perempuan</label>
        </div>

        <div class="mt-3">
          <label>Hobi</label>
          <select name="hobi" class="form-select">
            <option value="Ngopi" <?= ($row['hobi']=='Ngopi')?'selected':'' ?>>Ngopi</option>
            <option value="Mancing" <?= ($row['hobi']=='Mancing')?'selected':'' ?>>Mancing</option>
            <option value="Tidur" <?= ($row['hobi']=='Tidur')?'selected':'' ?>>Tidur</option>
          </select>
        </div>

        <div class="mt-3">
          <label>Pesan</label>
          <textarea name="pesan" class="form-control"><?= $row['pesan'] ?></textarea>
        </div>

        <button type="submit" name="update" class="btn btn-success mt-3">Simpan Perubahan</button>
      </form>
    </div>
  </div>
</body>
</html>