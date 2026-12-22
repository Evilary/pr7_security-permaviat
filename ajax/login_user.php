<?php
    session_start();
    include("../settings/connect_datebase.php");

    $login = $_POST['login'];
    $password = $_POST['password'];

    // ищем пользователя
    $query_user = $mysqli->query("SELECT * FROM `users` WHERE `login`='".$login."' AND `password`= '".$password."';");

    $id = -1;
    while($user_read = $query_user->fetch_row()) {
        $id = $user_read[0];
    }

    if($id != -1) {
        $_SESSION['user'] = $id;
        $_SESSION['login'] = $login; // ПР7: логин для журнала

        // ПР7: логируем авторизацию
        logEvent($mysqli, $id, $login, "Пользователь с логином: $login авторизовался");
    }
    echo md5(md5($id));
?>