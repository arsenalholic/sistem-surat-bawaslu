<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$trashed = \App\Models\SuratMasuk::onlyTrashed()->get();
foreach($trashed as $s) {
    if(!str_contains($s->no_agenda, '-DEL')) {
        $s->no_agenda = $s->no_agenda . '-DEL-' . time() . '-' . rand(100, 999);
        $s->saveQuietly();
    }
}
echo "Fix complete.";
