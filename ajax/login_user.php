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
		$q_seen = $mysqli->query("SELECT `last_session_duration` FROM `users` WHERE `id` = $id");
		$row_seen = $q_seen->fetch_row();
		$_SESSION['last_session'] = ($row_seen && $row_seen[0] !== null) ? intval($row_seen[0]) : 0;
		$_SESSION['login_time'] = time();

		$_SESSION['user'] = $id;
		$_SESSION['login'] = $login;

		logEvent($mysqli, $id, $login, "Пользователь с логином: $login авторизовался");
	}
    echo md5(md5($id));
?>