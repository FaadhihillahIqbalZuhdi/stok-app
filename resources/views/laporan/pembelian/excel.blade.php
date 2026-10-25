<table>
    <thead>
        <tr>
            <th colspan="8" style="font-size:18px;">LAPORAN PEMBELIAN BAHAN BAKU KULON KOTA</th>
        </tr>
        <tr>
            <th colspan="8">Tanggal Cetak : {{ now()->format('d/m/Y') }}</th>
        </tr>
        <tr></tr>
        <tr>
            <th>No</th>
            <th>User</th>
            <th>Tanggal</th>
            <th>No Invoice</th>
            <th>Nama Bahan</th>
            <th>Jumlah</th>
            <th>Harga/Kg</th>
            <th>Subtotal</th>
        </tr>
    </thead>

    <tbody>
        @php
            $no = 1;
        @endphp
        @foreach($data as $item)
            @foreach($item->detail as $detail)

                @php
                    $subtotal = ($detail->quantity / 1000) * $detail->material->purchase_price;
                @endphp
                <tr>
                    <td>{{ $no++ }}</td>
                    <td>{{ $item->user->name }}</td>
                    <td>{{ \Carbon\Carbon::parse($item->transaction_date)->format('d/m/Y') }}</td>
                    <td>{{ $item->transaction_code }}</td>
                    <td>{{ $detail->material->material_name }}</td>
                    <td>{{ number_format($detail->quantity,0,',','.') }} {{ $detail->material->unit->symbol }}</td>
                    <td>Rp {{ number_format($detail->material->purchase_price,0,',','.') }}</td>
                    <td>Rp {{ number_format($subtotal,0,',','.') }}</td>
                </tr>
            @endforeach
        @endforeach
    </tbody>
</table>