<?php
include("conexion.php");

// Mensajes de estado
$mensaje = "";
$tipo_msg = "info";

// Eliminar libro
if (isset($_GET['delete'])) {
  $id = intval($_GET['delete']);
  if ($conn->query("DELETE FROM libros WHERE id_libro = $id")) {
    $mensaje = "Libro eliminado correctamente (ID $id).";
    $tipo_msg = "ok";
  } else {
    $mensaje = "Error al eliminar el libro (ID $id).";
    $tipo_msg = "error";
  }
}

// Actualizar existencia manualmente
if (isset($_POST['update_id'])) {
  $id_libro = intval($_POST['update_id']);
  $nueva_existencia = intval($_POST['nueva_existencia']);

  if ($nueva_existencia < 0) {
    $mensaje = "La existencia no puede ser negativa.";
    $tipo_msg = "error";
  } else {
    if ($conn->query("UPDATE libros SET cantidad_existencia = $nueva_existencia WHERE id_libro = $id_libro")) {
      $mensaje = "Existencia actualizada para el libro ID $id_libro: ahora $nueva_existencia.";
      $tipo_msg = "ok";
    } else {
      $mensaje = "Error al actualizar la existencia del libro ID $id_libro.";
      $tipo_msg = "error";
    }
  }
}

// Registrar nuevo libro
if ($_SERVER["REQUEST_METHOD"] === "POST" && !isset($_POST['update_id']) && !isset($_GET['delete'])) {
  $titulo       = trim($_POST["titulo"] ?? "");
  $autor        = trim($_POST["autor"] ?? "");
  $anio         = intval($_POST["anio"] ?? 0);
  $id_categoria = intval($_POST["id_categoria"] ?? 0);
  $existencia   = intval($_POST["existencia"] ?? 0);

  if ($titulo === "" || $autor === "" || $anio <= 0 || $id_categoria <= 0 || $existencia < 0) {
    $mensaje = "Revisa los campos: título, autor, año, categoría y existencia.";
    $tipo_msg = "error";
  } else {
    $stmt = $conn->prepare("INSERT INTO libros (titulo, autor, anio_publicacion, id_categoria, cantidad_existencia) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssiii", $titulo, $autor, $anio, $id_categoria, $existencia);
    if ($stmt->execute()) {
      $mensaje = "Libro registrado correctamente: \"$titulo\".";
      $tipo_msg = "ok";
    } else {
      $mensaje = "Error al registrar el libro.";
      $tipo_msg = "error";
    }
    $stmt->close();
  }
}

// Cargar categorías
$categorias = $conn->query("SELECT id_categoria, nombre FROM categorias");

