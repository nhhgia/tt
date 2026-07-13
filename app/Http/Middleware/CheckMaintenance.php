<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Setting;

class CheckMaintenance
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->is('settings') || $request->is('maintenance')) {
            return $next($request);
        }

        $setting = Setting::instance();

        if ($setting->maintenance_active && $setting->maintenance_start) {
            $expiresAt = $setting->maintenance_start->addSeconds($setting->total_seconds);
            if (now()->lessThan($expiresAt)) {
                return redirect()->route('maintenance');
            } else {
                $setting->update([
                    'maintenance_active' => false,
                    'maintenance_start' => null,
                ]);
            }
        }

        return $next($request);
    }
}