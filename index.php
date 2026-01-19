<?php
$title = "첫 PHP 페이지";
?>
<!doctype html>
<html lang="ko">
<head>
  <meta charset="utf-8" />
  <title><?= $title ?></title>
</head>
<body>
  <h1><?= $title ?></h1>
  <p>현재 시간: <?= date("Y-m-d H:i:s") ?></p>
</body>
</html>
