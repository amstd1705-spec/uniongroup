<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\CommitteeMember;
use App\Support\AvatarUpload;
use App\Support\Site;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'profile_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_photo' => ['nullable', 'boolean'],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
        ]);

        $updates = [
            'name' => $validated['name'],
        ];

        if ($request->hasFile('profile_photo')) {
            AvatarUpload::delete($user->profile_photo);
            $newPath = AvatarUpload::store($request->file('profile_photo'), 'user-' . $user->id);
            $updates['profile_photo'] = $newPath;

            CommitteeMember::where('user_id', $user->id)->update(['photo' => $newPath]);
        } elseif ($request->boolean('remove_photo')) {
            AvatarUpload::delete($user->profile_photo);
            $updates['profile_photo'] = null;
        }

        if (! empty($validated['password'])) {
            $updates['password'] = Hash::make($validated['password']);
        }

        $user->update($updates);
        Site::clearCache();

        return back()->with('portal_success', 'Profil & foto berhasil diperbarui.');
    }
}
