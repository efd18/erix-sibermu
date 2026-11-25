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
}
