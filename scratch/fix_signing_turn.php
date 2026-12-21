<?php

use Illuminate\Support\Facades\DB;

// Fix submissions di stage 2 in_progress yang signing_turn = null → set ke 'kaur'
$updated = DB::statement("
    UPDATE submissions
    SET signing_turn = 'kaur'
    WHERE signing_turn IS NULL
      AND id IN (
          SELECT submission_id FROM stages
          WHERE \"order\" = 2 AND status = 'in_progress'
      )
");

echo "=== Fix signing_turn ===\n";
echo "Statement executed.\n\n";

// Verify
$result = DB::select("
    SELECT s.id, s.document_type, s.signing_turn
    FROM submissions s
    JOIN stages st ON st.submission_id = s.id
    WHERE st.\"order\" = 2 AND st.status = 'in_progress'
");
echo "=== Submissions at TTD Stage after fix ===\n";
echo json_encode($result, JSON_PRETTY_PRINT)."\n";
