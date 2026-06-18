<?php

$ilanID = @$_GET["ilanID"];
kayitSil("ilanlar", "ilan_id = $ilanID", $conn);

yonlendir("ilanlar");
