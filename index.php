<?php
require 'functions.php';
$password = isset($_GET['password']) ? $_GET['password'] : '';
if (isset($_GET['generate'])) {
    $password = generatePassword();
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>فاحص كلمات المرور</title>
    <style>
        body { font-family: Tahoma, sans-serif; background: #eef3f2; color: #132a2b; max-width: 30rem; margin: 2rem auto; padding: 0 1rem; }
        input, button { font: inherit; padding: .7rem; border: 1px solid #5b7c7d; border-radius: 4px; }
        input { width: 100%; box-sizing: border-box; direction: ltr; }
        button { background: #0f5e59; color: #fff; margin-top: .7rem; cursor: pointer; }
    </style>
</head>
<body>
    <h1>فاحص قوة كلمة المرور</h1>
    <form method="get">
        <input type="text" name="password" aria-label="كلمة المرور" value="<?php echo $password; ?>">
        <button name="check">افحص</button>
        <button name="generate">ولّد كلمة قوية</button>
    </form>
    <?php if ($password != '') { $result = checkPassword($password); ?>
        <h2>النتيجة: <?php echo $result['level']; ?></h2>
        <p>كلمة المرور: <?php echo $password; ?></p>
        <ul>
            <?php foreach ($result['tips'] as $tip) { echo "<li>$tip</li>"; } ?>
        </ul>
    <?php } ?>
</body>
</html>
