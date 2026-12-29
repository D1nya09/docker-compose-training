<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <title>Docker lab — MySQL и PostgreSQL</title>
    <style>
        body { margin: 0; background: #eef3f8; color: #172536; font: 17px/1.45 Arial, sans-serif; }
        main { width: min(920px, calc(100% - 40px)); margin: 35px auto; }
        h1 { color: #163b5c; margin-bottom: 5px; }
        .sub { color: #536b82; margin-top: 0; }
        .card { background: white; border: 1px solid #cbd9e5; border-radius: 12px; padding: 20px 24px; margin: 20px 0; box-shadow: 0 2px 5px #d5e0ea; }
        h2 { margin-top: 0; font-size: 23px; }
        .mysql h2 { color: #8a4b00; }
        .pg h2 { color: #166a55; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #a9bdcc; padding: 8px 11px; text-align: left; }
        th { background: #e6eef5; }
        .ok { color: #08703e; font-weight: bold; }
        .err { color: #a31515; font-weight: bold; background: #fff0f0; padding: 12px; border-radius: 7px; }
        code { background: #edf3f8; padding: 2px 5px; border-radius: 4px; }
        footer { color: #506780; font-size: 14px; margin-top: 25px; }
    </style>
</head>
<body>
<main>
    <h1>Docker Compose: PHP + MySQL + PostgreSQL</h1>
    <p class="sub">Одна веб-страница читает данные из двух независимых баз данных.</p>

    <section class="card mysql">
        <h2>MySQL: таблица Person</h2>
        <?php
        mysqli_report(MYSQLI_REPORT_OFF);
        $conn = mysqli_connect('db', 'user', 'test', 'myDb');
        if (mysqli_connect_errno()) {
            echo '<p class="err">MySQL: ' . htmlspecialchars(mysqli_connect_error(), ENT_QUOTES, 'UTF-8') . '</p>';
        } else {
            mysqli_set_charset($conn, 'utf8mb4');
            $query = 'SELECT * FROM Person';
            $result = mysqli_query($conn, $query);
            if (!$result) {
                echo '<p class="err">MySQL: ' . htmlspecialchars(mysqli_error($conn), ENT_QUOTES, 'UTF-8') . '</p>';
            } else {
                echo '<p class="ok">Соединение с MySQL установлено. Источник: сервис db.</p>';
                echo '<table><thead><tr><th>id</th><th>name</th></tr></thead><tbody>';
                while ($row = $result->fetch_assoc()) {
                    echo '<tr><td>' . htmlspecialchars($row['id'], ENT_QUOTES, 'UTF-8') . '</td><td>' . htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8') . '</td></tr>';
                }
                echo '</tbody></table>';
                $result->close();
            }
            mysqli_close($conn);
        }
        ?>
    </section>

    <section class="card pg">
        <h2>PostgreSQL: таблица employees</h2>
        <?php
        try {
            $dsn = 'pgsql:host=postgresql;port=5432;dbname=labdb';
            $pdo = new PDO($dsn, 'labuser', 'labpass', [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
            $employees = $pdo->query('SELECT id, name, position FROM employees ORDER BY id')->fetchAll();
            echo '<p class="ok">Соединение с PostgreSQL установлено. Источник: сервис postgresql.</p>';
            echo '<table><thead><tr><th>id</th><th>name</th><th>position</th></tr></thead><tbody>';
            foreach ($employees as $employee) {
                echo '<tr><td>' . htmlspecialchars((string)$employee['id'], ENT_QUOTES, 'UTF-8') . '</td><td>' . htmlspecialchars($employee['name'], ENT_QUOTES, 'UTF-8') . '</td><td>' . htmlspecialchars($employee['position'], ENT_QUOTES, 'UTF-8') . '</td></tr>';
            }
            echo '</tbody></table>';
        } catch (PDOException $e) {
            echo '<p class="err">PostgreSQL: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . '</p>';
        }
        ?>
    </section>

    <footer>Учебный стенд. Данные PostgreSQL подготовлены в собственном образе <code>ghcr.io/d1nya09/docker-lab-postgres:1.0</code>.</footer>
</main>
</body>
</html>
