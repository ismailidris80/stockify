<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Nota Transaksi #{{ $transaction->id }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #4F46E5;
            padding-bottom: 15px;
        }
        .header h1 {
            margin: 0;
            color: #4F46E5;
            font-size: 24px;
            font-weight: bold;
        }
        .header p {
            margin: 5px 0;
            color: #666;
        }
        .company-info {
            text-align: center;
            margin-bottom: 20px;
        }
        .company-name {
            font-size: 18px;
            font-weight: bold;
            color: #333;
        }
        .transaction-info {
            margin-bottom: 30px;
        }
        .info-row {
            display: flex;
            margin-bottom: 8px;
        }
        .info-label {
            width: 120px;
            font-weight: bold;
            color: #666;
        }
        .info-value {
            flex: 1;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }
        th {
            background-color: #4F46E5;
            color: white;
            font-weight: bold;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .total-section {
            margin-top: 20px;
            text-align: right;
        }
        .total-row {
            margin-bottom: 8px;
            font-size: 14px;
        }
        .grand-total {
            font-size: 16px;
            font-weight: bold;
            color: #4F46E5;
            border-top: 2px solid #4F46E5;
            padding-top: 10px;
            margin-top: 10px;
        }
        .footer {
            margin-top: 50px;
            text-align: center;
            font-size: 12px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 15px;
        }
        .signature {
            margin-top: 40px;
            text-align: right;
        }
        .signature-line {
            border-top: 1px solid #333;
            width: 200px;
            margin-top: 60px;
            margin-left: auto;
        }
        .signature-label {
            text-align: right;
            font-size: 12px;
            color: #666;
            margin-top: 5px;
        }
        .badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
        }
        .badge-masuk {
            background-color: #10B981;
            color: white;
        }
        .badge-keluar {
            background-color: #EF4444;
            color: white;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="company-info">
            <div class="company-name">TOKO ANDA</div>
            <div>Jl. Contoh No. 123, Kota Anda</div>
            <div>Telp: (021) 123-4567</div>
        </div>
        <h1>NOTA TRANSAKSI</h1>
        <p>No: TRX-{{ str_pad($transaction->id, 6, '0', STR_PAD_LEFT) }}</p>
    </div>

    <div class="transaction-info">
        <div class="info-row">
            <div class="info-label">Tanggal:</div>
            <div class="info-value">{{ $transaction->created_at->format('d F Y H:i:s') }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Jenis:</div>
            <div class="info-value">
                @if($transaction->type === 'masuk')
                    <span class="badge badge-masuk">TRANSAKSI MASUK</span>
                @else
                    <span class="badge badge-keluar">TRANSAKSI KELUAR</span>
                @endif
            </div>
        </div>
        @if($transaction->reference)
        <div class="info-row">
            <div class="info-label">Referensi:</div>
            <div class="info-value">{{ $transaction->reference }}</div>
        </div>
        @endif
        @if($transaction->description)
        <div class="info-row">
            <div class="info-label">Keterangan:</div>
            <div class="info-value">{{ $transaction->description }}</div>
        </div>
        @endif
    </div>

    <table>
        <thead>
            <tr>
                <th>Nama Barang</th>
                <th>Kode</th>
                <th class="text-center">Qty</th>
                <th class="text-right">Harga Satuan</th>
                <th class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $transaction->barang->nama_barang }}</td>
                <td>{{ $transaction->barang->kode_barang }}</td>
                <td class="text-center">{{ number_format($transaction->quantity) }}</td>
                <td class="text-right">Rp {{ number_format($transaction->price, 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($transaction->quantity * $transaction->price, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <div class="total-section">
        <div class="total-row">
            <strong>Subtotal:</strong> Rp {{ number_format($transaction->quantity * $transaction->price, 0, ',', '.') }}
        </div>
        <div class="grand-total">
            TOTAL: Rp {{ number_format($transaction->quantity * $transaction->price, 0, ',', '.') }}
        </div>
    </div>

    <div class="signature">
        <div class="signature-line"></div>
        <div class="signature-label">Tanda Tangan</div>
    </div>

    <div class="footer">
        <p>Nota ini dicetak secara otomatis pada: {{ now()->format('d F Y H:i:s') }}</p>
        <p>Terima kasih atas transaksi Anda!</p>
    </div>
</body>
</html>
