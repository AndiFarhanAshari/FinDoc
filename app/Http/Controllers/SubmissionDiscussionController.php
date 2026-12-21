<?php

namespace App\Http\Controllers;

use App\Events\NewDiscussionMessage;
use App\Models\Submission;
use App\Models\SubmissionMessage;
use App\Services\AiAssistantService;
use App\Services\AuditLogService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class SubmissionDiscussionController extends Controller
{
    /**
     * Ambil seluruh riwayat pesan diskusi untuk dokumen pengajuan.
     */
    public function getMessages(Submission $submission): JsonResponse
    {
        Gate::authorize('view', $submission);

        $messages = $submission->messages()
            ->with('user:id,name,role')
            ->orderBy('created_at', 'asc')
            ->get()
            ->map(function (SubmissionMessage $msg) {
                return [
                    'id' => $msg->id,
                    'sender_type' => $msg->sender_type,
                    'sender_name' => $msg->user?->name ?? ($msg->sender_type === 'ai' ? 'Asisten AI FinDoc' : 'Admin'),
                    'message' => $msg->message,
                    'is_escalated' => (bool) $msg->is_escalated,
                    'created_at' => $msg->created_at->format('d M Y, H:i'),
                    'time_ago' => $msg->created_at->diffForHumans(),
                ];
            });

        $isEscalated = $submission->messages()->whereRaw('is_escalated IS TRUE')->exists();

        return response()->json([
            'messages' => $messages,
            'is_escalated' => $isEscalated,
        ]);
    }

    /**
     * Kirim pertanyaan dari pengguna dan otomatis dijawab oleh Asisten AI.
     */
    public function sendUserMessage(
        Request $request,
        Submission $submission,
        AiAssistantService $aiService
    ): JsonResponse {
        Gate::authorize('view', $submission);

        $request->validate([
            'message' => ['required', 'string', 'max:2000'],
        ]);

        // 1. Simpan Pesan Pengguna
        $userMsg = $submission->messages()->create([
            'user_id' => auth()->id(),
            'sender_type' => 'user',
            'message' => $request->message,
        ]);

        rescue(fn () => broadcast(new NewDiscussionMessage($userMsg)));

        // Periksa apakah thread sedang dalam mode eskalasi admin
        $isEscalated = $submission->messages()->whereRaw('is_escalated IS TRUE')->exists();

        $aiMsgData = null;

        // Jika belum dieskalasi ke admin, AI menjawab secara otomatis
        if (! $isEscalated) {
            $aiText = $aiService->generateResponse($submission, $request->message);

            $aiMsg = $submission->messages()->create([
                'user_id' => null,
                'sender_type' => 'ai',
                'message' => $aiText,
            ]);

            rescue(fn () => broadcast(new NewDiscussionMessage($aiMsg)));

            $aiMsgData = [
                'id' => $aiMsg->id,
                'sender_type' => 'ai',
                'sender_name' => 'Asisten AI FinDoc',
                'message' => $aiMsg->message,
                'is_escalated' => false,
                'created_at' => $aiMsg->created_at->format('d M Y, H:i'),
                'time_ago' => $aiMsg->created_at->diffForHumans(),
            ];
        }

        return response()->json([
            'success' => true,
            'user_message' => [
                'id' => $userMsg->id,
                'sender_type' => 'user',
                'sender_name' => auth()->user()->name,
                'message' => $userMsg->message,
                'is_escalated' => false,
                'created_at' => $userMsg->created_at->format('d M Y, H:i'),
                'time_ago' => $userMsg->created_at->diffForHumans(),
            ],
            'ai_message' => $aiMsgData,
            'is_escalated' => $isEscalated,
        ]);
    }

    /**
     * Teruskan percakapan ke Admin Fakultas untuk klarifikasi langsung.
     */
    public function escalate(Submission $submission): JsonResponse
    {
        Gate::authorize('view', $submission);

        // Tandai pesan-pesan sebelumnya sebagai tereskalasi
        $submission->messages()->update(['is_escalated' => true]);

        // Kirim pesan sistem pemberitahuan eskalasi
        $noticeMsg = $submission->messages()->create([
            'user_id' => auth()->id(),
            'sender_type' => 'user',
            'message' => '🚩 [Permintaan Diskusi Langsung]: Pengaju telah meneruskan percakapan ini ke Admin Fakultas untuk mendapatkan klarifikasi langsung.',
            'is_escalated' => true,
        ]);

        AuditLogService::log(
            action: 'discussion_escalated',
            description: 'Pengaju meneruskan diskusi dokumen ke Admin Fakultas untuk klarifikasi langsung.',
            submissionId: $submission->id,
        );

        rescue(fn () => broadcast(new NewDiscussionMessage($noticeMsg)));

        return response()->json([
            'success' => true,
            'message' => 'Pertanyaan berhasil diteruskan ke Admin Fakultas.',
            'escalated_message' => [
                'id' => $noticeMsg->id,
                'sender_type' => 'user',
                'sender_name' => auth()->user()->name,
                'message' => $noticeMsg->message,
                'is_escalated' => true,
                'created_at' => $noticeMsg->created_at->format('d M Y, H:i'),
                'time_ago' => $noticeMsg->created_at->diffForHumans(),
            ],
        ]);
    }

    /**
     * Balasan langsung dari Admin Fakultas.
     */
    public function sendAdminReply(Request $request, Submission $submission): JsonResponse
    {
        abort_unless(auth()->user()->role === 'admin', 403, 'Hanya admin yang dapat membalas diskusi.');

        $request->validate([
            'message' => ['required', 'string', 'max:2000'],
        ]);

        $adminMsg = $submission->messages()->create([
            'user_id' => auth()->id(),
            'sender_type' => 'admin',
            'message' => $request->message,
            'is_escalated' => true,
        ]);

        AuditLogService::log(
            action: 'admin_reply',
            description: "Admin membalas diskusi dokumen: {$request->message}",
            submissionId: $submission->id,
        );

        rescue(fn () => broadcast(new NewDiscussionMessage($adminMsg)));

        return response()->json([
            'success' => true,
            'admin_message' => [
                'id' => $adminMsg->id,
                'sender_type' => 'admin',
                'sender_name' => auth()->user()->name,
                'message' => $adminMsg->message,
                'is_escalated' => true,
                'created_at' => $adminMsg->created_at->format('d M Y, H:i'),
                'time_ago' => $adminMsg->created_at->diffForHumans(),
            ],
        ]);
    }
}
