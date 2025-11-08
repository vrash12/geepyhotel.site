<?php
// app/Http/Controllers/Admin/UserController.php
/** Admin user management: list, create, edit, delete. */

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $q     = $request->string('q')->toString();
        $role  = $request->string('role')->toString();

        $users = User::query()
            ->when($q, fn ($qry) => $qry->where(function ($w) use ($q) {
                $w->where('name', 'like', "%{$q}%")
                  ->orWhere('email', 'like', "%{$q}%");
            }))
            ->when($role, fn ($qry) => $qry->where('role', $role))
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.users.index', compact('users', 'q', 'role'));
    }

    public function create()
    {
        $user = new User();
        $roles = User::ROLES;
        return view('admin.users.create', compact('user', 'roles'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'           => ['required','string','max:255'],
            'email'          => ['required','email','max:255','unique:users,email'],
            'role'           => ['required', Rule::in(User::ROLES)],
            'password'       => ['required','confirmed','min:8'],

            // Optional guest profile fields
            'phone'          => ['nullable','string','max:50'],
            'dob'            => ['nullable','date','before:today'],
            'nationality'    => ['nullable','string','max:100'],
            'address_line1'  => ['nullable','string','max:255'],
            'address_line2'  => ['nullable','string','max:255'],
            'city'           => ['nullable','string','max:100'],
            'state'          => ['nullable','string','max:100'],
            'postal_code'    => ['nullable','string','max:30'],
            'country'        => ['nullable','string','max:100'],
        ]);

        $user = new User($data); // 'password' is auto-hashed by cast
        $user->save();

        return redirect()->route('admin.users.index')->with('success', 'User created.');
    }

    public function edit(User $user)
    {
        $roles = User::ROLES;
        return view('admin.users.edit', compact('user', 'roles'));
    }

    public function update(Request $request, User $user)
    {
        // Prevent locking yourself out (optional guardrails)
        if ($user->id === Auth::id() && $request->input('role') !== $user->role) {
            return back()->withInput()->with('error', 'You cannot change your own role.');
        }

        $data = $request->validate([
            'name'           => ['required','string','max:255'],
            'email'          => ['required','email','max:255', Rule::unique('users','email')->ignore($user->id)],
            'role'           => ['required', Rule::in(User::ROLES)],
            'password'       => ['nullable','confirmed','min:8'],

            'phone'          => ['nullable','string','max:50'],
            'dob'            => ['nullable','date','before:today'],
            'nationality'    => ['nullable','string','max:100'],
            'address_line1'  => ['nullable','string','max:255'],
            'address_line2'  => ['nullable','string','max:255'],
            'city'           => ['nullable','string','max:100'],
            'state'          => ['nullable','string','max:100'],
            'postal_code'    => ['nullable','string','max:30'],
            'country'        => ['nullable','string','max:100'],
        ]);

        // If password left blank, don't touch it
        if (empty($data['password'])) {
            unset($data['password']);
        }

        $user->fill($data)->save();

        return redirect()->route('admin.users.index')->with('success', 'User updated.');
    }

    public function destroy(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'User deleted.');
    }
}
