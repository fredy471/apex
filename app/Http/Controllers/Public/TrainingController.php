<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Training;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class TrainingController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim($request->string('search')->toString());
        $trainings = Training::query()
            ->whereHas('trainingSessions', function ($query) {
                $query->available();
            })
            ->with([
                'trainingSessions' => function ($query) {
                    $query->available()->orderBy('start_date');
                },
                'objectives',
            ])
            ->latest()
            ->get();

        $isRelatedSearch = false;

        if ($search !== '') {
            $normalize = static fn (string $value): string => Str::ascii(mb_strtolower($value));
            $normalizedSearch = $normalize($search);
            $exactMatches = $trainings->filter(
                fn (Training $training): bool => str_contains($normalize($training->title), $normalizedSearch)
            );

            if ($exactMatches->isNotEmpty()) {
                $trainings = $exactMatches->values();
            } else {
                $searchTerms = collect(preg_split('/[^\p{L}\p{N}]+/u', $normalizedSearch, -1, PREG_SPLIT_NO_EMPTY) ?: [])
                    ->filter(fn (string $term): bool => mb_strlen($term) >= 3)
                    ->unique()
                    ->values();

                $trainings = $trainings
                    ->map(function (Training $training) use ($normalize, $searchTerms): array {
                        $title = $normalize($training->title);
                        $description = $normalize($training->description ?? '');
                        $objectives = $normalize($training->objectives->pluck('title')->implode(' '));
                        $score = 0;

                        foreach ($searchTerms as $term) {
                            if (str_contains($title, $term)) {
                                $score += 3;
                            }

                            if (str_contains($objectives, $term)) {
                                $score += 2;
                            }

                            if (str_contains($description, $term)) {
                                $score++;
                            }
                        }

                        return [
                            'training' => $training,
                            'score' => $score,
                        ];
                    })
                    ->filter(fn (array $result): bool => $result['score'] > 0)
                    ->sortByDesc('score')
                    ->pluck('training')
                    ->values();

                $isRelatedSearch = $trainings->isNotEmpty();
            }
        }

        return view('public.formations.index', compact('trainings', 'search', 'isRelatedSearch'));
    }

    public function show(Training $training): View
    {
        $training->load([
            'objectives',
            'trainingSessions' => function ($query) {
                $query->upcomingPublic()
                    ->with('trainer.user')
                    ->withCount('enrollments');
            },
        ]);
        $nextSession = $training->trainingSessions->first();

        return view(
            'public.formations.show',
            compact('training', 'nextSession')
        );
    }
}
