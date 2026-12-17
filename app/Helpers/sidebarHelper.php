<?php

use App\Models\CmsModule;
use Illuminate\Support\Facades\Auth;

function dynamic_sidebar()
{
    $roleId = Auth::user()?->role;

    if (! $roleId) {
        return collect();
    }

    $permissionScope = function ($q) use ($roleId) {
        $q->where('role', $roleId)->where('is_view', 1);
    };

    return CmsModule::with(['children' => function ($q) use ($permissionScope) {
        $q->whereHas('permissions', $permissionScope)
            ->with(['children' => function ($q2) use ($permissionScope) {
                $q2->whereHas('permissions', $permissionScope);
            }]);
    }])
        ->where('parent_id', 0)
        ->where('status', 'active')
        ->whereHas('permissions', $permissionScope)
        ->orderBy('sort_order')
        ->get();
}
