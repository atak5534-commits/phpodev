<?php
$aktifSayfa = @$_GET["sayfa"];
if (is_null($aktifSayfa)) $aktifSayfa = "main";
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-coffee shadow-sm py-3">
    <div class="container">
        <a class="navbar-brand fw-bold" href="?sayfa=main">
            <i class="bi bi-gear-fill text-coffee-gold me-2"></i> Yönetim Paneli
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link <?php if ($aktifSayfa == 'main') echo 'active'; ?>" href="?sayfa=main">
                        <i class="bi bi-speedometer2 me-1"></i> Genel Bakış
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php if ($aktifSayfa == 'ilanlar' || $aktifSayfa == 'ilanEkle') echo 'active'; ?>" href="?sayfa=ilanlar">
                        <i class="bi bi-journal-richtext me-1"></i> Yazı Yönetimi
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php if ($aktifSayfa == 'kategoriler' || $aktifSayfa == 'kategoriEkle') echo 'active'; ?>" href="?sayfa=kategoriler">
                        <i class="bi bi-tags me-1"></i> Kategori Yönetimi
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php if ($aktifSayfa == 'mesajlar' || $aktifSayfa == 'mesajdetay') echo 'active'; ?>" href="?sayfa=mesajlar">
                        <i class="bi bi-chat-left-quote me-1"></i> Gelen Mesajlar
                    </a>
                </li>
            </ul>
            <div class="d-flex align-items-center gap-2">
                <a href="download_zip.php" class="btn btn-outline-warning btn-sm rounded-pill px-4 py-2">
                    <i class="bi bi-file-earmark-zip-fill me-1"></i> Projeyi İndir (ZIP)
                </a>
                <a href="../" class="btn btn-outline-light btn-sm rounded-pill px-4 py-2">
                    <i class="bi bi-box-arrow-left me-1"></i> Blog Önyüzü
                </a>
            </div>
        </div>
    </div>
</nav>
