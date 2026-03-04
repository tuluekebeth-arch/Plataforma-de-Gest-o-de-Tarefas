<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules;

class UserController extends Controller
{
    public function index()
    {
        // Contagem em tempo real por usuario
        $users = User::with('role')
            ->withCount([
                'notes as noteCount',
                'categories as categoryCount',
            ])
            ->paginate(10);

        return view('users.index', compact('users'));
    }

    public function create()
    {
        $roles = Role::all();
        return view('users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role_id' => ['required', 'exists:roles,id'],
        ]);

        $adminRole = Role::firstOrCreate(['name' => 'admin']);

        if ((int) $request->role_id === (int) $adminRole->id && Auth::user()->role->name !== 'admin') {
            abort(403, 'Apenas admin pode atribuir a funcao admin.');
        }

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role_id' => $request->role_id,
        ]);

        return redirect()->route('users.index')->with('success', 'Usuario criado com sucesso!');
    }

    public function edit(User $user)
    {
        $roles = Role::all();
        return view('users.edit', compact('user', 'roles'));
    }

    public function show(User $user)
    {
        return view('users.show', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'role_id' => ['required', 'exists:roles,id'],
            'password' => ['nullable', 'confirmed', Rules\Password::defaults()],
        ]);

        $adminRole = Role::firstOrCreate(['name' => 'admin']);

        if ((int) $request->role_id === (int) $adminRole->id && Auth::user()->role->name !== 'admin') {
            abort(403, 'Apenas admin pode atribuir a funcao admin.');
        }

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'role_id' => $request->role_id,
            'password' => $request->password ? Hash::make($request->password) : $user->password,
        ]);

        return redirect()->route('users.index')->with('success', 'Usuario atualizado com sucesso!');
    }

    public function destroy(User $user)
    {
        if (Auth::user()->id === $user->id) {
            return back()->with('error', 'Voce nao pode apagar a sua propria conta!');
        }

        $user->delete();

        return redirect()->route('users.index')->with('success', 'Usuario apagado com sucesso!');
    }
}
