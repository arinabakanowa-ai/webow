<?php
$countFile = 'submits_count.txt';

$count = 1;
if (file_exists($countFile)) {
    $count = intval(file_get_contents($countFile)) + 1;
}
file_put_contents($countFile, $count);

$login = isset($_POST['login']) ? trim($_POST['login']) : '';
$password = isset($_POST['password']) ? trim($_POST['password']) : '';

$errors = [];
if (strlen($login) < 6) $errors[] = "Имя должно содержать не менее 6 символов";
if (strlen($password) < 6) $errors[] = "Пароль должен содержать не менее 6 символов";

$result = htmlspecialchars($login) . ' ' . htmlspecialchars($password);

if (!empty($errors)) {
    $result .= "<br><span style='color: red;'>";
    foreach ($errors as $error) $result .= htmlspecialchars($error) . "<br>";
    $result .= "</span>";
}

echo $result . "<br><strong>Всего отправок формы: </strong>" . $count;
?>