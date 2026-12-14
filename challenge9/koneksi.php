<?php
session_start();

$host = "localhost";
$db   = "perpustakaan";
$user = "root";
$pass = "";
$dsn  = "mysql:host=$host;dbname=$db;charset=utf8mb4";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    exit("Koneksi database gagal: " . $e->getMessage());
}

function e(?string $teks): string {
    return htmlspecialchars((string) $teks, ENT_QUOTES, "UTF-8");
}

function pindahKe(string $url): never {
    header("Location: $url");
    exit;
}

function aturFlash(string $pesan, string $tipe = "success"): void {
    $_SESSION["flash"] = ["pesan" => $pesan, "tipe" => $tipe];
}

function ambilFlash(): ?array {
    if (!isset($_SESSION["flash"])) return null;
    $flash = $_SESSION["flash"];
    unset($_SESSION["flash"]);
    return $flash;
}

function validasiBuku(array $data, array $daftarKategori): array {
    $errors = [];
    $tahunIni = (int) date("Y");
    $validIds = array_column($daftarKategori, "id");

    if ($data["judul"] === "" || mb_strlen($data["judul"]) > 150) {
        $errors["judul"] = "Judul wajib diisi (maksimal 150 karakter).";
    }
    if ($data["penulis"] === "" || mb_strlen($data["penulis"]) > 100) {
        $errors["penulis"] = "Penulis wajib diisi (maksimal 100 karakter).";
    }
    if (!in_array((int) $data["kategori_id"], $validIds, true)) {
        $errors["kategori_id"] = "Pilih kategori yang valid.";
    }
    $tahun = filter_var($data["tahun"], FILTER_VALIDATE_INT);
    if ($tahun === false || $tahun < 1000 || $tahun > $tahunIni) {
        $errors["tahun"] = "Tahun harus berupa angka 1000 sampai $tahunIni.";
    }
    $stok = filter_var($data["stok"], FILTER_VALIDATE_INT);
    if ($stok === false || $stok < 0) {
        $errors["stok"] = "Stok harus berupa bilangan bulat minimal 0.";
    }

    return $errors;
}
