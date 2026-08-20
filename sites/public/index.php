<?php
// Página PÚBLICA - sem restrição de acesso via Cloudflare Zero Trust
$serverTime = date('d/m/Y H:i:s');
$clientIP   = $_SERVER['HTTP_CF_CONNECTING_IP'] ?? $_SERVER['REMOTE_ADDR'] ?? 'desconhecido';
$rayId      = $_SERVER['HTTP_CF_RAY'] ?? 'não disponível (fora da Cloudflare?)';
$country    = $_SERVER['HTTP_CF_IPCOUNTRY'] ?? 'não disponível';
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Página Pública - Teste Zero Trust</title>
<style>
    * { margin: 0; padding: 0; box-sizing: border-box; }

    body {
        font-family: 'Segoe UI', Arial, sans-serif;
        background: linear-gradient(135deg, #2b6cb0, #4299e1);
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }

    .card {
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.25);
        max-width: 520px;
        width: 100%;
        padding: 40px;
        text-align: center;
    }

    .badge {
        display: inline-block;
        background: #38a169;
        color: #fff;
        padding: 6px 16px;
        border-radius: 999px;
        font-size: 13px;
        font-weight: 600;
        letter-spacing: 0.5px;
        margin-bottom: 20px;
    }

    h1 {
        color: #1a202c;
        font-size: 26px;
        margin-bottom: 10px;
    }

    p.subtitle {
        color: #718096;
        margin-bottom: 30px;
        font-size: 15px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
    }

    table td {
        padding: 10px 8px;
        border-bottom: 1px solid #edf2f7;
        font-size: 14px;
    }

    table td:first-child {
        color: #4a5568;
        font-weight: 600;
        width: 40%;
    }

    table td:last-child {
        color: #2d3748;
        word-break: break-all;
    }

    .footer-note {
        margin-top: 25px;
        font-size: 12px;
        color: #a0aec0;
    }
</style>
</head>
<body>
    <div class="card">
        <span class="badge">ACESSO PÚBLICO</span>
        <h1>🌐 Página Pública</h1>
        <p class="subtitle">Esta página não exige autenticação via Cloudflare Access.</p>

        <table>
            <tr><td>Horário do servidor</td><td><?= htmlspecialchars($serverTime) ?></td></tr>
            <tr><td>Seu IP (CF-Connecting-IP)</td><td><?= htmlspecialchars($clientIP) ?></td></tr>
            <tr><td>Cf-Ray</td><td><?= htmlspecialchars($rayId) ?></td></tr>
            <tr><td>País (Cf-IPCountry)</td><td><?= htmlspecialchars($country) ?></td></tr>
        </table>

        <p class="footer-note">Se você está vendo isso, o acesso público está funcionando corretamente. ✅</p>
    </div>
</body>
</html>
