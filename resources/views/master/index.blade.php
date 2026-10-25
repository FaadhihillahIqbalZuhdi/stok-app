@extends('layouts.app')

@section('content')
<!-- Header Section -->
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl text-[#2b4031] font-semibold">Menu Master Data</h1>
    <a href="#" id="btnTambahMaster" data-url="{{ $createRoute }}"
        class="bg-[#2b4031] text-white px-8 py-2 rounded-lg text-sm">
        Input Data
    </a>
</div>

<div class="flex">
    <!-- Toogle -->
    <div class="w-72 bg-gray-100 min-h-screen pr-12">
        <div id="subMenu" class="space-y-2">
            <a href="{{ route('master.menu','category') }}"
                class="block px-3 py-2 rounded-lg text-sm {{ $menu=='category' ? 'bg-[#2b4031] text-white font-medium' : 'hover:bg-gray-200' }}">
                Category
            </a>
            <a href="{{ route('master.menu','unit') }}"
                class="block px-3 py-2 rounded-lg text-sm {{ $menu=='unit' ? 'bg-[#2b4031] text-white font-medium' : 'hover:bg-gray-200' }}">
                Material Units
            </a>
            <a href="{{ route('master.menu','material') }}"
                class="block px-3 py-2 rounded-lg text-sm {{ $menu=='material' ? 'bg-[#2b4031] text-white font-medium' : 'hover:bg-gray-200' }}">
                List Materials
            </a>
            <a href="{{ route('master.menu','menu') }}"
                class="block px-3 py-2 rounded-lg text-sm {{ $menu=='menu' ? 'bg-[#2b4031] text-white font-medium' : 'hover:bg-gray-200' }}">
                Recipe Menu
            </a>
        </div>
    </div>

    @include("master.$menu.list")
</div>

<div id="masterModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white w-full max-w-lg max-h-[90vh] overflow-y-auto p-6 rounded-xl relative">
        <button type="button" class="closeModal absolute top-4 right-4 text-gray-500">
            <i class="fa-solid fa-xmark"></i>
        </button>
        <div id="masterModalBody"></div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const btn = document.getElementById('btnTambahMaster');
    const modal = document.getElementById('masterModal');
    const modalBody = document.getElementById('masterModalBody');
    
    // OPEN INPUT MODAL
    btn.addEventListener('click', function(e) {
        e.preventDefault();

        let url = this.dataset.url;

        fetch(url)
            .then(res => res.text())
            .then(html => {
                modalBody.innerHTML = html;
                
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            });
    });

    // OPEN DETAIL MODAL
    document.addEventListener('click', function(e) {
        const target = e.target.closest('.btnDetailMaster');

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
        if (e.target.closest('#formMaster')) {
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
                    console.log(err);
                }
            });
        }
    });

    // EDIT MASTER
    document.addEventListener('click', function(e) {
        const btn = e.target.closest('.btnEditMaster');

        if (btn) {
            e.preventDefault();

            let url = btn.dataset.url;

            fetch(url)
                .then(res => res.text())
                .then(html => {
                    modalBody.innerHTML = html;
                    modal.classList.remove('hidden');
                    modal.classList.add('flex');
                });
        }
    });

    // DELETE MASTER
    document.addEventListener('click', function(e) {
        const btn = e.target.closest('.btnDeleteMaster');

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

function showAll() {
    const cards = document.querySelectorAll('.list-card');
    cards.forEach(card => card.classList.remove('hidden'));

    document.getElementById('viewAllButton').style.display = 'none';
    document.getElementById('hideButton').style.display = 'inline-block';
}

function hideExtra() {
    const cards = document.querySelectorAll('.list-card');
    cards.forEach((card, index) => {
        if (index >= 6) {
            card.classList.add('hidden');
        }
    });

    document.getElementById('viewAllButton').style.display = 'inline-block';
    document.getElementById('hideButton').style.display = 'none';
}
</script>
@endpush