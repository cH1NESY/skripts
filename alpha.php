<?php
require 'db.php';
require 'redis.php';

$key = "alpha_lock";

if ($redis->get($key)) {
    echo "Alpha is already running.\n";
    exit;
}

$redis->set($key, 1);
$redis->expire($key, 5); // ключ живёт 5 сек

sleep(1); // имитируем задержку

$product_id = rand(1, 4);
$stmt = $db->prepare("INSERT INTO orders (product_id) VALUES (?)");
$stmt->execute([$product_id]);

echo "Order inserted: product $product_id\n";

$redis->del($key);
?>
