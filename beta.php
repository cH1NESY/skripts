<?php
$n = isset($_GET['n']) ? (int)$_GET['n'] : 1000;
$url = "https://" . $_SERVER['HTTP_HOST'] . "/alpha.php";

for ($i = 0; $i < $n; $i++) {
    exec("curl -s $url > /dev/null &");
}
echo "Launched $n alpha instances.";
?>
