<table>
    <thead>
        <tr>
            <th colspan="6" style="font-size:18px;">LAPORAN PERSEDIAAN BAHAN BAKU KULON KOTA</th>
        </tr>
        <tr>
            <th colspan="6">
                Tanggal Cetak : {{ now()->format('d-m-Y') }}
            </th>
        </tr>
        <tr></tr>
        <tr>
            <th>No</th>
            <th>Kode Bahan</th>
            <th>Nama Bahan</th>
            <th>Stok Saat Ini</th>
            <th>Safety Stock</th>
            <th>Harga/Kg</th>
        </tr>
    </thead>

    <tbody>
        @foreach($data as $item)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $item->material_code }}</td>
            <td>{{ $item->material_name }}</td>
            <td>{{ $item->current_stock }} {{ $item->unit->symbol }}</td>
            <td>{{ optional($item->currentEoq)->safety_stock ?? '-' }} {{ $item->unit->symbol }}</td>
            <td>{{ $item->purchase_price }}</td>
        </tr>
        @endforeach
    </tbody>
</table>