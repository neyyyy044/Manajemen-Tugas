<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class SettingController extends Controller
{
    // Halaman utama pengaturan
    public function index(Request $request)
    {
        /** @var User $user */
        $user = $request->user();

        return view('Settings', compact('user'));
    }

    // 1. Update profil
    public function updateProfile(Request $request)
    {
        /** @var User $user */
        $user = $request->user();

        $data = $request->validateWithBag('profile', [
            'name' => ['required', 'string', 'max:100'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
        ]);

        $user->update([
            'name' => $data['name'],
            'email' => $data['email'],
        ]);

        return back()
            ->with('success', 'Profil berhasil diperbarui.')
            ->with('tab', 'profil');
    }

    // 2. Update password
    public function updatePassword(Request $request)
    {
        $data = $request->validateWithBag('password', [
            'current_password' => ['required', 'current_password'],
            'password' => [
                'required',
                'confirmed',
                Password::min(8),
            ],
        ]);

        /** @var User $user */
        $user = $request->user();

        // Password otomatis di-hash oleh cast 'hashed' di model User
        $user->update([
            'password' => $data['password'],
        ]);

        return back()
            ->with('success', 'Password berhasil diganti.')
            ->with('tab', 'keamanan');
    }

    // 3. Update foto profil
    public function updateAvatar(Request $request)
    {
        $request->validateWithBag('avatar', [
            'avatar' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);

        /** @var User $user */
        $user = $request->user();
        $oldAvatar = $user->avatar;

        $newAvatar = $request->file('avatar')->store('avatars', 'public');

        $user->update([
            'avatar' => $newAvatar,
        ]);

        if ($oldAvatar) {
            Storage::disk('public')->delete($oldAvatar);
        }

        return back()
            ->with('success', 'Foto profil berhasil diperbarui.')
            ->with('tab', 'profil');
    }

    // 4. Hapus foto profil
    public function removeAvatar(Request $request)
    {
        /** @var User $user */
        $user = $request->user();

        if ($user->avatar) {
            Storage::disk('public')->delete($user->avatar);

            $user->update([
                'avatar' => null,
            ]);
        }

        return back()
            ->with('success', 'Foto profil berhasil dihapus.')
            ->with('tab', 'profil');
    }

    // 5. Update tema tampilan
    public function updateAppearance(Request $request)
    {
        $data = $request->validateWithBag('appearance', [
            'theme' => [
                'required',
                Rule::in(['dark', 'light']),
            ],
        ]);

        /** @var User $user */
        $user = $request->user();

        $user->update([
            'theme' => $data['theme'],
        ]);

        return back()
            ->with('success', 'Tampilan berhasil diubah.')
            ->with('tab', 'tampilan');
    }

    // 6. Update preferensi tugas
    public function updatePreferences(Request $request)
    {
        $data = $request->validateWithBag('preferences', [
            'default_sort' => [
                'required',
                Rule::in(['deadline', 'terbaru', 'prioritas']),
            ],
            'default_filter' => [
                'required',
                Rule::in(['semua', 'belum']),
            ],
            'per_page' => [
                'required',
                'integer',
                Rule::in([5, 10, 20, 50]),
            ],
        ]);

        /** @var User $user */
        $user = $request->user();

        $user->update([
            'default_sort' => $data['default_sort'],
            'default_filter' => $data['default_filter'],
            'per_page' => $data['per_page'],
        ]);

        return back()
            ->with('success', 'Preferensi tugas berhasil disimpan.')
            ->with('tab', 'preferensi');
    }

    // 7. Update pengingat deadline
    public function updateReminder(Request $request)
    {
        $data = $request->validateWithBag('reminder', [
            'reminder_days' => [
                'required',
                'integer',
                'between:1,14',
            ],
        ]);

        /** @var User $user */
        $user = $request->user();

        $user->update([
            'reminder_enabled' => $request->boolean('reminder_enabled'),
            'reminder_days' => $data['reminder_days'],
        ]);

        return back()
            ->with('success', 'Pengaturan pengingat berhasil disimpan.')
            ->with('tab', 'pengingat');
    }

    // 8. Hapus semua tugas selesai
    public function destroyCompleted(Request $request)
    {
        /** @var User $user */
        $user = $request->user();

        $count = $user->tasks()
            ->where('status', 'Selesai')
            ->delete();

        return back()
            ->with('success', "$count tugas selesai berhasil dihapus.")
            ->with('tab', 'bahaya');
    }

    // 9. Hapus akun
    public function destroyAccount(Request $request)
    {
        $request->validateWithBag('delete', [
            'password' => [
                'required',
                'current_password',
            ],
        ]);

        /** @var User $user */
        $user = $request->user();
        $avatar = $user->avatar;

        // Logout DULU sebelum akun dihapus. Kalau dibalik, logout() bisa
        // menyimpan ulang model yang sudah dihapus dan akun muncul lagi.
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        DB::transaction(function () use ($user) {
            $user->tasks()->delete();
            $user->delete();
        });

        if ($avatar) {
            Storage::disk('public')->delete($avatar);
        }

        return redirect()
            ->route('login')
            ->with('success', 'Akun berhasil dihapus.');
    }
}
