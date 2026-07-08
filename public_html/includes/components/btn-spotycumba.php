<!-- =========================================================
     BOTÃO SPOTYCUMBA — COM SELO “EM BREVE”
========================================================= -->
<div class="spotycumba-launcher">
  <button id="open-spotycumba" class="btn-spotycumba" disabled>
    🎶 Spotycumba
    <span class="soon-badge">Em breve</span>
  </button>
</div>

<script>
document.getElementById('open-spotycumba').addEventListener('click', function() {
  // Por enquanto, só mostra um aviso visual
  const btn = this;
  btn.classList.add('pulse');
  alert('⚜️ O Spotycumba será lançado em breve com pontos gravados por Pai Hiago Salles.');
});
</script>

<style>
.spotycumba-launcher {
  display: flex;
  justify-content: center;
  margin: 40px 0;
}

.btn-spotycumba {
  position: relative;
  background: linear-gradient(90deg, #ffd700, #b8860b);
  color: #000;
  font-weight: 600;
  padding: 14px 34px;
  border: none;
  border-radius: 30px;
  cursor: not-allowed;
  font-size: 1.1rem;
  transition: all 0.3s ease;
  box-shadow: 0 0 14px rgba(255,215,0,0.6);
  display: inline-flex;
  align-items: center;
  gap: 10px;
  pointer-events: auto;
}

.btn-spotycumba .soon-badge {
  background: rgba(0, 0, 0, 0.9);
  color: #ffd700;
  font-size: 0.7rem;
  text-transform: uppercase;
  padding: 3px 8px;
  border-radius: 10px;
  position: absolute;
  top: -8px;
  right: -15px;
  box-shadow: 0 0 6px rgba(255,215,0,0.5);
  border: 1px solid rgba(255,215,0,0.3);
}

.btn-spotycumba.pulse {
  animation: glowPulse 1.5s ease-in-out;
}

@keyframes glowPulse {
  0%, 100% { box-shadow: 0 0 14px rgba(255,215,0,0.6); transform: scale(1); }
  50% { box-shadow: 0 0 28px rgba(255,215,0,0.9); transform: scale(1.05); }
}
</style>
