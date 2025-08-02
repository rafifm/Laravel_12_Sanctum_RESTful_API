<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string  $type - 'role' or 'menu'
     * @param  string  $value - role names (comma-separated) or menu path
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next, string $type, string $value): Response
    {
        // Check if user is authenticated
        if (!$request->user()) {
            Log::warning('Unauthorized access attempt', [
                'ip' => $request->ip(),
                'route' => $request->route()->getName(),
                'type' => $type,
                'value' => $value
            ]);
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $user = $request->user();

        // Load relationships if not already loaded
        if (!$user->relationLoaded('role')) {
            $user->load('role');
        }

        // Check if user has a role
        if (!$user->role) {
            Log::warning('User without role attempted access', [
                'user_id' => $user->id,
                'route' => $request->route()->getName(),
                'type' => $type,
                'value' => $value
            ]);
            return response()->json(['message' => 'Access denied - No role assigned'], 403);
        }

        // Handle role-based check
        if ($type === 'role') {
            $allowedRoles = array_map('trim', explode(',', $value));
            $userRole = $user->role->name;

            if (!in_array($userRole, $allowedRoles)) {
                Log::warning('Role-based access denied', [
                    'user_id' => $user->id,
                    'user_role' => $userRole,
                    'required_roles' => $allowedRoles,
                    'route' => $request->route()->getName()
                ]);
                return response()->json([
                    'message' => 'Access denied - Insufficient role permissions'
                ], 403);
            }

            Log::info('Role-based access granted', [
                'user_id' => $user->id,
                'user_role' => $userRole,
                'route' => $request->route()->getName()
            ]);
        }

        // Handle menu-based check
        elseif ($type === 'menu') {
            // Load menus if not already loaded
            if (!$user->role->relationLoaded('menus')) {
                $user->role->load('menus');
            }

            $hasMenuAccess = $user->role->menus->contains('path', $value);

            if (!$hasMenuAccess) {
                Log::warning('Menu-based access denied', [
                    'user_id' => $user->id,
                    'user_role' => $user->role->name,
                    'required_menu' => $value,
                    'route' => $request->route()->getName(),
                    'user_menus' => $user->role->menus->pluck('path')->toArray()
                ]);
                return response()->json([
                    'message' => 'Access denied - Menu permission required'
                ], 403);
            }

            Log::info('Menu-based access granted', [
                'user_id' => $user->id,
                'user_role' => $user->role->name,
                'menu_path' => $value,
                'route' => $request->route()->getName()
            ]);
        }

        // Invalid type
        else {
            Log::error('Invalid CheckRole middleware type', [
                'type' => $type,
                'value' => $value,
                'route' => $request->route()->getName()
            ]);
            return response()->json(['message' => 'Internal server error'], 500);
        }

        return $next($request);
    }
}
