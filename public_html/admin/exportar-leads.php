<?php
require_once __DIR__ . '/auth.php';

/**
 * =========================================================
 *  PAINEL DE LEADS — COVIL DO PAI HIAGO ⚜️
 *  (Versão segura com login + logout + exportação)
 * =========================================================
 */

$arquivo = __DIR__ . '/../data/leads.csv';

if (!file_exists($arquivo)) {
    die("<p style='color:red;'>❌ Arquivo leads.csv não encontrado.</p>");
}

$handle = fopen($arquivo, 'r');
if (!$handle) {
    die("<p style='color:red;'>❌ Erro ao abrir o arquivo CSV.</p>");
}

// Cabeçalhos
$cabecalhos = fgetcsv($handle, 0, ',');

// Armazena leads únicos
$leadsUnicos = [];
while (($dados = fgetcsv($handle, 0, ',')) !== false) {
    $lead = array_combine($cabecalhos, $dados);
    $whatsapp = preg_replace('/\D/', '', $lead['whatsapp']); // limpa tudo que não é número

    if (!isset($leadsUnicos[$whatsapp])) {
        $leadsUnicos[$whatsapp] = $lead;
    }
}
fclose($handle);

// Exportação CSV limpa
if (isset($_GET['export'])) {
    $arquivoLimpo = __DIR__ . '/../data/leads_unicos.csv';
    $f = fopen($arquivoLimpo, 'w');
    fputcsv($f, $cabecalhos);
    foreach ($leadsUnicos as $lead) {
        fputcsv($f, $lead);
    }
    fclose($f);
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="leads_unicos.csv"');
    readfile($arquivoLimpo);
    unlink($arquivoLimpo);
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Painel de Leads — Covil do Pai Hiago ⚜️</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #0a0a0a;
            color: #eee;
            margin: 0;
            padding: 30px;
        }
        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        h1 {
            color: #f5c542;
            margin: 0;
        }
        .logout-btn {
            background: #a00;
            color: #fff;
            border: none;
            padding: 10px 18px;
            border-radius: 6px;
            font-weight: bold;
            text-decoration: none;
        }
        .logout-btn:hover { background: #d00; }
        .sub {
            color: #bbb;
            margin-bottom: 10px;
        }
        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }
        .search-box input {
            background: #111;
            border: 1px solid #333;
            color: #eee;
            padding: 8px 12px;
            border-radius: 6px;
            width: 240px;
        }
        .export-btn {
            background: #f5c542;
            color: #000;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
        }
        .export-btn:hover { background: #ffdb70; }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            padding: 10px;
            border: 1px solid #333;
            text-align: left;
        }
        th {
            background: #222;
            color: #f5c542;
            cursor: pointer;
        }
        tr:nth-child(even) { background: #141414; }
        tr:hover { background: #1f1f1f; }
        #leadCount {
            color: #f5c542;
            font-weight: bold;
        }
    </style>
</head>
<body>

<header>
    <h1>📋 Leads — Covil do Pai Hiago ⚜️</h1>
    <a href="logout.php" class="logout-btn">Sair</a>
</header>

<p class="sub">Total de leads únicos: <span id="leadCount"><?= count($leadsUnicos) ?></span></p>

<div class="top-bar">
    <div class="search-box">
        <input type="text" id="searchInput" placeholder="🔍 Buscar por nome, e-mail ou WhatsApp...">
    </div>
    <a href="?export=1" class="export-btn">⬇️ Exportar CSV Limpo</a>
</div>

<table id="leadTable">
    <thead>
        <tr>
            <?php foreach ($cabecalhos as $coluna): ?>
                <th onclick="sortTable(this)"><?= htmlspecialchars(ucfirst($coluna)) ?> ⬍</th>
            <?php endforeach; ?>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($leadsUnicos as $lead): ?>
            <tr>
                <?php foreach ($lead as $valor): ?>
                    <td><?= htmlspecialchars($valor) ?></td>
                <?php endforeach; ?>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<script>
/* =========================================================
   🔍 FILTRO DE BUSCA
========================================================= */
document.getElementById('searchInput').addEventListener('keyup', function() {
    const filtro = this.value.toLowerCase();
    const linhas = document.querySelectorAll('#leadTable tbody tr');

    linhas.forEach(tr => {
        const texto = tr.innerText.toLowerCase();
        tr.style.display = texto.includes(filtro) ? '' : 'none';
    });

    atualizarContagem();
});

/* =========================================================
   🔢 CONTADOR DE LEADS VISÍVEIS
========================================================= */
function atualizarContagem() {
    const visiveis = [...document.querySelectorAll('#leadTable tbody tr')]
        .filter(tr => tr.style.display !== 'none').length;
    document.getElementById('leadCount').textContent = visiveis;
}

/* =========================================================
   ↕️ ORDENAÇÃO DAS COLUNAS
========================================================= */
let ordemAsc = true;

function sortTable(th) {
    const tabela = document.getElementById('leadTable');
    const indice = Array.from(th.parentNode.children).indexOf(th);
    const linhas = Array.from(tabela.tBodies[0].rows);

    linhas.sort((a, b) => {
        const A = a.cells[indice].innerText.toLowerCase();
        const B = b.cells[indice].innerText.toLowerCase();
        return ordemAsc ? A.localeCompare(B) : B.localeCompare(A);
    });

    ordemAsc = !ordemAsc;
    linhas.forEach(tr => tabela.tBodies[0].appendChild(tr));
}
</script>

</body>
</html>
