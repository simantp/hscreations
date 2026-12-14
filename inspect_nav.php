<?php

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$user = App\Models\User::first();
auth()->login($user);

echo "CategoryResource::canViewAny(): " . (App\Filament\Resources\CategoryResource::canViewAny() ? 'YES' : 'NO') . "\n";
echo "ProductResource::canViewAny(): " . (App\Filament\Resources\ProductResource::canViewAny() ? 'YES' : 'NO') . "\n";
echo "OrderResource::canViewAny(): " . (App\Filament\Resources\OrderResource::canViewAny() ? 'YES' : 'NO') . "\n";
echo "QuoteRequestResource::canViewAny(): " . (App\Filament\Resources\QuoteRequestResource::canViewAny() ? 'YES' : 'NO') . "\n";
echo "BlogPostResource::canViewAny(): " . (App\Filament\Resources\BlogPostResource::canViewAny() ? 'YES' : 'NO') . "\n";
echo "PageResource::canViewAny(): " . (App\Filament\Resources\PageResource::canViewAny() ? 'YES' : 'NO') . "\n";
echo "ReviewResource::canViewAny(): " . (App\Filament\Resources\ReviewResource::canViewAny() ? 'YES' : 'NO') . "\n";
echo "UserResource::canViewAny(): " . (App\Filament\Resources\UserResource::canViewAny() ? 'YES' : 'NO') . "\n";

echo "Filament navigation items:\n";
$items = Filament\Facades\Filament::getNavigation();
print_r($items);
