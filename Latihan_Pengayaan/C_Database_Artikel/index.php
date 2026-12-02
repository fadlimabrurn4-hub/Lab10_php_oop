<?php
require_once __DIR__ . '/class/DatabaseArtikel.php';
$pesan = "";
try {
    $db = new DatabaseArtikel();
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $judul = trim($_POST["judul"] ?? "");
        $kategori = trim($_POST["kategori"] ?? "");
        $status = $_POST["status"] ?? "Draft";
        $tag = trim($_POST["tag"] ?? "");
        $isi = trim($_POST["isi"] ?? "");
        if ($judul !== "" && $kategori !== "" && $isi !== "") $pesan = $db->insertArtikel($judul, $kategori, $status, $tag, $isi) ? "Artikel berhasil disimpan." : "Artikel gagal disimpan.";
        else $pesan = "Judul, kategori, dan isi wajib diisi.";
    }
    $artikel = $db->getAllArtikel();
} catch (Throwable $e) { $artikel = []; $pesan = $e->getMessage(); }
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>Pengayaan C - Database Artikel</title></head><body>
<h2>Database Artikel</h2><p><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p>
<form method="post"><label>Judul</label><input name="judul" required><label>Kategori</label><input name="kategori" required><label>Status</label><select name="status"><option>Draft</option><option>Terbit</option></select><label>Tag</label><input name="tag"><label>Isi</label><textarea name="isi" required></textarea><button type="submit">Simpan</button></form>
<h3>Daftar Artikel</h3><?php foreach ($artikel as $row): ?><p><?= htmlspecialchars($row["judul"], ENT_QUOTES, "UTF-8") ?> - <?= htmlspecialchars($row["status"], ENT_QUOTES, "UTF-8") ?></p><?php endforeach; ?>
</body></html>
