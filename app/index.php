<?php
// Libro de visitas: los mensajes se guardan en SQLite, dentro del volumen "datos"

$titulo = getenv('TITULO') ?: 'Libro de visitas';

$db = new PDO('sqlite:/var/www/datos/libro.sqlite');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$db->exec('CREATE TABLE IF NOT EXISTS mensajes (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nombre TEXT NOT NULL,
    texto TEXT NOT NULL,
    fecha TEXT NOT NULL
)');

// Datos iniciales: si la tabla está vacía, el código crea unos mensajes de ejemplo.
// Como están en el código, viajan con el repositorio.
if ((int) $db->query('SELECT COUNT(*) FROM mensajes')->fetchColumn() === 0) {
    $ejemplo = $db->prepare('INSERT INTO mensajes (nombre, texto, fecha) VALUES (?, ?, ?)');
    $ejemplo->execute(['Docker', 'Mensaje de ejemplo: lo ha creado el código al arrancar.', date('Y-m-d H:i')]);
    $ejemplo->execute(['Git', 'Otro mensaje de ejemplo: llega a cualquier equipo que clone el repositorio.', date('Y-m-d H:i')]);
}

// Nuevo mensaje
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $texto  = trim($_POST['texto'] ?? '');
    if ($nombre !== '' && $texto !== '') {
        $nuevo = $db->prepare('INSERT INTO mensajes (nombre, texto, fecha) VALUES (?, ?, ?)');
        $nuevo->execute([mb_substr($nombre, 0, 60), mb_substr($texto, 0, 500), date('Y-m-d H:i')]);
    }
    header('Location: /');   // así recargar la página no repite el mensaje
    exit;
}

$mensajes = $db->query('SELECT nombre, texto, fecha FROM mensajes ORDER BY id DESC')->fetchAll(PDO::FETCH_ASSOC);

function e(string $s): string { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($titulo) ?></title>
<style>
  body { font-family: Roboto, Arial, sans-serif; background: #F6F7FB; color: #1B1E3C; margin: 0; }
  header { background: #3F51B5; color: #fff; padding: 24px; }
  header h1 { margin: 0; font-size: 28px; }
  main { max-width: 720px; margin: 24px auto; padding: 0 16px; }
  form { background: #fff; border-top: 6px solid #00796B; border-radius: 8px; padding: 16px; margin-bottom: 24px; }
  input, textarea { width: 100%; box-sizing: border-box; padding: 8px; margin: 6px 0 12px; font: inherit; }
  button { background: #00796B; color: #fff; border: 0; border-radius: 6px; padding: 10px 18px; font: inherit; cursor: pointer; }
  .mensaje { background: #fff; border-radius: 8px; padding: 12px 16px; margin-bottom: 12px; }
  .mensaje small { color: #4A5068; }
  footer { text-align: center; color: #4A5068; padding: 24px; }
</style>
</head>
<body>
<header><h1><?= e($titulo) ?></h1></header>
<main>
  <form method="post">
    <label>Nombre <input name="nombre" maxlength="60" required></label>
    <label>Mensaje <textarea name="texto" rows="3" maxlength="500" required></textarea></label>
    <button>Firmar</button>
  </form>

  <?php foreach ($mensajes as $m): ?>
    <div class="mensaje">
      <b><?= e($m['nombre']) ?></b> <small><?= e($m['fecha']) ?></small>
      <p><?= nl2br(e($m['texto'])) ?></p>
    </div>
  <?php endforeach; ?>
</main>
<!-- Cambia TU NOMBRE por tu nombre -->
<footer>Hecho por TU NOMBRE</footer>
</body>
</html>
