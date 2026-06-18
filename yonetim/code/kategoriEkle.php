<?php
$kategoriID = @$_GET["kategoriID"];
if (!is_null($kategoriID)) {
    $sql = "SELECT * FROM kategoriler where kategori_id=$kategoriID";
    $ornek = mysqli_query($conn, $sql);
    $row = mysqli_fetch_array($ornek, MYSQLI_BOTH);
    $kategoriAd = $row[1];
}
?>

<div class="card mt-3">
    <div class="card-header bg-dark text-white">
        <h5 class="mb-0"><?php if (!is_null($kategoriID)) echo "<i class=\"bi bi-pencil\"></i> Kategoriyi Düzenle"; else echo "<i class=\"bi bi-plus-circle\"></i> Yeni Kategori Ekle"; ?></h5>
    </div>
    <div class="card-body">
        <form action="index.php" method="get">
            <input type="hidden" name="sayfa" value="kategoriekleme">
            <?php if (!is_null($kategoriID)) {
                echo '<input type="hidden" name="edit" value="True">';
                echo '<input type="hidden" name="kategoriID" value="' . $kategoriID . '">';
            } ?>
            <div class="mb-3">
                <label class="form-label fw-bold">Kategori Adı</label>
                <input type="text" name="kategoriAd" id="kategoriAd" class="form-control" required
                    value="<?php if (!is_null($kategoriID)) echo "$kategoriAd" ?>" placeholder="Örn: Sıcak Kahveler">
            </div>
            <button type="submit" class="btn btn-success"><i class="bi bi-save"></i> Kaydet</button>
            <a href="?sayfa=kategoriler" class="btn btn-secondary">İptal</a>
        </form>
    </div>
</div>
