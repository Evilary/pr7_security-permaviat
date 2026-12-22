<?php
    session_start();
    include("../settings/connect_datebase.php");

    $IdUser = $_SESSION['user'];
    $Message = $_POST["Message"];
    $IdPost = $_POST["IdPost"];

    $mysqli->query("INSERT INTO `comments`(`IdUser`, `IdPost`, `Messages`) VALUES ({$IdUser}, {$IdPost}, '{$Message}');");

    // ПР7: логируем комментарий
    $login = isset($_SESSION['login']) ? $_SESSION['login'] : '';
    logEvent($mysqli, $IdUser, $login, "Пользователь оставил комментарий");
?>