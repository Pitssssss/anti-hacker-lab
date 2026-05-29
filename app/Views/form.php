<!DOCTYPE html>
<html>
<head>
    <title>Anti Hacker Lab</title>
</head>
<body>

<h1>XSS Test</h1>

<form method="post">

    <?= csrf_field() ?>

    <input type="text" name="username">

    <button type="submit">Submit</button>

</form>

<hr>

<?php

if(isset($_POST['username']))
{
    $user_input = $_POST['username'];

    echo esc($user_input);
}

?>

</body>
</html>