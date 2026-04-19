<?php
require '../connect.php';
require '../class/crud.php';

if ($_SERVER['REQUEST_METHOD']=='GET') {
    $id=@$_GET['id'];
    $op=@$_GET['op'];
}else if ($_SERVER['REQUEST_METHOD']=='POST'){
    $id=@$_POST['id'];
    $op=@$_POST['op'];
}
$barang=@$_POST['barang'];
$kelas=@$_POST['kelas'];
$siswa=@$_POST['siswa'];
$namasiswa=@$_POST['namasiswa'];
$nisn=@$_POST['nisn'];
$supplier=@$_POST['supplier'];
$kriteria=@$_POST['kriteria'];
$sifat=@$_POST['sifat'];
$nilai=@$_POST['nilai'];
$keterangan=@$_POST['keterangan'];
$bobot=@$_POST['bobot'];

$redirect='';
switch ($op){
    case 'kelas'://tambah data kelas
        $query="INSERT INTO kelas (namaKelas) VALUES ('$kelas')";
        $konek->query($query);
        $redirect='../?page=kelas';
        break;
    case 'siswa': //tambah data siswa
        $query="INSERT INTO siswa (namaSiswa,nisn) VALUES ('$namasiswa','$nisn')";
        $konek->query($query);
        $redirect='../?page=siswa';
        break;
    case 'barang'://tambah data barang (legacy)
        $query="INSERT INTO jenis_barang (namaBarang) VALUES ('$barang')";
        $konek->query($query);
        $redirect='../?page=barang';
        break;
    case 'supplier': //tambah data supplier (legacy)
        $query="INSERT INTO supplier (namaSupplier) VALUES ('$supplier')";
        $konek->query($query);
        $redirect='../?page=supplier';
        break;
    case 'kriteria'://tambah data kriteria
        $query="INSERT INTO kriteria (namaKriteria,sifat) VALUES ('$kriteria','$sifat')";
        $konek->query($query);
        $redirect='../?page=kriteria';
        break;
    case 'subkriteria'://tambah data sub kriteria
        $query="INSERT INTO nilai_kriteria (id_kriteria,nilai,keterangan) VALUES ('$kriteria','$nilai','$keterangan')";
        $konek->query($query);
        $redirect='../?page=subkriteria';
        break;
    case 'bobot'://tambah data bobot
        for ($i=0;$i<count($kriteria);$i++){
            $query="INSERT INTO bobot_kriteria (id_kelas,id_kriteria,bobot) VALUES ('$kelas','$kriteria[$i]','$bobot[$i]')";
            $konek->query($query);
        }
        $redirect='../?page=bobot';
        break;
    case 'nilai'://tambah data nilai siswa
        for ($i=0;$i<count($nilai);$i++){
            $query="INSERT INTO nilai_siswa (id_siswa,id_kelas,id_kriteria,id_nilaikriteria) VALUES ('$siswa','$kelas','$kriteria[$i]','$nilai[$i]')";
            $konek->query($query);
        }
        $redirect='../?page=nilai';
        break;
}

// Close connection and redirect
$konek->close();
if (!empty($redirect)){
    header("Location: $redirect");
}
exit();