<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Tweet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth'); // First check if user is logged in
        
        // Direct role check in constructor
        $this->middleware(function ($request, $next) {
            if (!auth()->user()->isAdmin()) {
                abort(403, 'Admin access required');
            }
            return $next($request);
        });
    }

    public function index()
    {
        try {
            $stats = [
                'totalUsers' => User::count(),
                'totalTweets' => Tweet::count(),
                'users' => User::query()
                    ->withCount(['tweets', 'followers'])
                    ->select('id', 'name', 'username', 'email', 'role', 'avatar', 'created_at')
                    ->orderBy('created_at', 'desc')
                    ->paginate(15) // Pagination for better performance
            ];
            
            return view('admin', $stats);

        } catch (\Exception $e) {
            Log::error("Admin dashboard error: {$e->getMessage()}", [
                'exception' => $e,
                'admin_id' => auth()->id()
            ]);
            abort(500, 'Failed to load dashboard');
        }
    }

    public function deleteUser(User $user)
    {
        try {
            // Authorization check
            if (!auth()->user()->isAdmin()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized'
                ], 403);
            }
    
            // Prevent deleting yourself
            if ($user->id === auth()->id()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot delete your own account'
                ], 422);
            }
    
            // Prevent deleting last admin
            if ($user->isAdmin() && User::where('role', 'admin')->count() <= 1) {
                return response()->json([
                    'success' => false,
                    'message' => 'System requires at least one admin'
                ], 422);
            }
    
            DB::beginTransaction();
    
            // Log the deletion action
            Log::channel('admin_actions')->info('User deleted', [
                'admin_id' => auth()->id(),
                'user_id' => $user->id,
                'user_email' => $user->email,
                'ip' => request()->ip(),
                'at' => now()->toDateTimeString()
            ]);
    
            $user->delete();
            
            DB::commit();
    
            return response()->json([
                'success' => true,
                'message' => 'User deleted successfully',
                'reload' => true  // Suggest frontend to reload
            ]);
    
        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error("User deletion failed", [
                'error' => $e->getMessage(),
                'user_id' => $user->id ?? null,
                'admin_id' => auth()->id()
            ]);
    
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function updateUserRole(User $user, Request $request)
    {
        try {
            // Authorization check
            if (!auth()->user()->isAdmin()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized'
                ], 403);
            }
    
            $validated = $request->validate([
                'role' => ['required', 'string', Rule::in(['user', 'admin'])]
            ]);
    
            // Prevent modifying own role
            if ($user->id === auth()->id()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot modify your own role'
                ], 422);
            }
    
            // Prevent removing last admin
            if ($user->isAdmin() && $validated['role'] === 'user' 
                && User::where('role', 'admin')->count() <= 1) {
                return response()->json([
                    'success' => false,
                    'message' => 'System requires at least one admin'
                ], 422);
            }
    
            $user->update(['role' => $validated['role']]);
    
            return response()->json([
                'success' => true,
                'message' => 'Role updated successfully',
                'newRole' => $user->role
            ]);
    
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get user-friendly error message
     */
    private function getUserFriendlyError(\Exception $e): string
    {
        if ($e instanceof \Illuminate\Auth\Access\AuthorizationException) {
            return 'You are not authorized to perform this action';
        }

        return config('app.debug') ? $e->getMessage() : 'Operation failed';
    }

    /**
     * Determine appropriate HTTP status code
     */
    private function getHttpStatusCode(\Exception $e): int
    {
        if ($e instanceof \Illuminate\Auth\Access\AuthorizationException) {
            return 403;
        }

        if ($e instanceof \Illuminate\Validation\ValidationException) {
            return 422;
        }

        return 500;
    }

    /**
     * Get error code for client handling
     */
    private function getErrorCode(\Exception $e): string
    {
        if ($e instanceof \Illuminate\Auth\Access\AuthorizationException) {
            return 'forbidden_action';
        }

        return str_replace(' ', '_', strtolower($e->getMessage()));
    }
}