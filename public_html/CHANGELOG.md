# 🧾 CHANGELOG — Covil do Pai Hiago V4 Modular

> “Registrar o que foi feito é respeitar o caminho trilhado.”  
> — *Pai Hiago Salles*

Este changelog segue o padrão **Keep a Changelog** e o **versionamento semântico (SemVer)**.  
As versões são numeradas como `MAJOR.MINOR.PATCH`, refletindo o impacto de cada atualização.

---

## [4.0.0] — 2025-10-19  
### ⚜️ Rebuild Modular Base (Covil V4)
**Marco oficial da nova fundação do projeto.**

#### 🔧 Estrutura e Core
- Reescrita completa do projeto em **arquitetura modular PHP**
- Nova estrutura de pastas com `/includes/sections/`
- Sistema de includes dinâmicos no `index.php` (carregamento sequencial de seções)
- Modularização completa das seções:
  - `hero.php`
  - `vsl.php`
  - `sobre-covil.php`
  - `para-quem.php`
  - `planos.php`
  - `prova-social.php`
  - `garantia.php`
  - `faq.php`
  - `ultima-chamada.php`
- Implementação de fallback seguro para `.env` e variáveis ausentes
- Unificação dos helpers (`env_loader.php`, `utils.php`, `logger.php`, `mailer.php`)

#### 🎨 Design e Visual
- Integração completa do estilo **Light Copy Ladeirinha**
- Manutenção da identidade ritualística: preto, dourado, azul royal e vermelho ritual
- Tipografia Cinzel / Playfair Display / Montserrat
- Overlays e efeitos de fumaça cerimonial
- Botões com gradiente dourado e sombra mística

#### 💬 Conteúdo e Copywriting
- Reescrita completa da copy com foco em **transformação real e clareza**
- Inclusão da VSL com ID dinâmico via `.env`
- CTA’s múltiplos e hierarquia lógica de conversão
- Seções otimizadas para leitura e escaneabilidade

#### 🧠 Documentação
- Criação de **README.md** completo:
  - Estrutura do projeto
  - Guia de variáveis `.env`
  - Convenções de estilo e seções
  - Boas práticas de deploy e manutenção
- Criação deste **CHANGELOG.md**

---

## 🔮 Estrutura de Versões Futuras

| Versão | Planejamento | Descrição |
|--------|---------------|------------|
| 4.1.0 | Sistema de Leads | Captura automatizada + CSV + integração com e-mail marketing |
| 4.2.0 | Painel Interno | Área de administração para logs, leads e estatísticas |
| 4.3.0 | VSL Conversão | Página de vendas pós-formulário com redirecionamento automático |
| 5.0.0 | Área do Membro | Login e acesso restrito aos assinantes do Covil |

---

## 🧱 Convenções de Commits

| Tipo | Uso | Exemplo |
|------|-----|----------|
| `feat:` | Nova funcionalidade | `feat: adicionar carrossel de depoimentos` |
| `fix:` | Correção de bug | `fix: corrigir delay no fade da hero` |
| `docs:` | Documentação | `docs: atualizar README.md` |
| `style:` | Ajustes visuais ou de formatação | `style: ajustar espaçamento de cards` |
| `refactor:` | Refatoração de código | `refactor: modularizar index.php` |
| `perf:` | Melhorias de performance | `perf: otimizar carregamento do Swiper` |
| `chore:` | Tarefas gerais sem impacto direto | `chore: limpar logs de teste` |

---

## 🛠 Manutenção Recomendada

- Limpeza quinzenal dos logs em `/data/system.log`
- Backup mensal dos arquivos `.env` e `leads.csv`
- Teste manual dos formulários e checkout Hotmart após cada deploy
- Atualização trimestral das dependências JS (Swiper, etc.)

---

## ✨ Créditos

Desenvolvido com propósito e fundamento por  
> ⚜️ **V7M — Onde a tecnologia encontra o fundamento.**