<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Heart Condition Data</title>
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
            max-width: 1200px;
            background: #ffffff;
            margin: 60px auto;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            padding: 30px 40px;
        }
        h2 {
            text-align: center;
            color: #0059b3;
            margin-bottom: 30px;
        }
        form {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            flex-wrap: wrap;
            gap: 15px;
        }
        .input-group {
            display: flex;
            flex-direction: column;
            width: 18%;
            min-width: 150px;
        }
        label { font-weight: bold; margin-bottom: 5px; }
        input, select {
            padding: 10px;
            border: 1px solid #b3d1ff;
            border-radius: 8px;
            font-size: 14px;
            background-color: #f9fcff;
        }
        button {
            background-color: #007bff;
            border: none;
            color: white;
            padding: 12px 24px;
            font-size: 15px;
            border-radius: 8px;
            cursor: pointer;
            margin-top: 15px;
        }
        button:hover { background-color: #0056b3; }
        .result-link {
            text-align: center;
            margin-top: 30px;
        }
        .result-link a {
            text-decoration: none;
            color: #007bff;
            font-weight: bold;
        }
        .result-link a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Heart Condition Data</h2>
        <form action="hasil.php" method="post">
            <div class="input-group">
                <label>Age</label>
                <input type="number" name="age" required>
            </div>
            <div class="input-group">
                <label>Gender</label>
                <select name="gender" required>
                    <option value="">-- Select Gender --</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                </select>
            </div>
            <div class="input-group">
                <label>Chest Pain</label>
                <input type="text" name="chest_pain" required>
            </div>
            <div class="input-group">
                <label>Heart Rate</label>
                <input type="number" name="heart_rate" required>
            </div>
            <div class="input-group">
                <label>Thalach</label>
                <input type="number" name="thalach" required>
            </div>
            <button type="submit">Submit Data</button>
        </form>

        <div class="result-link">
            <a href="hasil.php">Go to Result Page</a>
        </div>
    </div>
</body>
</html>
