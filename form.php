<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Form Pendaftaran</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-dark bg-success">
    <div class="container-fluid">
      <a class="navbar-brand" href="#">Rombongan Nyeni</a>
    </div>
  </nav>

  <div class="container mt-4">
    <div class="card p-4 shadow-sm">
      <h2 class="mb-3">Formulir Pendaftaran Anggota</h2>
      <form action="aksi.php" method="POST">
        <div class="mb-3">
          <label>Nama</label>
          <input type="text" name="nama" class="form-control" required>
        </div>

        <label>Jenis Kelamin</label><br>
        <div class="form-check form-check-inline">
          <input type="radio" name="gender" value="Laki-laki" class="form-check-input" required>
          <label class="form-check-label">Laki-laki</label>
        </div>
        <div class="form-check form-check-inline">
          <input type="radio" name="gender" value="Perempuan" class="form-check-input" required>
          <label class="form-check-label">Perempuan</label>
        </div>

        <div class="mt-3">
          <label>Hobi</label>
          <select name="hobi" class="form-select">
            <option value="Ngopi">Ngopi</option>
            <option value="Mancing">Mancing</option>
            <option value="Tidur">Tidur</option>
          </select>
        </div>

        <div class="mt-3">
          <label>Pilihan Ekstra:</label><br>
          <div class="form-check">
            <input class="form-check-input" type="checkbox" name="ekstra[]" value="Musik">
            <label class="form-check-label">Musik</label>
          </div>
          <div class="form-check">
            <input class="form-check-input" type="checkbox" name="ekstra[]" value="Olahraga">
            <label class="form-check-label">Olahraga</label>
          </div>
          <div class="form-check">
            <input class="form-check-input" type="checkbox" name="ekstra[]" value="Membaca">
            <label class="form-check-label">Membaca</label>
          </div>
        </div>

        <div class="mt-3">
          <label>Pesan</label>
          <textarea name="pesan" class="form-control" rows="3"></textarea>
        </div>

        <button type="submit" name="submit" class="btn btn-success mt-3">Kirim</button>
      </form>
    </div>
  </div>
</body>
</html>
