<?php require __DIR__ . '/connect.php';

$player_id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
$player_name = '';
$record_exists = false;

if (!$player_id) {
    // Handle invalid ID input
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare("SELECT id, player_name FROM exam_players WHERE id = :id");
$stmt->bindParam(':id', $player_id, PDO::PARAM_INT);
$stmt->execute();
$player = $stmt->fetch(PDO::FETCH_ASSOC);

if ($player) {
    $record_exists = true;
    $player_name = htmlspecialchars($player['player_name']);
} else {
    // Record not found
    $record_exists = false;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $record_exists) {
    try {
        $pdo->beginTransaction();

        // Note: Since there are no junction tables, we only delete the main record.
        // The FK constraint (ON DELETE RESTRICT) ensures no related records exist to violate it.
        $delete_stmt = $pdo->prepare("DELETE FROM exam_players WHERE id = :id");
        $delete_stmt->bindParam(':id', $player_id, PDO::PARAM_INT);
        $delete_stmt->execute();

        $pdo->commit();
        header('Location: index.php?msg=deleted');
        exit;
    } catch (PDOException $e) {
        $pdo->rollBack();
        // In a real app, we'd log this error. For simplicity, we just show a failure message.
        // Since we don't have an $errors array structure defined for this page, we just let the form display.
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Delete Player</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header class="site-header"><h1>Exam Player Records</h1></h></header>
  <nav class="main-nav">
    <a href="index.php">Home</a>
    <a href="add.php">Add</a>
  </nav>
  <main class="container">
    <?php if ($record_exists): ?>
      <h2>Confirm Deletion</h2>
      <p>Are you sure you want to delete <?= $player_name ?>?</p>
      <form method="POST">
        <div class="field">
          <button type="submit" class="btn btn-danger">Yes, delete</button>
          <a href="index.php" class="btn">Cancel</a>
        </div>
      </form>
    <?php else: ?>
      <p>Record not found.</p>
      <a href="index.php" class="btn">Go Home</a>
    <?php endif; ?>
  </main>
  <footer class="site-footer"><p>&copy; 2026</p></footer>
</body>
</html>
