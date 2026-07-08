// ============================================================
// SPOTYCUMBA — Player Controller
// Lógica do player, troca de faixa, barra de progresso, etc.
// ============================================================

document.addEventListener("DOMContentLoaded", () => {
  // playlist veio do PHP (window.SpotycumbaPlaylist)
  const playlist = window.SpotycumbaPlaylist || [];

  // pega elementos principais
  const audio = document.getElementById("audio-player");
  const playBtn = document.getElementById("play");
  const prevBtn = document.getElementById("prev");
  const nextBtn = document.getElementById("next");

  const coverEl = document.getElementById("track-cover");
  const titleEl = document.getElementById("track-title");
  const artistEl = document.getElementById("track-artist");

  const progressBar = document.getElementById("progress-bar");
  const progressContainer = document.getElementById("progress-container");
  const currentTimeEl = document.getElementById("current-time");
  const totalTimeEl = document.getElementById("total-time");

  const trackCards = document.querySelectorAll(".track-card");

  // estado
  let currentTrack = 0;
  let isPlaying = false;

  // formata segundos -> M:SS
  function formatTime(sec) {
    if (isNaN(sec)) return "0:00";
    const totalSeconds = Math.floor(sec);
    const minutes = Math.floor(totalSeconds / 60);
    const seconds = totalSeconds % 60;
    const padded = seconds < 10 ? "0" + seconds : seconds;
    return `${minutes}:${padded}`;
  }

  // carrega faixa atual nos elementos
  function loadTrack(index) {
    const track = playlist[index];
    if (!track) return;

    currentTrack = index;

    audio.src = track.src;
    coverEl.src = track.cover;
    titleEl.textContent = track.title;
    artistEl.textContent = track.artist;

    // marcar ativo na lista
    trackCards.forEach(card => card.classList.remove("active"));
    const activeCard = document.querySelector(`.track-card[data-index="${index}"]`);
    if (activeCard) {
      activeCard.classList.add("active");
    }

    // reset barra
    progressBar.style.width = "0%";
    currentTimeEl.textContent = "0:00";
    totalTimeEl.textContent = "0:00";
  }

  // toca / pausa
  function togglePlay() {
    if (!isPlaying) {
      audio.play();
    } else {
      audio.pause();
    }
  }

  // atualizar ícone do botão play
  function updatePlayIcon() {
    if (isPlaying) {
      playBtn.innerHTML = '<i class="fas fa-pause"></i>';
    } else {
      playBtn.innerHTML = '<i class="fas fa-play"></i>';
    }
  }

  // próxima faixa
  function nextTrack() {
    const nextIndex = (currentTrack + 1) % playlist.length;
    loadTrack(nextIndex);
    if (isPlaying) audio.play();
  }

  // faixa anterior
  function prevTrack() {
    const prevIndex = (currentTrack - 1 + playlist.length) % playlist.length;
    loadTrack(prevIndex);
    if (isPlaying) audio.play();
  }

  // clique na lista de faixas
  trackCards.forEach(card => {
    card.addEventListener("click", () => {
      const idx = parseInt(card.getAttribute("data-index"), 10);
      loadTrack(idx);
      audio.play();
    });
  });

  // eventos do áudio
  audio.addEventListener("play", () => {
    isPlaying = true;
    updatePlayIcon();
  });

  audio.addEventListener("pause", () => {
    isPlaying = false;
    updatePlayIcon();
  });

  audio.addEventListener("ended", () => {
    nextTrack();
  });

  audio.addEventListener("loadedmetadata", () => {
    totalTimeEl.textContent = formatTime(audio.duration);
  });

  // atualizar barra de progresso
  audio.addEventListener("timeupdate", () => {
    const progress = (audio.currentTime / audio.duration) * 100;
    progressBar.style.width = `${progress}%`;
    currentTimeEl.textContent = formatTime(audio.currentTime);
  });

  // permitir clicar na barra para avançar
  progressContainer.addEventListener("click", e => {
    const rect = progressContainer.getBoundingClientRect();
    const clickX = e.clientX - rect.left;
    const ratio = clickX / rect.width;
    audio.currentTime = ratio * audio.duration;
  });

  // botões
  playBtn.addEventListener("click", togglePlay);
  nextBtn.addEventListener("click", nextTrack);
  prevBtn.addEventListener("click", prevTrack);

  // carrega a primeira faixa
  loadTrack(0);
});
