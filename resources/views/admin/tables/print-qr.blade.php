<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak QR Code - {{ $table->nomor_meja }}</title>
    <style>
        body {
            font-family: 'Outfit', 'Helvetica Neue', Arial, sans-serif;
            background-color: #fff;
            color: #000;
            margin: 0;
            padding: 40px;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 80vh;
        }
        .qr-card {
            width: 300px;
            border: 2px dashed #888;
            border-radius: 20px;
            padding: 30px;
            text-align: center;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        }
        .logo {
            width: 120px;
            height: 120px;
            margin-bottom: 10px;
            object-fit: contain;
        }
        .title {
            font-size: 24px;
            font-weight: 800;
            letter-spacing: 1px;
            margin: 5px 0;
        }
        .subtitle {
            font-size: 11px;
            color: #666;
            margin-bottom: 20px;
            text-transform: uppercase;
            letter-spacing: 2px;
        }
        .qr-container {
            background-color: #fff;
            padding: 15px;
            display: inline-block;
            border-radius: 15px;
            border: 1px solid #eee;
            margin-bottom: 20px;
        }
        .footer {
            font-size: 11px;
            font-weight: bold;
            color: #333;
            letter-spacing: 1px;
        }
        @media print {
            body {
                padding: 0;
                height: 100vh;
            }
            .qr-card {
                border: 2px dashed #000;
                box-shadow: none;
            }
        }
    </style>
</head>
<body onload="window.print();">

    <div class="qr-card">
        <!-- Logo -->
        <img src="{{ asset('logo_namdu.png') }}" alt="Logo Namdu" class="logo"><br>
        
        <!-- Meja Number -->
        <div class="title">{{ strtoupper($table->nomor_meja) }}</div>
        <div class="subtitle">Namdu Coffee & Eatery</div>
        
        <!-- QR Code SVG -->
        <div class="qr-container">
            {!! QrCode::size(200)->generate($table->scan_url) !!}
        </div>
        
        <!-- CTA -->
        <div class="footer">
            SCAN UNTUK PESAN MENU
        </div>
    </div>

</body>
</html>
