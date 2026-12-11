<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

/**
 * Controller untuk mengelola profil pengguna, verifikasi ulang data siswa, dan penghapusan akun.
 */
class ProfileController extends Controller
{
    /**
     * Menampilkan halaman profil pengguna beserta ringkasan ekskul dan kehadiran (khusus Siswa).
     */
    public function index(Request $request): View
    {
        $user = $request->user();
        $pendaftarans = collect();
        $totalKehadiran = 0;
        $totalPrestasi = 0;

        if ($user->role === 'Siswa') {
            $pendaftarans = \App\Models\Pendaftaran::with(['ekstrakurikuler', 'senibudaya'])
                ->where('siswa_id', $user->id)
                ->where('status', 'Diterima')
                ->get()
                ->filter(fn ($p) => $p->kegiatan !== null);

            $totalKehadiran = \App\Models\Absensi::where('siswa_id', $user->id)
                ->where('status', 'Hadir')
                ->count();

            $totalPrestasi = 0;
        }

        return view('profile.index', [
            'user' => $user,
            'pendaftarans' => $pendaftarans,
            'totalKehadiran' => $totalKehadiran,
            'totalPrestasi' => $totalPrestasi,
        ]);
    }

    /**
     * Menampilkan formulir edit profil dasar (nama dan email).
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Menampilkan formulir verifikasi ulang data identitas pengguna.
     */
    public function verify(Request $request): View
    {
        return view('profile.verify', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Menyimpan hasil verifikasi ulang data akun (nama, NIP/NIS, rombel, kelas).
     */
    public function storeVerify(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nip_nis' => ['required', 'string', 'max:50'],
            'rombel' => ['required', 'string', 'max:50'],
            'kelas' => ['required', 'string', 'max:20'],
            'persetujuan' => ['accepted'],
        ]);

        $user = $request->user();
        $idColumn = $user instanceof \App\Models\Siswa ? 'nis' : 'nip';

        $data = [
            'name' => $validated['name'],
            $idColumn => $validated['nip_nis'],
        ];

        if ($user instanceof \App\Models\Siswa) {
            $data['rombel'] = $validated['rombel'];
            $data['kelas'] = $validated['kelas'];
        }

        $user->update($data);

        return Redirect::route('profile.index')->with('success', 'Data akun berhasil diverifikasi ulang!');
    }

    /**
     * Memperbarui informasi profil akun; reset verifikasi email jika alamat email berubah.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Menghapus akun pengguna secara permanen setelah validasi password saat ini.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
