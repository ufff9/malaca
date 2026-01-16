<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Ticket - {{ $item->travel_package->title }}</title>
    <style>
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            line-height: 1.6;
            color: #333;
        }

        .header {
            text-align: center;
            padding: 20px;
            border-bottom: 2px solid #4f46e5;
        }

        .header h1 {
            margin: 0;
            color: #4f46e5;
            text-transform: uppercase;
        }

        .ticket-info {
            margin: 30px 0;
            width: 100%;
        }

        .info-box {
            background: #f8fafc;
            padding: 20px;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
        }

        .label {
            font-size: 12px;
            font-weight: bold;
            color: #64748b;
            text-transform: uppercase;
            margin-bottom: 5px;
        }

        .value {
            font-size: 16px;
            font-weight: bold;
            color: #1e293b;
            margin-bottom: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table th {
            background-color: #4f46e5;
            color: white;
            text-align: left;
            padding: 12px;
            font-size: 12px;
        }

        table td {
            border-bottom: 1px solid #e2e8f0;
            padding: 12px;
            font-size: 14px;
        }

        .footer {
            margin-top: 50px;
            text-align: center;
            font-size: 12px;
            color: #94a3b8;
        }

        .status-badge {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 5px;
            background: #dcfce7;
            color: #166534;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>E-TICKET MALACA TOUR</h1>
        <p>ID Transaksi: #{{ $item->id }}</p>
    </div>

    <div class="ticket-info">
        <div class="info-box">
            <table style="border: none; margin-top: 0;">
                <tr>
                    <td style="border: none; width: 50%;">
                        <div class="label">Nama Pemesan</div>
                        <div class="value">{{ $item->user->name }}</div>

                        <div class="label">Paket Wisata</div>
                        <div class="value">{{ $item->travel_package->title }}</div>
                    </td>
                    <td style="border: none; width: 50%;">
                        <div class="label">Tanggal Transaksi</div>
                        <div class="value">{{ \Carbon\Carbon::parse($item->created_at)->format('d F Y') }}</div>

                        <div class="label">Status Pembayaran</div>
                        <div class="value">
                            <span class="status-badge">{{ $item->transaction_status }}</span>
                        </div>
                    </td>
                </tr>
            </table>
        </div>
    </div>

    <h3>Daftar Peserta</h3>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Lengkap</th>
                <th>Kebangsaan</th>
                <th>Visa</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($item->details as $key => $detail)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $detail->username }}</td>
                    <td>{{ $detail->nationality }}</td>
                    <td>{{ $detail->is_visa ? 'YES' : 'NO' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Terima kasih telah memilih Malaca Tour.<br>Harap bawa e-ticket ini saat keberangkatan (digital/cetak).</p>
        <p><strong>www.malacatour.com</strong></p>
    </div>
</body>

</html>
