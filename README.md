# Cloudflare Zero Trust — Laboratório de Testes

Projeto de laboratório para testar o **Cloudflare Zero Trust** (Tunnel + Access) publicando dois sites de teste, um **público** e um **privado com autenticação**, hospedados localmente via **XAMPP**, além de acesso remoto (RDP) à máquina de testes.

## 🎯 Objetivo

- Publicar um site interno na internet **sem expor diretamente o servidor** (sem abrir portas no roteador).
- Proteger um segundo site com **autenticação obrigatória** via Cloudflare Access.
- Servir os dois sites **a partir do mesmo servidor/IP**, diferenciando por hostname.
- Testar acesso remoto (RDP) à máquina, também via Cloudflare Access — sem VPN tradicional.

## 📁 Estrutura do repositório

```
cloudflare-zero-trust-lab/
├── sites/
│   ├── public/
│   │   └── index.php      → Página pública, sem autenticação
│   └── private/
│       └── index.php      → Página privada, protegida pelo Cloudflare Access
└── apache/
    └── httpd-vhosts.conf.example   → Exemplo de config de Virtual Hosts do Apache
```

## 🧩 Como funciona

O Cloudflare Tunnel identifica qual site deve ser servido **pelo hostname** da requisição, não pela pasta. Por isso, os dois sites são diferenciados no Apache usando **Virtual Hosts**: cada hostname (`publico.seu-dominio.com` e `privado.seu-dominio.com`) aponta para uma pasta diferente (`sites/public` e `sites/private`), mesmo estando ambos atrás do mesmo túnel e do mesmo IP.

### `sites/public/index.php`
Página de acesso livre. Exibe informações de diagnóstico (não sensíveis) da requisição:
- Horário do servidor
- IP do visitante (`Cf-Connecting-IP`)
- `Cf-Ray` e `Cf-IPCountry` (headers padrão da Cloudflare)

### `sites/private/index.php`
Página protegida por uma **Access Application** no Cloudflare Zero Trust. Lê o header `Cf-Access-Authenticated-User-Email`, injetado automaticamente pela Cloudflare após o login — se o header não existir, exibe um aviso de acesso não autenticado.

### `apache/httpd-vhosts.conf.example`
Exemplo de configuração de Virtual Hosts para o Apache do XAMPP. Direciona cada hostname para sua respectiva pasta dentro de `htdocs/`.

## 🚀 Como usar

1. Copie `sites/public` e `sites/private` para dentro de `xampp/htdocs/`.
2. Copie o conteúdo de `apache/httpd-vhosts.conf.example` para `xampp/apache/conf/extra/httpd-vhosts.conf`, substituindo `seu-dominio.com` pelo seu domínio real configurado na Cloudflare.
3. Reinicie o Apache pelo XAMPP Control Panel.
4. Configure o **Cloudflare Tunnel** apontando para `http://SEU_IP_LOCAL:80` (sem caminho/subpasta).
5. Publique as rotas de hostname (`publico.` e `privado.`) no Tunnel.
6. Crie uma **Access Application** (tipo *Self-hosted*) para o hostname privado, com uma política de login (ex: Allow por e-mail).

## ⚠️ Observações

- Este é um projeto de **laboratório/estudo**, não recomendado para produção sem revisão de segurança adicional.
- Substitua `seu-dominio.com` pelo domínio real que você configurou na Cloudflare antes de usar.
- O Apache do XAMPP **não inicia automaticamente** após reiniciar o Windows — configure-o como serviço (XAMPP Control Panel > Config > Service and Port Settings) se for usar continuamente.

## 🛠️ Stack utilizada

- Windows + XAMPP (Apache/PHP)
- Cloudflare Tunnel (`cloudflared`)
- Cloudflare Access (Zero Trust)
- DNS gerenciado pela Cloudflare

## 🖼️ Imagens

<img width="886" height="472" alt="image" src="https://github.com/user-attachments/assets/d8c50b7a-0b15-49c2-bc3f-054ee252f31c" />
