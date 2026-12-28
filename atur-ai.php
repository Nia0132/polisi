<?php
require __DIR__.'/vendor/autoload.php';
$app = require __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

app(App\Services\Ingesti\PengaturanAi::class)->simpan([
    'enabled' => true,
    'provider' => 'custom',
    'provider_name' => 'Gemini',
    'endpoint' => 'https://generativelanguage.googleapis.com/v1beta/openai/chat/completions',
    'model' => 'gemini-3.1-flash-lite',
    'api_key' => trim((string) readline('API key Gemini: ')),
]);

$h = app(App\Services\Ingesti\UjiKlasifikasi::class)->jalankan('Polisi lambat, cuma mau duit.');
echo 'Status: '.$h['status'].PHP_EOL;
echo 'Sentimen AI: '.($h['baris'][0]['ai'] ?? '-').PHP_EOL;
