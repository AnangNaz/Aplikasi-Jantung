<?php
include 'knowledge.php';

$data = [
    "age" => $_POST['age'],
    "gender" => $_POST['gender'],
    "chest_pain" => $_POST['chest_pain'],
    "heart_rate" => $_POST['heart_rate'],
    "thalach" => $_POST['thalach']
];

$cf_user = 1.0; // keyakinan data pengguna

$cf_results = [];
foreach ($rules as $rule) {
    if ($rule['condition']($data)) {
        $cf = $rule['cf_pakar'] * $cf_user;
        $cf_results[] = [
            'rule' => $rule['rule'],
            'cf' => $cf
        ];
    }
}

// kombinasi CF: CFcombine = CF1 + CF2*(1−CF1)
if (count($cf_results) > 0) {
    $cf_combine = $cf_results[0]['cf'];
    for ($i = 1; $i < count($cf_results); $i++) {
        $cf_combine = $cf_combine + $cf_results[$i]['cf'] * (1 - $cf_combine);
    }
} else {
    $cf_combine = 0;
}

$persentase = round($cf_combine * 100, 2);

// interpretasi hasil
if ($persentase >= 80) $interpretasi = "Kemungkinan besar mengalami penyakit jantung berat.";
elseif ($persentase >= 60) $interpretasi = "Kemungkinan sedang mengalami gejala penyakit jantung.";
elseif ($persentase >= 40) $interpretasi = "Kemungkinan ringan, perlu pemeriksaan lanjut.";
else $interpretasi = "Kemungkinan kecil mengalami penyakit jantung.";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Hasil Diagnosa - Certainty Factor</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f9fcff; padding: 20px; color: #003366; }
        .container {
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            max-width: 800px;
            margin: auto;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }
        h2 { text-align: center; color: #0059b3; }
        .rule { background: #e6f2ff; padding: 10px; margin: 10px 0; border-radius: 8px; }
        .result { text-align: center; margin-top: 20px; }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        td, th {
            padding: 8px;
            border: 1px solid #cce0ff;
            text-align: left;
        }
        th { background-color: #e6f0ff; }
    </style>
</head>
<body>
<div class="container">
    <h2>Hasil Diagnosa Penyakit Jantung (CF)</h2>

    <h3>Data Pasien:</h3>
    <table>
        <tr><th>Age</th><td><?= $data['age'] ?></td></tr>
        <tr><th>Gender</th><td><?= $data['gender'] ?></td></tr>
        <tr><th>Chest Pain</th><td><?= $data['chest_pain'] ?></td></tr>
        <tr><th>Heart Rate</th><td><?= $data['heart_rate'] ?></td></tr>
        <tr><th>Thalach</th><td><?= $data['thalach'] ?></td></tr>
    </table>

    <h3>Aturan yang Terpenuhi:</h3>
    <?php if (count($cf_results) > 0): ?>
        <?php foreach ($cf_results as $r): ?>
            <div class="rule">
                <?= $r['rule'] ?> <br>
                <b>CF:</b> <?= $r['cf'] ?>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p>Tidak ada aturan yang terpenuhi.</p>
    <?php endif; ?>

    <div class="result">
        <h3>CF Total: <?= $cf_combine ?> (<?= $persentase ?>%)</h3>
        <p><b>Interpretasi:</b> <?= $interpretasi ?></p>
    </div>

    <div style="text-align:center; margin-top:20px;">
        <a href="index.php">← Kembali ke Form</a>
    </div>
</div>
</body>
</html>
