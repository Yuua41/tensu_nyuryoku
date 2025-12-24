<?php
// 日本時間に設定
date_default_timezone_set('Asia/Tokyo');

if (!isset($_POST['name']) || !isset($_POST['score'])) {
    exit('データが送られていません');
}

$name = $_POST['name'];
$score = $_POST['score'];

$time = date('Y-m-d H:i:s');

// 名前,点数,時間の順で1行にする
$writeDate = "{$name},{$score},{$time}\n";

$file = fopen('data/tokuten.txt', 'a');
flock($file, LOCK_EX);
fwrite($file, $writeDate);
flock($file, LOCK_UN);
fclose($file);

header("Location: tokuten_txt_input.php");
exit();