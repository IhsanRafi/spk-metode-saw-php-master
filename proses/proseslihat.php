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
$crud=new crud();
switch ($op){
    case 'subkriteria':
    if (!empty($id)) {
        $where="WHERE nilai_kriteria.id_kriteria='$id'";
    }else{
        $where=null;
    }
    $query="SELECT id_nilaikriteria,nilai,keterangan,namaKriteria,id_kriteria FROM nilai_kriteria INNER JOIN kriteria USING (id_kriteria) $where ORDER BY id_kriteria,nilai ASC";
    $execute=$konek ->query($query);
    if ($execute && $execute->num_rows > 0){
        $no=1;
        while($data=$execute->fetch_array(MYSQLI_ASSOC)){
            echo"
            <tr id='data'>
                <td>$no</td>
                <td>".$data['namaKriteria']."</td>
                <td>".$data['nilai']."</td>
                <td>".$data['keterangan']."</td>
                <td><div class='norebuttom'>
                <a class=\"btn btn-light-green\" href='./?page=subkriteria&aksi=ubah&id=".$data['id_nilaikriteria']."'><i class='fa fa-pencil-alt'></i></a>
                <a class=\"btn btn-yellow\" data-a=\"nilai $data[nilai] dalam $data[namaKriteria]\" id='hapus' href='./proses/proseshapus.php/?op=subkriteria&id=".$data['id_nilaikriteria']."'><i class='fa fa-trash-alt'</a></td></div>
            </tr>";
            $no++;
        }
    }else{
        echo "<tr><td  class='text-center text-green' colspan='4'><b>Kosong</b></td></tr>";
    }
        break;
    case 'nilai':
        if (!empty($id)) {
            $where="WHERE nilai_siswa.id_kelas='$id'";
        }else{
            $where=null;
        }
        $query="SELECT id_nilaisisiswa,id_siswa,siswa.namaSiswa AS namaSiswa,kelas.id_kelas AS id_kelas,kelas.namaKelas AS namaKelas FROM nilai_siswa INNER JOIN siswa USING(id_siswa) INNER JOIN kelas USING (id_kelas) $where GROUP BY id_siswa ORDER BY id_kelas,id_siswa ASC";
        $execute=$konek->query($query);
        $isLegacy=false;
        if (!$execute){
            if (!empty($id)) {
                $where="WHERE nilai_supplier.id_jenisbarang='$id'";
            }else{
                $where=null;
            }
            // Fallback for legacy schema before migration.
            $query="SELECT id_nilaisupplier AS id_nilaisisiswa,id_supplier AS id_siswa,supplier.namaSupplier AS namaSiswa,jenis_barang.id_jenisbarang AS id_kelas,jenis_barang.namaBarang AS namaKelas FROM nilai_supplier INNER JOIN supplier USING(id_supplier) INNER JOIN jenis_barang USING (id_jenisbarang) $where GROUP BY id_supplier ORDER BY id_jenisbarang,id_supplier ASC";
            $execute=$konek->query($query);
            $isLegacy=true;
        }
        if ($execute && $execute->num_rows > 0){
            $no=1;
            while($data=$execute->fetch_array(MYSQLI_ASSOC)){
                $hapusId=$data['id_siswa'];
               echo"
                <tr id='data'>
                    <td>$no</td>
                    <td>$data[namaKelas]</td>
                    <td>$data[namaSiswa]</td>
                    <td>
                    <div class='norebuttom'>
                    <a class=\"btn btn-green\" href=\"./?page=penilaian&aksi=lihat&a=$data[id_siswa]&b=$data[id_kelas]\"><i class='fa fa-eye'></i></a>
                    <a class=\"btn btn-light-green\" href=\"./?page=penilaian&aksi=ubah&a=$data[id_siswa]&b=$data[id_kelas]\"><i class='fa fa-pencil-alt'></i></a>
                    <a class=\"btn btn-yellow\" data-a=\".$data[namaKelas] - $data[namaSiswa]\" id='hapus' href='./proses/proseshapus.php/?op=nilai&id=$hapusId'><i class='fa fa-trash-alt'></i></a></td>
                </div></tr>";
                $no++;
            }
        }else{
            echo "<tr><td  class='text-center text-green' colspan='4'><b>Kosong</b></td></tr>";
        }
        break;
}