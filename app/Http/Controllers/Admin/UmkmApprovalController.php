<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class UmkmApprovalController extends Controller
{
    public function index()
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $pendingUmkm = User::where('role', 'umkm')
            ->where('status', 'pending')
            ->orderBy('created_at')
            ->get();

        return view('admin.umkm-approvals.index', compact('pendingUmkm'));
    }
    
    public function approve(User $user)
    {
        abort_unless(auth()->user()->role === 'admin', 403);
        abort_unless($user->role === 'umkm' && $user->status === 'pending', 404);

        $user->update(['status' => 'approved']);

        return redirect()
            ->route('admin.umkm-approvals.index')
            ->with('status', 'UMKM Berhasil disetujui.');
    }

    public function reject(User $user)
    {
        abort_unless(auth()->user()->role === 'admin', 403);
        abort_unless($user->role === 'umkm' && $user->status === 'pending', 404);

        $user->update(['status' => 'rejected']);

        return redirect()
            ->route('admin.umkm-approvals.index')
            ->with('status', 'Pendaftaran UMKM ditolak.');
    }
}
