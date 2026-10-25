<h2 class="text-xl text-[#2b4031] font-semibold mb-4">Update Password</h2>
<form id="formProfile" action="{{ route('profile.password') }}" method="POST" class="space-y-4">
    @csrf
    @method('PUT')

    <div class="mb-4">
        <label class="block text-sm mb-1">Password Saat Ini</label>
        <input type="password" id="current_password" name="current_password"
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-black transition" required>
    </div>
    <div class="mb-4">
        <label class="block text-sm mb-1">Password Baru</label>
        <input type="password" id="new_password" name="new_password"
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-black transition" required>
    </div>
    <div class="mb-4">
        <label class="block text-sm mb-1">Konfirmasi Password Baru</label>
        <input type="password" id="new_password_confirmation" name="new_password_confirmation"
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