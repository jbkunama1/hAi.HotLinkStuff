<?php
declare(strict_types=1);
session_start();

// Zentrales Passwort aus ENV (Portainer: APP_PASSWORD)
$correctPassword = getenv('APP_PASSWORD') ?: 'hotstuff';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'] ?? '';

    if (hash_equals($correctPassword, $password)) {
        // Session-Flag setzen
        $_SESSION['hotlinkstuff_authenticated'] = true;

        // Passwort im Cookie speichern (für die Module)
        setcookie('hotlinkstuff_pw', $password, [
            'path'     => '/',
            'httponly' => false,  // JS soll das Cookie sehen können
            'secure'   => false,  // bei HTTPS auf true setzen
            'samesite' => 'Lax',
        ]);

        // Weiterleitung auf die Shell
        header('Location: /app/index.html');
        exit;
    } else {
        $error = 'Falsches Passwort.';
    }
}

// Wenn schon eingeloggt, direkt zur Shell
if (!empty($_SESSION['hotlinkstuff_authenticated'])) {
    header('Location: /app/index.html');
    exit;
}
?>
<!DOCTYPE html>
<html lang="de">
<head>
  <meta charset="UTF-8">
  <title>Login · hAI.HotLinkStuff</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <meta name="theme-color" content="#eeece5">
  <link rel="icon" href="favicon.ico" type="image/x-icon" />
  <style>
    :root{--bg:#eeece5;--text:#0b0b0b;--muted:#55554e;--field-border:rgba(11,11,11,.28);--field:rgba(255,255,255,.65);--ink:#0b0b0b;--on-ink:#f8f7f2;--danger:#b42318;--glass:rgba(255,255,255,.62);--glass-border:rgba(255,255,255,.75);--glass-shadow:0 8px 32px rgba(60,45,20,.12);--blur:blur(18px) saturate(160%);--blobs:radial-gradient(700px 500px at 8% -5%,rgba(255,176,110,.55),transparent 62%),radial-gradient(700px 520px at 100% 5%,rgba(140,185,255,.50),transparent 62%),radial-gradient(800px 600px at 55% 115%,rgba(196,160,255,.40),transparent 62%)}
    html[data-mode=dark]{--bg:#0e0e10;--text:#f2f0e8;--muted:#b4b1a6;--field-border:rgba(255,255,255,.28);--field:rgba(255,255,255,.07);--ink:#f2f0e8;--on-ink:#121210;--danger:#f2877c;--glass:rgba(34,34,32,.62);--glass-border:rgba(255,255,255,.12);--glass-shadow:0 8px 32px rgba(0,0,0,.45);--blobs:radial-gradient(700px 500px at 8% -5%,rgba(255,140,60,.28),transparent 62%),radial-gradient(700px 520px at 100% 5%,rgba(80,130,255,.26),transparent 62%),radial-gradient(800px 600px at 55% 115%,rgba(150,100,255,.22),transparent 62%)}
    @supports not ((backdrop-filter:blur(1px)) or (-webkit-backdrop-filter:blur(1px))){:root{--glass:#f8f7f2}html[data-mode=dark]{--glass:#1b1b18}}
    *{box-sizing:border-box}
    body{margin:0;min-height:100vh;min-height:100dvh;display:grid;place-items:center;padding:20px;background:var(--blobs),var(--bg);background-attachment:fixed;color:var(--text);font:16px/1.6 ui-sans-serif,system-ui,-apple-system,'Segoe UI',Roboto,'Helvetica Neue',Arial,sans-serif;-webkit-font-smoothing:antialiased}
    .card{width:min(440px,100%);display:grid;gap:18px;padding:32px 28px 26px;background:var(--glass);-webkit-backdrop-filter:var(--blur);backdrop-filter:var(--blur);border:1px solid var(--glass-border);box-shadow:var(--glass-shadow);border-radius:28px}
    .brand{display:flex;gap:14px;align-items:center}
    .brand-mark{width:52px;height:52px;border-radius:18px;display:grid;place-items:center;font-size:22px;background:var(--ink)}
    h1{margin:0;font-size:1.6rem;line-height:1.1;font-weight:600;letter-spacing:-.03em}
    p{margin:4px 0 0;color:var(--muted);font-size:.95rem}
    label{display:grid;gap:8px;font-weight:600}
    input[type=password]{width:100%;padding:13px 16px;font:inherit;border-radius:14px;border:1px solid var(--field-border);background:var(--field);color:var(--text)}
    input[type=password]::placeholder{color:var(--muted);opacity:.8}
    input:focus-visible,.btn:focus-visible{outline:2px solid var(--text);outline-offset:2px}
    .btn{width:100%;padding:12px 18px;border-radius:999px;border:0;cursor:pointer;font:inherit;font-weight:600;background:var(--ink);color:var(--on-ink);transition:opacity .15s}
    .btn:hover{opacity:.86}
    .error{color:var(--danger);font-size:.92rem;font-weight:600}
    .hint{font-size:.82rem;color:var(--muted)}
  </style>
  <script>document.documentElement.dataset.mode = localStorage.getItem('hotlinkstuff_mode') || 'light';</script>
</head>
<body>
  <form class="card" method="post" action="">
    <div class="brand">
      <div class="brand-mark">🔥🧠</div>
      <div>
        <h1>hAI.HotLinkStuff</h1>
        <p>Login für Hotlinks &amp; Prompts</p>
      </div>
    </div>
    <label>
      Passwort
      <input type="password" name="password" placeholder="Passwort" autocomplete="current-password" autofocus>
    </label>
    <?php if ($error): ?>
      <div class="error" role="alert">
        <?= htmlspecialchars($error, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
      </div>
    <?php endif; ?>
    <button class="btn" type="submit">Anmelden</button>
    <div class="hint">
      Nach erfolgreichem Login wirst du automatisch zur Oberfläche weitergeleitet.
    </div>
  </form>
</body>
</html>
