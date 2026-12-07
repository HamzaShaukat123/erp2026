<?php

namespace App\Http\Middleware;

use Closure;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SessionTimeout
{
    // Minutes without any activity before the server logs the user out
    // TEST VALUE: 2 minutes. For production change to 30.
    const IDLE_LIMIT_MINUTES = 2;

    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // ---- Existing session based timeout (unchanged) ----
        if (session()->has('lastActivity')) {
            $timeout = config('session.lifetime') * 60; // minutes to seconds

            if (time() - session('lastActivity') > $timeout) {
                session()->flush();
                return redirect('/login');
            }
        }

        session(['lastActivity' => time()]);

        // ---- Database based idle check using users.last_activity ----
        if (Auth::check()) {
            $userId = Auth::id();
            $last   = DB::table('users')->where('id', $userId)->value('last_activity');

            // Inactive for too long: log the user out on the server
            if ($last && Carbon::parse($last)->lt(now()->subMinutes(self::IDLE_LIMIT_MINUTES))) {
                DB::table('users')->where('id', $userId)->update(['last_activity' => null]);

                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                if ($request->expectsJson() || $request->ajax()) {
                    return response()->json(['message' => 'Session expired'], 401);
                }

                return redirect('/login');
            }

            // Keep last_activity fresh (at most once per 30 seconds).
            // The widget auto-refresh must not count as user activity.
            if (
                !$request->routeIs('active-users')
                && (!$last || Carbon::parse($last)->lt(now()->subSeconds(30)))
            ) {
                DB::table('users')->where('id', $userId)->update(['last_activity' => now()]);
            }
        }

        return $next($request);
    }
}