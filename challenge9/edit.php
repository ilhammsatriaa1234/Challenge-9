<?php
require_once "koneksi.php";

$id = (int) ($_POST["id"] ?? $_GET["id"] ?? 0);

$st = $pdo->prepare("SELECT * FROM buku WHERE id = :id");
$st->execute(["id" => $id]);
$buku = $st->fetch();

if ($buku === false) {
    aturFlash("Buku tidak ditemukan.", "danger");
    pindahKe("index.php");
}

$daftarKategori = $pdo->query("SELECT id, nama FROM kategori ORDER BY nama")->fetchAll();
$data   = $buku;
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $data = [
        "kategori_id" => trim($_POST["kategori_id"] ?? ""),
        "judul"       => trim($_POST["judul"] ?? ""),
        "penulis"     => trim($_POST["penulis"] ?? ""),
        "tahun"       => trim($_POST["tahun"] ?? ""),
        "stok"        => trim($_POST["stok"] ?? ""),
    ];

    $errors = validasiBuku($data, $daftarKategori);

    if (count($errors) === 0) {
        $sql = "UPDATE buku
                SET kategori_id = :kategori_id, judul = :judul,
                    penulis = :penulis, tahun = :tahun, stok = :stok
                WHERE id = :id";
        $st = $pdo->prepare($sql);
        $st->execute([
            "kategori_id" => (int) $data["kategori_id"],
            "judul"       => $data["judul"],
            "penulis"     => $data["penulis"],
            "tahun"       => (int) $data["tahun"],
            "stok"        => (int) $data["stok"],
            "id"          => $id,
        ]);

        aturFlash("Buku berhasil diperbarui.");
        pindahKe("index.php");
    }
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Buku - Perpustakaan</title>
    <style>
        body { font-family: system-ui, sans-serif; max-width: 600px; margin: 2rem auto; padding: 0 1rem; line-height: 1.5; }
        .field { margin-bottom: 1rem; }
        label { display: block; font-weight: 600; margin-bottom: 4px; }
        input, select { width: 100%; padding: 8px; box-sizing: border-box; }
        .err { color: #dc2626; font-size: 0.85rem; display: block; margin-top: 4px; }
        .btn { display: inline-block; padding: 8px 14px; background: #18181b; color: #fff; text-decoration: none; border: 0; border-radius: 4px; cursor: pointer; font-size: 0.9rem; }
        .btn.outline { background: #fff; color: #18181b; border: 1px solid #ccc; }
    </style>
</head>
<body>

<h2>Edit Buku</h2>
<hr>

<form method="post" action="edit.php">
    <input type="hidden" name="id" value="<?= $id ?>">

    <div class="field">
        <label for="kategori_id">Kategori</label>
        <select name="kategori_id" id="kategori_id">
            <option value="">-- Pilih Kategori --</option>
            <?php foreach ($daftarKategori as $kat): ?>
                <option value="<?= $kat["id"] ?>" <?= (int) $data["kategori_id"] === (int) $kat["id"] ? "selected" : "" ?>>
                    <?= e($kat["nama"]) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <?php if (isset($errors["kategori_id"])): ?><span class="err"><?= e($errors["kategori_id"]) ?></span><?php endif; ?>
    </div>

    <div class="field">
        <label for="judul">Judul Buku</label>
        <input type="text" name="judul" id="judul" value="<?= e($data["judul"]) ?>">
        <?php if (isset($errors["judul"])): ?><span class="err"><?= e($errors["judul"]) ?></span><?php endif; ?>
    </div>

    <div class="field">
        <label for="penulis">Penulis</label>
        <input type="text" name="penulis" id="penulis" value="<?= e($data["penulis"]) ?>">
        <?php if (isset($errors["penulis"])): ?><span class="err"><?= e($errors["penulis"]) ?></span><?php endif; ?>
    </div>

    <div class="field">
        <label for="tahun">Tahun Terbit</label>
        <input type="number" name="tahun" id="tahun" value="<?= e((string) $data["tahun"]) ?>">
        <?php if (isset($errors["tahun"])): ?><span class="err"><?= e($errors["tahun"]) ?></span><?php endif; ?>
    </div>

    <div class="field">
        <label for="stok">Stok</label>
        <input type="number" name="stok" id="stok" value="<?= e((string) $data["stok"]) ?>">
        <?php if (isset($errors["stok"])): ?><span class="err"><?= e($errors["stok"]) ?></span><?php endif; ?>
    </div>

    <button type="submit" class="btn">Simpan Perubahan</button>
    <a href="index.php" class="btn outline">Batal</a>
</form>

</body>
</html>
