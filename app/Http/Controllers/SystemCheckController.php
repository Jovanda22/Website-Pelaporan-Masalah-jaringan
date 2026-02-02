<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SystemCheckController extends Controller
{
    public function index()
    {
        $phpVersion = phpversion();
        $memoryLimit = ini_get('memory_limit');
        $executionTime = ini_get('max_execution_time');
        $serverSoftware = $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown';
        $framework = app()->version();
        $networkSpeed = 'Tidak bisa dicek langsung (butuh tool eksternal)';

        return view('system-check', compact(
            'phpVersion',
            'memoryLimit',
            'executionTime',
            'serverSoftware',
            'framework',
            'networkSpeed'
        ));
    }
}
