<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Order Generator</title>
</head>
<body>
<h1>Генерация заказов</h1>
<input type="number" id="count" value="1000" min="1">
<button onclick="runBeta()">Запустить</button>

<h2>Статистика:</h2>
<pre id="output">Ожидание...</pre>

<script>
    function runBeta() {
        const n = document.getElementById('count').value;
        fetch(`beta.php?n=${n}`);
    }

    setInterval(() => {
        fetch('gamma.php')
            .then(res => res.json())
            .then(data => {
                let text = `Период: ${data.from} — ${data.to}\n`;
                text += "Категории:\n";
                data.stats.forEach(stat => {
                    text += `${stat.category}: ${stat.total}\n`;
                });
                document.getElementById('output').innerText = text;
            });
    }, 1000);
</script>
</body>
</html>
