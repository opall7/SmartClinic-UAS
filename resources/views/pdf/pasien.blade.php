<!DOCTYPE html>
<html>
<head>
    <title>Data Pasien - SmartClinic</title>
    <style>
        body { font-family: sans-serif; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        h2 { text-align: center; }
    </style>
</head>
<body>
    <h2>Data Pasien - SmartClinic</h2>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Umur</th>
                <th>Alamat</th>
                <th>No HP</th>
                <th>Jenis Kelamin</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pasiens as $index => $pasien)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $pasien->user->name }}</td>
                <td>{{ $pasien->user->email }}</td>
                <td>{{ $pasien->umur }}</td>
                <td>{{ $pasien->alamat }}</td>
                <td>{{ $pasien->nomor_hp }}</td>
                <td>{{ $pasien->jenis_kelamin }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
