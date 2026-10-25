<table>
    <thead>
        <tr>
            <th colspan="8" style="font-size:18px;">LAPORAN PENGGUNAAN BAHAN BAKU KULON KOTA</th>
        </tr>
        <tr>
            <th colspan="8">Tanggal Cetak : {{ now()->format('d/m/Y') }}</th>
        </tr>
        <tr></tr>
        <tr>
            <th>No</th>
            <th>User</th>
            <th>Tanggal</th>
            <th>Tipe</th>
            <th>Nama Menu</th>
            <th>Terjual</th>
            <th>Nama Bahan</th>
            <th>Quantity</th>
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
                    <td>{{ $no++ }}</td>
                    <td>{{ $item->user->name }}</td>
                    <td>{{ \Carbon\Carbon::parse($item->usage_date)->format('d/m/Y') }}</td>
                    <td>{{ ucfirst($item->type) }}</td>
                    <td>{{ $menu?->menu->menu_name }}</td>
                    <td>{{ $menu ? number_format($menu->quantity,0,',','.') . ' Menu' : '0 Menu' }}</td>
                    <td>{{ $material->material->material_name }}</td>
                    <td>{{ number_format($material->qty_out,0,',','.') }} {{ $material->material->unit->symbol }}
                    </td>
                </tr>
            @endforeach
        @endforeach
    </tbody>
</table>