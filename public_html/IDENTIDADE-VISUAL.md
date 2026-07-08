# ⚜️ Guia de Identidade Visual — Tata/Pai Hiago

> Guia de referência rápida para manter o mínimo de identidade visual consistente
> entre o site principal (Covil do Pai Hiago) e qualquer landing page nova
> (ex: curso de ervas, alobaça, afoshé, etc).
>
> Fonte de verdade: `assets/css/main.css`, `components.css`, `navbar.css` do projeto Covil V4.

---

## 1. Paleta de Cores

Sempre declare essas variáveis no `:root` do novo projeto — não redefina os valores à mão espalhados pelo CSS.

```css
:root {
    /* Base */
    --preto: #080808;
    --preto-quente: #0d0a05;
    --branco: #f0f0f0;
    --cinza: #b4b4b4;

    /* Dourado — cor de identidade principal */
    --dourado: #d4af37;
    --ouro: #d4af37;
    --ouro-claro: #f6e27a;
    --ouro-escuro: #9a7c1f;

    /* Tons creme (uso pontual em seções claras) */
    --creme: #ede8d8;
    --creme-escuro: #bfb49a;

    /* Acentos (uso esporádico, não como cor base) */
    --vermelho: #a00;
    --royal: #4169E1;

    /* Cards / UI */
    --card-bg: rgba(255, 255, 255, .025);
    --card-borda: rgba(212, 175, 55, .15);
    --radius: 18px;
    --shadow: 0 8px 24px rgba(212, 175, 55, .2);
}
```

**Regra de uso:**
- Fundo sempre preto/escuro (`--preto`), nunca branco puro.
- Dourado é a cor de destaque — títulos-chave, CTAs, ícones de prova social, bordas de cards em foco.
- Vermelho ritual e azul royal são **acentos raros**, não cores de botão ou fundo.

---

## 2. Tipografia

Quatro famílias, cada uma com um papel fixo — não misture o uso.

| Família | Uso | Variável |
|---|---|---|
| **Cinzel** | Títulos (`h1`, `h2`, `h3`) — força ritualística | `--font-display` |
| **Cormorant Garamond** | Corpo de texto, parágrafos, subtítulos — tom editorial/místico | `--font-serif` |
| **Barlow Condensed** | Labels, tags, botões, badges — compacto e direto | `--font-cond` |
| **Montserrat** | Fallback de UI / herança (usar só se necessário) | `--font-sans` |

Import no `<head>`:
```html
<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;700;900&family=Cinzel+Decorative:wght@400;700&family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400;1,600&family=Barlow+Condensed:wght@300;400;500;600;700&family=Montserrat:wght@300;400;600;700&display=swap" rel="stylesheet">
```

```css
--font-display: 'Cinzel', serif;
--font-serif: 'Cormorant Garamond', serif;
--font-sans: 'Montserrat', sans-serif;
--font-cond: 'Barlow Condensed', sans-serif;
```

---

## 3. Botões

Três variantes fixas — **reuse as classes**, não crie um `.btn-erva` novo do zero.

### `.btn-covil` — CTA principal (ação primária: comprar, entrar)
```css
.btn-covil {
    display: inline-block;
    background: linear-gradient(90deg, #d4af37, #f6e27a);
    color: #000;
    font-weight: 700;
    border-radius: 8px;
    padding: 1rem 2rem;
    box-shadow: 0 0 20px rgba(212, 175, 55, 0.25);
    animation: pulseGold 3.5s infinite ease-in-out;
}
```

### `.btn-ghost` — CTA secundário (ação de menor prioridade)
```css
.btn-ghost {
    background: transparent;
    border: 2px solid #d4af37;
    color: var(--branco);
    border-radius: 8px;
    padding: 1rem 2rem;
}
```

### `.btn-whats-covil` — Contato via WhatsApp
```css
.btn-whats-covil {
    background: #25d366;
    color: #fff;
    border-radius: 8px;
    padding: 18px 35px;
    text-transform: uppercase;
}
```

> Se o novo projeto precisa de um botão que não existe aqui, derive de `.btn-covil` ou `.btn-ghost` — não invente uma paleta nova de botão.

---

## 4. Cards e Componentes

```css
.card {
    background: linear-gradient(160deg, rgba(255,255,255,.03) 0%, rgba(212,175,55,.02) 100%);
    border: 1px solid var(--card-borda);
    border-radius: var(--radius); /* 18px */
    padding: 1.4rem;
    box-shadow: 0 4px 24px rgba(0,0,0,.4), inset 0 1px 0 rgba(212,175,55,.08);
}
```

