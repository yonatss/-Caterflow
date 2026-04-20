<?php

declare(strict_types=1);

require_once __DIR__ . '/auth.php';

if (is_logged_in()) {
    header('Location: dashboard.php');
    exit;
}

$error = $_SESSION['login_error'] ?? null;
unset($_SESSION['login_error']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - Caterflow</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
<style>
  * { box-sizing: border-box; margin: 0; padding: 0; }

  :root {
    --ink: #ecf2ff;
    --ink-soft: #b9c8e6;
    --line: rgba(132, 164, 218, 0.28);
    --panel: rgba(14, 21, 38, 0.86);
    --panel-2: rgba(20, 31, 54, 0.86);
    --accent: #69a1ff;
    --accent-strong: #3f7ef1;
    --danger: #ffb4bd;
    --danger-bg: rgba(209, 63, 84, 0.2);
  }

  body {
    font-family: 'Manrope', sans-serif;
    background:
      radial-gradient(900px 500px at -10% -10%, rgba(99, 139, 228, 0.25), transparent 70%),
      radial-gradient(700px 520px at 115% 110%, rgba(77, 106, 180, 0.3), transparent 72%),
      linear-gradient(140deg, #050913 0%, #0c1426 45%, #071224 100%);
    color: var(--ink);
    min-height: 100vh;
    display: grid;
    place-items: center;
    padding: 26px;
  }

  body::before {
    content: '';
    position: fixed;
    inset: 0;
    pointer-events: none;
    opacity: 0.2;
    background-image:
      linear-gradient(rgba(255, 255, 255, 0.06) 1px, transparent 1px),
      linear-gradient(90deg, rgba(255, 255, 255, 0.06) 1px, transparent 1px);
    background-size: 34px 34px;
  }

  .card {
    position: relative;
    width: 100%;
    max-width: 470px;
    border: 1px solid var(--line);
    background: linear-gradient(160deg, var(--panel), var(--panel-2));
    border-radius: 20px;
    padding: 30px;
    box-shadow: 0 34px 80px rgba(4, 9, 22, 0.6);
    backdrop-filter: blur(10px);
    overflow: hidden;
  }

  .card::before {
    content: '';
    position: absolute;
    left: 0;
    right: 0;
    top: 0;
    height: 3px;
    background: linear-gradient(90deg, transparent, var(--accent), transparent);
  }

  .brand-head {
    display: flex;
    align-items: center;
    gap: 14px;
    margin-bottom: 8px;
  }

  .brand-icon {
    width: 48px;
    height: 48px;
    border-radius: 14px;
    border: 1px solid rgba(146, 182, 244, 0.36);
    background: linear-gradient(140deg, rgba(72, 122, 221, 0.5), rgba(55, 86, 150, 0.38));
    display: grid;
    place-items: center;
    box-shadow: inset 0 0 0 1px rgba(200, 219, 255, 0.08), 0 10px 28px rgba(40, 72, 138, 0.34);
  }

  .brand-icon svg {
    width: 24px;
    height: 24px;
    color: #e8f1ff;
  }

  .brand-eyebrow {
    display: block;
    font-size: 11px;
    color: #9eb6e4;
    text-transform: uppercase;
    letter-spacing: 1.4px;
    margin-bottom: 4px;
    font-weight: 700;
  }

  h1 {
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: clamp(1.8rem, 4vw, 2.2rem);
    margin-bottom: 0;
    color: #f5f8ff;
    letter-spacing: 0.3px;
  }

  .intro {
    color: var(--ink-soft);
    margin-bottom: 18px;
    line-height: 1.5;
    font-size: 14px;
  }

  .field {
    margin-bottom: 14px;
  }

  .input-shell {
    position: relative;
  }

  .input-glyph {
    position: absolute;
    left: 12px;
    top: 50%;
    width: 18px;
    height: 18px;
    color: #89a5d9;
    transform: translateY(-50%);
    pointer-events: none;
    transition: color 0.2s ease, transform 0.2s ease;
  }

  .input-shell:focus-within .input-glyph {
    color: #bfd5ff;
    transform: translateY(-50%) scale(1.05);
  }

  label {
    display: block;
    font-size: 11px;
    margin-bottom: 6px;
    color: var(--ink-soft);
    text-transform: uppercase;
    letter-spacing: 1.4px;
    font-weight: 600;
  }

  input {
    width: 100%;
    padding: 12px 13px 12px 40px;
    margin-bottom: 0;
    border: 1px solid rgba(141, 174, 230, 0.33);
    background: rgba(8, 14, 28, 0.72);
    color: #f5f8ff;
    border-radius: 10px;
    font-size: 14px;
    transition: border-color 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
  }

  input:focus {
    outline: none;
    border-color: #9ec0ff;
    background: rgba(9, 16, 32, 0.94);
    box-shadow: 0 0 0 3px rgba(82, 132, 239, 0.2);
  }

  input::placeholder {
    color: #8ea6d0;
  }

  button {
    width: 100%;
    padding: 12px;
    border: 1px solid var(--accent-strong);
    background: linear-gradient(120deg, #5d95ff, var(--accent-strong));
    color: #f7fbff;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1.2px;
    border-radius: 10px;
    cursor: pointer;
    transition: transform 0.16s ease, filter 0.2s ease, box-shadow 0.2s ease;
  }

  button:hover {
    filter: brightness(1.06);
    box-shadow: 0 14px 24px rgba(56, 107, 214, 0.28);
    transform: translateY(-1px);
  }

  button:disabled,
  button.is-busy {
    opacity: 0.72;
    cursor: wait;
  }

  .error {
    background: var(--danger-bg);
    border: 1px solid rgba(255, 116, 132, 0.5);
    color: var(--danger);
    padding: 10px;
    margin-bottom: 14px;
    font-size: 13px;
    border-radius: 10px;
  }

  .hint {
    margin-top: 14px;
    font-size: 12px;
    color: #90a5ca;
    line-height: 1.5;
    border-top: 1px solid rgba(126, 154, 212, 0.25);
    padding-top: 12px;
  }

  code {
    color: #bdd4ff;
    background: rgba(108, 156, 255, 0.12);
    border: 1px solid rgba(108, 156, 255, 0.22);
    border-radius: 7px;
    padding: 1px 6px;
    font-size: 11px;
  }

  .back {
    display: inline-block;
    margin-top: 16px;
    color: #98bdff;
    text-decoration: none;
    font-size: 13px;
    transition: color 0.2s ease;
  }

  .back:hover {
    color: #bfd6ff;
  }

  @media (max-width: 540px) {
    body {
      padding: 16px;
    }

    .card {
      border-radius: 16px;
      padding: 22px;
    }

    .brand-head {
      gap: 12px;
    }

    .brand-icon {
      width: 44px;
      height: 44px;
      border-radius: 12px;
    }
  }
</style>
</head>
<body>
  <div class="card">
    <div class="brand-head">
      <div class="brand-icon" aria-hidden="true">
        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M4 7.5C4 6.12 5.12 5 6.5 5H17.5C18.88 5 20 6.12 20 7.5V16.5C20 17.88 18.88 19 17.5 19H6.5C5.12 19 4 17.88 4 16.5V7.5Z" stroke="currentColor" stroke-width="1.6"/>
          <path d="M8 10.5H16" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
          <path d="M8 14H13" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
          <circle cx="16.75" cy="14" r="1.25" fill="currentColor"/>
        </svg>
      </div>
      <div>
        <span class="brand-eyebrow">Caterflow Portal</span>
        <h1>One Login</h1>
      </div>
    </div>
    <p class="intro">Access your Caterflow workspace with your account credentials.</p>

    <?php if ($error): ?>
      <div class="error"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
    <?php endif; ?>

    <form method="post" action="authenticate.php">
      <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8'); ?>">

      <div class="field">
        <label for="email">Email</label>
        <div class="input-shell">
          <svg class="input-glyph" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <rect x="3.75" y="5.25" width="16.5" height="13.5" rx="2.4" stroke="currentColor" stroke-width="1.5"/>
            <path d="M5.5 7L12 12L18.5 7" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
          <input id="email" name="email" type="email" required autocomplete="username" placeholder="you@company.com">
        </div>
      </div>

      <div class="field">
        <label for="password">Password</label>
        <div class="input-shell">
          <svg class="input-glyph" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <path d="M8 10V8.25C8 5.9 9.9 4 12.25 4C14.6 4 16.5 5.9 16.5 8.25V10" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
            <rect x="5.25" y="10" width="14" height="10" rx="2.4" stroke="currentColor" stroke-width="1.5"/>
            <circle cx="12.25" cy="14.8" r="1.2" fill="currentColor"/>
          </svg>
          <input id="password" name="password" type="password" required autocomplete="current-password" placeholder="Enter your password">
        </div>
      </div>

      <button type="submit">Login</button>
    </form>

    <div class="hint">
      Staff demo login: <code>staff</code> or <code>staff@perpek.local</code> with password <code>staff123</code>
    </div>
    <a class="back" href="index.php">Back to Home</a>
  </div>
  <script>
    (function () {
      var form = document.querySelector('form[action="authenticate.php"]');
      if (!form) return;

      form.addEventListener('submit', function (event) {
        if (form.dataset.submitting === '1') {
          event.preventDefault();
          return;
        }

        if (!form.checkValidity()) return;

        form.dataset.submitting = '1';
        var submitButton = form.querySelector('button[type="submit"], input[type="submit"]');
        if (!submitButton) return;

        if (submitButton.tagName === 'BUTTON') {
          submitButton.textContent = 'Logging in...';
        } else {
          submitButton.value = 'Logging in...';
        }

        submitButton.disabled = true;
        submitButton.classList.add('is-busy');
      });
    })();
  </script>
</body>
</html>
