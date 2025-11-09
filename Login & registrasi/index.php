<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Heart Disease Detection - CF</title>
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
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 20px;
        }
        .input-group {
            display: flex;
            flex-direction: column;
            width: 45%;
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
    </style>
</head>
<body>
    <div class="container">
        <h2>Heart Disease Detection (Certainty Factor)</h2>
        <form action="result.php" method="post">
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
                <label>Chest Pain (1-4)</label>
                <input type="number" name="chest_pain" min="1" max="4" required>
            </div>
            <div class="input-group">
                <label>Heart Rate (bpm)</label>
                <input type="number" name="heart_rate" required>
            </div>
            <div class="input-group">
                <label>Thalach (Max Heart Rate Achieved)</label>
                <input type="number" name="thalach" required>
            </div>
            <button type="submit">Analyze</button>
        </form>
    </div>
</body>
</html>
