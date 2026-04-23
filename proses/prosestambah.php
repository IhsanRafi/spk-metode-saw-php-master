<?php
// Set timeout
set_time_limit(10);
ini_set('max_execution_time', 10);

require '../connect.php';
require '../class/crud.php';

header('Content-Type: application/json');
header('Connection: close');
header('Content-Length: ' . ob_get_length());

$response = array('status' => 'error', 'message' => 'Invalid request');

// Check connection immediately
if (!$konek || $konek->connect_errno) {
    echo json_encode(array('status' => 'error', 'message' => 'Gagal koneksi database: ' . $konek->connect_error));
    exit();
}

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
        $kelas = trim(mysqli_real_escape_string($konek, $kelas));
        error_log("DEBUG: Kelas input = '$kelas'");
        if (empty($kelas)) {
            $response = array('status' => 'error', 'message' => 'Nama kelas tidak boleh kosong');
            error_log("DEBUG: Kelas kosong!");
            break;
        }
        $cek = $konek->query("SELECT id_kelas FROM kelas WHERE namaKelas='$kelas' LIMIT 1");
        if ($cek && $cek->num_rows > 0) {
            $response = array('status' => 'error', 'message' => 'Kelas sudah ada');
            error_log("DEBUG: Kelas sudah ada di database");
            break;
        }
        $query="INSERT INTO kelas (namaKelas) VALUES ('$kelas')";
        error_log("DEBUG: Query = " . $query);
        if ($konek->query($query)) {
            $response = array('status' => 'success', 'message' => 'Kelas berhasil ditambahkan');
            error_log("DEBUG: Insert berhasil");
        } else {
            $response = array('status' => 'error', 'message' => 'Gagal: ' . $konek->error);
            error_log("DEBUG: Insert gagal - " . $konek->error);
        }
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

if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] == 'XMLHttpRequest') {
    echo json_encode($response);
} else {
    if (!empty($redirect)){
        header("Location: $redirect");
    }
}
exit();