@extends('layouts.app')

@section('content')

<!-- Header Section -->
<div class="flex items-center justify-between mb-4">
    <h1 class="text-2xl font-semibold">Laporan Bahan Baku</h1>
    <div class="flex gap-2">
        <a href="{{ route('laporan.pdf', $menu) }}"
            class="bg-red-600 text-white px-6 py-2 font-medium rounded-lg text-sm hover:bg-red-800 transition">
            Export PDF
        </a>
        <a href="{{ route('laporan.excel', $menu) }}"
            class="bg-green-600 text-white px-6 py-2 font-medium rounded-lg text-sm hover:bg-green-800 transition">
            Export Excel
        </a>
    </div>
</div>

<div class="flex">
    <!-- Toogle -->
    <div class="w-72 bg-gray-100 min-h-screen pr-12">
        <div id="subMenu" class="space-y-2">
            <a href="{{ route('laporan.menu','persediaan') }}"
                class="block px-3 py-2 rounded-lg text-sm {{ $menu=='persediaan' ? 'bg-[#2b4031] text-white font-medium' : 'hover:bg-gray-200' }}">
                Laporan Persediaan
            </a>
            <a href="{{ route('laporan.menu','pembelian') }}"
                class="block px-3 py-2 rounded-lg text-sm {{ $menu=='pembelian' ? 'bg-[#2b4031] text-white font-medium' : 'hover:bg-gray-200' }}">
                Laporan Pembelian
            </a>
            <a href="{{ route('laporan.menu','pemakaian') }}"
                class="block px-3 py-2 rounded-lg text-sm {{ $menu=='pemakaian' ? 'bg-[#2b4031] text-white font-medium' : 'hover:bg-gray-200' }}">
                Laporan Penggunaan
            </a>
            <a href="{{ route('laporan.menu','penyesuaian') }}"
                class="block px-3 py-2 rounded-lg text-sm {{ $menu=='penyesuaian' ? 'bg-[#2b4031] text-white font-medium' : 'hover:bg-gray-200' }}">
                Laporan Opname
            </a>
        </div>
    </div>
    @include("laporan.$menu.list")
</div>

<div id="LaporanModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white w-full max-w-3xl max-h-[90vh] p-6 rounded-xl relative flex flex-col">
        <button id="closeModal" class="mb-4 absolute top-4 right-4 text-gray-500">
            <i class="fa-solid fa-xmark"></i>
        </button>
        <div id="modalBody" class="p-6 overflow-y-auto max-h-[90vh]"></div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {

    const modal = document.getElementById('LaporanModal');
    const modalBody = document.getElementById('modalBody');

    // DETAIL
    document.addEventListener('click', function(e){

        const btn = e.target.closest('.btnDetailLaporan');

        if(!btn) return;

        e.preventDefault();

        fetch(btn.dataset.url)
            .then(res => {
                if(!res.ok){
                    throw new Error('Gagal mengambil data');
                }
                return res.text();
            })
            .then(html => {
                modalBody.innerHTML = html;
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            })
            .catch(error => console.error(error));
    });

    // CLOSE X
    document.getElementById('closeModal').addEventListener('click', function(){
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    });

    // CLOSE BACKDROP
    modal.addEventListener('click', function(e){
        if(e.target === modal){
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    });
});
</script>
@endpush