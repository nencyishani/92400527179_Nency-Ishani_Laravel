<?php
namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function edit() { return view('user.profile', ['user' => auth()->user()]); }

    public function update(Request $request)
    {
        $user = auth()->user();
        $data = $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'contact'  => 'required|digits_between:10,15',
            'password' => 'nullable|min:6|confirmed',
        ]);
        if (empty($data['password'])) unset($data['password']);
        $user->update($data);
        return back()->with('success', 'Profile updated.');
    }
}
