<?php 
include 'config.php';

if (isset($_POST['submit'])) {
  $nama   = $_POST['nama'];
  $gender = $_POST['gender'];
  $hobi   = $_POST['hobi'];
  $ekstra = isset($_POST['ekstra']) ? implode(", ", $_POST['ekstra']) : "-";
  $pesan  = $_POST['pesan'];

  $insert = "INSERT INTO anggota (nama, gender, hobi, ekstra, pesan)
              VALUES ('$nama', '$gender', '$hobi', '$ekstra', '$pesan')";
  mysqli_query($conn, $insert);
}

if (isset($_GET['delete'])) {
  $id = $_GET['delete'];
  mysqli_query($conn, "DELETE FROM anggota WHERE id_anggota = $id");
  header("Location: aksi.php");
  exit;
}

$result = mysqli_query($conn, "SELECT * FROM anggota");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Data Anggota</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-dark bg-success">
    <div class="container-fluid">
      <a class="navbar-brand" href="#">Rombongan Nyeni</a>
    </div>
  </nav>

  <div class="container mt-4">
    <h2>Data Anggota Komunitas</h2>
    <a href="form.php" class="btn btn-primary mb-3">Tambah Anggota</a>
    <table class="table table-striped table-bordered">
      <thead class="table-success">
        <tr>
          <th>No</th>
          <th>Nama</th>
          <th>Gender</th>
          <th>Hobi</th>
          <th>Ekstra</th>
          <th>Pesan</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php $no=1; while($row = mysqli_fetch_assoc($result)) { ?>
          <tr>
            <td><?= $no++ ?></td>
            <td><?= $row['nama'] ?></td>
            <td><?= $row['gender'] ?></td>
            <td><?= $row['hobi'] ?></td>
            <td><?= $row['ekstra'] ?></td>
            <td><?= $row['pesan'] ?></td>
            <td>
              <a href="update.php?id=<?= $row['id_anggota'] ?>" class="btn btn-warning btn-sm">Edit</a>
              <a href="aksi.php?delete=<?= $row['id_anggota'] ?>" onclick="return confirm('Hapus data ini?')" class="btn btn-danger btn-sm">Hapus</a>
            </td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>
</body>
</html>