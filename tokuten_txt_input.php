<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>点数入力</title>
</head>
<body>
  <fieldset>
    <legend>得点入力フォーム</legend>
    <a href="tokuten_txt_read.php">一覧画面へ</a>
    <form action="tokuten_txt_create.php" method="POST">
      <div>名前: <input type="text" name="name" required></div>
      <div>点数: <input type="number" name="score" step="any" required></div>
      <!-- 小数点以下も可 -->
      <button type="submit">送信</button>
    </form>
  </fieldset>
</body>
</html>
