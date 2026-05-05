<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Screen;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class SignageController extends Controller
{
    public function getScreenData(Screen $screen)
    {
        // If screen is blocked, return minimal info
        if ($screen->is_blocked) {
            return response()->json([
                'status' => 'blocked',
                'message' => 'Fora de servei',
                'slides' => []
            ]);
        }

        // Get active manual slides assigned to this screen
        $manualSlides = $screen->slides()->where('is_active', true)->orderBy('order')->get();

        // Check if there are any pinned slides
        $pinnedSlides = $manualSlides->where('is_pinned', true);
        if ($pinnedSlides->count() > 0) {
            // Return only pinned slides
            $formattedPinned = $pinnedSlides->map(function ($slide) {
                return [
                    'type' => 'manual',
                    'title' => $slide->title,
                    'content' => $slide->content,
                    'image' => $slide->image_path ? asset('storage/' . $slide->image_path) : null
                ];
            })->values();

            return response()->json([
                'status' => 'active',
                'slides' => $formattedPinned
            ]);
        }

        // Fetch web news
        $webNews = Cache::remember('wp_news', 300, function () {
            try {
                $response = Http::timeout(5)->get('https://agora.xtec.cat/ies-mollerussa/wp-json/wp/v2/posts?per_page=5');
                if ($response->successful()) {
                    return $response->json();
                }
            } catch (\Exception $e) {
                // Log or ignore
            }
            return [];
        });

        // Format web news
        $formattedWebNews = collect($webNews)->map(function ($post) {
            return [
                'type' => 'web',
                'title' => strip_tags($post['title']['rendered']),
                'content' => strip_tags($post['excerpt']['rendered'])
            ];
        });

        // Format manual slides
        $formattedManual = $manualSlides->map(function ($slide) {
            return [
                'type' => 'manual',
                'title' => $slide->title,
                'content' => $slide->content,
                'image' => $slide->image_path ? asset('storage/' . $slide->image_path) : null
            ];
        });

        // Combine based on order
        if ($screen->content_order === 'manual_first') {
            $combinedSlides = $formattedManual->merge($formattedWebNews);
        } else {
            $combinedSlides = $formattedWebNews->merge($formattedManual);
        }

        return response()->json([
            'status' => 'active',
            'slides' => $combinedSlides->values()
        ]);
    }
}
