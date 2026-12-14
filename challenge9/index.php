<?php
require_once "koneksi.php";

$cari       = trim($_GET["cari"] ?? "");
$kategoriId = (int) ($_GET["kategori"] ?? 0);
$perHalaman = 5;
$halaman    = max(1, (int) ($_GET["halaman"] ?? 1));

$syarat    = [];
$parameter = [];

if ($cari !== "") {
    $syarat[] = "(buku.judul LIKE :cari_judul OR buku.penulis LIKE :cari_penulis)";
    $parameter["cari_judul"]   = "%$cari%";
    $parameter["cari_penulis"] = "%$cari%";
}

if ($kategoriId > 0) {
    $syarat[] = "buku.kategori_id = :kategori";
    $parameter["kategori"] = $kategoriId;
}

$where = count($syarat) > 0 ? "WHERE " . implode(" AND ", $syarat) : "";

$stTotal = $pdo->prepare("SELECT COUNT(*) FROM buku $where");
$stTotal->execute($parameter);
$totalData = (int) $stTotal->fetchColumn();

$totalHalaman = max(1, (int) ceil($totalData / $perHalaman));
$halaman      = min($halaman, $totalHalaman);
$offset       = ($halaman - 1) * $perHalaman;

$sqlData = "SELECT buku.*, kategori.nama AS nama_kategori
            FROM buku
            LEFT JOIN kategori ON kategori.id = buku.kategori_id
            $where
            ORDER BY buku.judul ASC
            LIMIT :limit OFFSET :offset";

$stData = $pdo->prepare($sqlData);
foreach ($parameter as $kunci => $nilai) {
    $stData->bindValue(":$kunci", $nilai);
}
$stData->bindValue(":limit", $perHalaman, PDO::PARAM_INT);
$stData->bindValue(":offset", $offset, PDO::PARAM_INT);
$stData->execute();
$daftarBuku = $stData->fetchAll();

$daftarKategori = $pdo->query("SELECT id, nama FROM kategori ORDER BY nama")->fetchAll();
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Buku - Perpustakaan</title>
    <style>
        body { font-family: system-ui, sans-serif; max-width: 860px; margin: 2rem auto; padding: 0 1rem; line-height: 1.5; }
        table { width: 100%; border-collapse: collapse; margin: 1rem 0; }
        th, td { border: 1px solid #ddd; padding: 8px 10px; text-align: left; }
        th { background: #f4f4f5; }
        .alert { padding: 10px 14px; border-radius: 6px; margin-bottom: 1rem; background: #dcfce7; color: #166534; }
        .alert.danger { background: #fee2e2; color: #991b1b; }
        .btn { display: inline-block; padding: 6px 12px; background: #18181b; color: #fff; text-decoration: none; border: 0; border-radius: 4px; cursor: pointer; font-size: 0.9rem; }
        .btn.outline { background: #fff; color: #18181b; border: 1px solid #ccc; }
        .link-del { background: none; border: 0; color: #dc2626; text-decoration: underline; cursor: pointer; padding: 0; font: inherit; }
        input[type="text"], select { padding: 6px 8px; }
    </style>
</head>
<body>

<h1>Aplikasi Perpustakaan</h1>
<hr>

<?php if ($flash = ambilFlash()): ?>
    <div class="alert <?= $flash["tipe"] === "danger" ? "danger" : "" ?>">
        <?= e($flash["pesan"]) ?>
    </div>
<?php endif; ?>

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1rem;">
    <h2 style="margin:0;">Daftar Buku (<?= $totalData ?>)</h2>
    <a href="tambah.php" class="btn">+ Tambah Buku</a>
</div>

<form method="get" action="index.php" style="display:flex; gap:8px; margin-bottom:1rem; flex-wrap:wrap;">
    <input type="text" name="cari" placeholder="Cari judul atau penulis..." value="<?= e($cari) ?>">
    <select name="kategori">
        <option value="0">Semua Kategori</option>
        <?php foreach ($daftarKategori as $kat): ?>
            <option value="<?= $kat["id"] ?>" <?= $kategoriId === (int) $kat["id"] ? "selected" : "" ?>>
                <?= e($kat["nama"]) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <button type="submit" class="btn">Cari</button>
    <?php if ($cari !== "" || $kategoriId > 0): ?>
        <a href="index.php" class="btn outline">Reset</a>
    <?php endif; ?>
</form>

<table>
    <thead>
        <tr>
            <th>Judul</th>
            <th>Penulis</th>
            <th>Kategori</th>
            <th>Tahun</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php if (count($daftarBuku) === 0): ?>
            <tr><td colspan="6" style="text-align:center;">Data buku tidak ditemukan.</td></tr>
        <?php else: ?>
            <?php foreach ($daftarBuku as $buku): ?>
                <tr>
                    <td><?= e($buku["judul"]) ?></td>
                    <td><?= e($buku["penulis"]) ?></td>
                    <td><?= e($buku["nama_kategori"] ?? "-") ?></td>
                    <td><?= e((string) $buku["tahun"]) ?></td>
                    <td><?= e((string) $buku["stok"]) ?></td>
                    <td style="white-space:nowrap;">
                        <a href="edit.php?id=<?= $buku["id"] ?>">Edit</a> |
                        <form action="hapus.php" method="post" style="display:inline;" onsubmit="return confirm('Yakin menghapus buku ini?');">
                            <input type="hidden" name="id" value="<?= $buku["id"] ?>">
                            <button type="submit" class="link-del">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<?php if ($totalHalaman > 1): ?>
    <div style="display:flex; gap:6px; margin-top:1rem;">
        <?php for ($i = 1; $i <= $totalHalaman; $i++): ?>
            <?php
            $query = http_build_query([
                "cari"     => $cari,
                "kategori" => $kategoriId,
                "halaman"  => $i,
            ]);
            ?>
            <a href="index.php?<?= e($query) ?>" class="btn <?= $i === $halaman ? "" : "outline" ?>">
                <?= $i ?>
            </a>
        <?php endfor; ?>
    </div>
<?php endif; ?>

</body>
</html>
