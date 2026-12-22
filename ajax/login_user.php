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
		// ПР7: продолжительность последней сессии (читаем старое last_seen)
		$q_seen = $mysqli->query("SELECT `last_seen` FROM `users` WHERE `id` = $id");
		$row_seen = $q_seen->fetch_row();
		$last_session = 0;
		if ($row_seen && !empty($row_seen[0])) {
			$last_session = time() - strtotime($row_seen[0]);
			if ($last_session < 0) $last_session = 0;
		}
		$_SESSION['last_session'] = $last_session; // секунды

		$_SESSION['user'] = $id;
		$_SESSION['login'] = $login; // ПР7: логин для журнала

		// ПР7: логируем авторизацию
		logEvent($mysqli, $id, $login, "Пользователь с логином: $login авторизовался");
	}
    echo md5(md5($id));
?>