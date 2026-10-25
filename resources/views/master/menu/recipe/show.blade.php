@extends('layouts.app')

@section('content')
<!-- Header Section -->
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-semibold">
        <a href="{{ route('master.menu', 'menu') }}" class="mr-3 text-gray-500 hover:text-black transition">
            <i class="fa-solid fa-arrow-left"></i>
        </a>    
        Menu Standar Resep
    </h1>
    <a href="#" id="btnTambahRecipe"
        data-url="{{ route('recipe.create', $recipe->id) }}"
        class="bg-black text-white px-4 py-2 rounded-lg text-sm">
        Input Resep
    </a>
</div>

<div class="flex">
    <div class="w-1/3 bg-gray-100 min-h-screen p-4">
        <form id="formUpdateMenu" action="{{ route('menu.update', $recipe->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="my-4">
                <label class="block text-base font-medium mb-2">Nama Menu</label>
                <input type="text" name="menu_name" value="{{ $recipe->menu_name }}"
                    class="w-5/6 text-sm border rounded-lg px-4 py-3 bg-white focus:outline-none focus:ring-2 focus:ring-black">
            </div>
            <div class="my-4">
                <label class="block text-base font-medium mb-2">Kategori</label>
                <div class="relative w-5/6">
                    <select
                        name="category"
                        class="w-full appearance-none text-sm border rounded-lg px-4 py-3 pr-10 bg-white focus:outline-none focus:ring-2 focus:ring-black transition duration-200">
                        @foreach ($categories as $value => $label)
                            <option
                                value="{{ $value }}"
                                {{ $recipe->category == $value ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>

                    <!-- Icon Dropdown -->
                    <div class="absolute inset-y-0 right-4 flex items-center pointer-events-none">
                        <i class="fa-solid fa-chevron-down text-gray-500 text-xs"></i>
                    </div>
                </div>
            </div>
            <div class="my-4">
                <label class="block text-base font-medium mb-2">Harga Menu</label>
                <input type="number" name="selling_price" step="0.01" min="0" value="{{ $recipe->selling_price }}" placeholder="Masukkan harga menu"
                    class="w-5/6 text-sm border rounded-lg px-4 py-3 bg-white focus:outline-none focus:ring-2 focus:ring-black" required>
            </div>
            <div class="my-4">
                <label class="block text-base font-medium mb-2">Deskripsi Menu</label>
                <textarea
                    name="description" rows="4" placeholder="Masukkan deskripsi menu (tidak wajib diisi)"
                    class="w-5/6 text-sm border rounded-lg px-4 py-3 bg-white focus:outline-none focus:ring-2 focus:ring-black"
                >{{ $recipe->description }}</textarea>
            </div>
            
            <div class="mt-8 px-10">
                <button
                    type="submit"
                    class="w-5/6 bg-black text-white py-3 rounded-lg text-sm hover:bg-gray-800 transition">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

    <div class="flex-1 mt-6">
        <div class="bg-white rounded-xl shadow overflow-hidden">
            <table class="w-full text-sm text-left">
                
                <!-- Header -->
                <thead class="bg-gray-600 text-white uppercase text-xs">
                    <tr>
                        <th class="py-3 text-center">No</th>
                        <th class="px-4 py-3 text-center">Material</th>
                        <th class="px-4 py-3 text-center">Quantity</th>
                        <th class="px-4 py-3 text-center">Action</th>
                    </tr>
                </thead>

                <!-- Table -->
                <tbody class="divide-y">
                    @if ($recipe->recipeDetails->isEmpty())
                        <tr>
                            <td colspan="4" class="px-4 py-4 text-center text-gray-500">
                                Data resep menu tidak ditemukan.
                            </td>
                        </tr>
                    @else
                        @foreach ($recipe->recipeDetails as $item)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 text-center text-gray-600">{{ $loop->iteration }}</td>
                            <td class="px-4 py-3">
                                <div class="font-semibold text-center">{{ $item->material->material_name }}</div>
                            </td>
                            <td class="px-4 py-3 text-gray-600 text-center">
                                {{ $item->quantity }} {{ $item->material->unit->symbol }}
                            </td>

                            <td class="px-4 py-3 text-center">
                                <button 
                                    class="btnDeleteRecipe p-2 hover:bg-red-100 rounded" data-url="{{ route('recipe.destroy', $item->id) }}">
                                    <i class="fa-solid fa-trash text-red-400"></i>
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>

<div id="recipeModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white w-full max-w-lg p-6 rounded-xl relative">
        <button id="closeModal" class="mb-4 absolute top-4 right-4 text-gray-500">
            <i class="fa-solid fa-xmark"></i>
        </button>
        <div id="modalBody"></div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const btn = document.getElementById('btnTambahRecipe');
    const modal = document.getElementById('recipeModal');
    const modalBody = document.getElementById('modalBody');
    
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
        if (e.target.closest('#closeModal')) {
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

    // SUBMIT FORM (CREATE & EDIT)
    document.addEventListener('submit', function(e) {
        if (e.target.closest('#formRecipe')) {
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

    // DELETE RECIPE
    document.addEventListener('click', function(e) {
        const btn = e.target.closest('.btnDeleteRecipe');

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

// ADD RECIPE
document.addEventListener('click', function(e) {
    if (e.target.closest('#btnAddRecipe')) {
        let wrapper = document.getElementById('RecipeWrapper');
        let total = document.querySelectorAll('.recipeItem').length;
        let firstItem = document.querySelector('.recipeItem');
        let clone = firstItem.cloneNode(true);

        // RESET VALUE
        clone.querySelectorAll('input').forEach(input => {
            input.value = '';
        });

        clone.querySelectorAll('select').forEach(select => {
            select.selectedIndex = 0;
        });

        // UPDATE NAME
        clone.querySelector('select').name =
            `materials[${total}][material_id]`;

        clone.querySelector('input').name =
            `materials[${total}][quantity]`;

        wrapper.appendChild(clone);
    }

    // HAPUS RECIPE
    if (e.target.closest('.btnRemoveRecipe')) {
        let items = document.querySelectorAll('.recipeItem');
        
        if (items.length === 1) {

            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'warning',
                title: 'Minimal 1 material',
                text: 'Recipe harus memiliki minimal satu material.',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true
            });
            return;
        }
        e.target.closest('.recipeItem').remove();
    }
});

// UPDATE MENU
document.addEventListener('submit', function(e) {

    if (e.target.closest('#formUpdateMenu')) {

        e.preventDefault();

        let form = e.target;
        let url = form.action;
        let formData = new FormData(form);

        Swal.fire({
            title: 'Simpan perubahan?',
            text: 'Data menu akan diperbarui',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#000',
            cancelButtonColor: '#aaa',
            confirmButtonText: 'Simpan'
        }).then((result) => {

            if (result.isConfirmed) {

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

                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: response.message,
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 3000
                    });

                    setTimeout(() => {
                        window.location.reload();
                    }, 1000);
                })
                .catch(err => {

                    if (err.errors) {

                        let errorMsg = Object.values(err.errors)
                            .flat()
                            .join('\n');

                        Swal.fire({
                            icon: 'error',
                            title: 'Validasi gagal',
                            text: errorMsg
                        });

                    } else {

                        Swal.fire({
                            icon: 'error',
                            title: 'Terjadi kesalahan',
                            text: 'Gagal update menu'
                        });
                    }
                });
            }
        });
    }
});
</script>
@endpush