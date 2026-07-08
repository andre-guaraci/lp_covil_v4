# LP_Hiago_Salles_DEZ_25
#  Covil do Pai Hiago — V4 Modular (Light Copy Edition)

**Versão:** 4.0  
**Autor:** Projeto Covil do Pai Hiago   
**Estilo:** Identidade Ritualística do Covil  
**Servidor:** Hostinger (Apache + PHP 8+)

---

## 📖 Visão Geral

O **Covil V4** é uma versão completamente **modular, escalável e otimizada** do site oficial do Covil do Pai Hiago.  
Construída sobre PHP puro, a estrutura foi pensada para manter **velocidade, clareza e facilidade de manutenção**, sem abrir mão da estética ritualística e premium da marca.

Cada seção da página principal é um **componente independente**, podendo ser incluído, removido ou reordenado sem quebrar o site.

---

## 🧱 Estrutura de Pastas

```
/public_html
│
├── assets/
│   ├── css/
│   │   ├── main.css
│   │   ├── components.css
│   │   ├── animations.css
│   │   └── planos.css
│   ├── js/
│   │   ├── main.js
│   │   └── swiper-init.js
│   ├── img/
│   └── fonts/
│
├── includes/
│   ├── header.php
│   ├── navbar.php
│   ├── footer.php
│   └── sections/
│       ├── hero.php
│       ├── vsl.php
│       ├── sobre-covil.php
│       ├── para-quem.php
│       ├── planos.php
│       ├── prova-social.php
│       ├── garantia.php
│       ├── faq.php
│       └── ultima-chamada.php
│
├── helpers/
│   ├── env_loader.php
│   ├── utils.php
│   ├── mailer.php
│   └── logger.php
│
├── config/
│   └── config.php
│
├── data/
│   ├── leads.csv
│   └── system.log
│
├── pages/
│   ├── contato.php
│   ├── brinde-sucesso.php
│   └── vsl-conversao.php
│
├── .env
├── .htaccess
├── index.php
└── README.md
```

---

## ⚙️ Arquivo Principal – `index.php`

O `index.php` atua como **controlador orquestrador**.  
Ele apenas carrega os helpers e inclui as seções modulares em ordem:

```php
include $sectionsPath . '/hero.php';
include $sectionsPath . '/vsl.php';
include $sectionsPath . '/sobre-covil.php';
include $sectionsPath . '/para-quem.php';
include $sectionsPath . '/planos.php';
include $sectionsPath . '/prova-social.php';
include $sectionsPath . '/garantia.php';
include $sectionsPath . '/faq.php';
include $sectionsPath . '/ultima-chamada.php';
```

> ✅ Cada seção pode ser comentada, removida ou reordenada livremente.


---

## 🔮 Seções Modulares

| Arquivo | Finalidade | Identificador |
|----------|-------------|----------------|
| `hero.php` | Headline e CTA principal | `#hero` |
| `vsl.php` | Vídeo de vendas (VSL) + explicação do Covil | `#vsl` |
| `sobre-covil.php` | Propósito e origem espiritual | `#sobre` |
| `para-quem.php` | Público ideal e transformação | `#para-quem` |
| `planos.php` | Planos Mensal e Anual (Hotmart) | `#planos` |
| `prova-social.php` | Depoimentos e resultados | `#prova` |
| `garantia.php` | Garantia e reforço de confiança | `#garantia` |
| `faq.php` | Dúvidas frequentes | `#faq` |
| `ultima-chamada.php` | CTA final e urgência leve | `#final` |

---

## 🧰 Helpers

| Arquivo | Função |
|----------|--------|
| `env_loader.php` | Carrega variáveis do `.env` de forma segura |
| `utils.php` | Funções auxiliares genéricas |
| `mailer.php` | Integração com PHPMailer para formulários |
| `logger.php` | Registro de logs e leads no `/data` |

> Todos os logs e registros de leads ficam armazenados em `/data` e protegidos via `.htaccess`.

---

## 💅 Estilo Visual

**Cores principais:**
- Preto `#000000`
- Dourado `#d4af37`
- Vermelho Ritual `#a00`
- Azul Royal `#4169E1`

**Fontes:**
- Headings: *Cinzel*, *Playfair Display*
- Corpo: *Montserrat*

**Efeitos:**
- Transições *fade-in*
- Sombras e *glow* dourado
- Overlays de fumaça ritualística

---

## 🧩 Como criar uma nova seção

1. Crie um novo arquivo em `/includes/sections/`, ex: `bonus.php`
2. Estruture com `<section id="bonus">...</section>`
3. Adicione o `include` correspondente em `index.php`
4. Use classes padrão (`section`, `container`, `card`, `btn-covil`)

---

## 🧱 CSS e JS

- Todos os estilos base e animações estão em `/assets/css/`
- Scripts customizados e inicializações em `/assets/js/`
- O carrossel usa **Swiper.js** (com inicialização em `swiper-init.js`)

---

## 🚀 Deploy na Hostinger

1. Envie apenas o conteúdo da pasta `public_html/`
2. Verifique permissões de `/data` (leitura e escrita)
3. Proteja `.env` e `/data` com `.htaccess`:
   ```apache
   <FilesMatch "^\.env$|\.log$|\.csv$">
     Require all denied
   </FilesMatch>
   ```
4. Teste os checkouts e o envio de e-mails

---

## 🧠 Boas Práticas

- Use `getenv()` para todas as credenciais e links
- Comente sempre o início e fim das seções
- Mantenha logs limpos (roteiro semanal de limpeza)
- Prefira duplicar seções em vez de sobrescrever código em produção
- Nomeie commits no GitHub com padrão:  
  `feat: nova seção bonus` / `fix: ajuste de CTA no hero`

---

## ✨ Créditos e Espiritualidade

> “Aqui não é sobre fazer por fazer.  
> É sobre entender, respeitar e praticar com fundamento.”  
> — *Pai Hiago Salles*

---

> ⚜️ Uma criação **V7M** — Onde a tecnologia encontra o fundamento.