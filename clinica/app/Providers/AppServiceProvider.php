<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
public static function redirectByRole()
{
    $role = auth()->user()->role_id;

    return match ($role) {
        1 => '/admin/dashboard',
        2 => '/doctor/historial',
        3 => '/enfermera/citas',
        4 => '/citas',
        5 => '/mis-citas',
        default => '/',
    };
}

}
