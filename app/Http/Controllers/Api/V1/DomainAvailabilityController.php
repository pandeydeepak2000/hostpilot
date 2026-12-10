<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

final class DomainAvailabilityController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'domain' => [
                'required',
                'string',
                'max:253',
                'regex:/^(?=.{1,253}$)(?:[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?\.)+[a-z]{2,63}$/i',
            ],
        ]);

        if (! config('hostpilot.domains.registrar')) {
            return response()->json([
                'message' => 'Domain availability checks are not configured yet.',
                'code' => 'REGISTRAR_NOT_CONFIGURED',
                'domain' => strtolower($validated['domain']),
            ], 503);
        }

        return response()->json([
            'message' => 'A registrar adapter must be installed before live checks can run.',
            'code' => 'REGISTRAR_ADAPTER_UNAVAILABLE',
        ], 501);
    }
}
