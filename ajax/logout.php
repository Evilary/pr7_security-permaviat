<?php
    session_start();
    include("../settings/connect_datebase.php"); // ПР7: для logEvent()

    // ПР7: логируем выход до уничтожения сессии
    $uid = isset($_SESSION['user']) ? $_SESSION['user'] : null;
    $login = isset($_SESSION['login']) ? $_SESSION['login'] : '';
    if ($uid !== null) {
        logEvent($mysqli, $uid, $login, "Пользователь с логином: $login вышел из профиля");
    }

	$mysqli->query("UPDATE `users` SET `last_logout` = NOW() WHERE `id` = ".intval($uid));

	if (!empty($_SESSION['login_time']) && $uid !== null) {
		$dur = time() - intval($_SESSION['login_time']);
		if ($dur < 0) $dur = 0;
		$mysqli->query("UPDATE `users` SET `last_session_duration` = $dur WHERE `id` = ".intval($uid));
	}

    session_destroy();
?>