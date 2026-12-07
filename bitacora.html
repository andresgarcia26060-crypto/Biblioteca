<?php
include("conexion.php");

// Eliminar acción
if (isset($_GET['delete'])) {
  $id = intval($_GET['delete']);
  $conn->query("DELETE FROM bitacora WHERE id = $id");
}

// Registrar acción manual en bitácora
if ($_SERVER["REQUEST_METHOD"] === "POST" && !isset($_GET['delete'])) {
  $accion = $_POST["accion"] ?? null;
  if ($accion) {
    $stmt = $conn->prepare("INSERT INTO bitacora (accion, fecha) VALUES (?, NOW())");
    $stmt->bind_param("s", $accion);
    $stmt->execute();
    $stmt->close();
  }
}

// Obtener registros
$registros = $conn->query("SELECT id, accion, fecha FROM bitacora ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>📝 Bitácora de acciones</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <style>
    :root {
      --bg1:#3b2f2f; --bg2:#5a3e36; --bg3:#7b4f3f; --bg4:#a56c4c;
      --text:#2c1810; --primary:#8b5e3c; --accent:#d4a373;
      --card:#fffaf3;
    }
    body.dark {
      --bg1:#2a2323; --bg2:#3a2d29; --bg3:#4a3732; --bg4:#654536;
      --text:#f5f3f0; --primary:#a97142; --accent:#c9975d;
      --card:#1f1f1f;
    }
    body {
      margin:0; font-family:'Segoe UI',sans-serif; color:var(--text);
      background: linear-gradient(135deg, var(--bg1), var(--bg2), var(--bg3), var(--bg4));
      background-size: 400% 400%;
      animation: fondoElegante 28s ease infinite;
      transition: background 0.8s ease, color 0.8s ease;
    }
    @keyframes fondoElegante {
      0% {background-position:0% 50%;}
      50% {background-position:100% 50%;}
      100% {background-position:0% 50%;}
    }
    header {
      background:var(--primary); color:white; padding:1rem;
      text-align:center; box-shadow:0 4px 12px rgba(0,0,0,.25);
    }
    h1 { margin:0; font-size:1.9rem; }
    .toggle-btn {
      position:fixed; top:1rem; right:1rem;
      background:var(--accent); color:#2c1810; border:none;
      padding:.55rem 1rem; border-radius:.6rem; cursor:pointer;
      font-weight:700; box-shadow:0 4px 10px rgba(0,0,0,.2); z-index:10;
    }
    .toggle-btn:hover { background:#b08968; }
    .volver {
      display:block; margin:1rem auto; width:max-content;
      background:var(--accent); color:#2c1810; text-decoration:none;
      padding:.5rem 1rem; border-radius:.5rem; font-weight:bold;
      box-shadow:0 4px 8px rgba(0,0,0,.2);
    }
    .volver:hover { background:#b08968; }
    form {
      width:90%; max-width:700px; margin:2rem auto;
      background:var(--card); padding:1rem 2rem; border-radius:1rem;
      box-shadow:0 4px 12px rgba(0,0,0,.2);
    }
    form h2 { margin-top:0; color:var(--primary); }
    label { display:block; margin-top:1rem; font-weight:bold; }
    input[type="text"] {
      width:100%; padding:.6rem .8rem; margin-top:.3rem;
      border:1px solid #ccc; border-radius:.5rem;
      background:var(--card); color:var(--text); font-size:1rem;
    }
    input:focus {
      border-color:var(--accent);
      box-shadow:0 0 0 3px rgba(212,163,115,0.3);
      outline:none;
    }
    button {
      margin-top:1.5rem; padding:.6rem 1.2rem;
      background:var(--accent); color:#2c1810; border:none;
      border-radius:.5rem; font-weight:bold; cursor:pointer;
    }
    button:hover { background:#b08968; }
    table {
      width:95%; margin:2rem auto; border-collapse:collapse;
      background:var(--card); box-shadow:0 4px 12px rgba(0,0,0,.2);
      border-radius:.5rem; overflow:hidden;
    }
    th, td {
      padding:.7rem 1rem; border-bottom:1px solid #ddd;
      text-align:left;
    }
    th {
      background:var(--accent); color:#2c1810;
      font-weight:bold;
    }
    tr:hover { background:#f5ebe0; }
    .delete-btn {
      color:#a00; font-weight:bold; text-decoration:none;
    }
    .delete-btn:hover {
      color:#fff; background:#a00; padding:.3rem .6rem;
      border-radius:.4rem;
    }
  </style>
</head>
<body>
  <header><h1>📝 Bitácora de acciones</h1></header>
  <button class="toggle-btn" id="themeToggle">🌗 Toggle</button>
  <a class="volver" href="index.php">← Volver al menú</a>

  <!-- Formulario para registrar acción manual -->
  <form method="POST">
    <h2>➕ Registrar nueva acción</h2>
    <label>Descripción de la acción</label>
    <input type="text" name="accion" required placeholder="Ej. Acceso al módulo de reportes">
    <button type="submit">Guardar en bitácora</button>
  </form>

  <!-- Tabla de acciones -->
  <table>
    <tr><th>ID</th><th>Acción</th><th>Fecha</th><th>Acciones</th></tr>
    <?php while($row = $registros->fetch_assoc()): ?>
      <tr>
        <td><?= $row['id'] ?></td>
        <td><?= htmlspecialchars($row['accion']) ?></td>
        <td><?= $row['fecha'] ?></td>
        <td><a class="delete-btn" href="bitacora.php?delete=<?= $row['id'] ?>" onclick="return confirm('¿Eliminar esta acción?')">🗑️ Eliminar</a></td>
      </tr>
    <?php endwhile; ?>
  </table>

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


