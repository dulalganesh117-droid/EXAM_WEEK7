<?php require __DIR__ . '/connect.php';

$errors = [];
$data = [
    'player_name' => '',
    'age' => '',
    'city_id' => ''
];
$cities = [];

$stmt_cities = $pdo->query("SELECT id, city_name FROM exam_city ORDER BY city_name");
$cities = $stmt_cities->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Trim and collect data
    $data['player_name'] = trim($_POST['player_name'] ?? '');
    $data['age'] = trim($_POST['age'] ?? '');
    $data['city_id'] = trim($_POST['city_id'] ?? '');

    // Validation
    if (empty($data['player_name'])) {
        $errors['player_name'] = 'Player Name is required.';
    } elseif (strlen($data['player_name']) > 150) {
        $errors['player_name'] = 'Player Name cannot exceed 150 characters.';
    }

    if (empty($data['age'])) {
        $errors['age'] = 'Age is required.';
    } elseif (!is_numeric($data['age']) || intval($data['age']) <= 0) {
        $errors['age'] = 'Age must be a valid positive number.';
    }

    if (empty($data['city_id'])) {
        $errors['city_id'] = 'City selection is required.';
    } else {
        $city_id_int = filter_var($data['city_id'], FILTER_VALIDATE_INT);
        if ($city_id_int === false) {
            $errors['city_id'] = 'City ID must be a valid number.';
        } else {
            $stmt_check = $pdo->prepare("SELECT id FROM exam_city WHERE id = :city_id");
            $stmt_check->execute([':city_id' => $city_id_int]);
            if ($stmt_check->rowCount() === 0) {
                $errors['city_id'] = 'The selected city does not exist.';
            }
        }
    }

    if (empty($errors)) {
        try {
            $stmt_insert = $pdo->prepare("INSERT INTO exam_players (player_name, age, city_id) VALUES (:name, :age, :city_id)");
            $stmt_insert->execute([
                ':name' => $data['player_name'],
                ':age' => intval($data['age']),
                ':city_id' => intval($data['city_id'])
            ]);
            header('Location: index.php?msg=added');
            exit;
        } catch (PDOException $e) {
            $errors['general'] = 'Database error: Could not add record.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add Player Record</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header class="site-header"><h1>Exam Player Records</h1></header>
  <nav class="main-nav">
    <a href="index.php">Home</a>
    <a href="add.php">Add</a>
  </nav>
  <main class="container">
    <h2>Add New Player</h2>

    <?php if (!empty($errors)): ?>
      <ul class="errors">
        <?php foreach ($errors as $error): ?>
          <li><?= htmlspecialchars($error) ?></li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>

    <form method="POST">
      <div class="field">
        <label for="player_name">Player_Name:</label>
        <input type="text" id="player_name" name="player_name" value="<?= htmlspecialchars($data['player_name']) ?>" required>
      </div>

      <div class="field">
        <label for="age">Age:</label>
        <input type="number" id="age" name="age" value="<?= htmlspecialchars($data['age']) ?>" required>
      </div>

      <div class="field">
        <label for="city_id">City:</label>
        <select id="city_id" name="city_id" required>
          <option value="">-- Select City --</option>
          <?php foreach ($cities as $city): ?>
            <option value="<?= htmlspecialchars($city['id']) ?>"
              <?= ($data['city_id'] == $city['id']) ? 'selected' : '' ?>>
              <?= htmlspecialchars($city['city_name']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <button type="submit" class="btn">Add Record</button>
      <a href="index.php" class="btn">Cancel</a>
    </form>
  </main>
  <footer class="site-footer"><p>&copy; 2026</p></footer>
</body>
</html>
