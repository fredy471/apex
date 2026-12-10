<h1 class="text-2xl font-semibold">Paiement</h1>
<p class="mt-1 text-sm text-slate-600">{{ $payment->enrollment->trainingSession?->training?->title }}</p>
<p class="mt-3 text-lg">Montant : <strong>{{ number_format((int) $payment->amount, 0, ',', ' ') }} FCFA</strong></p>

<div x-data="{
        status: '{{ $payment->status->value }}',
        async poll() {
            if (this.status !== 'en_attente') return;
            try {
                const r = await fetch('{{ route('student.payments.status', $payment->id) }}', { headers: { 'Accept': 'application/json' } });
                this.status = (await r.json()).status;
            } catch (e) {}
            if (this.status === 'en_attente') setTimeout(() => this.poll(), 5000);
            else window.location.reload();
        }
    }" x-init="poll()" class="mt-6">

    @if ($buttonHtml)
    <div id="feexpay-button"></div>
    {!! $buttonHtml !!}
    <p class="mt-3 text-sm text-slate-600">Après le paiement, cette page se met à jour toute seule.</p>
    @elseif ($payment->status === \App\Enums\PaymentStatus::VALIDE)
    <x-badge tone="green">Paiement validé</x-badge>
    @else
    <x-badge tone="red">Paiement non abouti</x-badge>
    @endif
</div>