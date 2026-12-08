<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$paginator = App\Models\Ticket::with(['latestTrail.masterCategory'])->where('tenant_id', 1)->paginate(20);
echo "Count: " . count($paginator->items()) . "\n";
