<?php

namespace App\Http\Controllers\Api\Matching;

use App\Services\Matching\EmbeddingService;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class MatchController extends Controller
{
    public function test(EmbeddingService $service)
    {
        // اختبار: يرجع embedding وهمي
        return $service->generateEmbedding("Hello Nour");
    }

    public function match(Request $request, EmbeddingService $service)
    {
        $cvText = $request->input('cv');
        $jobText = $request->input('job');

        $cvEmbedding = $service->generateEmbedding($cvText);
        $jobEmbedding = $service->generateEmbedding($jobText);

        $similarity = $service->cosineSimilarity($cvEmbedding, $jobEmbedding);

        return [
            'similarity' => $similarity,
            'percentage' => round($similarity * 100, 2) . '%'
        ];
    }
}
