<?php

$kategoriler = tabloOku("kategoriler", $conn);

$ilanID = @$_GET["ilanID"];
$sql = "SELECT * FROM ilanlar WHERE ilan_id=$ilanID";
$ornek = mysqli_query($conn, $sql);
$row = mysqli_fetch_array($ornek, MYSQLI_BOTH);

$baslik = $row["ilan_baslik"];
$aciklama = $row["ilan_aciklama"];
$fiyat = $row["ilan_fiyat"];
$sehir = $row["ilan_sehir"];
$tarih = $row["ilan_tarih"];
$katID = $row["kategori_id"];
$katAd = isset($kategoriler[$katID]) ? $kategoriler[$katID]["kategori_ad"] : "Diğer";

$mesajDurum = @$_GET["mesaj"];
?>

<div class="row">
    <!-- Left Column: Blog Post Content -->
    <div class="col-lg-8 mb-4">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white p-4 p-md-5">
            <!-- Article Header -->
            <header class="mb-4 pb-3 border-bottom">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <a href="?sayfa=kategori&kategoriID=<?php echo $katID; ?>" class="badge rounded-pill bg-coffee text-white px-3 py-2 text-decoration-none" style="font-size: 0.85rem;"><?php echo $katAd; ?></a>
                    <span class="text-muted ms-auto"><i class="bi bi-person-fill text-coffee-gold"></i> Yazar: <?php echo $sehir; ?></span>
                </div>
                <h1 class="display-6 fw-bold text-coffee mb-3"><?php echo $baslik; ?></h1>
            </header>

            <!-- Article Body -->
            <article class="blog-post-content mb-4" style="line-height: 1.8; font-size: 1.1rem; color: #333;">
                <?php echo nl2br($aciklama); ?>
            </article>

            <!-- Footer / Navigation -->
            <footer class="pt-3 border-top d-flex align-items-center justify-content-between">
                <a href="?sayfa=main" class="btn btn-outline-coffee rounded-pill px-4"><i class="bi bi-arrow-left"></i> Geri Dön</a>
            </footer>
        </div>

        <?php if ($mesajDurum == "ok") { ?>
            <div class="alert alert-success mt-4 rounded-4 shadow-sm border-0 bg-success text-white py-3 px-4">
                <i class="bi bi-check-circle-fill me-2 fs-5"></i> Mesajınız/sorunuz başarıyla iletildi.
            </div>
        <?php } ?>
    </div>

    <!-- Right Column: Sidebar (Feedback Form & Sidebar Info) -->
    <div class="col-lg-4">
        <!-- Soru / Yorum Form -->
        <div class="card border-0 shadow-sm rounded-4 bg-white p-4 mb-4">
            <h4 class="fw-bold mb-3 text-coffee border-bottom pb-2"><i class="bi bi-chat-left-dots text-coffee-gold"></i> Yorum Yap / Soru Sor</h4>
            <p class="text-muted small">Bu yazı hakkındaki düşüncelerinizi paylaşmak veya yazarımıza soru sormak için aşağıdaki formu doldurabilirsiniz.</p>
            <form action="index.php" method="get" class="mt-3">
                <input type="hidden" name="sayfa" value="mesajgonder">
                <input type="hidden" name="ilanID" value="<?php echo $ilanID; ?>">
                <div class="mb-3">
                    <label class="form-label fw-bold text-coffee" style="font-size: 0.85rem;">Adınız Soyadınız</label>
                    <input type="text" name="gonderenAd" id="gonderenAd" class="form-control rounded-3" required placeholder="Örn: Ahmet Yılmaz">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold text-coffee" style="font-size: 0.85rem;">E-posta Adresiniz</label>
                    <input type="email" name="gonderenEmail" id="gonderenEmail" class="form-control rounded-3" required placeholder="Örn: ahmet@example.com">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold text-coffee" style="font-size: 0.85rem;">Mesajınız / Yorumunuz</label>
                    <textarea name="mesajIcerik" id="mesajIcerik" class="form-control rounded-3" rows="4" required placeholder="Mesajınızı yazın..."></textarea>
                </div>
                <button type="submit" class="btn btn-coffee w-100 rounded-pill py-2 fw-bold">Gönder <i class="bi bi-send ms-1 text-white"></i></button>
            </form>
        </div>

        <div class="card border-0 shadow-sm rounded-4 bg-white p-4">
            <h4 class="fw-bold mb-3 text-coffee border-bottom pb-2"><i class="bi bi-info-circle text-coffee-gold"></i> Blog Hakkında</h4>
            <p class="text-muted" style="line-height: 1.6; font-size: 0.95rem;">
                Barista's Choice, en lezzetli kahve demleme tariflerini, çekirdek incelemelerini ve kahve kültürüne dair merak ettiğiniz her şeyi sizlerle buluşturan özel bir kahve günlüğüdür.
            </p>
        </div>
    </div>
</div>
