<?php
// knowledge.php

$rules = [
    [
        "rule" => "Jika umur > 50 dan chest pain >= 3 maka kemungkinan penyakit jantung tinggi",
        "cf_pakar" => 0.8,
        "condition" => function($data) {
            return ($data['age'] > 50 && $data['chest_pain'] >= 3);
        }
    ],
    [
        "rule" => "Jika heart rate > 100 maka kemungkinan penyakit jantung sedang",
        "cf_pakar" => 0.6,
        "condition" => function($data) {
            return ($data['heart_rate'] > 100);
        }
    ],
    [
        "rule" => "Jika thalach < 120 maka kemungkinan penyakit jantung tinggi",
        "cf_pakar" => 0.75,
        "condition" => function($data) {
            return ($data['thalach'] < 120);
        }
    ],
    [
        "rule" => "Jika thalach antara 120 dan 150 maka kemungkinan penyakit jantung sedang",
        "cf_pakar" => 0.5,
        "condition" => function($data) {
            return ($data['thalach'] >= 120 && $data['thalach'] <= 150);
        }
    ],
    [
        "rule" => "Jika chest pain = 4 maka sangat mungkin penyakit jantung",
        "cf_pakar" => 0.9,
        "condition" => function($data) {
            return ($data['chest_pain'] == 4);
        }
    ],
    [
        "rule" => "Jika thalach > 150 maka kemungkinan penyakit jantung rendah",
        "cf_pakar" => 0.3,
        "condition" => function($data) {
            return ($data['thalach'] > 150);
        }
    ]
];
?>
