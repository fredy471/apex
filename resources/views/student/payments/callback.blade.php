@extends('layouts.student')

@section('content')

<div class="mx-auto max-w-2xl space-y-6 py-6 sm:py-10">
    {{-- Lien de retour --}}
    <div>
        <a
            href="{{ route('student.payments.show', $payment->id) }}"
            class="inline-flex items-center gap-2 text-xs font-semibold text-slate-500 transition hover:text-[#4662bf]">
            <i class="fa-solid fa-arrow-left text-[11px]" aria-hidden="true"></i>
            <span>Retour au récapitulatif du paiement</span>
        </a>
    </div>

    {{-- Carte principale de suivi Alpine.js --}}
    <div
        class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm"
        x-data="{
            status: 'en_attente',
            checking: true,
            attempts: 0,
            async poll() {
                if (!this.checking) return;

                try {
                    const response = await fetch(
                        '{{ route('student.payments.status', $payment->id) }}',
                        {
                            headers: { 'Accept': 'application/json' }
                        }
                    );

                    if (!response.ok) throw new Error('Erreur réseau');

                    const data = await response.json();
                    this.status = data.status;

                    if (this.status === 'valide' || this.status === 'rejete') {
                        this.checking = false;

                        setTimeout(() => {
                            window.location.href =
                                '{{ route('student.payments.show', $payment->id) }}';
                        }, 2000);

                        return;
                    }
                } catch (error) {
                    // Une erreur réseau ne signifie pas un échec du paiement.
                }

                this.attempts++;

                if (this.attempts < 60) {
                    setTimeout(() => this.poll(), 5000);
                } else {
                    this.checking = false;
                }
            }
        }"
        x-init="poll()">

        {{-- En-tête de la carte avec badge de statut --}}
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200/70 bg-slate-50/60 px-6 py-4 sm:px-8">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">
                Suivi de transaction
            </span>

            <span
                x-show="checking"
                class="inline-flex items-center gap-2 rounded-full border border-[#4662bf]/20 bg-[#4662bf]/10 px-3 py-1 text-xs font-bold text-[#4662bf]">
                <span class="h-2 w-2 animate-pulse rounded-full bg-[#4662bf]"></span>
                Vérification active
            </span>

            <span
                x-show="!checking && attempts >= 60 && status === 'en_attente'"
                x-cloak
                class="inline-flex items-center gap-2 rounded-full border border-amber-200 bg-amber-50 px-3 py-1 text-xs font-bold text-amber-700">
                <span class="h-2 w-2 rounded-full bg-amber-500"></span>
                En attente
            </span>
        </div>

        {{-- Corps principal --}}
        <div class="p-6 text-center sm:p-8">
            {{-- État 1 : Polling en cours --}}
            <template x-if="checking">
                <div class="space-y-4">
                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-[#4662bf]/10">
                        <div class="h-8 w-8 animate-spin rounded-full border-4 border-[#4662bf]/25 border-t-[#4662bf]"></div>
                    </div>

                    <div class="space-y-1.5">
                        <h1 class="font-display text-xl font-bold text-slate-900">
                            Vérification du paiement
                        </h1>

                        <p class="mx-auto max-w-md text-sm text-slate-500">
                            Nous vérifions votre transaction auprès de FedaPay.
                            Veuillez patienter et ne relancez pas le paiement.
                        </p>
                    </div>

                    <p class="text-xs font-medium text-slate-400" x-text="'Tentative ' + (attempts + 1) + ' / 60'"></p>
                </div>
            </template>

            {{-- État 2 : Délai atteint sans confirmation finale --}}
            <template x-if="!checking && attempts >= 60 && status === 'en_attente'">
                <div class="space-y-4">
                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl border border-amber-200 bg-amber-50 text-amber-600">
                        <i class="fa-solid fa-clock-rotate-left text-xl" aria-hidden="true"></i>
                    </div>

                    <div class="space-y-1.5">
                        <h1 class="font-display text-xl font-bold text-amber-700">
                            Vérification toujours en cours
                        </h1>

                        <p class="mx-auto max-w-md text-sm text-slate-500">
                            Le paiement n'est pas encore confirmé.
                            Vous pouvez consulter son état à nouveau.
                        </p>
                    </div>

                    <div class="pt-1">
                        <button
                            type="button"
                            @click="attempts = 0; checking = true; poll()"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#4662bf] px-5 py-3 text-xs font-bold text-white shadow-sm transition hover:bg-[#3b52a3] focus:outline-none focus:ring-2 focus:ring-[#4662bf]/30">
                            <i class="fa-solid fa-rotate" aria-hidden="true"></i>
                            <span>Vérifier à nouveau</span>
                        </button>
                    </div>
                </div>
            </template>
        </div>

        {{-- Pied de carte : référence --}}
        <div class="border-t border-slate-200/70 bg-slate-50/40 px-6 py-3.5 text-center sm:px-8">
            <p class="text-xs text-slate-400">
                Référence du paiement : <span class="font-semibold text-slate-600">#{{ $payment->reference }}</span>
            </p>
        </div>
    </div>
</div>

@endsection