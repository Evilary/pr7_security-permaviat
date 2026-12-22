<?php
    session_start();
    include("./settings/connect_datebase.php");

    if (isset($_SESSION['user'])) {
        if($_SESSION['user'] != -1) {
            $user_query = $mysqli->query("SELECT * FROM `users` WHERE `id` = ".$_SESSION['user']); // проверяем
            while($user_read = $user_query->fetch_row()) {
                if($user_read[3] == 0) header("Location: index.php");
            }
        } else header("Location: login.php");
    } else {
        header("Location: login.php");
        echo "Пользователя не существует";
    }
?>
<!DOCTYPE HTML>
<html>
    <head>
        <script src="https://code.jquery.com/jquery-1.8.3.js"></script>
        <meta charset="utf-8">
        <title> Admin панель </title>

        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <div class="top-menu">

            <a href=#><img src = "img/logo1.png"/></a>
            <div class="name">
                <a href="index.php">
                    <div class="subname">БЗОПАСНОСТЬ  ВЕБ-ПРИЛОЖЕНИЙ</div>
                    Пермский авиационный техникум им. А. Д. Швецова
                </a>
            </div>
        </div>
        <div class="space"> </div>
        <div class="main">
            <div class="content">
                <input type="button" class="button" value="Выйти" onclick="logout()"/>

                <div class="name">Административная панель</div>

                <h2>Журнал событий</h2>
                <table border="1" cellpadding="6" cellspacing="0" style="width:100%; border-collapse:collapse;">
                    <tr>
                        <th>ID</th>
                        <th>Дата и время</th>
                        <th>IP пользователя</th>
                        <th>Событие</th>
                    </tr>
                    <?php
                    $log_q = $mysqli->query("SELECT `id`, `created_at`, `ip`, `event` FROM `event_log` ORDER BY `id` DESC");
                    while ($log = $log_q->fetch_row()) {
                        echo "<tr>";
                        echo "<td>".$log[0]."</td>";
                        echo "<td>".$log[1]."</td>";
                        echo "<td>".$log[2]."</td>";
                        echo "<td>".htmlspecialchars($log[3])."</td>";
                        echo "</tr>";
                    }
                    ?>
                </table>

				<h2>Статус пользователей</h2>
				<table border="1" cellpadding="6" cellspacing="0" style="width:100%; border-collapse:collapse;">
					<tr>
						<th>ID</th>
						<th>Логин</th>
						<th>Статус</th>
					</tr>
					<?php
					$users_q = $mysqli->query("SELECT `id`, `login`, `last_seen` FROM `users` ORDER BY `id` ASC");
					while ($u = $users_q->fetch_row()) {
						$status = "Нет данных";
						if (!empty($u[2])) {
							$diff = time() - strtotime($u[2]);
							if ($diff < 300) {
								$status = "Онлайн";
							} else {
								$mins = floor($diff / 60);
								$status = "Был в сети $mins мин назад";
							}
						}
						echo "<tr>";
						echo "<td>".$u[0]."</td>";
						echo "<td>".htmlspecialchars($u[1])."</td>";
						echo "<td>".$status."</td>";
						echo "</tr>";
					}
					?>
				</table>

                <div class="footer">
                    © КГАПОУ "Авиатехникум", 2020
                    <a href=#>Конфиденциальность</a>
                    <a href=#>Условия</a>
                </div>
            </div>
        </div>

        <script>
            function logout() {
                $.ajax({
                    url         : 'ajax/logout.php',
                    type        : 'POST', 
                    data        : null,
                    cache       : false,
                    dataType    : 'html',
                    processData : false,
                    contentType : false,
                    success: function (_data) {
                        location.reload();
                    },
                    error: function( ){
                        console.log('Системная ошибка!');
                    }
                });
            }
        </script>
    </body>
</html>