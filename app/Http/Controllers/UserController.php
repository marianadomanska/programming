<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index()
    {
        Gate::authorize('viewAny', User::class);

        $users = User::with('roles')
            ->orderBy('name')
            ->paginate(15);

        return view('users.index', compact('users'));
    }

    public function edit(User $user)
    {
        Gate::authorize('update', $user);

        $roles = Role::where('guard_name', 'web')
            ->orderBy('name')
            ->pluck('name');

        return view('users.edit', compact('user', 'roles'));
    }

    public function update(Request $request, User $user)
    {
        Gate::authorize('update', $user);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'roles' => ['required', 'array', 'min:1'],
            'roles.*' => [
                'string',
                'distinct',
                Rule::exists('roles', 'name')
                    ->where('guard_name', 'web'),
            ],
        ]);

        if (auth()->id() === $user->id
            && !in_array('admin', $data['roles'], true)) {
            abort(403, 'Не можна забрати власну роль адміністратора.');
        }

        $user->update([
            'name' => $data['name'],
            'email' => $data['email'],
        ]);

        $user->syncRoles($data['roles']);

        return redirect()->route('users.index')
            ->with('status', 'Користувача оновлено.');
    }

    public function destroy(User $user)
    {
        Gate::authorize('delete', $user);

        abort_if(
            auth()->id() === $user->id,
            403,
            'Не можна видалити власний обліковий запис.'
        );

        $user->delete();

        return redirect()->route('users.index')
            ->with('status', 'Користувача видалено.');
    }
}