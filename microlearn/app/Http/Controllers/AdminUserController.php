<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class AdminUserController extends Controller
{
    public function index()
    {
        // Retrieve all non-admin users (students and educators),
        $users = User::whereIn('role', ['student', 'educator'])
            ->orderBy('name')
            ->paginate(10);

        return view('admin.users.index', compact('users'));
    }

    public function clearBio(User $user)
    {
        // Prevent admins from modifying other admin accounts.
        if ($user->role === 'admin') {
            abort(403);
        }

        $user->update([
            'bio' => '[Removed by admin]',
        ]);

        return back()->with('success', 'User bio removed.');
    }

    public function destroy(User $user)
    {
        if ($user->role === 'admin') {
            abort(403);
        }

        // Permanently delete the selected user.
        $user->delete();

        return back()->with('success', 'User removed.');
    }
}
