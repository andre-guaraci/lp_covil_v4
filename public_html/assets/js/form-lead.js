// =========================================================
// FORM-LEAD.JS — Covil do Pai Hiago ⚜️
// =========================================================
// 🔹 Gera lista completa de DDIs automaticamente
// 🔹 Envia formulário via Fetch API
// =========================================================

document.addEventListener("DOMContentLoaded", () => {
  const form = document.getElementById("leadForm");
  const feedback = document.getElementById("form-feedback");
  const ddiSelect = document.getElementById("ddi");

  // =========================================================
  // 🔹 Lista completa de países e DDIs (fonte simplificada)
  // =========================================================
  const countries = [
    { name: "Brasil", code: "+55", flag: "🇧🇷" },
    { name: "Portugal", code: "+351", flag: "🇵🇹" },
    { name: "Angola", code: "+244", flag: "🇦🇴" },
    { name: "Estados Unidos", code: "+1", flag: "🇺🇸" },
    { name: "Reino Unido", code: "+44", flag: "🇬🇧" },
    { name: "Espanha", code: "+34", flag: "🇪🇸" },
    { name: "França", code: "+33", flag: "🇫🇷" },
    { name: "Itália", code: "+39", flag: "🇮🇹" },
    { name: "Alemanha", code: "+49", flag: "🇩🇪" },
    { name: "Japão", code: "+81", flag: "🇯🇵" },
    { name: "Coreia do Sul", code: "+82", flag: "🇰🇷" },
    { name: "Canadá", code: "+1", flag: "🇨🇦" },
    { name: "Argentina", code: "+54", flag: "🇦🇷" },
    { name: "Uruguai", code: "+598", flag: "🇺🇾" },
    { name: "Chile", code: "+56", flag: "🇨🇱" },
    { name: "México", code: "+52", flag: "🇲🇽" },
    { name: "Moçambique", code: "+258", flag: "🇲🇿" },
    { name: "Cabo Verde", code: "+238", flag: "🇨🇻" },
    { name: "Guiné-Bissau", code: "+245", flag: "🇬🇼" },
    { name: "Luxemburgo", code: "+352", flag: "🇱🇺" },
    { name: "Suíça", code: "+41", flag: "🇨🇭" },
    { name: "Bélgica", code: "+32", flag: "🇧🇪" },
    { name: "África do Sul", code: "+27", flag: "🇿🇦" },
    { name: "Israel", code: "+972", flag: "🇮🇱" },
    { name: "Emirados Árabes Unidos", code: "+971", flag: "🇦🇪" },
    { name: "Índia", code: "+91", flag: "🇮🇳" },
    { name: "China", code: "+86", flag: "🇨🇳" },
    { name: "Rússia", code: "+7", flag: "🇷🇺" },
    { name: "Austrália", code: "+61", flag: "🇦🇺" },
    { name: "Nova Zelândia", code: "+64", flag: "🇳🇿" },
    { name: "Paraguai", code: "+595", flag: "🇵🇾" },
    { name: "Peru", code: "+51", flag: "🇵🇪" },
    { name: "Colômbia", code: "+57", flag: "🇨🇴" },
  ];

  // =========================================================
  // 🔹 Popula o <select> automaticamente
  // =========================================================
  countries.forEach((country) => {
    const option = document.createElement("option");
    option.value = country.code;
    option.textContent = `${country.flag} ${country.name} (${country.code})`;
    if (country.code === "+55") option.selected = true;
    ddiSelect.appendChild(option);
  });

  // =========================================================
  // 🔹 Envio do formulário
  // =========================================================
  form.addEventListener("submit", async (e) => {
    e.preventDefault();

    const formData = new FormData(form);
    const ddi = formData.get("ddi") || "+55";
    const whatsapp = formData.get("whatsapp") || "";
    formData.set("whatsapp", `${ddi} ${whatsapp.trim()}`);

    feedback.classList.remove("success", "error");
    feedback.textContent = "Enviando...";
    feedback.classList.remove("hidden");

    try {
      const res = await fetch(form.action, { method: "POST", body: formData });
      const data = await res.json();

      if (data.success) {
        feedback.textContent = "✅ Cadastro realizado com sucesso! O e-book foi enviado para o seu email 📘";
        feedback.classList.add("success");
        form.reset();
        ddiSelect.value = "+55";
      } else {
        feedback.textContent = "❌ Ocorreu um erro. Tente novamente.";
        feedback.classList.add("error");
      }
    } catch (err) {
      feedback.textContent = "❌ Falha na conexão. Verifique sua internet.";
      feedback.classList.add("error");
    }
  });
});
