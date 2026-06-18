<?php
$kategoriler = tabloOku("kategoriler", $conn);

$ilanID = @$_GET["ilanID"];
if (!is_null($ilanID)) {
    $sql = "SELECT * FROM ilanlar where ilan_id=$ilanID";
    $ornek = mysqli_query($conn, $sql);
    $row = mysqli_fetch_array($ornek, MYSQLI_BOTH);
    $ilanBaslik = $row["ilan_baslik"];
    $ilanAciklama = $row["ilan_aciklama"];
    $ilanFiyat = $row["ilan_fiyat"];
    $ilanSehir = $row["ilan_sehir"];
    $ilanKategori = $row["kategori_id"];
}
?>

<div class="card mt-3">
    <div class="card-header bg-dark text-white">
        <h5 class="mb-0"><?php if (!is_null($ilanID)) echo "<i class=\"bi bi-pencil\"></i> Yazıyı Düzenle"; else echo "<i class=\"bi bi-plus-circle\"></i> Yeni Yazı Ekle"; ?></h5>
    </div>
    <div class="card-body">
        <form action="index.php" method="get">
            <input type="hidden" name="sayfa" value="ilanekleme">
            <?php if (!is_null($ilanID)) {
                echo '<input type="hidden" name="edit" value="True">';
                echo '<input type="hidden" name="ilanID" value="' . $ilanID . '">';
            } ?>
            <div class="mb-3">
                <label class="form-label fw-bold">Yazı Başlığı</label>
                <input type="text" name="ilanBaslik" id="ilanBaslik" class="form-control" required
                    value="<?php if (!is_null($ilanID)) echo "$ilanBaslik" ?>" placeholder="Örn: Espresso Blend İncelemesi">
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Yazı İçeriği (Açıklama)</label>
                <textarea name="ilanAciklama" id="ilanAciklama" class="form-control" rows="5" required placeholder="Blog yazısının detaylı içeriğini yazın..."><?php if (!is_null($ilanID)) echo "$ilanAciklama" ?></textarea>
            </div>
            <input type="hidden" name="ilanFiyat" value="<?php if (!is_null($ilanID)) echo "$ilanFiyat"; else echo "0"; ?>">
            <div class="mb-3">
                <label class="form-label fw-bold">Yazar</label>
                <input type="text" name="ilanSehir" id="ilanSehir" class="form-control" required
                    value="<?php if (!is_null($ilanID)) echo "$ilanSehir" ?>" placeholder="Örn: Barista Ahmet">
            </div>
            <div class="mb-4">
                <label class="form-label fw-bold">Kategori</label>
                <select name="kategoriID" id="kategoriID" class="form-select">
                    <?php
                    foreach ($kategoriler as $kat) {
                        $katID = $kat["kategori_id"];
                        $katAd = $kat["kategori_ad"];
                        if (!is_null($ilanID) && $ilanKategori == $katID)
                            echo "<option value=\"$katID\" selected>$katAd</option>";
                        else
                            echo "<option value=\"$katID\">$katAd</option>";
                    }
                    ?>
                </select>
            </div>
            <button type="submit" class="btn btn-success px-4"><i class="bi bi-save"></i> Kaydet</button>
            <a href="?sayfa=ilanlar" class="btn btn-secondary px-3">İptal</a>
        </form>
    </div>
</div>
