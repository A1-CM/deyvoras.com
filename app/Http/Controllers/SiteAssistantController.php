<?php

namespace App\Http\Controllers;

use App\Services\SiteAssistant;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use RuntimeException;

class SiteAssistantController extends Controller
{
    public function chat(Request $request, SiteAssistant $assistant): JsonResponse
    {
        abort_unless(config('services.groq.site_enabled'), 404);

        $data = $request->validate([
            'message' => ['required', 'string', 'min:2', 'max:1200'],
        ]);

        if (! config('services.groq.api_key') || ! config('services.groq.model')) {
            return response()->json([
                'message' => 'The site assistant is temporarily unavailable. Please use the Contact page.',
            ], 503);
        }

        try {
            return response()->json($assistant->answer(trim($data['message'])));
        } catch (RuntimeException $exception) {
            return response()->json([
                'message' => $exception->getMessage() === 'rate_limited'
                    ? 'The assistant is busy right now. Please wait a moment and try again.'
                    : 'The site assistant is temporarily unavailable. Please use the Contact page.',
            ], $exception->getMessage() === 'rate_limited' ? 429 : 503);
        } catch (ConnectionException $exception) {
            return response()->json([
                'message' => 'The site assistant could not connect right now. Please use the Contact page.',
            ], 503);
        }
    }
}
