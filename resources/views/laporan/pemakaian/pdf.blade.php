<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Persediaan</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #333;
        }

        .header {
            text-align: center;
            margin-bottom: 25px;
        }

        .header h2 {
            margin: 0;
            color: #2c3e50;
        }

        .header p {
            margin: 3px;
            font-size: 14px;
            color: #777;
        }

        .info {
            margin-bottom: 15px;
        }

        .info table {
            width: 100%;
        }

        .info td {
            padding: 3px;
        }

        table.report {
            width: 100%;
            border-collapse: collapse;
        }

        table.report th {
            background: #0D530E;
            color: white;
            border: 1px solid black;
            padding: 8px;
            text-align: center;
        }

        table.report td {
            border: 1px solid #999;
            padding: 7px;
        }

        table.report tbody tr:nth-child(even) {
            background: #f5f5f5;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .footer {
            margin-top: 35px;
            text-align: right;
        }

        .footer h3 {
            margin: 0;
            color: #2c3e50;
            font-size: 10px;
        }

        .footer p {
            margin: 3px;
            font-size: 8px;
            color: #777;
        }
    </style>
</head>

<body>

    <div class="header">
        <h2>LAPORAN PENGGUNAAN BAHAN BAKU</h2>
        <p>Sistem Manajemen Penggunaan Bahan Baku</p>
    </div>

    <div class="info">
        <table>
            <tr>
                <td><strong>Total Penggunaan</strong> : {{ $data->count() }} kali</td>
            </tr>
        </table>
    </div>

    <table class="report">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="10%">User</th>
                <th width="10%">Tanggal</th>
                <th width="10%">Tipe</th>
                <th width="15%">Nama Menu</th>
                <th width="10%">Terjual</th>
                <th width="10%">Nama Bahan</th>
                <th width="10%">Quantity</th>
            </tr>
        </thead>

        <tbody>
            @php
                $no = 1;
            @endphp

            @foreach($data as $item)
                @foreach($item->material as $material)
                    @php
                        $menu = $item->menu->first();
                    @endphp

                    <tr>
                        <td class="text-center">{{ $no++ }}</td>
                        <td class="text-center">{{ $item->user->name }}</td>
                        <td class="text-center">{{ \Carbon\Carbon::parse($item->usage_date)->format('d/m/Y') }}</td>
                        <td class="text-center">{{ ucfirst($item->type) }}</td>
                        <td class="text-center">{{ $menu?->menu->menu_name }}</td>
                        <td class="text-center">{{ $menu ? number_format($menu->quantity,0,',','.') . ' Menu' : '0 Menu' }}</td>
                        <td class="text-center">{{ $material->material->material_name }}</td>
                        <td class="text-center">{{ number_format($material->qty_out,0,',','.') }} {{ $material->material->unit->symbol }}
                        </td>
                    </tr>
                @endforeach
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <h3>Dicetak oleh Sistem Stok Bahan</h3>
        <p>Kulon Kota pada {{ now()->format('d F Y H:i') }}</p>
    </div>
</body>
</html>