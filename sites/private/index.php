<?php
// Página PRIVADA - protegida pelo Cloudflare Access (Zero Trust)
// O Cloudflare injeta esses headers automaticamente após autenticação
$userEmail  = $_SERVER['HTTP_CF_ACCESS_AUTHENTICATED_USER_EMAIL'] ?? null;
$serverTime = date('d/m/Y H:i:s');
$clientIP   = $_SERVER['HTTP_CF_CONNECTING_IP'] ?? $_SERVER['REMOTE_ADDR'] ?? 'desconhecido';
$rayId      = $_SERVER['HTTP_CF_RAY'] ?? 'não disponível (fora da Cloudflare?)';
$country    = $_SERVER['HTTP_CF_IPCOUNTRY'] ?? 'não disponível';

// Camada extra opcional: se o header de autenticação não existir,
// bloqueia o acesso direto (útil para testar sem o proxy da Cloudflare também)
$blocked = empty($userEmail);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Página Privada - Teste Zero Trust</title>
<style>
    * { margin: 0; padding: 0; box-sizing: border-box; }

    body {
        font-family: 'Segoe UI', Arial, sans-serif;
        background: linear-gradient(135deg, #742a2a, #c53030);
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }

    body.granted {
        background: linear-gradient(135deg, #22543d, #38a169);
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
        color: #fff;
        padding: 6px 16px;
        border-radius: 999px;
        font-size: 13px;
        font-weight: 600;
        letter-spacing: 0.5px;
        margin-bottom: 20px;
    }

    .badge.denied  { background: #c53030; }
    .badge.granted { background: #2f855a; }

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
        width: 45%;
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
<body class="<?= $blocked ? '' : 'granted' ?>">
    <div class="card">
        <?php if ($blocked): ?>
            <span class="badge denied">SEM AUTENTICAÇÃO CF ACCESS</span>
            <h1>🔒 Página Privada</h1>
            <p class="subtitle">
                Nenhum header <code>Cf-Access-Authenticated-User-Email</code> foi encontrado.
                Isso indica que a requisição não passou pelo Cloudflare Access,
                ou a política de autenticação ainda não foi aplicada.
            </p>
        <?php else: ?>
            <span class="badge granted">ACESSO AUTORIZADO</span>
            <h1>🔓 Página Privada</h1>
            <p class="subtitle">Autenticado com sucesso via Cloudflare Zero Trust.</p>
        <?php endif; ?>

        <table>
            <tr><td>E-mail autenticado (Cf-Access)</td><td><?= $userEmail ? htmlspecialchars($userEmail) : '— não presente —' ?></td></tr>
            <tr><td>Horário do servidor</td><td><?= htmlspecialchars($serverTime) ?></td></tr>
            <tr><td>Seu IP (CF-Connecting-IP)</td><td><?= htmlspecialchars($clientIP) ?></td></tr>
            <tr><td>Cf-Ray</td><td><?= htmlspecialchars($rayId) ?></td></tr>
            <tr><td>País (Cf-IPCountry)</td><td><?= htmlspecialchars($country) ?></td></tr>
        </table>

        <p class="footer-note">
            Esta página deve estar protegida por uma política de Access no painel Zero Trust.
        </p>
    </div>
</body>
</html>
