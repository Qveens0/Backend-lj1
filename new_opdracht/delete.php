<?php

session_start();
require __DIR__ . '/config/config.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1, 'max_range' => 65535]
]);

if (!$id) {
    header('Location: index.php');
    exit;
}

$dsn = "mysql:host=$dbHost;dbname=$dbName;charset=utf8mb4";
$pdo = new PDO($dsn, $dbUser, $dbPass);

$alert = 'warning';
$message = 'Deze achtbaan is niet gevonden.';
$name = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verwijder alleen na bevestiging vanuit deze sessie.
    $expectedToken = $_SESSION['delete_tokens'][$id] ?? null;
    $token = $_POST['token'] ?? '';
    if (!$expectedToken || !is_string($token) || !hash_equals($expectedToken, $token)) {
        http_response_code(403);
        $message = 'De bevestiging is verlopen. Probeer het opnieuw.';
    } else {
        unset($_SESSION['delete_tokens'][$id]);
        $statement = $pdo->prepare('DELETE FROM Rollercoaster WHERE Id = :id');
        $statement->bindValue(':id', $id, PDO::PARAM_INT);
        $statement->execute();

        if ($statement->rowCount() === 1) {
            $alert = 'success';
            $message = 'De gegevens zijn verwijderd. U wordt teruggestuurd naar de index-pagina.';
        }
    }

    header('Refresh: 3; url=index.php');
} else {
    // Toon eerst welke achtbaan wordt verwijderd.
    $statement = $pdo->prepare('SELECT RollerCoaster FROM Rollercoaster WHERE Id = :id');
    $statement->bindValue(':id', $id, PDO::PARAM_INT);
    $statement->execute();
    $name = $statement->fetchColumn();

    if ($name !== false) {
        $_SESSION['delete_tokens'][$id] ??= bin2hex(random_bytes(32));
    } else {
        http_response_code(404);
    }
}
?>
<!doctype html>
<html lang="nl">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Achtbaan verwijderen</title>
  <link rel="icon" type="image/x-icon" href="img/favicon (4).ico">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <main class="container mt-5">
    <div class="row justify-content-center">
      <div class="col-12 col-lg-10 text-center">
        <?php if (is_string($name)): ?>
          <h1 class="h3">Achtbaan verwijderen</h1>
          <p>Weet u zeker dat u <strong><?= htmlspecialchars($name) ?></strong> wilt verwijderen?</p>
          <form method="post" action="delete.php?id=<?= $id ?>">
            <input type="hidden" name="token" value="<?= $_SESSION['delete_tokens'][$id] ?>">
            <a class="btn btn-outline-secondary" href="index.php">Annuleren</a>
            <button type="submit" class="btn btn-danger">Verwijderen</button>
          </form>
        <?php else: ?>
          <div class="alert alert-<?= $alert ?>" role="alert"><?= $message ?></div>
          <?php if ($alert !== 'success'): ?>
            <a href="index.php">Terug naar het overzicht</a>
          <?php endif; ?>
        <?php endif; ?>
      </div>
    </div>
  </main>
</body>
</html>
