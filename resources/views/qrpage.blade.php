<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>QR Code Page</title>
    <style>
        body { text-align: center; font-family: sans-serif; margin-top: 50px; }
        .qr-container { display: inline-block; margin-bottom: 20px; }
        button { padding: 10px 20px; font-size: 16px; cursor: pointer; }
    </style>
</head>
<body>

<h2>Scan or Click the QR Code to Download </h2>

<div class="qr-container">
    {!! $qrCode !!}
</div>

<br>

<a href="{{ route('qr.download') }}">
    <button>Download QR CODE</button>
</a>

</body>
</html>
