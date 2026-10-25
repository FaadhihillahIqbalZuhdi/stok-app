<form id="formUser" action="{{ route('user.store') }}" method="POST">
    @csrf

    <div class="my-4">
        <label class="block text-base font-medium mb-1">Nama Lengkap</label>
        <input type="text" name="name" placeholder="Masukkan nama lengkap" 
            class="w-full text-sm border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-black" required>
    </div>
    <div class="my-4">
        <label class="block text-base font-medium mb-1">Posisi</label>
        <div class="relative">
            <select name="role_id"
                class="w-full appearance-none text-sm border rounded-lg px-3 py-2 pr-10 bg-white focus:outline-none focus:ring-2 focus:ring-black" required>
                <option value="">Pilih Posisi</option>
                @foreach($roles as $role)
                    <option value="{{ $role->id }}">{{ ucwords($role->name) }}</option>
                @endforeach
            </select>
            <div class="absolute inset-y-0 right-3 flex items-center pointer-events-none">
                <i class="fa-solid fa-chevron-down text-gray-500 text-xs"></i>
            </div>
        </div>
    </div>
    <div class="my-4">
        <label class="block text-base font-medium mb-1">Username</label>
        <input type="text" name="username" placeholder="Masukkan username" 
            class="w-full text-sm border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-black" required>
    </div>
    <div class="my-4">
        <label class="block text-base font-medium mb-1">Password</label>
        <input type="password" name="password" placeholder="Masukkan password"
            class="w-full text-sm border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-black" required>
    </div>
    <div class="my-4">
        <label class="block text-base font-medium mb-1">Email</label>
        <input type="email" name="email" placeholder="Masukkan email" 
            class="w-full text-sm border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-black" required>
    </div>
    
    <div class="flex justify-end">
        <button class="bg-black text-white px-4 py-2 rounded round-lg text-sm">
            Simpan
        </button>
    </div>
</form>