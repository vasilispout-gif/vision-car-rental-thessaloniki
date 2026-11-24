<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    public function index()
    {
        return view('admin.users', ['users' => User::orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:190', 'unique:users,email'],
            'role' => ['required', 'in:admin,staff'],
            'password' => ['required', Password::min(10)->letters()->numbers()],
        ]);

        User::create($data + ['is_active' => true, 'password' => Hash::make($data['password'])]);

        return back()->with('status', 'Ο χρήστης δημιουργήθηκε.');
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'role' => ['required', 'in:admin,staff'],
            'is_active' => ['required', 'boolean'],
        ]);

        if ($user->is($request->user()) && ($data['role'] !== 'admin' || ! $data['is_active'])) {
            return back()->withErrors(['user' => 'Δεν μπορείτε να αφαιρέσετε δικαιώματα από τον δικό σας λογαριασμό.']);
        }

        $user->update($data);

        return back()->with('status', 'Ο χρήστης ενημερώθηκε.');
    }
}
