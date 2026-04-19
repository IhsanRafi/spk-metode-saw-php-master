<?php
require '../connect.php';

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
    case 'kelas':
        $query="UPDATE kelas SET namaKelas='$kelas' WHERE id_kelas='$id'";
        $konek->query($query);
        $redirect='../?page=kelas';
        break;
    case 'siswa':
        $query="UPDATE siswa SET namaSiswa='$namasiswa',nisn='$nisn' WHERE id_siswa='$id'";
        $konek->query($query);
        $redirect='../?page=siswa';
        break;
    case 'barang':
        $query="UPDATE jenis_barang SET namaBarang='$barang' WHERE id_jenisbarang='$id'";
        $konek->query($query);
        $redirect='../?page=barang';
        break;
    case 'supplier':
        $query="UPDATE supplier SET namaSupplier='$supplier' WHERE id_supplier='$id'";
        $konek->query($query);
        $redirect='../?page=supplier';
        break;
    case 'kriteria':
        $query="UPDATE kriteria SET namaKriteria='$kriteria',sifat='$sifat' WHERE id_kriteria='$id'";
        $konek->query($query);
        $redirect='../?page=kriteria';
        break;
    case 'subkriteria':
        $query="UPDATE nilai_kriteria SET id_kriteria='$kriteria',nilai='$nilai',keterangan='$keterangan' WHERE id_nilaikriteria='$id'";
        $konek->query($query);
        $redirect='../?page=subkriteria';
        break;
    case 'bobot':
        for ($i=0;$i<count($id);$i++){
            $query="UPDATE bobot_kriteria SET bobot='$bobot[$i]' WHERE id_bobotkriteria='$id[$i]'";
            $konek->query($query);
        }
        $redirect='../?page=bobot';
        break;
    case 'nilai':
        for ($i=0;$i<count($id);$i++){
            $query="UPDATE nilai_siswa SET id_nilaikriteria='$nilai[$i]' WHERE id_nilaisisiswa='$id[$i]'";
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