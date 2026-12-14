<?php
require_once "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    pindahKe("index.php");
}

$id = (int) ($_POST["id"] ?? 0);

$st = $pdo->prepare("DELETE FROM buku WHERE id = :id");
$st->execute(["id" => $id]);

if ($st->rowCount() > 0) {
    aturFlash("Buku berhasil dihapus.");
} else {
    aturFlash("Buku tidak ditemukan.", "danger");
}

pindahKe("index.php");
