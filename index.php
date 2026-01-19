<?php
date_default_timezone_set("Asia/Manila");
$now = date("h:i A | F d, Y");

$national = [
    ["name"=>"New Year's Day","date"=>"Jan 1, 2026","img"=>"newyear.jpg"],
    ["name"=>"Araw ng Kagitingan","date"=>"Apr 9, 2026","img"=>"kagitingan.jpg"],
    ["name"=>"Labor Day","date"=>"May 1, 2026","img"=>"labor.jpg"],
    ["name"=>"Independence Day","date"=>"Jun 12, 2026","img"=>"independence.jpg"],
    ["name"=>"Bonifacio Day","date"=>"Nov 30, 2026","img"=>"bonifacio.jpg"],
];

$local = [
    ["name"=>"Sinulog Festival","date"=>"Jan 18, 2026","img"=>"sinulog.jpg"],
    ["name"=>"Ati-Atihan","date"=>"Jan 25, 2026","img"=>"atiatihan.jpg"],
    ["name"=>"Panagbenga","date"=>"Feb 22, 2026","img"=>"panagbenga.jpg"],
    ["name"=>"Kadayawan","date"=>"Aug 16, 2026","img"=>"kadayawan.jpg"],
    ["name"=>"MassKara","date"=>"Oct 18, 2026","img"=>"masskara.jpg"],
];
?>
<!DOCTYPE html>
<html>
<head>
    <title>PHILIPPINE HOLIDAYS 2026</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header>
    <h1>PHILIPPINE HOLIDAYS 2026</h1>
    <span><?= $now ?></span>
</header>

<section>
    <h2>National Holidays</h2>
    <div class="grid">
        <?php foreach($national as $h): ?>
        <div class="card">
            <img src="images/<?= $h['img'] ?>">
            <h3><?= $h['name'] ?></h3>
            <p><?= $h['date'] ?></p>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<section>
    <h2>Local Holidays</h2>
    <div class="grid">
        <?php foreach($local as $l): ?>
        <div class="card">
            <img src="images/<?= $l['img'] ?>">
            <h3><?= $l['name'] ?></h3>
            <p><?= $l['date'] ?></p>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<footer>
    <p>Created by: <strong>Chriztia Nicole Pangilinan</strong></p>
    <p>
        Philippines: <?= date("H:i") ?> |
        New York: <?= date("H:i", strtotime("now America/New_York")) ?> |
        Tokyo: <?= date("H:i", strtotime("now Asia/Tokyo")) ?>
    </p>
</footer>

</body>
</html>
