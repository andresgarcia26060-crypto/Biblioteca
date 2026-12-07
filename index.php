<?php
include("conexion.php");

$total_libros     = $conn->query("SELECT COUNT(*) AS total FROM libros")->fetch_assoc()['total'];
$total_prestamos  = $conn->query("SELECT COUNT(*) AS total FROM Prestamos")->fetch_assoc()['total'];
$total_bitacora   = $conn->query("SELECT COUNT(*) AS total FROM bitacora")->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Sistema de Biblioteca</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <style>
    :root {
      --bg1:#3b2f2f; --bg2:#5a3e36; --bg3:#7b4f3f; --bg4:#a56c4c;
      --text:#2c1810; --muted:#6b4b3b;
      --primary:#8b5e3c; --accent:#d4a373;
      --card:#fffaf3; --cardLine:#e8dccb;
    }
    body.dark {
      --bg1:#2a2323; --bg2:#3a2d29; --bg3:#4a3732; --bg4:#654536;
      --text:#f5f3f0; --muted:#d9c3ae;
      --primary:#a97142; --accent:#c9975d;
      --card:#1f1f1f; --cardLine:#2a2a2a;
    }

    body {
      margin:0; font-family:'Segoe UI',sans-serif; color:var(--text);
      background: linear-gradient(135deg, var(--bg1), var(--bg2), var(--bg3), var(--bg4));
      background-size: 400% 400%;
      animation: bgShift 28s ease infinite;
      transition: background 0.8s ease, color 0.8s ease;
    }
    @keyframes bgShift {
      0% {background-position:0% 50%;}
      50% {background-position:100% 50%;}
      100% {background-position:0% 50%;}
    }

    header {
      background:var(--primary); color:white; padding:1rem;
      text-align:center; box-shadow:0 4px 12px rgba(0,0,0,.25);
    }
    header h1 { margin:0; font-size:1.9rem; letter-spacing:.3px; }

    .toggle-btn {
      position:fixed; top:1rem; right:1rem;
      background:var(--accent); color:#2c1810; border:none;
      padding:.55rem 1rem; border-radius:.6rem; cursor:pointer;
      font-weight:700; box-shadow:0 4px 10px rgba(0,0,0,.2); z-index:10;
    }
    .toggle-btn:hover { background:#b08968; }

    .nav {
      display:flex; justify-content:center; gap:2rem;
      margin:2rem auto 1rem;
    }
    .nav a {
      background:var(--accent); color:#2c1810; text-decoration:none;
      padding:.6rem 1.2rem; border-radius:.6rem; font-weight:bold;
      box-shadow:0 4px 10px rgba(0,0,0,.2);
      transition: background 0.3s ease;
    }
    .nav a:hover { background:#b08968; }

    .menu {
      display:flex; flex-wrap:wrap; justify-content:center;
      gap:2rem; margin:2rem auto; max-width:1000px; padding:0 1rem;
    }

    .card {
      background:var(--card); border:1px solid var(--cardLine);
      border-radius:1rem; width:280px; padding:1.6rem 1.4rem;
      box-shadow:0 6px 18px rgba(0,0,0,.18);
      transition: transform .25s ease, box-shadow .25s ease, background .8s ease, border-color .8s ease;
      opacity:0; transform:translateY(8px);
    }
    .card:nth-child(1) { animation: fadeInUp .5s .1s forwards; }
    .card:nth-child(2) { animation: fadeInUp .5s .25s forwards; }
    .card:nth-child(3) { animation: fadeInUp .5s .4s forwards; }
    @keyframes fadeInUp { to { opacity:1; transform:translateY(0); } }

    .card .title {
      font-weight:800; font-size:1.1rem; margin:0 0 .6rem;
      color:var(--primary); text-align:center;
    }
    .card .count {
      font-size:2rem; font-weight:900; color:var(--text);
      text-align:center; margin:.2rem 0 .8rem;
    }
  </style>
</head>
<body>
  <header><h1>Sistema de Biblioteca</h1></header>
  <button class="toggle-btn" id="themeToggle">🌗 Toggle</button>

  <div class="nav">
    <a href="libros.php">📚 Libros</a>
    <a href="prestamos.php">📄 Préstamos</a>
    <a href="bitacora.php">📑 Bitácora</a>
  </div>

  <div class="menu">
    <div class="card">
      <div class="title">Libros registrados</div>
      <div class="count"><?= htmlspecialchars($total_libros) ?></div>
    </div>
    <div class="card">
      <div class="title">Préstamos realizados</div>
      <div class="count"><?= htmlspecialchars($total_prestamos) ?></div>
    </div>
    <div class="card">
      <div class="title">Acciones en bitácora</div>
      <div class="count"><?= htmlspecialchars($total_bitacora) ?></div>
    </div>
  </div>

  <script>
    const btn = document.getElementById('themeToggle');
    const saved = localStorage.getItem('theme');
    if (saved === 'dark') document.body.classList.add('dark');

    const setBtnText = () => btn.textContent = document.body.classList.contains('dark') ? '🌙 Toggle' : '☀️ Toggle';
    setBtnText();

    btn.addEventListener('click', () => {
      document.body.classList.toggle('dark');
      localStorage.setItem('theme', document.body.classList.contains('dark') ? 'dark' : 'light');
      setBtnText();
    });
  </script>
</body>
</html>
