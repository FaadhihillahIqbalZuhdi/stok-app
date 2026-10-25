<table>
    <thead>
        <tr>
            <th colspan="9" style="font-size:18px;">LAPORAN PERSEDIAAN BAHAN BAKU KULON KOTA</th>
        </tr>
        <tr>
            <th colspan="9">
                Tanggal Cetak : {{ now()->format('d-m-Y') }}
            </th>
        </tr>
        <tr></tr>
        <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>User</th>
            <th>Kode Bahan</th>
            <th>Nama Bahan</th>
            <th>Stok Sistem</th>
            <th>Stok Fisik</th>
            <th>Selisih</th>
            <th>Status</th>
        </tr>
    </thead>

    <tbody>
        @foreach($data as $item)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $item->opname_date }}</td>
            <td>{{ $item->user->name }}</td>
            <td>{{ $item->material->material_code }}</td>
            <td>{{ $item->material->material_name }}</td>
            <td>{{ $item->system_stock }} {{ $item->material->unit->symbol }}</td>
            <td>{{ $item->actual_stock }} {{ $item->material->unit->symbol }}</td>
            <td>{{ $item->difference }}</td>
            <td>{{ $item->note }}</td>
        </tr>
        @endforeach
    </tbody>
</table>