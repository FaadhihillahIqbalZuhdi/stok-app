@extends('layouts.app')

@section('content')
<!-- Header Section -->
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl text-[#2b4031] font-semibold">Menu Manajemen Stok</h1>
    @if($createRoute)
        <a href="#" id="btnTambahStock" data-url="{{ $createRoute }}"
            class="bg-[#2b4031] text-white px-4 py-2 rounded-lg text-sm">
            Input Data
        </a>
    @endif
</div>

<div class="flex">
    <!-- Toogle -->
    <div class="w-72 bg-gray-100 min-h-screen pr-12">
        <div id="subMenu" class="space-y-2">
            <a href="{{ route('stock.menu','in') }}"
                class="block px-3 py-2 rounded-lg text-sm {{ $menu=='in' ? 'bg-[#2b4031] text-white font-medium' : 'hover:bg-gray-200' }}">
                Stok Masuk
            </a>
            <a href="{{ route('stock.menu','out') }}"
                class="block px-3 py-2 rounded-lg text-sm {{ $menu=='out' ? 'bg-[#2b4031] text-white font-medium' : 'hover:bg-gray-200' }}">
                Stok Keluar
            </a>
            <a href="{{ route('stock.menu','opname') }}"
                class="block px-3 py-2 rounded-lg text-sm {{ $menu=='opname' ? 'bg-[#2b4031] text-white font-medium' : 'hover:bg-gray-200' }}">
                Stok Opname
            </a>
            @if(auth()->user()->isAdmin())
            <a href="{{ route('stock.menu','history') }}"
                class="block px-3 py-2 rounded-lg text-sm {{ $menu=='history' ? 'bg-[#2b4031] text-white font-medium' : 'hover:bg-gray-200' }}">
                Riwayat Stok
            </a>
            @endif
        </div>
    </div>

    @include("stock.$menu.list")
</div>

<div id="stockModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white w-full max-w-3xl max-h-[90vh] p-6 rounded-xl relative flex flex-col">
        <button type="button" class="closeModal mb-4 absolute top-4 right-4 text-gray-500">
            <i class="fa-solid fa-xmark"></i>
        </button>
        <div id="stockModalBody" class="p-6 overflow-y-auto max-h-[90vh]"></div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const btn = document.getElementById('btnTambahStock');
    const modal = document.getElementById('stockModal');
    const modalBody = document.getElementById('stockModalBody');

    // Toogle Stock Out
    function initStockForm() {
        const production = document.getElementById('productionSection');
        const adjustment = document.getElementById('adjustmentSection');

        if (!production || !adjustment) return;
        const radios = document.querySelectorAll("input[name='type']");
        const cards = document.querySelectorAll(".transaction-option");

        function toggleForm() {
            const selected = document.querySelector("input[name='type']:checked");
            if (!selected) return;
            cards.forEach(card => {
                card.classList.remove(
                    'border-black',
                    'bg-black',
                    'text-white',
                );
                card.classList.add('border-gray-300');
            });

            const activeCard = selected.closest('.transaction-option');
            activeCard.classList.remove('border-gray-300');
            activeCard.classList.add(
                'border-black',
                'bg-black',
                'text-white',
                'py-2', 'px-4'
            );

            if (selected.value === 'production') {
                production.classList.remove('hidden');
                adjustment.classList.add('hidden');
            } else {
                production.classList.add('hidden');
                adjustment.classList.remove('hidden');
            }
        }
        radios.forEach(radio => {
            radio.addEventListener('change', toggleForm);
        });
        toggleForm();
    }
    
    // OPEN INPUT MODAL
    if (btn) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();

            let url = this.dataset.url;

            fetch(url)
                .then(res => res.text())
                .then(html => {
                    modalBody.innerHTML = html;
                    initStockForm();
                    modal.classList.remove('hidden');
                    modal.classList.add('flex');
                });
        });
    }

    // OPEN DETAIL MODAL
    document.addEventListener('click', function(e) {
        const target = e.target.closest('.btnDetailStock');

        if (target) {
            e.preventDefault();

            let url = target.dataset.url;

            fetch(url)
                .then(res => res.text())
                .then(html => {
                    modalBody.innerHTML = html;
                    modal.classList.remove('hidden');
                    modal.classList.add('flex');
                });
        }
    });

    // CLOSE MODAL (TOMBOL X)
    document.addEventListener('click', function(e) {
        if (e.target.closest('.closeModal')) {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    });

    // CLOSE MODAL (KLIK BACKDROP)
    modal.addEventListener('click', function(e) {
        if (e.target === modal) {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    });

    // DROPDOWN MENU
    document.addEventListener('click', function(e) {
        if (e.target.closest('.btnMenu')) {
            e.stopPropagation();

            document.querySelectorAll('.dropdownMenu').forEach(menu => {
                menu.classList.add('hidden');
            });

            const menu = e.target.closest('.relative').querySelector('.dropdownMenu');
            menu.classList.toggle('hidden');
        } else {
            document.querySelectorAll('.dropdownMenu').forEach(menu => {
                menu.classList.add('hidden');
            });
        }
    });

    document.addEventListener('click', function(e) {
        if (e.target.closest('.btnMenu') || e.target.closest('.dropdownMenu')) {
            e.stopPropagation();
        }
    });

    // SUBMIT FORM (CREATE & EDIT)
    document.addEventListener('submit', function(e) {
        if (e.target.closest('#formStock')) {
            e.preventDefault();

            let form = e.target;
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
                    icon: 'success',
                    title: response.message
                });

                modal.classList.add('hidden');
                modal.classList.remove('flex');

                setTimeout(() => {
                    window.location.reload();
                }, 1000);
            })
            .catch(err => {
                if (err.errors) {
                    let errorMsg = Object.values(err.errors).flat().join('\n');

                    Swal.fire({
                        icon: 'error',
                        title: 'Validasi gagal',
                        text: errorMsg
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: err.message || 'Terjadi kesalahan.'
                    });
                }
            });
        }
    });

    // EDIT STOCK
    document.addEventListener('click', function(e) {
        const btn = e.target.closest('.btnEditStock');

        if (btn) {
            e.preventDefault();

            let url = btn.dataset.url;

            fetch(url)
                .then(res => res.text())
                .then(html => {
                    modalBody.innerHTML = html;
                    initStockForm();
                    modal.classList.remove('hidden');
                    modal.classList.add('flex');
                });
        }
    });

    // DELETE STOCK
    document.addEventListener('click', function(e) {
        const btn = e.target.closest('.btnDeleteStock');

        if (btn) {
            e.preventDefault();

            let url = btn.dataset.url;

            Swal.fire({
                title: 'Yakin hapus?',
                text: "Data tidak bisa dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#000',
                cancelButtonColor: '#aaa',
                confirmButtonText: 'Hapus'
            }).then((result) => {
                if (result.isConfirmed) {

                    fetch(url, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Accept': 'application/json'
                        }
                    })
                    .then(res => res.json())
                    .then(response => {
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil!',
                                text: response.message,
                                position: 'top-end',
                                toast: true,
                                showConfirmButton: false,
                                timer: 3000
                            });

                            setTimeout(() => {
                                window.location.reload();
                            }, 1000);
                        }
                    });
                }
            });
        }
    });

});
</script>
@endpush