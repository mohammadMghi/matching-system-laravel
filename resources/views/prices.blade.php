<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Realtime Crypto Prices</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
        }
        h1 {
            text-align: center;
        }
        #prices {
            max-width: 400px;
            margin: 20px auto;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 10px;
        }
        .price-row {
            display: flex;
            justify-content: space-between;
            padding: 8px;
            border-bottom: 1px solid #eee;
        }
        .price-row:last-child {
            border-bottom: none;
        }
    </style>
 
    @vite(['resources/js/app.js'])
</head>
<body>
    <h1>Realtime Crypto Prices</h1>
    <div id="prices"></div>
 
    <script src="https://unpkg.com/reverb-js/dist/reverb.min.js"></script>
    <script>
 
        if (!window.Echo) {
            console.error('Echo is not defined. Check if app.js loaded correctly.');
        } else {
        
            window.Echo.channel('prices')
                .listen('.price.updated', (data) => {
                    console.log('Price updated:', data);

                    const pricesDiv = document.getElementById('prices');
                    const existing = document.getElementById(data.pair);
                    if (existing) existing.remove();

                    const row = document.createElement('div');
                    row.className = 'price-row';
                    row.id = data.pair;
                    row.innerHTML = `<span>${data.pair}</span><span>$${data.price}</span>`;

                    pricesDiv.prepend(row);
                });
        }
    </script>
</body>
</html>
