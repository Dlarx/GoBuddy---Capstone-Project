<?php

namespace App\Services;

class SentimentService
{
    public function analyze(string $text): string
    {
        $text = strtolower($text);

        $positiveWords = [
            // English
            'love', 'great', 'awesome', 'good', 'excellent', 'happy', 'satisfied', 'amazing', 'wonderful',
            'nice', 'clean', 'cozy', 'friendly', 'delicious', 'tasty', 'perfect', 'beautiful', 'fast', 'affordable',

            // Tagalog
            'maganda', 'mabait', 'masarap', 'ayos', 'astig', 'okay', 'ganda', 'sulit', 'malinis', 'mura',
            'nakakatuwa', 'nakakaaliw', 'panalo', 'bongga', 'sarap', 'tuwang-tuwa'
        ];

        $negativeWords = [
            // English
            'bad', 'terrible', 'hate', 'awful', 'poor', 'angry', 'disappointed', 'horrible', 'worst', 'dirty',
            'rude', 'slow', 'expensive', 'boring', 'ugly',

            // Tagalog
            'panget', 'mahal', 'madumi', 'masama', 'bastos', 'naiinis', 'nakakainis', 'nakakagalit',
            'palpak', 'sablay', 'sayang', 'malas', 'walang kwenta', 'di maganda', 'di okay', 'hindi okay'
        ];

        // Count word occurrences
        $positiveCount = 0;
        $negativeCount = 0;

        foreach ($positiveWords as $word) {
            if (str_contains($text, $word)) {
                $positiveCount++;
            }
        }

        foreach ($negativeWords as $word) {
            if (str_contains($text, $word)) {
                $negativeCount++;
            }
        }

        // ✅ Decide sentiment
        if ($positiveCount > $negativeCount) {
            return 'positive';
        } elseif ($negativeCount > $positiveCount) {
            return 'negative';
        } else {
            return 'neutral';
        }
    }
}
