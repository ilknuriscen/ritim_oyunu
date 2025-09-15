<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Song;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{

    public function users()
    {
        $users = User::all();
        return view('admin.users', compact('users'));
    }


    public function updateUser(Request $request, User $user)
    {
        $validated = $request->validate(['name' => 'required', 'email' => 'required|email', 'password' => 'nullable', 'delete' => 'nullable']);

        if (isset($validated['delete']) && $validated['delete'] == '1') {
            $user->delete();
            return redirect()->back()->with('success', 'Kullanıcı silindi.');
        }

        if ($validated['password'] == null) {
            unset($validated['password']);
        } else {
            $validated["password"] = Hash::make($validated['password']);
        }

        $user->update($validated);
        return redirect()->back()->with('success', 'Kullanıcı güncellendi.');
    }

    // Şarkılar Sayfası
    public function songs()
    {
        $songs = Song::all();
        return view('admin.songs', compact('songs'));
    }

    public function updateSong(Request $request, Song $song)
    {
        $validated = $request->validate([
            'name' => 'required',
            'artistName' => 'required', 'state' => [
            "nullable",
            Rule::in(["APPROVED", "BANNED", "PENDING"])
        ]
        ]);
        $song->update($validated);
        return redirect()->back()->with('success', 'Şarkı güncellendi.');
    }
}
