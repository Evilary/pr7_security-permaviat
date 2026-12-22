<?php
	$mysqli = new mysqli('127.0.0.1', 'root', '', 'security');
	
	function getClientIP() {
        if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
            return $_SERVER['HTTP_CLIENT_IP'];
        } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $ips = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR']);
            return trim($ips[0]);
        } else {
            return $_SERVER['REMOTE_ADDR'];
        }
    }
    $user_ip = getClientIP();

	setcookie("IP", $user_ip);

	setcookie("Datetime", date("Y-m-d H:i:s"));

    function logEvent($mysqli, $userId, $login, $event) {
    $ip = getClientIP();
    $stmt = $mysqli->prepare("INSERT INTO `event_log` (`user_id`, `login`, `ip`, `event`) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isss", $userId, $login, $ip, $event);
    $stmt->execute();
    $stmt->close();

    $line = date("Y-m-d H:i:s") . " | IP: $ip | user_id: $userId | login: $login | $event\n";
    file_put_contents(__DIR__ . "/../log.txt", $line, FILE_APPEND);
    }


// ПР7: обновляем время последней активности авторизованного пользователя
if (session_status() === PHP_SESSION_ACTIVE && isset($_SESSION['user'])) {
    $uid_seen = intval($_SESSION['user']);
    if ($uid_seen > 0) {
        $mysqli->query("UPDATE `users` SET `last_seen` = NOW() WHERE `id` = $uid_seen");
    }
}
?>