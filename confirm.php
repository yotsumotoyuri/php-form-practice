<?php
$name = $_POST["name"];
$email = $_POST["email"];
$age = $_POST["age"];
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ユーザー登録 - 確認</title>
    <style>
        table{
            border:1px solid #333;
            border-collapse: separate;
            margin:10px 0;}
        table th,td{
            border:1px solid #333;
        }
    </style>
</head>
<body>
    <h1>ユーザー登録 (2/3) 確認</h1>
    <p>以下の内容で登録します。よろしいですか？</p>
    <form action="complete.php" method="post">
    <table>
        <tr>
            <th>お名前</th>
            <td>
                <?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>
                <input type="hidden" value="<?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>" name="name">
            </td>
        </tr>
        <tr>
            <th>メールアドレス</th>
            <td>
                <?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>
                <input type="hidden" value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>" name="email">
            </td>
        </tr>
        <tr>
            <th>年齢</th>
            <td>
                <?php echo htmlspecialchars($age, ENT_QUOTES, 'UTF-8'); ?>
                <input type="hidden" value="<?php echo htmlspecialchars($age, ENT_QUOTES, 'UTF-8'); ?>" name="age">
            </td>
        </tr>
    </table>
    <button type="button" onclick="history.back()">戻る</button>
    <button type="submit">登録する</button>
    </form>
</body>
</html>