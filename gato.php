<?php
include "menu.html";

$extensiones = ['mp3', 'wav', 'ogg'];
$files = [];

if (is_dir("musica")) {
  foreach (scandir("musica") as $f) {
    if (in_array(strtolower(pathinfo($f, PATHINFO_EXTENSION)), $extensiones)) {
      $files[] = $f;
    }
  }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>El tercer piso.net</title>
    <link rel="stylesheet" href="gato.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<script>
const songs = <?php echo json_encode($files); ?>;
let shuffled = [];
let index = 0;

function mezclar(array) {
  return array.sort(() => Math.random() - 0.5);
}

function playRandom() {
  const player = document.getElementById("player");

  // si terminó o no hay lista, crear nueva
  if (shuffled.length === 0 || index >= shuffled.length) {
    shuffled = mezclar([...songs]);
    index = 0;

    // quitar "completado" si existía
    document.getElementById("nowPlaying").textContent = "Reproduciendo...";
  }

  const song = shuffled[index];
  index++;

  player.src = (rutaRemota || "musica/") + song;
  player.play();

  document.getElementById("nowPlaying").textContent =
    song.replace(/\.[^/.]+$/, "");
}

function stopMusic() {
  const player = document.getElementById("player");
  player.pause();
  player.currentTime = 0;
}

// tiempo + eventos
window.addEventListener("DOMContentLoaded", () => {
  const player = document.getElementById("player");

  function formatTime(t) {
    const min = Math.floor(t / 60);
    const sec = Math.floor(t % 60).toString().padStart(2, '0');
    return min + ":" + sec;
  }

  player.addEventListener("timeupdate", () => {
    const current = formatTime(player.currentTime);
    const duration = formatTime(player.duration || 0);

    document.getElementById("time").textContent =
      current + " / " + duration;
  });

  // cuando termina una canción
  player.addEventListener("ended", () => {
    if (index < shuffled.length) {
      playRandom(); // sigue con la siguiente
    } else {
      // terminó toda la playlist
      document.getElementById("nowPlaying").textContent += " (completado)";
    }
  });
});
let rutaRemota = null;
async function conectarIP() {
  const ip = prompt("IP del servidor (ej: 192.168.1.5/localmusic. para funcionar tienen que estar en la misma red.)");
  if (!ip) return;

  try {
    const res = await fetch("http://" + ip + "/listar.php");
    const data = await res.json();

    songs.length = 0;
    data.forEach(s => songs.push(s));

    rutaRemota = "http://" + ip + "/musica/";

    alert("Conectado");
  } catch {
    alert("Error al conectar");
  }
}
</script>

<body>
    <div class="contenedor">
        <h1><i class="fas fa-cat"></i>Reproductor.Cat </h1>
        <div class="info-caja">
            <h3><i class="fas fa-music"></i> Escucha la musica del momento con la mejor seleccion de Francisco Valenzuela.</h3>

            <p>
               <button onclick="playRandom()">Aleatorio</button>
               <button onclick="stopMusic()">Stop</button>
              <button onclick="conectarIP()">IPserver</button>
               <audio id="player" style="display:none;"></audio>
            </p>


            <p id="nowPlaying">Nada sonando</p>
            <p id="time">0:00 / 0:00</p>

        </div>
    </div>
</body>
</html>