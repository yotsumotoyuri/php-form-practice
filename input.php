<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ユーザー登録</title>
</head>
<body>
    <h1>ユーザー登録 (1/3) 入力</h1>
    <form action="confirm.php" method="post">
        <p>
            <label>お名前:</label>
            <input type="text" name="name" placeholder="テスト 太郎">
        </p>
        <p>
            <label>メールアドレス:</label>
            <input type="email" name="email" placeholder="test@example.com">
        </p>
        <p>
            <label>年齢:</label>
            <input type="number" name="age" placeholder="30">
        </p>
        <button type="submit">確認画面へ</button>
    </form>
</body>
</html>