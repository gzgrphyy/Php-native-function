<?php?>
<form action="edit.php" method="POST">
    <input type="hidden" name="nis_asal" value="<?php echo isset($siswa['nis']) ? $siswa['nis'] : ''; ?>">

    NIS <input type="text" name="nis" value="<?php echo isset($siswa['nis']) ? $siswa['nis'] : ''; ?>"><br>

    Nama Lengkap <input type="text" name="nama_lengkap" value="<?php echo isset($siswa['nama_lengkap']) ? $siswa['nama_lengkap'] : ''; ?>"><br>

    Alamat <input type="text" name="alamat" value="<?php echo isset($siswa['alamat']) ? $siswa['alamat'] : ''; ?>"><br>

    Merk Laptop <input type="text" name="merk_laptop" value="<?php echo isset($siswa['merk_laptop']) ? $siswa['merk_laptop'] : ''; ?>"><br>

    Jenis Kelamin<br>
    <input type="radio" name="jenis_kelamin" value="L" <?php if (isset($siswa['jenis_kelamin']) && $siswa['jenis_kelamin'] == 'L') echo 'checked'; ?>> Laki-Laki<br>
    <input type="radio" name="jenis_kelamin" value="P" <?php if (isset($siswa['jenis_kelamin']) && $siswa['jenis_kelamin'] == 'P') echo 'checked'; ?>> Perempuan<br>

    Golongan Darah<br>
    <input type="radio" name="golongan_darah" value="A" <?php if (isset($siswa['golongan_darah']) && $siswa['golongan_darah'] == 'A') echo 'checked'; ?>> Golongan Darah: A<br>
    <input type="radio" name="golongan_darah" value="B" <?php if (isset($siswa['golongan_darah']) && $siswa['golongan_darah'] == 'B') echo 'checked'; ?>> Golongan Darah: B<br>
    <input type="radio" name="golongan_darah" value="AB" <?php if (isset($siswa['golongan_darah']) && $siswa['golongan_darah'] == 'AB') echo 'checked'; ?>> Golongan Darah: AB<br>

    Kelas<br>
    <select name="kelas">
        <option value="XI-RPL1" <?php if (isset($siswa['kelas']) && $siswa['kelas'] == 'XI-RPL1') echo 'selected'; ?>>XI-RPL1</option>
        <option value="XI-RPL2" <?php if (isset($siswa['kelas']) && $siswa['kelas'] == 'XI-RPL2') echo 'selected'; ?>>XI-RPL2</option>
        <option value="XI-RPL3" <?php if (isset($siswa['kelas']) && $siswa['kelas'] == 'XI-RPL3') echo 'selected'; ?>>XI-RPL3</option>
    </select><br>

    Jurusan <input type="text" name="jurusan" value="<?php echo isset($siswa['jurusan']) ? $siswa['jurusan'] : ''; ?>"><br>
    <input type="submit" value="Simpan">
</form>
