<!-- <?php
session_start();

// Kalau belum ada array data di session, buat dulu
if (!isset($_SESSION['heart_data'])) {
    $_SESSION['heart_data'] = [];
}

// Kalau form dikirim, tambahkan data baru
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newData = [
        'age' => $_POST['age'],
        'gender' => $_POST['gender'],
        'chest_pain' => $_POST['chest_pain'],
        'heart_rate' => $_POST['heart_rate'],
        'thalach' => $_POST['thalach']
    ];
    $_SESSION['heart_data'][] = $newData;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Heart Data Results</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f6ff;
            color: #003366;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 90%;
            max-width: 900px;
            background: #fff;
            margin: 50px auto;
            border-radius: 10px;
            padding: 20px 30px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            color: #0059b3;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }
        th, td {
            border: 1px solid #b3d1ff;
            padding: 10px;
            text-align: center;
        }
        th {
            background-color: #007bff;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f2f8ff;
        }
        .links {
            text-align: center;
            margin-top: 20px;
        }
        a {
            text-decoration: none;
            color: #007bff;
            font-weight: bold;
        }
        a:hover {
            text-decoration: underline;
        }
        .clear-btn {
            background-color: #ff4d4d;
            color: white;
            border: none;
            padding: 8px 14px;
            border-radius: 5px;
            cursor: pointer;
        }
        .clear-btn:hover {
            background-color: #cc0000;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Heart Data Results</h2>

        <?php if (!empty($_SESSION['heart_data'])): ?>
        <table>
            <tr>
                <th>No</th>
                <th>Age</th>
                <th>Gender</th>
                <th>Chest Pain</th>
                <th>Heart Rate</th>
                <th>Thalach</th>
            </tr>
            <?php foreach ($_SESSION['heart_data'] as $i => $data): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><?= htmlspecialchars($data['age']) ?></td>
                <td><?= htmlspecialchars($data['gender']) ?></td>
                <td><?= htmlspecialchars($data['chest_pain']) ?></td>
                <td><?= htmlspecialchars($data['heart_rate']) ?></td>
                <td><?= htmlspecialchars($data['thalach']) ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php else: ?>
            <p style="text-align:center;">No data yet. Please input from the main page.</p>
        <?php endif; ?>

        <div class="links">
            <a href="index.php">← Back to Input</a>
            <form action="clear.php" method="post" style="display:inline;">
                <button class="clear-btn" type="submit">Clear Data</button>
            </form>
        </div>
    </div>
</body>
</html> -->