**Tags/badges** (`.tag`, `.badge-alunos`, `.support-badge`): pill format, borda dourada fina, fonte `Barlow Condensed`, letter-spacing 1px.

**Marcador de lista ritualística** (`.bullets li::before`): usa o glifo `✧` (`\2727`) em dourado em vez de bullet padrão.

---

## 5. Efeitos e Sensação

Esses efeitos são a "assinatura" visual do Tata — presentes em praticamente todo elemento de destaque:

- **Glow dourado**: `box-shadow` com `rgba(212, 175, 55, x)` em botões, cards no hover, badges.
- **Pulso suave** (`@keyframes pulseGold` / `glowPulseFlutuante`): CTAs "respiram" com uma animação de 3–4s, nunca abrupta.
- **Shimmer no hover**: brilho diagonal atravessando botões principais (`.btn-covil::before` + `@keyframes shine`).
- **Overlay escuro em imagens de hero**: gradiente `rgba(0,0,0,0.3)` → `rgba(0,0,0,0.95)` de cima para baixo, para garantir legibilidade do texto sobre fotos.
- **Fundo "vivo"**: gradiente radial dourado sutil vindo do topo sobre o preto de fundo (não um preto chapado).

```css
body {
    background-color: var(--preto);
    background-image:
        radial-gradient(ellipse 140% 60% at 50% -8%, rgba(212,175,55,0.09) 0%, transparent 55%),
        radial-gradient(ellipse 70% 35% at 50% 102%, rgba(212,175,55,0.05) 0%, transparent 40%);
    background-attachment: fixed;
}
```

---

## 6. Layout Base

```css
.container { width: min(1140px, 92vw); margin-inline: auto; }
.section   { padding: 4.5rem 0; }
```

- Largura máxima de conteúdo: **1140px**.
- Espaçamento vertical entre seções: **4.5rem** (desktop).
- Grid de duas colunas padrão: `1.1fr .9fr` (texto levemente maior que mídia), colapsa para 1 coluna abaixo de 900px.

---

## 7. Navbar

Reaproveitar a estrutura de `navbar.php` / `navbar.css`:
- Header fixo no topo (`position: fixed`), fundo preto com leve gradiente e borda inferior dourada pulsante.
- Logo + nome à esquerda, links à direita, CTA dourado (`.btn-acesso`) sempre visível.
- Abaixo de 980px: colapsa em menu hambúrguer com painel fullwidth.
- Dropdowns (ex: submenu de "Cursos"): ver padrão já implementado — `position: relative` no item pai, painel com `opacity`/`transform` no desktop e `max-height` no mobile.

---

## 8. Checklist rápido para um projeto novo (ex: Curso de Ervas)

- [ ] Copiar bloco de variáveis `:root` do item 1 para o `main.css` do novo projeto
- [ ] Importar as 4 fontes (Cinzel, Cormorant Garamond, Barlow Condensed, Montserrat)
- [ ] Usar `--preto` como fundo base, nunca branco
- [ ] CTA principal = `.btn-covil` (ou variante com o gradiente dourado); CTA secundário = `.btn-ghost`
- [ ] Cards com `border-radius: 18px` e borda dourada translúcida (`rgba(212,175,55,.15)`)
- [ ] Títulos em Cinzel, corpo em Cormorant Garamond, labels/tags em Barlow Condensed
- [ ] Manter o glow dourado sutil em elementos de destaque — não usar sombras coloridas fora da paleta
- [ ] Navbar seguindo o mesmo padrão fixo + hambúrguer mobile
- [ ] Nomear o produto/curso claramente, mas manter o "selo" visual do Covil/Tata reconhecível (dourado + preto + tipografia ritual)

---

## O que **não** fazer

- Não usar cores fora da paleta como cor de destaque principal (ex: verde, roxo, laranja vibrante) — exceto o verde do WhatsApp, que já é padrão reconhecido.
- Não usar fontes sans-serif genéricas (Arial, Roboto, Inter) para títulos — quebra a identidade ritualística.
- Não usar fundo branco ou claro como base da página.
- Não criar um novo padrão de botão do zero — derivar de `.btn-covil` / `.btn-ghost`.
- Não remover os efeitos de glow/pulso dos CTAs — é parte da assinatura visual da marca.

---

> ⚜️ Guia mantido junto ao projeto Covil V4 — atualizar sempre que `main.css`/`components.css` mudarem tokens de cor, fonte ou botão.
