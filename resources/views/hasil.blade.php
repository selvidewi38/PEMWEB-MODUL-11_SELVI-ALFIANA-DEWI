<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Biodata</title>

    <style>
        body {
            font-family: Arial;
            background: #f1f5f9;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .container {
            background: white;
            padding: 30px;
            width: 350px;
            border-radius: 12px;
            box-shadow: 0 4px 15px #0002;
        }

        h2 {
            color: #16a34a;
            text-align: center;
        }

        .data {
            background: #f8fafc;
            padding: 12px;
            margin-top: 12px;
            border-radius: 6px;
        }

        a {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #2563eb;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Biodata Berhasil Disimpan!</h2>

    <div class="data">
        <strong>Nama:</strong>
        {{ session('nama') }}
    </div>

    <div class="data">
        <strong>NIM:</strong>
        {{ session('nim') }}
    </div>

    <a href="{{ route('biodata.index') }}">Kembali ke Form</a>
</div>

</body>
</html>
