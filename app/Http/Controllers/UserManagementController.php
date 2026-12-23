<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class UserManagementController extends Controller
{
    /**
     * Display all system users.
     */
    public function index(): View
    {
        $users = User::latest()->paginate(10);

        return view('admin.roles.index', compact('users'));
    }

    /**
     * Display the create user form.
     */
    public function create(): View
    {
        return view('admin.roles.create');
    }

    /**
     * Store a new Customer Representative account.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => 'customer_representative',
        ]);

        $user->forceFill([
            'email_verified_at' => now(),
        ])->save();

        return redirect()
            ->route('admin.roles.index')
            ->with('success', 'Customer Representative account created successfully.');
    }

    /**
     * Display the edit user form.
     */
    public function edit(User $role): View
    {
        return view('admin.roles.edit', [
            'user' => $role,
        ]);
    }

    /**
     * Update an existing user's name and email.
     * The account role cannot be changed.
     */
   /**
 * Update an existing user's details and optionally change password.
 */
public function update(Request $request, User $role): RedirectResponse
{
    $validated = $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'email' => [
            'required',
            'email',
            Rule::unique('users', 'email')->ignore($role->id),
        ],
        'password' => ['nullable', 'confirmed', Password::defaults()],
    ]);

    $role->name = $validated['name'];
    $role->email = $validated['email'];

    // Only update the password when a new one is supplied.
    if (!empty($validated['password'])) {
        $role->password = $validated['password'];
    }

    $role->save();

    return redirect()
        ->route('admin.roles.index')
        ->with('success', 'User details updated successfully.');
}

    /**
     * Delete a user account.
     */
    public function destroy(Request $request, User $role): RedirectResponse
    {
        if ($role->id === $request->user()->id) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        if ($role->isAdmin() && User::where('role', 'admin')->count() <= 1) {
            return back()->with('error', 'You cannot delete the last Admin account.');
        }

        $role->delete();

        return redirect()
            ->route('admin.roles.index')
            ->with('success', 'User deleted successfully.');
    }

}
