<?php

/**
 * Created by PhpStorm.
 * User: dimas
 * Date: 23/06/2018
 * Time: 10:50
 */
class saw {

    private $konek;
    private $idCookie;
    public $simpanNormalisasi=array();
    public function setconfig($konek,$idCookie){
        $this->konek=$konek;
        $this->idCookie=$idCookie;
    }
    public function getConnect(){
       return $this->konek;
    }
    private function isNewSchema(){
        $check=$this->getConnect()->query("SHOW TABLES LIKE 'nilai_siswa'");
        return ($check && $check->num_rows > 0);
    }
    //mendapatkan kriteria
    public function getKriteria(){
        $data=array();
        $querykriteria="SELECT namaKriteria FROM kriteria";//query tabel kriteria
        $execute=$this->getConnect()->query($querykriteria);
        while ($row=$execute->fetch_array(MYSQLI_ASSOC)) {
            array_push($data,$row['namaKriteria']);
        }
        return $data;
    }
    //mendapatkan alternative
    public function getAlternative(){
        $data=array();
        if ($this->isNewSchema()) {
            $queryAlternative="SELECT siswa.namaSiswa AS namaAlternative,id_siswa AS id_alternative FROM nilai_siswa INNER JOIN siswa USING(id_siswa) WHERE id_kelas='$this->idCookie' GROUP BY id_siswa";
        }else{
            $queryAlternative="SELECT supplier.namaSupplier AS namaAlternative,id_supplier AS id_alternative FROM nilai_supplier INNER JOIN supplier USING(id_supplier) WHERE id_jenisbarang='$this->idCookie' GROUP BY id_supplier";
        }
        $execute=$this->getConnect()->query($queryAlternative);
        if ($execute){
            while ($row=$execute->fetch_array(MYSQLI_ASSOC)) {
                array_push($data,array("namaAlternative"=>$row['namaAlternative'],"id_alternative"=>$row['id_alternative']));
            }
        }
        return $data;
    }
    public function getNilaiMatriks($id_alternative){
        $data=array();
        if ($this->isNewSchema()) {
            $queryGetNilai="SELECT nilai_kriteria.nilai AS nilai,kriteria.sifat AS sifat,nilai_siswa.id_kriteria AS id_kriteria FROM nilai_siswa JOIN kriteria ON kriteria.id_kriteria=nilai_siswa.id_kriteria JOIN nilai_kriteria ON nilai_kriteria.id_nilaikriteria=nilai_siswa.id_nilaikriteria WHERE (id_kelas='$this->idCookie' AND id_siswa='$id_alternative')";
        }else{
            $queryGetNilai="SELECT nilai_kriteria.nilai AS nilai,kriteria.sifat AS sifat,nilai_supplier.id_kriteria AS id_kriteria FROM nilai_supplier JOIN kriteria ON kriteria.id_kriteria=nilai_supplier.id_kriteria JOIN nilai_kriteria ON nilai_kriteria.id_nilaikriteria=nilai_supplier.id_nilaikriteria WHERE (id_jenisbarang='$this->idCookie' AND id_supplier='$id_alternative')";
        }
        $execute=$this->getConnect()->query($queryGetNilai);
        if ($execute){
            while ($row=$execute->fetch_array(MYSQLI_ASSOC)) {
                array_push($data,array(
                    "nilai"=>$row['nilai'],
                    "sifat"=>$row['sifat'],
                    "id_kriteria"=>$row['id_kriteria']
                ));
            }
        }
        return $data;
    }
    public function getArrayNilai($id_kriteria){
        $data=array();
        if ($this->isNewSchema()) {
            $queryGetArrayNilai="SELECT nilai_kriteria.nilai AS nilai FROM nilai_siswa INNER JOIN nilai_kriteria ON nilai_siswa.id_nilaikriteria=nilai_kriteria.id_nilaikriteria WHERE nilai_siswa.id_kriteria='$id_kriteria' AND nilai_siswa.id_kelas='$this->idCookie'";
        }else{
            $queryGetArrayNilai="SELECT nilai_kriteria.nilai AS nilai FROM nilai_supplier INNER JOIN nilai_kriteria ON nilai_supplier.id_nilaikriteria=nilai_kriteria.id_nilaikriteria WHERE nilai_supplier.id_kriteria='$id_kriteria' AND nilai_supplier.id_jenisbarang='$this->idCookie'";
        }
        $execute=$this->getConnect()->query($queryGetArrayNilai);
        if ($execute){
            while ($row=$execute->fetch_array(MYSQLI_ASSOC)) {
                array_push($data,$row['nilai']);
            }
        }
        return $data;
    }
    //rumus normalisasai
    public function normalisasi($array,$sifat,$nilai){
        if ($sifat=='Benefit'){
            $result=$nilai/max($array);
        }elseif ($sifat=='Cost'){
            $result=min($array)/$nilai;
        }
        return round($result,3);
    }
    //mendapatkan bobot kriteria
    public function getBobot($id_kriteria){
        if ($this->isNewSchema()) {
            $queryBobot="SELECT bobot FROM bobot_kriteria WHERE id_kelas='$this->idCookie' AND id_kriteria='$id_kriteria'";
        }else{
            $queryBobot="SELECT bobot FROM bobot_kriteria WHERE id_jenisbarang='$this->idCookie' AND id_kriteria='$id_kriteria'";
        }
        $result=$this->getConnect()->query($queryBobot);
        if (!$result) {
            return 0;
        }
        $row=$result->fetch_array(MYSQLI_ASSOC);
        return $row['bobot'];
    }
    //meyimpan hasil perhitungan
    public function simpanHasil($id_alternative,$hasil){
        if ($this->isNewSchema()) {
            $queryCek="SELECT hasil FROM hasil WHERE id_siswa='$id_alternative' AND id_kelas='$this->idCookie'";
        }else{
            $queryCek="SELECT hasil FROM hasil WHERE id_supplier='$id_alternative' AND id_jenisbarang='$this->idCookie'";
        }
        $execute=$this->getConnect()->query($queryCek);
        if ($execute && $execute->num_rows > 0) {
            if ($this->isNewSchema()) {
                $querySimpan="UPDATE hasil SET hasil='$hasil' WHERE id_siswa='$id_alternative' AND id_kelas='$this->idCookie'";
            }else{
                $querySimpan="UPDATE hasil SET hasil='$hasil' WHERE id_supplier='$id_alternative' AND id_jenisbarang='$this->idCookie'";
            }
        }else{
            if ($this->isNewSchema()) {
                $querySimpan="INSERT INTO hasil(hasil,id_siswa,id_kelas) VALUES ('$hasil','$id_alternative','$this->idCookie')";
            }else{
                $querySimpan="INSERT INTO hasil(hasil,id_supplier,id_jenisbarang) VALUES ('$hasil','$id_alternative','$this->idCookie')";
            }
        }
        $execute=$this->getConnect()->query($querySimpan);

    }
    //Kmencari kesimpulan
    public function getHasil(){
    if ($this->isNewSchema()) {
        $queryHasil="SELECT hasil.hasil AS hasil,kelas.namaKelas,siswa.namaSiswa AS namaSiswa FROM hasil JOIN kelas ON kelas.id_kelas=hasil.id_kelas JOIN siswa ON siswa.id_siswa=hasil.id_siswa WHERE hasil.hasil=(SELECT MAX(hasil) FROM hasil WHERE id_kelas='$this->idCookie') AND hasil.id_kelas='$this->idCookie' LIMIT 1";
        $result=$this->getConnect()->query($queryHasil);
        if ($result && $result->num_rows > 0) {
            $execute=$result->fetch_array(MYSQLI_ASSOC);
            echo "<p>Rekomendasi siswa terbaik di kelas <i>$execute[namaKelas]</i> adalah <i>$execute[namaSiswa]</i> dengan nilai <b>".round($execute['hasil'],3)."</b></p>";
        }
    }else{
        $queryHasil="SELECT hasil.hasil AS hasil,jenis_barang.namaBarang,supplier.namaSupplier AS namaSupplier FROM hasil JOIN jenis_barang ON jenis_barang.id_jenisbarang=hasil.id_jenisbarang JOIN supplier ON supplier.id_supplier=hasil.id_supplier WHERE hasil.hasil=(SELECT MAX(hasil) FROM hasil WHERE id_jenisbarang='$this->idCookie')";
        $result=$this->getConnect()->query($queryHasil);
        if ($result && $result->num_rows > 0) {
            $execute=$result->fetch_array(MYSQLI_ASSOC);
            echo "<p>Jadi rekomendasi pemilihan supplier <i>$execute[namaBarang]</i> jatuh pada <i>$execute[namaSupplier]</i> dengan Nilai <b>".round($execute['hasil'],3)."</b></p>";
        }
    }
    }

}