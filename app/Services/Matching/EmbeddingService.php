<?php

namespace App\Services\Matching;

class EmbeddingService
{
    public function generateEmbedding(?string $text = null): array
    {
        if (!$text) {
            return [];
        }

        // دالة وهمية: ترجع مصفوفة أرقام ثابتة
        return [0.1, 0.2, 0.3, 0.4];
    }

    public function cosineSimilarity(array $a, array $b): float
    {
        if (empty($a) || empty($b)) {
            return 0;
        }

        // دالة وهمية: ترجع رقم ثابت للاختبار
        return 0.75;
    }
}
