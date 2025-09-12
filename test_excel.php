<?php
require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$response = $kernel->handle(
    $request = Illuminate\Http\Request::create('/reports/export/stock-excel', 'GET')
);

echo "Status: " . $response->getStatusCode() . "\n";
echo "Content Type: " . $response->headers->get('Content-Type') . "\n";

if ($response->getStatusCode() === 200) {
    file_put_contents('test_output.xlsx', $response->getContent());
    echo "Excel berhasil dibuat: test_output.xlsx\n";
} else {
    echo "Error: " . $response->getContent() . "\n";
}
