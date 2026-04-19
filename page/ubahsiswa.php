<?php
$id=htmlspecialchars(@$_GET['id']);
$query="SELECT * FROM siswa WHERE id_siswa='$id'";
$execute=$konek->query($query);
if ($execute->num_rows > 0){
    $data=$execute->fetch_array(MYSQLI_ASSOC);
}else{
    header('location:./?page=siswa');
}
?>
<div class="panel-top panel-top-edit">
    <b><i class="fa fa-pencil-alt"></i> Ubah data</b>
</div>
<form id="form" method="POST" action="../proses/prosesubah.php">
    <input type="hidden" name="op" value="siswa">
    <input type="hidden" name="id" value="<?php echo $data['id_siswa']; ?>">
    <div class="panel-middle">
        <div class="group-input">
            <label for="namasiswa">Nama Siswa :</label>
            <input type="text" value="<?php echo $data['namaSiswa']; ?>" class="form-custom" required autocomplete="off" placeholder="Nama Siswa" id="namasiswa" name="namasiswa">
        </div>
        <div class="group-input">
            <label for="nisn">NISN :</label>
            <input type="text" value="<?php echo $data['nisn']; ?>" class="form-custom" required autocomplete="off" placeholder="NISN" id="nisn" name="nisn">
        </div>
    </div>
    <div class="panel-bottom">
        <button type="submit" id="buttonsimpan" class="btn btn-green"><i class="fa fa-save"></i> Simpan</button>
        <button type="reset" id="buttonreset" class="btn btn-second">Reset</button>
    </div>
</form>
