<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Goa Terawang Assistant</title>
    <link rel="stylesheet" href="assets/chatbot-styles.css">
</head>
<body>
    <div class="chat">
        <div class="top">
            <div class="brand">🌿 Goa Terawang Assistant</div>
            <div class="sub">Online 24/7</div>
        </div>
        <div class="quick">
            <button onclick="quickAsk('harga tiket')">🎫 Harga Tiket</button>
            <button onclick="quickAsk('lokasi')">📍 Lokasi</button>
            <button onclick="showPackages()">🏕 Paket</button>
            <button onclick="quickAsk('kontak')">☎ Kontak</button>
        </div>
        <div id="msgs" class="msgs"></div>
        <div class="input">
            <input id="msg" placeholder="Tulis pesan...">
            <button onclick="sendMsg()">Kirim</button>
        </div>
    </div>
    <script src="assets/app.js"></script>
</body>
</html>