<?php
    session_start();
    include("../settings/connect_datebase.php"); // ПР7: для logEvent()

    // ПР7: логируем выход до уничтожения сессии
    $uid = isset($_SESSION['user']) ? $_SESSION['user'] : null;
    $login = isset($_SESSION['login']) ? $_SESSION['login'] : '';
    if ($uid !== null) {
        logEvent($mysqli, $uid, $login, "Пользователь с логином: $login вышел из профиля");
    }

    session_destroy();
?>