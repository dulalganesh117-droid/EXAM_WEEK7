<?php require __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id === null) {
    header('Location: index.php');
    exit;
}

$player = null;
$cities = [];
$errors = [];
$posted_data = [];

$stmt = $pdo->prepare("SELECT id, player_name, age, city_id FROM exam_players WHERE id = :id");
$stmt->bindParam(':id', $id, PDO::PARAM_INT);
$stmt->execute();
$player = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$player) {
    // Record not found
    $not_found_message = "Record not found.";
}

$stmt_cities = $pdo->query("SELECT id, city_name FROM exam_city ORDER BY city_name");
$cities = $stmt_cities->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $player_name = trim($_POST['player_name'] ?? '');
    $age = trim($_POST['age'] ?? '');
    $city_id = trim($_POST['city_id'] ?? '');

    $errors = [];


    if (empty($player_name)) {
        $errors[] = "Player Name is required.";
    }
    if (!is_numeric($age) || $age <= 0) {
        $errors[] = "Valid Age is required.";
    }
    if (!is_numeric($city_id) || $city_id == '') {
        $errors[] = "City selection is required.";
    }

    if (empty($errors)) {
        $stmt_update = $pdo->prepare("UPDATE exam_players SET player_name = :name, age = :age, city_id = :city_id WHERE id = :id");
        $stmt_update->bindParam(':name', $player_name, PDO::PARAM_STR);
        $stmt_update->bindParam(':age', $age, PDO::PARAM_INT);
        $stmt_update->bindParam(':city_id', $city_id, PDO::PARAM_INT);
        $stmt_update->bindParam(':id', $id, PDO::PARAM_INT);

        if ($stmt_update->execute()) {
            header('Location: index.php?msg=updated');
            exit;
        } else {
            $errors[] = "Database update failed.";
        }
    }
    // Store posted data for redisplay on error
    $posted_data = [
        'player_name' => $player_name,
        'age' => $age,
        'city_id' => $city_id
    ];
}

if ($player) {
    $current_player_name = htmlspecialchars($player['player_name']);
    $current_age = htmlspecialchars($player['age']);
    $current_city_id = htmlspecialchars($player['city_id']);
} else {
    $current_player_name = '';
    $current_age = '';
    $current_city_id = '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Player Record</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header class="site-header"><h1>Exam Player Records</h1></h></header>
  <nav class="main-nav">
    <a href="index.php">Home</a>
    <a href="add.php">Add</a>
  </nav>
  <main class="container">
    <?php if (isset($not_found_message)): ?>
      <p class="message"><?= htmlspecialchars($not_found_message) ?></p>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
      <ul class="errors">
        <?php foreach ($errors as $error): ?>
          <li><?= htmlspecialchars($error) ?></li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>

    <h2>Edit Player (ID: <?= htmlspecialchars($id) ?>)</h2>

    <form method="POST" action="edit.php?id=<?= htmlspecialchars($id) ?>">
      <div class="field">
        <label for="player_name">Player Name:</label>
        <input type="text" id="player_name" name="player_name" value="<?= htmlspecialchars($posted_data['player_name'] ?? $current_player_name) ?>" required>
      </div>

      <div class="field">
        <label for="age">Age:</label>
        <input type="number" id="age" name="age" value="<?= htmlspecialchars($posted_data['age'] ?? $current_age) ?>" required>
      </div>

      <div class="field">
        <label for="city_id">City:</label>
        <select id="city_id" name="city_id" required>
          <option value="">-- Select City --</option>
          <?php foreach ($cities as $city): ?>
            <option value="<?= htmlspecialchars($city['id']) ?>"
              <?= ($city['id'] == $current_city_id) ? 'selected' : '' ?>>
              <?= htmlspecialchars($city['city_name']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <button type="submit" class="btn">Update Record</button>
      <a href="index.php" class="btn">Cancel</a>
    </form>
  </main>
  <footer class="site-footer"><p>&copy; 2026</p></footer>
</body>
</html>
