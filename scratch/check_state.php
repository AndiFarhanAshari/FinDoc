<?php

use Illuminate\Support\Facades\DB;

$submissions = DB::select('SELECT s.id, s.document_type, s.signing_turn, s.status FROM submissions s JOIN stages st ON st.submission_id = s.id WHERE st."order" = 2 AND st.status = \'in_progress\'');
echo "=== Submissions at TTD Stage ===\n";
echo json_encode($submissions, JSON_PRETTY_PRINT)."\n\n";

$users = DB::select('SELECT id, name, role, position FROM users WHERE role = \'otorisator\'');
echo "=== Otorisator Users ===\n";
echo json_encode($users, JSON_PRETTY_PRINT)."\n\n";

$allSubmissions = DB::select('SELECT id, document_type, signing_turn, status FROM submissions ORDER BY id DESC LIMIT 5');
echo "=== Last 5 Submissions ===\n";
echo json_encode($allSubmissions, JSON_PRETTY_PRINT)."\n";
