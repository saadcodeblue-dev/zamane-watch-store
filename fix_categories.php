<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Product;

$products = Product::all();
foreach ($products as $p) {
    echo "ID: {$p->id} | Model: {$p->model} | Category: {$p->category}\n";
    // Fix categories that don't match the new system
    if (in_array($p->category, ['men', 'women', 'limited'])) {
        $p->category = 'Masterpieces';
        $p->save();
        echo "   -> Fixed category to Masterpieces\n";
    }
}
