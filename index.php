<?php require __DIR__ . '/connect.php';

$msg = $_GET['msg'] ?? '';
$message_map = [
    'added' => 'Record successfully added.',
    'updated' => 'Record successfully updated.',
    'deleted' => 'Record successfully deleted.'
];
$display_message = $message_map[$msg] ?? null;

// Fetch all players joined with city name
$stmt = $pdo->query("SELECT p.id, p.player_name, p.age, c.city_name FROM exam_players p JOIN exam_city c ON p.city_id = c.id ORDER BY p.id");
$players = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Player Records</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header class="site-header"><h1>Exam Player Records</h1></header>
  <nav class="main-nav">
    <a href="index.php">Home</a>
    <a href="add.php">Add</a>
  </nav>
  <main class="container">
    <?php if ($display_message): ?>
      <p class="message"><?= htmlspecialchars($display_message) ?></p>
    <?php endif; ?>

    <h2>Player List</h2>

    <?php if (count($players) > 0): ?>
      <table class="data">
        <thead>
          <tr>
            <th>ID</th>
            <th>Player Name</th>
            <th>Age</th>
            <th>City</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($players as $player): ?>
            <tr>
              <td><?= htmlspecialchars($player['id']) ?></td>
              <td><?= htmlspecialchars($player['player_name']) ?></td>
              <td><?= htmlspecialchars($player['age']) ?></td>
              <td><?= htmlspecialchars($player['city_name']) ?></td>
              <td>
                <a href="edit.php?id=<?= htmlspecialchars($player['id']) ?>" class="btn">Edit</a>
                <a href="delete.php?id=<?= htmlspecialchars($player['id']) ?>" class="btn btn-danger">Delete</a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php else: ?>
      <p>No records found.</p>
    <?php endif; ?>
  </main>
  <footer class="site-footer"><p>&copy; Ganesh Fullstack Exam </p></footer>
</body>
</html>
