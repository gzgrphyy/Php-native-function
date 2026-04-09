<a href="tambah.php">Tambah Data</a><br><br>
<table border="1">
    <thead>
        <tr>
            <th>#</th>
            <th>NIS</th>
            <th>Nama Lengkap</th>
            <th>Jenis Kelamin</th>
            <th>Kelas</th>
            <th>Jurusan</th>
            <th>Alamat</th>
            <th>Golongan Darah</th>
            <th>Merk Laptop</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php
            $i = 1;
            while ($siswa = $listSiswa->fetch_array()) {
        ?>
        <tr>
            <td><?= $i++; ?></td>
            <td><?= $siswa['nis']; ?></td>
            <td><?= $siswa['nama_lengkap']; ?></td>
            <td><?= $siswa['jenis_kelamin']; ?></td>
            <td><?= $siswa['kelas']; ?></td>
            <td><?= $siswa['jurusan']; ?></td>
            <td><?= $siswa['alamat']; ?></td>
            <td><?= $siswa['golongan_darah']; ?></td>
            <td><?= $siswa['merk_laptop']; ?></td>  
            <td>
                <a href="edit.php?nis=<?= $siswa['nis'] ?>">Edit</a>
                <a href="delete.php?nis=<?= $siswa['nis'] ?>">Delete</a>
            </td>
        </tr>
        <?php
            }
        ?>
    </tbody>
</table>