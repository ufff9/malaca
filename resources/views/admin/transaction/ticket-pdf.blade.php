<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>E-Ticket #{{ $item->id }}</title>
    <style>
        body {
            font-family: 'Helvetica', sans-serif;
            color: #333;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #4f46e5;
            padding-bottom: 10px;
        }

        .info {
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            border: 1px solid #eee;
            padding: 12px;
            text-align: left;
        }

        th {
            bg-color: #f8f9fa;
            font-size: 12px;
            text-transform: uppercase;
        }

        .status-success {
            color: green;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <div class="header">
        <h2>E-TICKET PERJALANAN</h2>
        <p>Nomor Transaksi: #{{ $item->id }}</p>
    </div>

    <div class="info">
        <p><strong>Paket Wisata:</strong> {{ $item->travel_package->title }}</p>
        <p><strong>Nama Pemesan:</strong> {{ $item->user->name }}</p>
        <p><strong>Status:</strong> <span class="status-success">{{ $item->transaction_status }}</span></p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Nama Peserta</th>
                <th>Kebangsaan</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($item->details as $detail)
                <tr>
                    <td>{{ $detail->username }}</td>
                    <td>{{ $detail->nationality }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>
