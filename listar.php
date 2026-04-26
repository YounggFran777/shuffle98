<?php
$extensiones = ['mp3','wav','ogg'];
$files = [];

foreach (scandir("musica") as $f) {
  if (in_array(strtolower(pathinfo($f, PATHINFO_EXTENSION)), $extensiones)) {
    $files[] = $f;
  }
}

echo json_encode($files);