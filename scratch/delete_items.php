<?php

use App\Models\Submission;
use App\Models\User;
use Illuminate\Contracts\Console\Kernel;

require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();

$userD3 = User::where('name', 'D3 Sistem Informasi')->first();
if ($userD3) {
    $docsToDelete = Submission::where('user_id', $userD3->id)
        ->whereIn('document_type', ['Rapat Prodi', 'Keuangan FIT'])
        ->get();

    foreach ($docsToDelete as $doc) {
        $doc->delete();
        echo "Deleted Document: {$doc->document_type}\n";
    }
}

$usersToDelete = User::whereIn('name', ['Admin', 'Test User', 'User Findoc'])->get();
foreach ($usersToDelete as $u) {
    $u->delete();
    echo "Deleted User: {$u->name}\n";
}
