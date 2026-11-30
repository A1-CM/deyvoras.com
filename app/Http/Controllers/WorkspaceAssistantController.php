<?php

namespace App\Http\Controllers;

use App\Services\WorkspaceAssistant;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use RuntimeException;

class WorkspaceAssistantController extends Controller
{
    public function chat(Request $request, WorkspaceAssistant $assistant): JsonResponse
    {
        abort_unless(config('services.groq.enabled'), 404);

        $data = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
            'history' => ['nullable', 'array', 'max:8'],
            'history.*.role' => ['required', 'in:user,assistant'],
            'history.*.content' => ['required', 'string', 'max:1200'],
        ]);

        if (! config('services.groq.api_key') || ! config('services.groq.model')) {
            return response()->json([
                'message' => 'The workspace assistant is not configured yet.',
            ], 503);
        }

        try {
            $userHistory = collect($data['history'] ?? [])
                ->where('role', 'user')
                ->take(-6)
                ->values()
                ->all();

            return response()->json($assistant->answer(
                $request->user(),
                trim($data['message']),
                $userHistory,
            ));
        } catch (RuntimeException $exception) {
            return response()->json([
                'message' => $exception->getMessage() === 'rate_limited'
                    ? 'The assistant is busy right now. Please wait a moment and try again.'
                    : 'The assistant is temporarily unavailable. Your workspace data has not been changed.',
            ], $exception->getMessage() === 'rate_limited' ? 429 : 503);
        } catch (ConnectionException $exception) {
            return response()->json([
                'message' => 'The assistant could not connect right now. Please try again shortly.',
            ], 503);
        }
    }
}
