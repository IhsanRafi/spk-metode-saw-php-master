<div class="panel-top">
    <b class="text-green"><i class="fa fa-plus-circle text-green"></i> Tambah data</b>
</div>
<form id="form" method="POST" action="../proses/prosestambah.php">
    <input type="hidden" name="op" value="siswa">
    <div class="panel-middle">
        <div class="group-input">
            <label for="namasiswa">Nama Siswa :</label>
            <input type="text" class="form-custom" required autocomplete="off" placeholder="Nama Siswa" id="namasiswa" name="namasiswa">
        </div>
        <div class="group-input">
            <label for="nisn">NISN :</label>
            <input type="text" class="form-custom" required autocomplete="off" placeholder="NISN" id="nisn" name="nisn">
        </div>
    </div>
    <div class="panel-bottom">
        <button type="submit" id="buttonsimpan" class="btn btn-green"><i class="fa fa-save"></i> Simpan</button>
        <button type="reset" id="buttonreset" class="btn btn-second">Reset</button>
    </div>
</form>
