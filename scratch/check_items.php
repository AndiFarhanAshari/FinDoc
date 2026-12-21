<?php

use App\Models\Submission;
use App\Models\User;
use Illuminate\Contracts\Console\Kernel;

require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();

echo "--- Documents to delete ---\n";
$userD3 = User::where('name', 'D3 Sistem Informasi')->first();
if ($userD3) {
    $docsToDelete = Submission::where('user_id', $userD3->id)
        ->whereIn('document_type', ['Rapat Prodi', 'Keuangan FIT'])
        ->get();

    foreach ($docsToDelete as $doc) {
        echo "- Document: {$doc->document_type} (ID: {$doc->id})\n";
    }
} else {
    echo "User 'D3 Sistem Informasi' not found.\n";
}

echo "\n--- Users to delete ---\n";
$usersToDelete = User::whereIn('name', ['Admin', 'Test User', 'User Findoc'])->get();
foreach ($usersToDelete as $u) {
    echo "- User: {$u->name} (ID: {$u->id}, Role: {$u->role})\n";
}
