<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Admin Control Panel</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; color: #333; margin: 30px; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #2A1E45; padding-bottom: 15px; }
        .header h2 { margin: 0; color: #150F24; text-transform: uppercase; }
        .header p { margin: 5px 0 0 0; color: #666; }
        
        .card-container { width: 100%; margin-top: 20px; }
        .card { 
            width: 30%; 
            float: left; 
            margin-right: 3%; 
            background-color: #f8f9fa; 
            border: 1px solid #ddd; 
            border-radius: 8px; 
            padding: 15px; 
            box-sizing: border-box;
            text-align: center;
        }
        .card-title { font-size: 10px; font-weight: bold; color: #666; text-transform: uppercase; }
        .card-value { font-size: 28px; font-weight: bold; color: #150F24; margin-top: 10px; }
    </style>
</head>
<body>

    <div class="header">
        <h2>Laporan Admin Control Panel</h2>
        <p>Tanggal Dicetak: {{ date('d F Y, H:i') }} WIB</p>
    </div>

    <div class="card-container">
        <!-- Card 1 -->
        <div class="card">
            <div class="card-title">Total Game Active</div>
            <div class="card-value">{{ $totalGames }}</div>
        </div>

        <!-- Card 2 -->
        <div class="card">
            <div class="card-title">Total Paket Diamond</div>
            <div class="card-value">{{ $totalPackages }}</div>
        </div>

        <!-- Card 3 -->
        <div class="card" style="margin-right: 0;">
            <div class="card-title">Total Pesanan</div>
            <div class="card-value">{{ $totalOrders }}</div>
        </div>
    </div>

</body>
</html>