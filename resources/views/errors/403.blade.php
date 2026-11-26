<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Akses Ditolak</title>
    <style>
        body { font-family: sans-serif; background: #f3f4f6; display: flex; align-items: center; justify-content: center; height: 100vh; margin: 0; }
        .box { background: #fff; padding: 40px; border-radius: 12px; text-align: center; box-shadow: 0 4px 12px rgba(0,0,0,.1); }
        h1 { font-size: 48px; margin: 0; color: #dc2626; }
        a { display: inline-block; margin-top: 16px; padding: 10px 20px; background: #2563eb; color: #fff; border-radius: 8px; text-decoration: none; }
    </style>
</head>
<body>
    <div class="box">
        <h1>403</h1>
        <p>{{ $exception->getMessage() ?: 'Tiket kamu tidak berlaku untuk area ini.' }}</p>
        <a href="{{ url()->previous() }}">Kembali</a>
    </div>
</body>
</html>