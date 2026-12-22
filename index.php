<?php

declare(strict_types=1);

require_once __DIR__ . '/functions.php';

/**
 * Escapes text for safe HTML output to prevent XSS.
 */
function escapeHtml(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

$password = '';
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    if (isset($_POST['generate'])) {
        $password = generatePassword();
    } elseif (isset($_POST['password']) && is_string($_POST['password'])) {
        $password = $_POST['password'];
    }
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
    <form method="post">
        <input type="text" name="password" aria-label="كلمة المرور" value="<?php echo escapeHtml($password); ?>">
        <button type="submit" name="check">افحص</button>
        <button type="submit" name="generate">ولّد كلمة قوية</button>
    </form>
    <?php if ($password !== '') { $result = checkPassword($password); ?>
        <h2>النتيجة: <?php echo escapeHtml($result['level']); ?></h2>
        <p>كلمة المرور: <?php echo escapeHtml($password); ?></p>
        <ul>
            <?php foreach ($result['tips'] as $tip) { ?>
                <li><?php echo escapeHtml($tip); ?></li>
            <?php } ?>
        </ul>
    <?php } ?>
</body>
</html>
