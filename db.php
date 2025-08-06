<?php
$dsn = getenv("DB_DSN"); // пример: postgres://postgres:1234@host:5432/postgres
$db = new PDO($dsn);
?>