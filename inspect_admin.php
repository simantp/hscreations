<?php

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$user = App\Models\User::firstOrCreate(
    ['email' => 'admin@hscreations.com.au'],
    ['name' => 'HS Admin', 'password' => bcrypt('password')]
);
auth()->login($user);

$httpKernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$response = $httpKernel->handle($request = Illuminate\Http\Request::create('/admin', 'GET'));
$content = $response->getContent();

echo "=== STATUS ===\n";
echo $response->getStatusCode() . "\n";

echo "=== SCRIPTS ===\n";
preg_match_all('/<script[^>]*src=["\']([^"\']+)["\']/i', $content, $scripts);
print_r($scripts[1]);

echo "=== CSS ===\n";
preg_match_all('/<link[^>]*href=["\']([^"\']+)["\']/i', $content, $css);
print_r($css[1]);

echo "=== SIDEBAR NAVIGATION ITEMS ===\n";
preg_match_all('/<span class="[^"]*fi-sidebar-item-label[^"]*">(.*?)<\/span>/is', $content, $labels);
print_r(array_map('trim', $labels[1]));

preg_match_all('/<span class="[^"]*fi-sidebar-group-label[^"]*">(.*?)<\/span>/is', $content, $groupLabels);
echo "=== GROUPS ===\n";
print_r(array_map('trim', $groupLabels[1]));
