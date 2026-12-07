<?php
include("conexion.php");

// Mensajes de estado simples (opcional)
$mensaje = "";

// Devolver préstamo (suma existencia y elimina registro)
if (isset($_GET['return'])) {
  $id = intval($_GET['return']);

  // Obtener el libro asociado
  $res = $conn->query("SELECT id_libro FROM Prestamos WHERE id_prestamo = $id");
  if ($res && $row = $res->fetch_assoc()) {
    $id_libro = intval($row['id_libro']);
    // Sumar existencia
    $conn->query("UPDATE libros SET cantidad_existencia = cantidad_existencia + 1 WHERE id_libro = $id_libro");
  }

  // Eliminar préstamo
  $conn->query("DELETE FROM Prestamos WHERE id_prestamo = $id");

  // Bitácora
  $conn->query("INSERT INTO bitacora (accion, fecha) VALUES ('Préstamo devuelto: ID $id', NOW())");

  $mensaje = "Préstamo devuelto correctamente.";
}

// Eliminar préstamo (sin modificar existencia)
if (isset($_GET['delete'])) {
  $id = intval($_GET['delete']);
  $conn->query("DELETE FROM Prestamos WHERE id_prestamo = $id");
  // Bitácora
  $conn->query("INSERT INTO bitacora (accion, fecha) VALUES ('Préstamo eliminado: ID $id', NOW())");
  $mensaje = "Préstamo eliminado.";
}

// Editar préstamo (actualizar)
if (isset($_POST['edit_id'])) {
  $id_prestamo      = intval($_POST['edit_id']);
  $id_libro         = intval($_POST["id_libro"]);
  $fecha_prestamo   = $_POST["fecha_prestamo"];
  $fecha_devolucion = $_POST["fecha_devolucion"];

  $stmt = $conn->prepare("UPDATE Prestamos SET id_libro=?, fecha_prestamo=?, fecha_devolucion=? WHERE id_prestamo=?");
  $stmt->bind_param("issi", $id_libro, $fecha_prestamo, $fecha_devolucion, $id_prestamo);
  $stmt->execute();
  $stmt->close();

  // Bitácora
  $accion = "Préstamo editado: ID $id_prestamo (Libro $id_libro, de $fecha_prestamo a $fecha_devolucion)";
  $conn->query("INSERT INTO bitacora (accion, fecha) VALUES ('$accion', NOW())");

  $mensaje = "Préstamo actualizado.";
}

