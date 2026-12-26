<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UserRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        return view('admin.users.index', ['users' => User::orderBy('name')->get()]);
    }

    public function create(): View
    {
        return view('admin.users.form', ['user' => new User]);
    }

    public function store(UserRequest $request): RedirectResponse
    {
        $user = $this->save($request, new User);

        return redirect()->route('admin.users.index')
            ->with('success', "{$user->name} can now log in. Send them the password privately and ask them to change it.");
    }

    public function edit(User $user): View
    {
        return view('admin.users.form', compact('user'));
    }

    public function update(UserRequest $request, User $user): RedirectResponse
    {
        $this->save($request, $user);

        return redirect()->route('admin.users.index')->with('success', "{$user->name} was updated.");
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->is($request->user())) {
            return back()->with('error', 'You cannot delete your own account here.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')->with('success', "{$user->name} was deleted.");
    }

    private function save(UserRequest $request, User $user): User
    {
        $user->fill($request->safe()->only(['name', 'email']));
        $user->role = $request->validated('role');
        $user->is_active = $request->validated('is_active');
        $user->email_verified_at ??= now();

        if ($request->filled('password')) {
            // A new password also ends the user's open sessions (auth.session middleware).
            $user->password = $request->validated('password');
            $user->setRememberToken(Str::random(60));
        }

        $user->save();

        return $user;
    }
}
