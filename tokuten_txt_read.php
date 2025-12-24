<?php
$dataArray = [];
$filePath = 'data/tokuten.txt';

if (file_exists($filePath)) {
    $file = fopen($filePath, 'r');
    while ($line = fgets($file)) {
        $trimmed = trim($line);
        if ($trimmed === '') continue;
        $items = explode(',', $trimmed);
        if (count($items) === 3) {
            $dataArray[] = $items; // [0:名前, 1:点数, 2:時間]
        }
    }
    fclose($file);
}

// 並び替えロジック
$sort = $_GET['sort'] ?? 'time';

if (!empty($dataArray)) {
    if ($sort === 'score') {
        // 小数として正しく比較するために (float) でキャスト
        usort($dataArray, fn($a, $b) => (float)$b[1] <=> (float)$a[1]);
    } else {
        // 時間の新しい順
        usort($dataArray, fn($a, $b) => $b[2] <=> $a[2]);
    }
}

// 表示用HTMLの生成
$str = '';
foreach ($dataArray as $row) {
    $name  = htmlspecialchars($row[0], ENT_QUOTES, 'UTF-8');
    $score = htmlspecialchars($row[1], ENT_QUOTES, 'UTF-8');
    $time  = htmlspecialchars($row[2], ENT_QUOTES, 'UTF-8');
    $str .= "<tr><td>{$name}</td><td>{$score}</td><td>{$time}</td></tr>";
}
?>

<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>得点一覧</title>
  <style>
    table { 
      border-collapse: collapse; 
      width: 100%; 
      margin-top: 10px;
      font-family: sans-serif;
    }
    th, td { 
      border: 1px solid #ccc; 
      padding: 10px; 
      text-align: center; 
    }
    th { 
      background: #eee; 
    }

    /* 偶数番目 (even) の行に薄い黄色を適用 */
    tbody tr:nth-child(even) {
      background-color: #ffffe0;
    }

    /* マウスを乗せたときに行をさらに強調 */
    tbody tr:hover {
      background-color: #fffacd; 
    }
  </style>
</head>

<body>
  <fieldset>
    <legend>点数一覧</legend>
    <a href="tokuten_txt_input.php">入力画面に戻る</a> | 
    <a href="tokuten_txt_read.php?sort=score">【点数順】</a> | 
    <a href="tokuten_txt_read.php?sort=time">【送信順】</a>

    <table>
      <thead>
        <tr>
          <th>名前</th>
          <th>得点</th>
          <th>時間</th>
        </tr>
      </thead>
      <tbody>
        <?= $str ?>
      </tbody>
    </table>
  </fieldset>
</body>
</html>