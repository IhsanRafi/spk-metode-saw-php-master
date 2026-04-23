<?php
echo "<h2>🔍 DIAGNOSA SISTEM SPK SAW</h2>";
echo "<pre>";

echo "\n=== PHP INFO ===\n";
echo "PHP Version: " . phpversion() . "\n";
echo "Max Execution Time: " . ini_get('max_execution_time') . " detik\n";
echo "Memory Limit: " . ini_get('memory_limit') . "\n";

echo "\n=== DATABASE CONNECTION ===\n";
$konek = new mysqli('localhost', 'root', '', 'spksaw', 3306);

if ($konek->connect_errno) {
    echo "❌ GAGAL KONEKSI\n";
    echo "Error: " . $konek->connect_error . "\n";
    echo "Error Code: " . $konek->connect_errno . "\n";
} else {
    echo "✅ KONEKSI BERHASIL\n";
    echo "Host: " . $konek->get_server_info() . "\n";
    echo "Character Set: " . $konek->character_set_name() . "\n";
}

echo "\n=== DATABASE TABLES ===\n";
$result = $konek->query("SHOW TABLES FROM spksaw");
if ($result) {
    echo "Tabel yang ada:\n";
    while ($row = $result->fetch_row()) {
        echo "  ✅ " . $row[0] . "\n";
    }
} else {
    echo "❌ Error: " . $konek->error . "\n";
}

echo "\n=== USER ADMIN ===\n";
$result = $konek->query("SELECT id_user, username FROM user WHERE username='admin'");
if ($result && $result->num_rows > 0) {
    echo "✅ User admin ditemukan\n";
    $row = $result->fetch_assoc();
    echo "  ID: " . $row['id_user'] . "\n";
    echo "  Username: " . $row['username'] . "\n";
} else {
    echo "❌ User admin tidak ditemukan\n";
}

echo "\n=== KELAS DATA ===\n";
$result = $konek->query("SELECT COUNT(*) as count FROM kelas");
if ($result) {
    $row = $result->fetch_assoc();
    echo "Total Kelas: " . $row['count'] . "\n";
    if ($row['count'] > 0) {
        $result = $konek->query("SELECT * FROM kelas LIMIT 5");
        while ($row = $result->fetch_assoc()) {
            echo "  ✅ " . $row['namaKelas'] . "\n";
        }
    }
} else {
    echo "❌ Error: " . $konek->error . "\n";
}

echo "\n=== SISWA DATA ===\n";
$result = $konek->query("SELECT COUNT(*) as count FROM siswa");
if ($result) {
    $row = $result->fetch_assoc();
    echo "Total Siswa: " . $row['count'] . "\n";
    if ($row['count'] > 0) {
        $result = $konek->query("SELECT * FROM siswa LIMIT 5");
        while ($row = $result->fetch_assoc()) {
            echo "  ✅ " . $row['namaSiswa'] . " (NISN: " . $row['nisn'] . ")\n";
        }
    }
} else {
    echo "❌ Error: " . $konek->error . "\n";
}

echo "\n=== KRITERIA DATA ===\n";
$result = $konek->query("SELECT COUNT(*) as count FROM kriteria");
if ($result) {
    $row = $result->fetch_assoc();
    echo "Total Kriteria: " . $row['count'] . "\n";
    if ($row['count'] > 0) {
        $result = $konek->query("SELECT * FROM kriteria");
        while ($row = $result->fetch_assoc()) {
            echo "  ✅ " . $row['namaKriteria'] . " (" . $row['sifat'] . ")\n";
        }
    }
} else {
    echo "❌ Error: " . $konek->error . "\n";
}

echo "\n=== FILE PERMISSIONS ===\n";
$files_to_check = [
    'connect.php',
    'proses/prosestambah.php',
    'page/kelas.php',
    'asset/js/main.js'
];

foreach ($files_to_check as $file) {
    $path = __DIR__ . '/' . $file;
    if (file_exists($path)) {
        $perms = substr(sprintf('%o', fileperms($path)), -4);
        echo "  ✅ " . $file . " (perms: " . $perms . ")\n";
    } else {
        echo "  ❌ " . $file . " (NOT FOUND)\n";
    }
}

echo "\n=== DIRECTORY WRITABLE ===\n";
if (is_writable(__DIR__)) {
    echo "✅ Folder program writable\n";
} else {
    echo "❌ Folder program NOT writable\n";
}

echo "\n</pre>";

// Test insert
echo "<hr>";
echo "<h3>TEST INSERT KELAS</h3>";

$kelas_test = "TEST_" . date('YmdHis');
$query = "INSERT INTO kelas (namaKelas) VALUES ('$kelas_test')";
echo "<p>Query: <code>$query</code></p>";

if ($konek->query($query)) {
    echo "<p style='color:green;'>✅ INSERT BERHASIL</p>";
    
    // Hapus data test
    $konek->query("DELETE FROM kelas WHERE namaKelas='$kelas_test'");
    echo "<p style='color:blue;'>✅ Data test sudah dihapus</p>";
} else {
    echo "<p style='color:red;'>❌ INSERT GAGAL</p>";
    echo "<p>Error: " . $konek->error . "</p>";
}

$konek->close();
?>
