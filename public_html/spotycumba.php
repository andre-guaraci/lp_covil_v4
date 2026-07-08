<?php
/**
 * =========================================================
 *  SPOTYCUMBA — Portal Sonoro do Covil ⚜️
 *  Página dedicada (popup + mobile responsive)
 * =========================================================
 */

require_once __DIR__ . '/helpers/env_loader.php';
loadEnv();

$tracks = [
    [
        "title" => "Pontos de Zé Pelintra",
        "artist" => "Pai Hiago Salles",
        "src" => "/assets/music/O ponto de Zé Pilintra .mp3",
        "cover" => "/assets/covers/Ze Pelintra pontos Cover.webp"
    ]
 
];

$tracksJson = json_encode($tracks, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
?>
<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Spotycumba ⚜️ — O Som do Axé</title>

  <link rel="stylesheet" href="/assets/css/spotycumba.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>

<body class="spotycumba-body">
  <section id="spotycumba" class="section spotycumba-section">
    <div class="container">
      <h2 class="spotycumba-title">🎶 Spotycumba — O Som do Axé</h2>
      <p class="spotycumba-desc">Deixe o axé vibrar. Cada ponto é um chamado.</p>

      <div class="spotycumba-player" data-spotycumba-player>
        <div class="aura"></div>
        <img id="track-cover" class="spotycumba-cover" src="<?php echo htmlspecialchars($tracks[0]['cover']); ?>">
        <div class="track-details">
          <h3 id="track-title"><?php echo htmlspecialchars($tracks[0]['title']); ?></h3>
          <p id="track-artist"><?php echo htmlspecialchars($tracks[0]['artist']); ?></p>
        </div>
        <audio id="audio-player" src="<?php echo htmlspecialchars($tracks[0]['src']); ?>"></audio>

        <div class="controls">
          <button id="prev"><i class="fas fa-step-backward"></i></button>
          <button id="play"><i class="fas fa-play"></i></button>
          <button id="next"><i class="fas fa-step-forward"></i></button>
        </div>

        <div class="progress-time">
          <span id="current-time">0:00</span>
          <span id="total-time">0:00</span>
        </div>
        <div class="progress-container" id="progress-container">
          <div id="progress-bar"></div>
        </div>
      </div>

      <div class="tracklist">
        <?php foreach ($tracks as $index => $t): ?>
          <div class="track-card" data-index="<?php echo $index; ?>">
            <img src="<?php echo htmlspecialchars($t['cover']); ?>" alt="<?php echo htmlspecialchars($t['title']); ?>">
            <div class="track-card-info">
              <h4><?php echo htmlspecialchars($t['title']); ?></h4>
              <p><?php echo htmlspecialchars($t['artist']); ?></p>
            </div>
            <div class="track-card-play"><i class="fas fa-play"></i></div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <script>
    window.SpotycumbaPlaylist = <?php echo $tracksJson; ?>;
  </script>
  <script src="/assets/js/spotycumba.js"></script>
</body>
</html>
