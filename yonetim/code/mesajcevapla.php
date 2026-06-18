<?php
$mesajID = $_GET["mesajID"];
$cevapIcerik = temizle($_GET["cevapIcerik"]);

kayitGuncelle("mesajlar", "cevap = '$cevapIcerik'", "mesaj_id = $mesajID", $conn);

yonlendir("mesajlar");
