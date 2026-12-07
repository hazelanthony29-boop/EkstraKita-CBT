<x-app-layout>
    <div class="max-w-3xl mx-auto py-6">
        <div class="mb-6">
            <a href="{{ route('profile.index') }}" class="inline-flex items-center text-sm font-medium text-gray-500 hover:text-gray-900 transition">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
                Kembali ke Profil Saya
            </a>
        </div>

        <div class="mb-8">
            <h1 class="text-3xl font-extrabold text-gray-900 mb-2">Verifikasi Ulang Akun</h1>
            <p class="text-sm text-gray-500">Periksa dan lengkapi kembali data dirimu (Nama, NIS, Rombel, dan Kelas) agar sesuai dengan data sekolah.</p>
        </div>

        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl mb-6 text-sm">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="surface-card rounded-3xl px-6 py-8 md:px-12 md:py-10">
            <div class="flex items-center mb-8 pb-6 border-b border-gray-100">
                <div class="w-12 h-12 rounded-full bg-[#111827] text-white flex items-center justify-center font-bold text-lg mr-4 shrink-0">
                    {{ substr($user->name, 0, 1) }}
                </div>
                <div>
                    <h2 class="text-lg font-bold text-gray-900">{{ $user->name }}</h2>
                    <p class="text-xs text-gray-500">{{ $user->email }} • {{ $user->role }}</p>
                </div>
            </div>

            <form action="{{ route('profile.verify.store') }}" method="POST">
                @csrf

                <!-- Nama Lengkap -->
                <div class="mb-6">
                    <label for="name" class="block text-sm font-bold text-gray-900 mb-2">Nama Lengkap</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required placeholder="Masukkan nama lengkap" class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-gray-900 focus:ring-[#3B82F6] focus:border-[#3B82F6] text-sm">
                </div>

                <!-- NIS -->
                <div class="mb-6">
                    <label for="nip_nis" class="block text-sm font-bold text-gray-900 mb-2">{{ $user->role === 'Siswa' ? 'NIS' : 'NIP' }}</label>
                    <input type="text" id="nip_nis" name="nip_nis" value="{{ old('nip_nis', $user->nip_nis) }}" required placeholder="Contoh: 12510979" class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-gray-900 focus:ring-[#3B82F6] focus:border-[#3B82F6] text-sm">
                </div>

                <!-- Kelas & Rombel -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label for="kelas" class="block text-sm font-bold text-gray-900 mb-2">Kelas</label>
                        <div class="relative">
                            <select id="kelas" name="kelas" required class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-gray-900 focus:ring-[#3B82F6] focus:border-[#3B82F6] appearance-none cursor-pointer text-sm">
                                <option value="">Pilih Kelas</option>
                                @foreach(['X', 'XI', 'XII'] as $tingkat)
                                    <option value="{{ $tingkat }}" {{ old('kelas', $user->kelas) === $tingkat ? 'selected' : '' }}>
                                        Kelas {{ $tingkat }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-500">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label for="rombel" class="block text-sm font-bold text-gray-900 mb-2">Rombel</label>
                        <input type="text" id="rombel" name="rombel" value="{{ old('rombel', $user->rombel) }}" required placeholder="Contoh: PPLG XI-4" class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-gray-900 focus:ring-[#3B82F6] focus:border-[#3B82F6] text-sm">
                    </div>
                </div>

                <!-- Checkbox Verifikasi -->
                <div class="flex items-start mb-8">
                    <div class="flex items-center h-5">
                        <input id="persetujuan" name="persetujuan" type="checkbox" required class="w-5 h-5 bg-white border-gray-300 rounded text-[#111827] focus:ring-[#3B82F6] cursor-pointer">
                    </div>
                    <div class="ml-3 text-sm">
                        <label for="persetujuan" class="font-medium text-gray-500 cursor-pointer">
                            Saya menyatakan bahwa data nama, NIS, rombel, dan kelas di atas sudah benar dan sesuai dengan identitas resmi saya.
                        </label>
                    </div>
                </div>

                <!-- Buttons -->
                <div class="flex flex-col space-y-3">
                    <button type="submit" class="w-full flex justify-center items-center py-3.5 px-4 border border-transparent rounded-xl shadow-sm text-sm font-bold text-white bg-[#111827] hover:bg-[#1F2937] transition focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#3B82F6]">
                        Simpan & Verifikasi Ulang
                    </button>
                    <a href="{{ route('profile.index') }}" class="w-full flex justify-center items-center py-3.5 px-4 border border-gray-200 rounded-xl shadow-sm text-sm font-bold text-gray-700 bg-white hover:bg-gray-50 transition focus:outline-none">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
