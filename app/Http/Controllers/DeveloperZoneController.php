<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Route;
use App\Models\SystemSetting;

class DeveloperZoneController extends Controller
{
    public function index()
    {
        $routes = collect(Route::getRoutes())->filter(function ($route) {
            return str_starts_with($route->uri(), 'api');
        })->map(function ($route) {
            return [
                'methods' => $route->methods(), // Array of methods
                'uri' => $route->uri(),
                'name' => $route->getName(),
            ];
        })->values();

        $systems = SystemSetting::first();

        return view('pages.developer.index', compact('routes', 'systems'));
    }
}