// Cargar libros con nombre de categoría
$result = $conn->query("SELECT l.id_libro, l.titulo, l.autor, l.anio_publicacion, l.cantidad_existencia, c.nombre AS categoria
FROM libros l
LEFT JOIN categorias c ON l.id_categoria = c.id_categoria
ORDER BY l.id_libro DESC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>📚 Libros registrados</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <style>
    :root {
      --bg1:#3b2f2f; --bg2:#5a3e36; --bg3:#7b4f3f; --bg4:#a56c4c;
      --text:#2c1810; --muted:#6b4b3b;
      --primary:#8b5e3c; --accent:#d4a373; --accent2:#b08968;
      --card:#fffaf3; --cardLine:#e8dccb; --shadow:0 8px 22px rgba(0,0,0,.22);
      --ok:#0a7d57; --error:#a2362a;
    }
    body.dark {
      --bg1:#221c1c; --bg2:#2f2421; --bg3:#3b2c27; --bg4:#4c382f;
      --text:#f5f3f0; --muted:#d9c3ae;
      --primary:#a97142; --accent:#c9975d; --accent2:#a98266;
      --card:#1f1f1f; --cardLine:#2a2a2a; --shadow:0 8px 22px rgba(0,0,0,.35);
      --ok:#19ac7b; --error:#d15b4f;
    }
    body {
      margin:0; font-family:'Segoe UI',system-ui,-apple-system,sans-serif; color:var(--text);
      background:linear-gradient(135deg,var(--bg1),var(--bg2),var(--bg3),var(--bg4));
      background-size:400% 400%; animation:fondoElegante 28s ease infinite;
      transition:background .8s ease, color .8s ease;
    }
    @keyframes fondoElegante {
      0% {background-position:0% 50%;}
      50% {background-position:100% 50%;}
      100% {background-position:0% 50%;}
    }
    header { background:var(--primary); color:#fff; padding:1rem; text-align:center; box-shadow:var(--shadow); }
    h1 { margin:0; font-size:2rem; }
    .toggle-btn, .volver {
      display:inline-block; background:var(--accent); color:#2c1810; border:none;
      padding:.6rem 1rem; border-radius:.7rem; font-weight:700; text-decoration:none;
      box-shadow:0 4px 12px rgba(0,0,0,.22); transition:transform .15s ease, background .2s;
    }
    .toggle-btn { position:fixed; top:1rem; right:1rem; z-index:10; }
    .toggle-btn:hover, .volver:hover { background:var(--accent2); transform:translateY(-1px); }
    .volver { margin:1rem auto; }
    .card {
      width:92%; max-width:760px; margin:1.2rem auto; background:var(--card);
      padding:1.2rem 1.6rem; border-radius:1rem; box-shadow:var(--shadow);
      border:1px solid var(--cardLine);
    }
    .card h2 { margin:.2rem 0 1rem; color:var(--primary); font-size:1.3rem; }
    label { display:block; margin-top:.9rem; font-weight:600; }
    input, select {
      width:100%; padding:.65rem .85rem; margin-top:.35rem; border:1px solid var(--cardLine);
      border-radius:.6rem; background:var(--card); color:var(--text); font-size:1rem;
      transition:border-color .2s, box-shadow .2s;
    }
    input:focus, select:focus {
      border-color:var(--accent);
      box-shadow:0 0 0 3px rgba(212,163,115,.28); outline:none;
    }
    .btn {
      margin-top:1rem; padding:.55rem 1rem; border:none; border-radius:.6rem;
      font-weight:700; cursor:pointer; transition:background .2s, transform .15s;
      box-shadow:0 6px 14px rgba(0,0,0,.18);
    }
    .btn:hover { transform:translateY(-1px); }
    .btn-primary { background:var(--accent); color:#2c1810; }
    .btn-primary:hover { background:var(--accent2); }
    .btn-success { background:var(--ok); color:#fff; }
    .btn-success:hover { filter:brightness(1.05); }
    .btn-danger { background:var(--error); color:#fff; }
    .btn-danger:hover { filter:brightness(1.05); }
    table {
      width:95%; margin:1.4rem auto 2.2rem; border-collapse:separate; border-spacing:0;
      background:var(--card); border:1px solid var(--cardLine); border-radius:.8rem; overflow:hidden;
      box-shadow:var(--shadow);
    }
    th, td { padding:.8rem 1rem; border-bottom:1px solid var(--cardLine); text-align:left; }
    th { background:var(--accent); color:#2c1810; font-weight:800; }
    tr:last-child td { border-bottom:none; }
    tbody tr:hover { background:#f5ebe0; }
    .update-form { display:flex; align-items:center; gap:.5rem; }
    .update-form input[type="number"] { width:86px; text-align:center; padding:.5rem .6rem; }
    .msg {
      width:92%; max-width:760px; margin:.8rem auto 0; background:var(--card);
      border-left:4px solid var(--accent); padding:.7rem 1rem; border-radius:.7rem;
      color:var(--text); box-shadow:0 3px 10px rgba(0,0,0,.12);
    }
    .msg.ok { border-left-color:var(--ok); }
    .msg.error { border-left-color:var(--error); }
  </style>
</head>
<body>
  <header><h1>📚 Libros registrados</h1></header>
  <button class="toggle-btn" id="themeToggle">🌗 Toggle</button>
  <div style="text-align:center; margin:1rem 0;">
  <a class="volver" href="index.php">← Volver al menú</a>
</div>


  <?php if (!empty($mensaje)): ?>
    <div class="msg <?= htmlspecialchars($tipo_msg) ?>"><?= htmlspecialchars($mensaje) ?></div>
  <?php endif; ?>

  <!-- Formulario para agregar libro -->
  <form method="POST" class="card">
    <h2>➕ Registrar nuevo libro</h2>
    <label>Título</label>
    <input type="text" name="titulo" required>
    <label>Autor</label>
    <input type="text" name="autor" required>
    <label>Año de publicación</label>
    <input type="number" name="anio" required>
    <label>Categoría</label>
    <select name="id_categoria" required>
      <option value="">Selecciona una categoría</option>
      <?php while($cat = $categorias->fetch_assoc()): ?>
        <option value="<?= $cat['id_categoria'] ?>"><?= htmlspecialchars($cat['nombre']) ?></option>
      <?php endwhile; ?>
    </select>
    <label>Existencia</label>
    <input type="number" name="existencia" min="0" required>
    <button type="submit" class="btn btn-primary">Registrar libro</button>
  </form>

  <!-- Tabla de libros -->
  <table>
    <tr>
      <th>ID</th><th>Título</th><th>Autor</th><th>Año</th><th>Categoría</th><th>Existencia</th><th>Acciones</th>
    </tr>
    <?php while($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?= $row['id_libro'] ?></td>
        <td><?= htmlspecialchars($row['titulo']) ?></td>
        <td><?= htmlspecialchars($row['autor']) ?></td>
        <td><?= $row['anio_publicacion'] ?></td>
        <td><?= htmlspecialchars($row['categoria']) ?></td>
        <td>
          <form method="POST" class="update-form">
            <input type="hidden" name="update_id" value="<?= $row['id_libro'] ?>">
            <input type="number" name="nueva_existencia" value="<?= $row['cantidad_existencia'] ?>" min="0" required>
            <button type="submit" class="btn btn-success">Actualizar</button>
          </form>
        </td>
        <td>
          <a class="btn btn-danger" href="libros.php?delete=<?= $row['id_libro'] ?>" onclick="return confirm('¿Eliminar este libro?')">Eliminar</a>
        </td>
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
