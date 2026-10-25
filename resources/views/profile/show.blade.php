<h2 class="text-xl text-[#2b4031] font-semibold mb-4">Edit Profile Saya</h2>
<form id="formProfile" action="{{ route('profile.update') }}" method="POST" class="space-y-4">
    @csrf
    @method('PUT')

    <div class="mb-4">
        <label class="block text-sm mb-1">Nama Lengkap</label>
        <input type="text" name="name" value="{{ old('name', $user->name ?? '') }}"
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-black transition" required>
    </div>
    <div class="mb-4">
        <label class="block text-sm mb-1">Username</label>
        <input type="text" name="username" value="{{ old('username', $user->username ?? '') }}"
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-black transition" required>
    </div>
    <div class="mb-4">
        <label class="block text-sm mb-1">Email</label>
        <input type="email" name="email" value="{{ old('email', $user->email ?? '') }}"
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-black transition" required>
    </div>

    <!-- Button -->
    <div class="flex justify-end gap-2">
        <button type="submit"
            class="px-4 py-2 bg-[#2b4031] text-white rounded round-lg text-sm">
            Simpan
        </button>
    </div>
</form>