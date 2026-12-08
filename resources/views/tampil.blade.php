
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Biodata Mahasiswa</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f3f0ff;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .container {
            background: white;
            padding: 35px;
            width: 350px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            color: #6955ff;
        }

        .data {
            background: #f3f0ff;
            padding: 15px;
            border-radius: 8px;
            margin-top: 15px;
        }

        .data p {
            margin: 8px 0;
        }

        a {
            display: block;
            text-align: center;
            margin-top: 20px;
            padding: 12px;
            background: #6955ff;
            color: white;
            text-decoration: none;
            border-radius: 6px;
        }
    </style>
</head>
<body>

    <div class="container">
        <h2>Biodata Mahasiswa</h2>

        <div class="data">
            <p><strong>Nama:</strong> {{ $nama }}</p>
            <p><strong>NIM:</strong> {{ $nim }}</p>
        </div>

        <a href="{{ route('biodata.form') }}">Kembali</a>
    </div>

</body>
</html>
