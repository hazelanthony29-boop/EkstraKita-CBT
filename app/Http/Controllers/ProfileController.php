<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile dashboard.
     */
    public function index(Request $request): View
    {
        $user = $request->user();
        $pendaftarans = collect();
        $totalKehadiran = 0;
        $totalPrestasi = 0;

        if ($user->role === 'Siswa') {
            $pendaftarans = \App\Models\Pendaftaran::with('ekstrakurikuler')
                ->where('siswa_id', $user->id)
                ->where('status', 'Diterima')
                ->get()
                ->filter(fn ($p) => $p->ekstrakurikuler !== null);

            $totalKehadiran = \App\Models\Absensi::where('siswa_id', $user->id)
                ->where('status', 'Hadir')
                ->count();

            $totalPrestasi = \App\Models\Penilaian::where('siswa_id', $user->id)->count();
        }

        return view('profile.index', [
            'user' => $user,
            'pendaftarans' => $pendaftarans,
            'totalKehadiran' => $totalKehadiran,
            'totalPrestasi' => $totalPrestasi,
        ]);
    }

    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Display the user re-verification form.
     */
    public function verify(Request $request): View
    {
        return view('profile.verify', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Save re-verified user data (name, NIS, rombel, kelas).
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

        $request->user()->update([
            'name' => $validated['name'],
            'nip_nis' => $validated['nip_nis'],
            'rombel' => $validated['rombel'],
            'kelas' => $validated['kelas'],
        ]);

        return Redirect::route('profile.index')->with('success', 'Data akun berhasil diverifikasi ulang!');
    }

    /**
     * Update the user's profile information.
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
     * Delete the user's account.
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
