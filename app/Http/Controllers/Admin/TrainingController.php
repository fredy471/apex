<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TrainingFormRequest;
use Illuminate\Http\RedirectResponse;
use App\Models\Training;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;


class TrainingController extends Controller
{
    public function index(): View
    {
        $trainings = Training::latest()->get();
        return view('admin.trainings.index', compact('trainings'));
    }

    public function create(): View
    {
        return view('admin.trainings.create');
    }

    public function store(TrainingFormRequest $request): RedirectResponse
    {
        $data = $request->safe()->except('image');

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')
                ->store('trainings', config('filesystems.default'));
        }

        Training::create([
            ...$data,
            'created_by' => auth()->id(),
        ]);

        return redirect()
            ->route('admin.trainings.index')
            ->with('success', 'La formation a été créée avec succès.');
    }

    public function show(Training $training): View
    {
        $training->load([
            'trainingSessions' => fn($query) => $query
                ->with('trainer.user')
                ->withCount('enrollments')
                ->latest('start_date'),
        ]);
        return view('admin.trainings.show', compact('training'));
    }


    public function edit(Training $training): View
    {
        return view('admin.trainings.edit', compact('training'));
    }

    public function update(TrainingFormRequest $request, Training $training): RedirectResponse
    {
        $data = $request->safe()->except('image');

        if ($request->hasFile('image')) {
            $disk = config('filesystems.default');

            if ($training->image) {
                Storage::disk($disk)->delete($training->image);
            }

            $data['image'] = $request->file('image')->store('trainings', $disk);
        }

        $training->update($data);

        return redirect()
            ->route('admin.trainings.index')
            ->with('success', 'La formation a été modifiée avec succès.');
    }

    public function destroy(Training $training): RedirectResponse
    {
        if ($training->trainingSessions()->exists() || $training->trainingSessions()->whereHas('enrollments')->exists()) {
            return redirect()->back()->with(
                'error',
                'Impossible de supprimer cette formation : elle possède encore des sessions de formation ou des inscriptions y sony deja liées.'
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
