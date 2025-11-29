<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>QR Code PDF</title>
    <style>
        body {
            text-align: center;
            font-family: sans-serif;
            margin-top: 50px;
        }
        .qr-container {
            margin-top: 20px;
        }
    </style>
</head>
<body>

    <h2>QR Code </h2>

    <strong>Scan Me</strong>

    <div class="qr-container">
        <!-- Embed PNG QR code as Base64 image -->
        <img src="data:image/png;base64,{{ $qrCode }}" alt="QR Code">
    </div>

</body>
</html>
