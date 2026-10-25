<header class="bg-white border-b px-4 py-4 md:px-6 md:py-4 relative flex flex-col md:flex-row items-start md:items-center gap-4">
    <!-- Logo (LEFT) -->
    <div class="flex-1">
        <h1 class="text-[#2b4031] text-3xl font-bold tracking-wide">KULON KOTA</h1>
    </div>

    <!-- MENU (CENTER ABSOLUTE) -->
    <div class="absolute left-1/2 transform -translate-x-1/2 z-10">
        <div class="flex items-center gap-2 bg-gray-100 p-1 rounded-xl">

            <a href="{{ route('dashboard') }}"
               class="px-4 py-2 rounded-lg text-sm font-medium transition
               {{ request()->routeIs('dashboard') ? 'bg-[#2b4031] text-white' : 'text-gray-600 hover:bg-gray-200' }}">
                Dashboard
            </a>
            @if(auth()->user()->isAdmin())
            <a href="{{ route('master') }}"
               class="px-4 py-2 rounded-lg text-sm font-medium transition
               {{ request()->routeIs('master*') ? 'bg-[#2b4031] text-white' : 'text-gray-600 hover:bg-gray-200' }}">
                Master
            </a>
            @endif
            <a href="{{ route('stock') }}"
               class="px-4 py-2 rounded-lg text-sm font-medium transition
               {{ request()->routeIs('stock*') ? 'bg-[#2b4031] text-white' : 'text-gray-600 hover:bg-gray-200' }}">
                Manajemen
            </a>
            @if(auth()->user()->isAdmin())
            <a href="{{ route('analisis') }}"
               class="px-4 py-2 rounded-lg text-sm font-medium transition
               {{ request()->routeIs('analisis*') ? 'bg-[#2b4031] text-white' : 'text-gray-600 hover:bg-gray-200' }}">
                Analisis
            </a>
            @endif
            <a href="{{ route('laporan') }}"
               class="px-4 py-2 rounded-lg text-sm font-medium transition
               {{ request()->routeIs('laporan*') ? 'bg-[#2b4031] text-white' : 'text-gray-600 hover:bg-gray-200' }}">
                Laporan
            </a>
        </div>
    </div>

    <!-- RIGHT -->
    <div class="flex-1 flex justify-end relative">
        <div class="flex items-center gap-3">
            <!-- BUTTON PROFILE -->
            <button type="button" id="profileBtn"
                class="w-9 h-9 rounded-full bg-[#2b4031] flex items-center justify-center font-semibold text-white">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </button>

            <!-- DROPDOWN -->
            <div id="profileDropdown" class="hidden absolute right-0 top-12 w-64 bg-white rounded-xl shadow-lg border p-4 z-50">
                <!-- User Info -->
                <div class="mb-2">
                    <p class="font-semibold text-[#2b4031] text-sm">{{ ucwords(auth()->user()->name) }}</p>
                    <p class="text-gray-500 text-xs">{{ auth()->user()->email }}</p>
                </div>
                <hr class="my-2">

                <!-- MENU -->
                <div class="py-1">
                    <a href="#" class="w-full flex items-center gap-3 px-2 py-2 text-sm hover:bg-gray-50 btnEditProfile"
                        data-url="{{ route('profile.show') }}">
                        <i class="fa-regular fa-user"></i>
                        Profile Saya
                    </a>

                    <a href="#" class="w-full flex items-center gap-3 px-2 py-2 text-sm hover:bg-gray-50 btnEditProfile"
                        data-url="{{ route('profile.password.form') }}">
                        <i class="fa-solid fa-key"></i>
                        Ganti Password
                    </a>

                    @if(auth()->user()->isAdmin())
                    <a href="{{ route('user.index') }}" class="flex items-center gap-3 px-2 py-2 text-sm text-gray-700 hover:bg-gray-50">
                        <i class="fa-solid fa-users w-5"></i>Manajemen User
                    </a>
                    @endif
                </div>
                <hr class="my-2">

                <!-- LOGOUT -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button
                        class="w-full text-left text-sm text-red-500 hover:bg-gray-100 px-3 py-2 rounded-lg">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>

<div id="profileModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white w-full max-w-lg max-h-[90vh] overflow-y-auto p-6 rounded-xl relative">
        <button type="button" class="closeModal absolute top-4 right-4 text-gray-500">
            <i class="fa-solid fa-xmark"></i>
        </button>
        <div id="profileModalBody"></div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('profileModal');
    const modalBody = document.getElementById('profileModalBody');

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

    // SUBMIT FORM (CREATE & EDIT)
    document.addEventListener('submit', function(e) {
        if (e.target.closest('#formProfile')) {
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
        const btn = e.target.closest('.btnEditProfile');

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
});
</script>
@endpush