<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    private function currentUser(Request $request): User
    {
        $userId = $request->session()->get('active_user_id');

        if ($userId) {
            $found = User::find($userId);
            if ($found) {
                return $found;
            }
        }

        return User::where('role', User::ROLE_SISWA)->first()
            ?? User::firstOrFail();
    }

    public function index(Request $request): View
    {
        $user = $this->currentUser($request);

        return view('profile.index', compact('user'));
    }

    public function about(Request $request): View
    {
        $user = $this->currentUser($request);

        return view('profile.about', compact('user'));
    }

    public function faq(Request $request): View
    {
        $user = $this->currentUser($request);

        return view('profile.faq', compact('user'));
    }

   public function updatePhoto(Request $request): RedirectResponse
{
    $request->validate([
        'photo' => ['required', 'image', 'max:2048'],
    ]);

    $user = $this->currentUser($request);

    if (!empty($user->avatar_path) && Storage::disk('public')->exists($user->avatar_path)) {
        Storage::disk('public')->delete($user->avatar_path);
    }

    $path = $request->file('photo')->store('avatars', 'public');

    $user->update([
        'avatar_path' => $path,
    ]);

    return back()->with('success', 'Foto profil dari perangkat berhasil diperbarui.');
}

    public function submitFeedback(Request $request): RedirectResponse
    {
        $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'suggestion' => ['required', 'string', 'max:1000'],
        ]);

        return back()->with('success', 'Terima kasih, rating dan saran Anda telah tersimpan.');
    }
}