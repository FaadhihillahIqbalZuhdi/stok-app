@extends('layouts.app')

@section('content')

<!-- Header Section -->
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl text-[#2b4031] font-semibold">Analisis Perhitungan</h1>
    <form id="formCalculateEOQ" action="{{ route('eoq.calculate') }}" method="POST">
        @csrf
        <button id="calculateEOQ" type="submit"
            class="bg-[#2b4031] text-white px-6 py-2 font-medium rounded-lg text-sm hover:bg-gray-800 transition">
            Refresh Perhitungan
        </button>
    </form>
</div>

<div class="flex">
    <!-- Toogle -->
    <div class="w-72 bg-gray-100 min-h-screen pr-12">
        <div id="subMenu" class="space-y-2">
            <a href="{{ route('analisis.menu','eoq') }}"
                class="block px-3 py-2 rounded-lg text-sm {{ $menu=='eoq' ? 'bg-[#2b4031] text-white font-medium' : 'hover:bg-gray-200' }}">
                Perhitungan EOQ
            </a>
            <a href="{{ route('analisis.menu','safety') }}"
                class="block px-3 py-2 rounded-lg text-sm {{ $menu=='safety' ? 'bg-[#2b4031] text-white font-medium' : 'hover:bg-gray-200' }}">
                Safety Stock
            </a>
            <a href="{{ route('analisis.menu','reorder') }}"
                class="block px-3 py-2 rounded-lg text-sm {{ $menu=='reorder' ? 'bg-[#2b4031] text-white font-medium' : 'hover:bg-gray-200' }}">
                Reorder Point
            </a>
            <a href="{{ route('analisis.menu','status') }}"
                class="block px-3 py-2 rounded-lg text-sm {{ $menu=='status' ? 'bg-[#2b4031] text-white font-medium' : 'hover:bg-gray-200' }}">
                Status Material
            </a>
            <a href="{{ route('analisis.menu','rekomendasi') }}"
                class="block px-3 py-2 rounded-lg text-sm {{ $menu=='rekomendasi' ? 'bg-[#2b4031] text-white font-medium' : 'hover:bg-gray-200' }}">
                Rekomendasi Pembelian
            </a>
        </div>
    </div>
    @include("analisis.$menu.list")
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('submit', function (e) {

    if (e.target.closest('#formCalculateEOQ')) {
        e.preventDefault();

        let form = e.target;
        let button = document.getElementById('calculateEOQ');

        button.disabled = true;
        button.innerHTML = 'Menghitung...';

        let url = form.action;
        let formData = new FormData(form);

        fetch(url, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            },
            body: formData
        })

        .then(async res => {
            let data = await res.json();

            if (!res.ok) {
                throw data;
            }
            return data;
        })

        .then(response => {
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true
            });

            Toast.fire({
                icon: response.status,
                title: response.message
            });

            setTimeout(() => {
                window.location.reload();
            }, 1200);
        })

        .catch(err => {
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true
            });

            if (err.message) {
                Toast.fire({
                    icon: err.status ?? 'error',
                    title: err.message
                });

            } else if (err.errors) {
                let errorMsg = Object.values(err.errors).flat().join('<br>');

                Swal.fire({
                    icon: 'error',
                    title: 'Validasi gagal',
                    html: errorMsg
                });

            } else {
                Toast.fire({
                    icon: 'error',
                    title: 'Terjadi kesalahan pada server.'
                });
            }
        })

        .finally(() => {
            button.disabled = false;
            button.innerHTML = 'Hitung EOQ';
        });
    }
});
</script>
@endpush