// Registrar préstamo nuevo (resta existencia si hay stock)
if ($_SERVER["REQUEST_METHOD"] === "POST" && !isset($_POST['edit_id']) && !isset($_GET['delete']) && !isset($_GET['return'])) {
  $id_libro = intval($_POST["id_libro"]);
  $fecha_prestamo = $_POST["fecha_prestamo"];
  $fecha_devolucion = $_POST["fecha_devolucion"];

  // Verificar existencia disponible
  $stockRes = $conn->query("SELECT cantidad_existencia FROM libros WHERE id_libro = $id_libro");
  $puedePrestar = false;
  if ($stockRes && $st = $stockRes->fetch_assoc()) {
    $puedePrestar = intval($st['cantidad_existencia']) > 0;
  }

  if ($puedePrestar) {
    // Insertar préstamo
    $stmt = $conn->prepare("INSERT INTO Prestamos (id_libro, fecha_prestamo, fecha_devolucion) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $id_libro, $fecha_prestamo, $fecha_devolucion);
    $stmt->execute();
    $stmt->close();

    // Restar existencia
    $conn->query("UPDATE libros SET cantidad_existencia = cantidad_existencia - 1 WHERE id_libro = $id_libro");

    // Bitácora
    $accion = "Préstamo registrado: Libro ID $id_libro (de $fecha_prestamo a $fecha_devolucion)";
    $conn->query("INSERT INTO bitacora (accion, fecha) VALUES ('$accion', NOW())");

    $mensaje = "Préstamo registrado y existencia actualizada.";
  } else {
    $mensaje = "No hay existencia disponible para este libro.";
  }
}

// Datos para selects y tabla
$libros = $conn->query("SELECT id_libro, titulo FROM libros");

$prestamos = $conn->query("SELECT p.id_prestamo, p.id_libro, p.fecha_prestamo, p.fecha_devolucion, l.titulo, l.autor 
FROM Prestamos p
LEFT JOIN libros l ON p.id_libro=l.id_libro
ORDER BY p.id_prestamo DESC");

// Si se está editando, obtener datos del préstamo
$editData = null;
if (isset($_GET['edit'])) {
  $id = intval($_GET['edit']);
  $editData = $conn->query("SELECT * FROM Prestamos WHERE id_prestamo=$id")->fetch_assoc();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>📦 Gestión de Préstamos</title>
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
    .msg {
      width:90%; max-width:700px; margin:1rem auto 0;
      background:var(--card); border-left:4px solid var(--accent);
      padding:.7rem 1rem; border-radius:.6rem; color:var(--text);
      box-shadow:0 3px 8px rgba(0,0,0,.15);
    }
    form {
      width:90%; max-width:700px; margin:1rem auto 2rem;
      background:var(--card); padding:1rem 2rem; border-radius:1rem;
      box-shadow:0 4px 12px rgba(0,0,0,.2);
    }
    form h2 { margin-top:0; color:var(--primary); }
    label { display:block; margin-top:1rem; font-weight:bold; }
    input[type="date"], select {
      width:100%; padding:.6rem .8rem; margin-top:.3rem;
      border:1px solid #ccc; border-radius:.5rem;
      background:var(--card); color:var(--text); font-size:1rem;
    }
    input:focus, select:focus {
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
    .delete-btn, .edit-btn, .return-btn {
      font-weight:bold; text-decoration:none; margin-right:.4rem;
    }
    .delete-btn { color:#a00; }
    .delete-btn:hover { color:#fff; background:#a00; padding:.3rem .6rem; border-radius:.4rem; }
    .edit-btn { color:#064; }
    .edit-btn:hover { color:#fff; background:#064; padding:.3rem .6rem; border-radius:.4rem; }
    .return-btn { color:#704; }
    .return-btn:hover { color:#fff; background:#704; padding:.3rem .6rem; border-radius:.4rem; }
  </style>
</head>
<body>
  <header><h1>📦 Gestión de Préstamos</h1></header>
  <button class="toggle-btn" id="themeToggle">🌗 Toggle</button>
  <a class="volver" href="index.php">← Volver al menú</a>

  <?php if (!empty($mensaje)): ?>
    <div class="msg"><?= htmlspecialchars($mensaje) ?></div>
  <?php endif; ?>

  <!-- Formulario -->
  <form method="POST">
    <h2><?= $editData ? "✏️ Editar préstamo" : "➕ Registrar nuevo préstamo" ?></h2>
    <?php if ($editData): ?>
      <input type="hidden" name="edit_id" value="<?= $editData['id_prestamo'] ?>">
    <?php endif; ?>
    <label>Libro</label>
    <select name="id_libro" required>
      <option value="">Selecciona un libro</option>
      <?php
      $libros->data_seek(0);
      while($libro = $libros->fetch_assoc()): ?>
        <option value="<?= $libro['id_libro'] ?>" <?= ($editData && $editData['id_libro']==$libro['id_libro']) ? 'selected' : '' ?>>
          <?= $libro['id_libro'] ?> — <?= htmlspecialchars($libro['titulo']) ?>
        </option>
      <?php endwhile; ?>
    </select>
    <label>Fecha préstamo</label>
    <input type="date" name="fecha_prestamo" value="<?= $editData['fecha_prestamo'] ?? '' ?>" required>
    <label>Fecha devolución</label>
    <input type="date" name="fecha_devolucion" value="<?= $editData['fecha_devolucion'] ?? '' ?>" required>
    <button type="submit"><?= $editData ? "Actualizar" : "Registrar" ?></button>
  </form>

  <!-- Tabla -->
  <table>
    <tr>
      <th>ID</th><th>ID Libro</th><th>Título</th><th>Autor</th><th>Fecha préstamo</th><th>Fecha devolución</th><th>Acciones</th>
    </tr>
    <?php while($row = $prestamos->fetch_assoc()): ?>
      <tr>
        <td><?= $row['id_prestamo'] ?></td>
        <td><?= $row['id_libro'] ?></td>
        <td><?= htmlspecialchars($row['titulo']) ?></td>
        <td><?= htmlspecialchars($row['autor']) ?></td>
        <td><?= $row['fecha_prestamo'] ?></td>
        <td><?= $row['fecha_devolucion'] ?></td>
        <td>
          <a class="return-btn" href="prestamos.php?return=<?= $row['id_prestamo'] ?>" onclick="return confirm('¿Marcar como devuelto este préstamo?')">✅ Devolver</a>
          <a class="edit-btn" href="prestamos.php?edit=<?= $row['id_prestamo'] ?>">✏️ Editar</a>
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


