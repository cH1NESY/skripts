<?php
$dsn = "pgsql:host=db.dkfeyslunobmvjdofxhk.supabase.co;port=5432;dbname=postgres;";
$user = "postgres";
$password = "1234";

try {
    $pdo = new PDO($dsn, $user, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
} catch (PDOException $e) {
    die("DB connection failed: " . $e->getMessage());
}
?>
