<div class="panel">
    <div class="panel-middle" id="judul">
        <img src="asset/image/supplier.svg">
        <div id="judul-text">
            <h2 class="text-green">Kelas</h2>
            Halaman Administrator Kelas
        </div>
    </div>
</div>
<!-- judul -->
<div class="row">
    <div class="col-4">
        <div class="panel">
            <?php
            if (@htmlspecialchars($_GET['aksi'])=='ubah'){
                include 'ubahkelas.php';
            }else{
                include 'tambahkelas.php';
            }
            ?>
        </div>
    </div>
    <div class="col-8">
        <div class="panel">
            <div class="panel-top">
                <b class="text-green">Daftar Kelas</b>
            </div>
            <div class="panel-middle">
                <div class="table-responsive">
                    <table>
                        <thead><tr><th>No</th><th>Nama Kelas</th><th>Aksi</th></tr></thead>
                        <tbody>
                        <?php
                        $query="SELECT * FROM kelas";
                        $execute=$konek->query($query);
                        $useLegacy=false;
                        if (!$execute){
                            // Fallback for legacy schema before migration (jenis_barang).
                            $query="SELECT id_jenisbarang AS id_kelas, namaJenisBarang AS namaKelas FROM jenis_barang";
                            $execute=$konek->query($query);
                            $useLegacy=true;
                        }
                        if ($execute && $execute->num_rows > 0){
                            $no=1;
                            while($data=$execute->fetch_array(MYSQLI_ASSOC)){
                                $hapusOp=$useLegacy ? 'barang' : 'kelas';
                                echo"
                                <tr>
                                    <td>$no</td>
                                    <td>$data[namaKelas]</td>
                                    <td>
                                        <a href='./?page=kelas&aksi=ubah&id=$data[id_kelas]' class='btn btn-second'><i class='fa fa-pencil-alt'></i> Ubah</a>
                                        <a href='./proses/proseshapus.php?op=$hapusOp&id=$data[id_kelas]' class='btn btn-danger' onclick='return confirm(\"Yakin ingin menghapus data ini?\")'><i class='fa fa-trash'></i> Hapus</a>
                                    </td>
                                </tr>
                                ";
                                $no++;
                            }
                        }else{
                            echo "<tr><td class='text-center text-green' colspan='3'>Kosong</td></tr>";
                        }
                        ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
