<?php

$mesajID = @$_GET["mesajID"];
kayitSil("mesajlar", "mesaj_id = $mesajID", $conn);

yonlendir("mesajlar");
