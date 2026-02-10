<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Product;

$products = Product::all();
$data = [];
foreach ($products as $p) {
    $data[] = [
        'id' => $p->id,
        'model' => $p->model,
        'category' => $p->category
    ];
}
echo json_encode($data, JSON_PRETTY_PRINT);
