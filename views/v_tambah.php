<form action="tambah.php" method="POST">
    NIS <input type="text" name="nis"><br>

    Nama Lengkap <input type="text" name="nama_lengkap"><br>

    Alamat <input type="text" name="alamat"><br>

    Merk Laptop <input type="text" name="merk_laptop"><br>

    Jenis Kelamin<br>
    <input type="radio" name="jenis_kelamin" value="L"> Laki-Laki<br>
    <input type="radio" name="jenis_kelamin" value="P"> Perempuan<br>

    Golongan Darah<br>
    <input type="radio" name="golongan_darah" value="A"> Golongan Darah: A<br>
    <input type="radio" name="golongan_darah" value="B"> Golongan Darah: B<br>
    <input type="radio" name="golongan_darah" value="AB"> Golongan Darah: AB<br>

    Kelas<br>
    <select name="kelas">
        <option value="XI-RPL1">XI-RPL1</option>
        <option value="XI-RPL2">XI-RPL2</option>
        <option value="XI-RPL3">XI-RPL3</option>
    </select><br>

    Jurusan <input type="text" name="jurusan"><br>
    <input type="submit" value="Simpan">
</form>