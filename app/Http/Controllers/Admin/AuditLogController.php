<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuditLogController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'role' => [
                'nullable',
                'in:admin,customer_representative,system',
            ],
            'search' => [
                'nullable',
                'string',
                'max:255',
            ],
        ]);

        $logs = AuditLog::query()
            ->with('user:id,name,email')
            ->when(
                $filters['role'] ?? null,
                fn ($query, $role) => $query->where('role', $role)
            )
            ->when(
                $filters['search'] ?? null,
                function ($query, $search) {
                    $query->where(function ($query) use ($search) {
                        $query->where('description', 'like', "%{$search}%")
                            ->orWhere('action', 'like', "%{$search}%")
                            ->orWhere('reference', 'like', "%{$search}%")
                            ->orWhereHas('user', function ($userQuery) use ($search) {
                                $userQuery->where('name', 'like', "%{$search}%")
                                    ->orWhere('email', 'like', "%{$search}%");
                            });
                    });
                }
            )
            ->latest('created_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.audit-logs.index', compact('logs', 'filters'));
    }
}
