<?php

namespace App\Services;

use App\Models\Neighborhood;

class NeighborhoodAssignmentService
{
    /**
     * Suggest neighborhoods based on address keywords
     */
    public static function suggestNeighborhoods(string $address): array
    {
        $address = strtolower($address);
        $neighborhoods = Neighborhood::all();

        $suggestions = [];

        foreach ($neighborhoods as $neighborhood) {
            $score = 0;
            $name = strtolower($neighborhood->name);
            $slug = strtolower($neighborhood->slug);

            // Check if neighborhood name or slug is in address
            if (str_contains($address, $name)) {
                $score += 100;
            }
            if (str_contains($address, $slug)) {
                $score += 100;
            }

            // Partial matching for longer names
            $words = explode(' ', $address);
            foreach ($words as $word) {
                if (strlen($word) > 3 && str_contains($name, $word)) {
                    $score += 10;
                }
            }

            if ($score > 0) {
                $suggestions[] = [
                    'neighborhood' => $neighborhood,
                    'score' => $score,
                ];
            }
        }

        // Sort by score descending
        usort($suggestions, function ($a, $b) {
            return $b['score'] <=> $a['score'];
        });

        return array_slice($suggestions, 0, 3);
    }

    /**
     * Auto-assign neighborhood based on address (returns best match or null)
     */
    public static function autoAssign(string $address): ?Neighborhood
    {
        $suggestions = self::suggestNeighborhoods($address);

        // Return the best match if confidence is high enough
        if (!empty($suggestions) && $suggestions[0]['score'] >= 100) {
            return $suggestions[0]['neighborhood'];
        }

        return null;
    }
}
