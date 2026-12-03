<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TrainingFormRequest;
use Illuminate\Http\RedirectResponse;
use App\Models\Training;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use App\Models\Trainer;
use Illuminate\Http\Request;

class TrainingController extends Controller
{

    public function index(Request $request): View
    {
        $search = trim((string) $request->input('search', ''));
        $status = $request->input('status', 'active'); // 'active', 'inactive', 'all'
        $minSessions = $request->input('min_sessions');

        $trainers = Trainer::query()
            ->with('user')
            ->withCount('sessions')
            ->when($status === 'active', function ($query) {
                $query->whereHas('user', fn($q) => $q->where('is_active', true));
            })
            ->when($status === 'inactive', function ($query) {
                $query->whereHas('user', fn($q) => $q->where('is_active', false));
            })
            ->when($search !== '', function ($query) use ($search) {
                $like = '%' . $search . '%';
                $query->where(function ($subQuery) use ($like) {
                    $subQuery->whereHas('user', function ($userQuery) use ($like) {
                        $userQuery->where('first_name', 'like', $like)
                            ->orWhere('last_name', 'like', $like)
                            ->orWhere('email', 'like', $like)
                            ->orWhereRaw("CONCAT(COALESCE(first_name, ''), ' ', COALESCE(last_name, '')) LIKE ?", [$like]);
                    })
                        ->orWhere('speciality', 'like', $like);

                });
            })
            ->when(!empty($minSessions) && is_numeric($minSessions), function ($query) use ($minSessions) {
                $query->has('sessions', '>=', (int) $minSessions);
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.trainers.index', compact(
            'trainers',
            'search',
            'status',
            'minSessions'
        ));
    }
    public function create(): View
    {
        return view('admin.trainings.create');
    }


    public function store(TrainingFormRequest $request): RedirectResponse
    {
        try {
            DB::transaction(function () use ($request) {
                // 1. Récupérer les données validées, sauf l'image et les objectifs
                $data = $request->safe()->except(['image', 'objectives']);

                // 2. Enregistrer l'image si elle existe
                if ($request->hasFile('image')) {
                    $disk = config('filesystems.default');

                    $data['image'] = $request->file('image')
                        ->store('trainings', $disk);
                }

                // 3. Créer la formation
                $training = Training::create([
                    ...$data,
                    'created_by' => auth()->id(),
                ]);

                // 4. Enregistrer les objectifs liés à la formation
                $objectives = $request->validated()['objectives'] ?? [];

                foreach ($objectives as $index => $objectiveData) {
                    $training->objectives()->create([
                        'title' => $objectiveData['title'],
                        'order' => $index,
                    ]);
                }
            });

            return redirect()
                ->route('admin.trainings.index')
                ->with('success', 'La formation a été créée avec succès.');
        } catch (\Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', 'Une erreur est survenue lors de la création de la formation.');
        }
    }


    public function show(Training $training): View
    {
        $training->load([
            'trainingSessions' => fn($query) => $query
                ->with('trainer.user')
                ->withCount('enrollments')
                ->latest('start_date'),
        ]);
        $trainers = Trainer::with('user')
            ->where('speciality', $training->title)
            ->get();
        return view('admin.trainings.show', compact('training', 'trainers'));
    }


    public function edit(Training $training): View
    {
        return view('admin.trainings.edit', compact('training'));
    }



    public function update(TrainingFormRequest $request, Training $training): RedirectResponse
    {
        try {
            DB::transaction(function () use ($request, $training) {
                $data = $request->safe()->except(['image', 'objectives']);

                if ($request->hasFile('image')) {
                    $disk = config('filesystems.default');

                    if ($training->image) {
                        Storage::disk($disk)->delete($training->image);
                    }

                    $data['image'] = $request->file('image')->store('trainings', $disk);
                }

                $training->update($data);

                $objectives = $request->validated()['objectives'] ?? [];
                $existingObjectiveIds = [];

                foreach ($objectives as $index => $objectiveData) {
                    if (!empty($objectiveData['id'])) {
                        $objective = $training->objectives()
                            ->findOrFail($objectiveData['id']);

                        $objective->update([
                            'title' => $objectiveData['title'],
                            'order' => $index,
                        ]);
                    } else {
                        $objective = $training->objectives()->create([
                            'title' => $objectiveData['title'],
                            'order' => $index,
                        ]);
                    }

                    $existingObjectiveIds[] = $objective->id;
                }

                $training->objectives()
                    ->whereNotIn('id', $existingObjectiveIds)
                    ->delete();
            });

            return redirect()
                ->route('admin.trainings.index')
                ->with('success', 'Les modifications de la formation ont été enregistrées avec succès.');
        } catch (\Throwable $e) {
            Log::error('Erreur lors de la mise a jour de la formation', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            return back()
                ->withInput()
                ->with('error', 'Une erreur est survenue lors de la modification de la formation.');
        }
    }



    public function destroy(Training $training): RedirectResponse
    {
        if ($training->enrollments()->exists()) {
            return redirect()->back()->with(
                'error',
                'Impossible de supprimer cette formation. Elle possède encore des sessions de formation ou des inscriptions y sont deja liées.'
            );
        }

        try {
            $training->delete();
            Log::info('Formation supprimée', ['training_id' => $training->id]);
        } catch (\Throwable $e) {
            Log::error('Erreur lors de la suppression de la formation', [
                'training_id' => $training->id,
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            return back()->with(
                'error',
                'Une erreur est survenue lors de la suppression. Veuillez réessayer.'
            );
        }
        return redirect()
            ->route('admin.trainings.index')
            ->with('success', 'La formation a été supprimée avec succès.');
    }
}
