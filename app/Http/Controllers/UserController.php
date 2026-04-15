<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Exports\UsersExport;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;

class UserController extends Controller
{
    public function index()
    {
        //
    }

    public function admin()
    {
        $users = User::where('role', 'admin')->latest()->get();

        return view('pages.users.index', [
            'users' => $users,
            'title' => 'Admin'
        ]);
    }

    public function operator()
    {
        $users = User::where('role', 'staff')->latest()->get();

        return view('pages.users.index', [
            'users' => $users,
            'title' => 'Operator'
        ]);
    }

    public function create()
    {
        return view('pages.users.create', [
            'user' => null,
            'title' => 'Create User',
        ]);
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'role' => 'required|in:admin,staff',
        ]);

        $user = User::create([
            'name' => $validatedData['name'],
            'email' => $validatedData['email'],
            'role' => $validatedData['role'],
            'password' => Hash::make('temp1234'),
        ]);

        $emailPrefix = substr($validatedData['email'], 0, 4);
        $generatedPassword = $emailPrefix . $user->id;

        $user->update([
            'password' => Hash::make($generatedPassword),
        ]);

        $redirectRoute = $validatedData['role'] === 'admin' ? 'users.admin' : 'users.operator';

        return redirect()->route($redirectRoute)
            ->with('success', 'Akun berhasil dibuat. Password: ' . $generatedPassword);
    }

    public function edit(string $id)
    {
        $user = User::findOrFail($id);

        return view('pages.users.create', [
            'user' => $user,
            'title' => 'Edit User',
        ]);
    }

    public function update(Request $request, string $id)
    {
        $user = User::findOrFail($id);

        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'new_password' => 'nullable|string|min:6',
        ]);

        $updateData = [
            'name' => $validatedData['name'],
            'email' => $validatedData['email'],
        ];

        if (!empty($validatedData['new_password'])) {
            $updateData['password'] = Hash::make($validatedData['new_password']);
        }

        $user->update($updateData);

        $redirectRoute = $user->role === 'staff' ? 'dashboard' : ($user->role === 'admin' ? 'users.admin' : 'users.operator');

        return redirect()->route($redirectRoute)
            ->with('success', 'Akun berhasil diperbarui.');
    }

    public function resetPassword(string $id)
    {
        $user = User::findOrFail($id);
        $emailPrefix = substr($user->email, 0, 4);
        $generatedPassword = $emailPrefix . $user->id;

        $user->update([
            'password' => Hash::make($generatedPassword),
        ]);

        $redirectRoute = $user->role === 'admin' ? 'users.admin' : 'users.operator';

        return redirect()->route($redirectRoute)
            ->with('success', 'Password berhasil direset. New Password: ' . $generatedPassword);
    }

    public function destroy(string $id)
    {
        $user = User::findOrFail($id);
        $redirectRoute = $user->role === 'admin' ? 'users.admin' : 'users.operator';

        $user->delete();

        return redirect()->route($redirectRoute)
            ->with('success', 'Akun berhasil dihapus.');
    }

    public function export()
    {
        return Excel::download(new UsersExport, 'Users.xlsx');
    }

    public function profileEdit()
    {
        $user = Auth::user();

        return view('pages.users.create', [
            'user' => $user,
            'title' => 'Edit Profile',
        ]);
    }

    public function profileUpdate(Request $request)
    {
        $user = Auth::user();

        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'new_password' => 'nullable|string|min:6',
        ]);

        $updateData = [
            'name' => $validatedData['name'],
            'email' => $validatedData['email'],
        ];

        if (!empty($validatedData['new_password'])) {
            $updateData['password'] = Hash::make($validatedData['new_password']);
        }

        $user->update($updateData);

        return redirect()->route('dashboard')
            ->with('success', 'Profil berhasil diperbarui.');
    }
}
