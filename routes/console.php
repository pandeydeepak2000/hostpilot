<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('hostpilot:about', function (): void {
    $this->info('HostPilot domain automation platform');
})->purpose('Display HostPilot application information');
