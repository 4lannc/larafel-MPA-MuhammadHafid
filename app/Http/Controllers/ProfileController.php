<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\UpdateUserRequest;

class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        return view('pages.profile', [
            'user' => $request->user(),
        ]);
    }

    public function update(UpdateUserRequest $request)
    {
        $user = $request->user();
        $data = $request->validated();

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        } else {
            unset($data['password']);
        }

        $user->update($data);

        return redirect()->route('profile')->with('success', 'Profile updated successfully.');
    }
}
