
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Biodata Mahasiswa</title>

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

        label {
            display: block;
            margin-top: 18px;
            margin-bottom: 7px;
        }

        input {
            width: 100%;
            padding: 11px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        button {
            width: 100%;
            margin-top: 25px;
            padding: 12px;
            background: #6955ff;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .error {
            color: red;
            font-size: 13px;
        }
    </style>
</head>
<body>

    <div class="container">
        <h2>Form Biodata Mahasiswa</h2>

        <form action="{{ route('biodata.simpan') }}" method="POST">
            @csrf

            <label>Nama Lengkap</label>
            <input type="text" name="nama"
                value="{{ old('nama') }}"
                placeholder="Masukkan nama lengkap">

            @error('nama')
                <p class="error">{{ $message }}</p>
            @enderror

            <label>NIM</label>
            <input type="text" name="nim"
                value="{{ old('nim') }}"
                placeholder="Masukkan NIM">

            @error('nim')
                <p class="error">{{ $message }}</p>
            @enderror

            <button type="submit">Simpan Data</button>
        </form>
    </div>

</body>
</html>
