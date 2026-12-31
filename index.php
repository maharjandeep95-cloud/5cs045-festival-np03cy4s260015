<?php
require "connect.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $stmt = $pdo->prepare("INSERT INTO exam_festivals(festival_name, days, city_id ) VALUES (?, ?, ?)");
    $stmt->execute([$_POST["festival_name"], $_POST["days"], $_POST["city_id"]]);
    header("Location: index.php");
    exit;
}

$festivals = $pdo->query("SELECT * FROM exam_festivals")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Festivals</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Festivals</h1>

    <form method="post" action="index.php">
        <input type="text" name="festival_name" placeholder="festival_name" required>
        <input type="number" name="days" placeholder="days" required>
        <input type="number" name="city_id" placeholder="city_id" required>
        <button type="submit">Add</button>
    </form>
        <div class="cards">
        <?php foreach ($festivals as $festivals): ?>
            <div class="card">
                <p>Days: <?= htmlspecialchars($festivals["days"]) ?></p>
                <p>City ID: <?= htmlspecialchars($festivals["city_id"]) ?></p>
            </div>
            <table>
                <tr>
                   <th>festival_name</th>
                       <th>days</th>
                          <th>city_name</th>
                      </tr>
                      <tr>
                 <td>Dashain</td>
                 <td>10</td>
                 <td>Kathmandu</td>
                      </tr>
               <tr>
                    <td>Tihar</td>
                    <td>6</td>
                   <td>Pokhara</td>
               </tr>
               <tr>
                    <td>Holi</td>
                    <td>2</td>
                    <td>Chitwan</td>
              </tr>
              <tr>
                   <td>Chhath</td>
                   <td>2</td>
                   <td>Dharan</td>
              </tr>
               <tr>
                   <td>Kukur Tihar</td>
                    <td>1</td>
                   <td>Butwal</td>
              </tr>
            </table>
        <?php endforeach; ?>
    </div>
</body>
</html>






















