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

    public function index(): View
    {
        $trainings = Training::latest()->paginate(10);

        return view('admin.trainings.index', compact('trainings'));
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
    $disk = 'public';
    $newImage = null;
    $oldImage = $training->image;

    try {
        DB::transaction(function () use (
            $request,
            $training,
            $disk,
            &$newImage
        ) {
            $validated = $request->validated();

            $data = $request->safe()->except([
                'image',
                'objectives',
            ]);

            // Enregistrer la nouvelle image si elle existe
            if ($request->hasFile('image')) {
                $newImage = $request->file('image')
                    ->store('trainings', $disk);

                if (!$newImage) {
                    throw new \RuntimeException(
                        'Impossible d’enregistrer la nouvelle image.'
                    );
                }

                $data['image'] = $newImage;
            }

            $training->update($data);

            // Mise à jour des objectifs
            if (array_key_exists('objectives', $validated)) {
                $existingObjectiveIds = [];

                foreach ($validated['objectives'] as $index => $objectiveData) {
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
            }
        });

    } catch (\Throwable $e) {
        // La transaction a échoué : supprimer uniquement la nouvelle image.
        if ($newImage) {
            Storage::disk($disk)->delete($newImage);
        }

        Log::error('Erreur lors de la mise à jour de la formation', [
            'message' => $e->getMessage(),
            'file' => $e->getFile(),
            'line' => $e->getLine(),
        ]);

        return back()
            ->withInput()
            ->with('error', 'Une erreur est survenue lors de la modification de la formation.');
    }

    // La transaction est validée : l'ancienne image peut être supprimée.
    if ($newImage && $oldImage) {
        Storage::disk($disk)->delete($oldImage);
    }

    return redirect()
        ->route('admin.trainings.index')
        ->with('success', 'Les modifications de la formation ont été enregistrées avec succès.');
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
