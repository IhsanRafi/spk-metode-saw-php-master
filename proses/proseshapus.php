<?php
require '../connect.php';

if ($_SERVER['REQUEST_METHOD']=='GET') {
    $id=@$_GET['id'];
    $op=@$_GET['op'];
}else if ($_SERVER['REQUEST_METHOD']=='POST'){
    $id=@$_POST['id'];
    $op=@$_POST['op'];
}

$redirect='';
switch ($op){
    case 'kelas':
        $query="DELETE FROM kelas WHERE id_kelas='$id'";
        $konek->query($query);
        $redirect='../?page=kelas';
        break;
    case 'siswa':
        $query="DELETE FROM siswa WHERE id_siswa='$id'";
        $konek->query($query);
        $redirect='../?page=siswa';
        break;
    case 'barang':
        $query="DELETE FROM jenis_barang WHERE id_jenisbarang='$id'";
        $konek->query($query);
        $redirect='../?page=barang';
        break;
    case 'supplier':
        $query="DELETE FROM supplier WHERE id_supplier='$id'";
        $konek->query($query);
        $redirect='../?page=supplier';
        break;
    case 'kriteria':
        $query="DELETE FROM kriteria WHERE id_kriteria='$id'";
        $konek->query($query);
        $redirect='../?page=kriteria';
        break;
    case 'subkriteria':
        $query="DELETE FROM nilai_kriteria WHERE id_nilaikriteria='$id'";
        $konek->query($query);
        $redirect='../?page=subkriteria';
        break;
    case 'bobot':
        $query="DELETE FROM bobot_kriteria WHERE id_kelas='$id'";
        $konek->query($query);
        $redirect='../?page=bobot';
        break;
    case 'nilai':
        $query="DELETE FROM nilai_siswa WHERE id_siswa='$id'";
        $konek->query($query);
        $redirect='../?page=nilai';
        break;
}

// Close connection and redirect
$konek->close();
if (!empty($redirect)){
    header("Location: $redirect");
}
exit();