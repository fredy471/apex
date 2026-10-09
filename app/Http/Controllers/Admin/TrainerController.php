<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Trainer;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Http\Requests\Admin\TrainerFormRequest;

class TrainerController extends Controller
{
    public function index(): View
    {
        $trainers = Trainer::with('user')
            ->withCount('sessions')
            ->whereHas('user', function($q) { 
                $q->where('is_active', true);
            })
            ->latest()
            ->get();

        return view('admin.trainers.index', compact('trainers'));
    }

    public function create(): View
    {
        return view('admin.trainers.create');
    }

    public function store(TrainerFormRequest $request): RedirectResponse
    {
        try {
            DB::transaction(function () use ($request) {
                $tempPassword = Str::random(8);
                $user = User::create([
                    'first_name' => $request->first_name,
                    'last_name' => $request->last_name,
                    'email' => $request->email,
                    'phone' => $request->phone,
                    'address' => $request->address,
                    'date_of_birth' => $request->date_of_birth,
                    'password' => Hash::make($tempPassword),
                ]);
                $user->assignRole('trainer');

                Trainer::create([
                    'user_id' => $user->id,
                    'speciality' => $request->speciality,
                    'created_by' => auth()->id(),
                ]);
            });

            Log::info('user-trainer cree par admin', [
                'fullname' => $request->first_name . $request->last_name,
                'email' => $request->email,
            ]);
        } catch (\Throwable $e) {
            Log::error('Erreur lors du processus de creation du trainer', [
                'fullname' => $request->first_name . $request->last_name,
                'email' => $request->email,
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'message' => $e->getMessage(),
            ]);

            return redirect()
                ->back()
                ->with('error', 'Erreur lors de la creation du formateur. Veuillez reessayer');
        }

        $display = "Le formateur {$request->first_name} {$request->last_name} a été créé avec succès.";

        return redirect()
            ->route('admin.trainers.index')
            ->with('success', $display);
    }

    public function destroy(Trainer $trainer): RedirectResponse
    {
        DB::beginTransaction();
        try {
            if ($trainer->user) {
                $trainer->user->update([
                    'is_active' => false,
                ]);
            }
            $trainer->delete();
            Log::info('Formateur désactivé', ['trainer_id' => $trainer->id]);
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('erreur lors de la suppression', [
                'fullname' => $trainer->user->first_name . $trainer->user->last_name,
                'email' => $trainer->user->email,
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'message' => $e->getMessage(),
            ]);

            return redirect()->back()->with('error', 'Erreur lors de la suppressoin. Vueillez re-essayer');
        }

        return redirect()
            ->route('admin.trainers.index')
            ->with('success', 'Le formateur a été supprimé avec success');
    }
}
