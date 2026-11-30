<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class UserController extends Controller
{
    /**
     * Tampilkan Direktori Pengguna & Pelanggan.
     */
    public function index(Request $request)
    {
        $query = User::withCount('orders')
            ->withSum('orders', 'total_amount')
            ->latest();

        if ($request->filled('role') && $request->role !== 'all') {
            $query->where('role', $request->role);
        }

        if ($request->filled('q')) {
            $keyword = $request->q;
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                    ->orWhere('email', 'like', "%{$keyword}%")
                    ->orWhere('phone', 'like', "%{$keyword}%");
            });
        }

        $users = $query->paginate(10)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    /**
     * Memblokir pengguna.
     */
    public function block(User $user)
    {
        if ($user->id === auth()->id()) {
            return redirect()->back()->with('error', 'Anda tidak dapat memblokir akun Anda sendiri.');
        }

        $user->update(['is_blocked' => true]);

        Log::info('User blocked', [
            'admin_id' => auth()->id(),
            'admin_name' => auth()->user()->name,
            'blocked_user_id' => $user->id,
            'blocked_user_email' => $user->email,
        ]);

        return redirect()->back()->with('success', "Pengguna {$user->name} telah diblokir.");
    }

    /**
     * Membuka blokir pengguna.
     */
    public function unblock(User $user)
    {
        $user->update(['is_blocked' => false]);

        Log::info('User unblocked', [
            'admin_id' => auth()->id(),
            'admin_name' => auth()->user()->name,
            'unblocked_user_id' => $user->id,
            'unblocked_user_email' => $user->email,
        ]);

        return redirect()->back()->with('success', "Blokir pengguna {$user->name} telah dibuka.");
    }
}
