@extends('layouts.app')

@section('content')
<!-- Header Section -->
<div class="flex items-center justify-between mb-4">
    <h1 class="text-2xl text-[#2b4031] font-semibold">Manajemen User</h1>
    <a href="#" id="btnTambahUser" data-url="{{ route('user.create') }}"
        class="bg-[#2b4031] text-white px-8 py-2 rounded-lg text-sm">
        Input User
    </a>
</div>

<div class="flex">
    <div class="w-96 bg-gray-100 min-h-screen py-4">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 px-10 py-8 sticky top-6">
            <h2 class="text-lg font-semibold text-[#2b4031] mb-6">Ringkasan User</h2>
            <div class="space-y-6">
                <!-- Total User -->
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-blue-100 flex items-center justify-center">
                        <i class="fa-solid fa-users text-blue-600 text-lg"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Total User</p>
                        <p class="text-2xl font-bold text-[#2b4031]">{{ $totalUser }}</p>
                    </div>
                </div>
                <hr>
                <!-- Admin -->
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-yellow-100 flex items-center justify-center">
                        <i class="fa-solid fa-user-shield text-yellow-600 text-lg"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Admin / Owner</p>
                        <p class="text-2xl font-bold text-[#2b4031]">{{ $totalAdmin }}</p>
                    </div>
                </div>
                <hr>
                <!-- Employee -->
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-green-100 flex items-center justify-center">
                        <i class="fa-solid fa-user text-green-600 text-lg"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Employee</p>
                        <p class="text-2xl font-bold text-[#2b4031]">{{ $totalEmployee }}</p>
                    </div>
                </div>
            </div>
            <div class="border-t border-dashed border-gray-300 my-6"></div>

            <div>
                <h3 class="text-base font-semibold text-[#2b4031] mb-5">Role pada Sistem</h3>
                <div class="space-y-2">
                    <div class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-[#2b4031]"></span>
                        <span class="text-sm text-gray-600">
                            <strong>Admin / Owner</strong>
                        </span>
                    </div>
                    <p class="text-xs text-gray-500 ml-4">Mengelola seluruh data master, stok, EOQ, laporan, dan pengguna.</p>

                    <div class="flex items-center gap-2 mt-4">
                        <span class="w-2 h-2 rounded-full bg-[#2b4031]"></span>
                        <span class="text-sm text-gray-600">
                            <strong>Employee</strong>
                        </span>
                    </div>
                    <p class="text-xs text-gray-500 ml-4">Mengelola data operasional sesuai hak akses yang diberikan.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="flex-1 py-4 px-8">
        <!-- Search -->
        <div class="flex items-center gap-2 mb-4">
            <form action="{{ route('user.index') }}" method="GET" class="flex w-full gap-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search data pengguna"
                    class="flex-1 px-4 py-2 rounded-lg border focus:outline-none focus:ring-2 focus:ring-black">

                <button type="submit" class="px-4 py-2 border rounded-lg text-sm">Search</button>
            </form>
        </div>

        <!-- Table -->
        <div class="bg-white rounded-xl shadow">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-100 border-b">
                    <tr>
                        <th class="px-6 py-3 text-[#2b4031] text-sm text-center">No</th>
                        <th class="px-8 py-3 text-[#2b4031] text-sm text-center">Posisi</th>
                        <th class="px-6 py-3 text-sm text-[#2b4031] text-center">Nama Lengkap</th>
                        <th class="px-8 py-3 text-[#2b4031] text-sm text-center">Username</th>
                        <th class="px-4 py-3 text-[#2b4031] text-sm text-center">Email</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>

                <tbody class="divide-y">
                    @forelse ($user as $item)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 text-center">{{ $loop->iteration }}</td>
                            <td class="px-4 py-3 text-center">
                                {{ $item->role->name ?? '-' }}
                            </td>
                            <td class="px-4 py-3 text-center">
                                {{ $item->name ?? '-' }}
                            </td>
                            <td class="px-4 py-3 text-center">
                                {{ $item->username ?? '-' }}
                            </td>
                            <td class="px-4 py-3 text-center">
                                {{ $item->email ?? '-' }}
                            </td>

                            <td class="px-4 py-3 text-right">
                                <div class="mr-4">
                                    <button 
                                        class="btnDeleteUser p-2 hover:bg-gray-100 rounded" data-url="{{ route('user.destroy', $item->id) }}">
                                        <i class="fa-solid fa-trash text-red-400"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7"
                                class="px-6 py-6 text-center text-gray-500">
                                Data stok masuk tidak ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($user->hasPages())
        <div class="flex justify-center py-6">
            <div class="flex border border-gray-400 rounded overflow-hidden">
                @if($user->onFirstPage())
                    <span class="p-2 text-xs text-gray-400 border-r">&lt;&lt;</span>
                @else
                    <a href="{{ $user->previousPageUrl() }}" class="p-2 text-xs hover:bg-gray-100 border-r">
                        &lt;&lt;
                    </a>
                @endif

                @for($i = 1; $i <= $user->lastPage(); $i++)
                    <a href="{{ $user->url($i) }}" class="px-4 py-2 text-xs border-r {{ $i == $user->currentPage() ? 'bg-black text-white' : 'hover:bg-gray-300' }}">
                        {{ $i }}
                    </a>
                @endfor

                @if($user->hasMorePages())
                    <a href="{{ $user->nextPageUrl() }}"
                    class="p-2 text-xs hover:bg-gray-100">
                        &gt;&gt;
                    </a>
                @else
                    <span class="p-2 text-xs text-gray-400">&gt;&gt;</span>
                @endif
            </div>
        </div>
        @endif
    </div>
</div>

<div id="userModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white w-full max-w-lg max-h-[90vh] overflow-y-auto p-6 rounded-xl relative">
        <button type="button" class="closeModal absolute top-4 right-4 text-gray-500">
            <i class="fa-solid fa-xmark"></i>
        </button>
        <div id="userModalBody"></div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const btn = document.getElementById('btnTambahUser');
    const modal = document.getElementById('userModal');
    const modalBody = document.getElementById('userModalBody');
    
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

    document.addEventListener('click', function(e) {
        if (e.target.closest('.btnMenu') || e.target.closest('.dropdownMenu')) {
            e.stopPropagation();
        }
    });

    // SUBMIT FORM (CREATE & EDIT)
    document.addEventListener('submit', function(e) {
        if (e.target.closest('#formUser')) {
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

    // DELETE DATA
    document.addEventListener('click', function(e) {
        const btn = e.target.closest('.btnDeleteUser');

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