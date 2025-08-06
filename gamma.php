<?php
require 'db.php';

$query = "
    SELECT 
        c.name AS category,
        COUNT(*) AS total
    FROM orders o
    JOIN products p ON o.product_id = p.id
    JOIN categories c ON p.category_id = c.id
    ORDER BY o.created_at DESC
    LIMIT 100
";
$result = $db->query($query)->fetchAll(PDO::FETCH_ASSOC);

$times = $db->query("
    SELECT 
        MIN(created_at) AS first_order, 
        MAX(created_at) AS last_order
    FROM (SELECT created_at FROM orders ORDER BY created_at DESC LIMIT 100) AS sub
")->fetch(PDO::FETCH_ASSOC);

echo json_encode([
    'stats' => $result,
    'from' => $times['first_order'],
    'to' => $times['last_order'],
]);
?>
