<?php
include 'koneksi.php';

$cari = "";

if(isset($_GET['cari'])){
    $cari = $_GET['cari'];
}

$query = mysqli_query($conn, "

SELECT mahasiswa.*,
jurusan.nama_jurusan,
fakultas.nama_fakultas

FROM mahasiswa

JOIN jurusan
ON mahasiswa.id_jurusan = jurusan.id_jurusan

JOIN fakultas
ON jurusan.id_fakultas = fakultas.id_fakultas

WHERE
mahasiswa.nama LIKE '%$cari%'
OR mahasiswa.nim LIKE '%$cari%'

");

?>

<!DOCTYPE html>
<html>
<head>

<title>Cari Data Mahasiswa</title>

<style>

body{
    font-family: Arial;
    margin:40px;
}

table{
    border-collapse: collapse;
    width:100%;
}

table, th, td{
    border:1px solid black;
    padding:10px;
}

th{
    background:#ddd;
}

input{
    padding:8px;
    width:250px;
}

button{
    padding:8px 15px;
}

</style>

</head>

<body>

<h2>Cari Data Mahasiswa</h2>

<form method="GET">

<input
type="text"
name="cari"
placeholder="Masukkan nama atau NIM"
value="<?php echo $cari; ?>"
>

<button type="submit">
Cari
</button>

</form>

<br>

<table>

<tr>
<th>NIM</th>
<th>Nama</th>
<th>Tempat Lahir</th>
<th>Tanggal Lahir</th>
<th>Fakultas</th>
<th>Jurusan</th>
<th>IPK</th>
</tr>

<?php while($data = mysqli_fetch_array($query)) { ?>

<tr>

<td><?php echo $data['nim']; ?></td>

<td><?php echo $data['nama']; ?></td>

<td><?php echo $data['tempat_lahir']; ?></td>

<td><?php echo $data['tanggal_lahir']; ?></td>

<td><?php echo $data['nama_fakultas']; ?></td>

<td><?php echo $data['nama_jurusan']; ?></td>

<td><?php echo $data['ipk']; ?></td>

</tr>

<?php } ?>

</table>

</body>
</html>