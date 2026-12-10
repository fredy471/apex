@props(['status'])

@php
    // Si $status est un Enum, on récupère sa valeur string, sinon on s'assure d'avoir une string
    $rawValue = $status instanceof \BackedEnum ? $status->value : (string) $status;
    $value = strtolower($rawValue);

    $styles = match($value) {
        'confirmée', 'payé', 'confirmé', 'confirmee', 'valide', 'confirme', 'active', 'traitee', 'publiee', 'ouverte', 'en_cours' => 'bg-amber-50 text-emerald-600 border-emerald-200',
        'en attente', 'en_attente', 'brouillon' => 'bg-amber-50 text-amber-600 border-amber-200',
        'en retard', 'en_retard', 'annulée', 'annulé', 'rejetee', 'archived' => 'bg-amber-50 text-rose-600 border-rose-200',
        'a_venir' => 'bg-amber-50 text-blue-600 border-blue-200',
        'inactive', 'terminee' => 'bg-slate-100 text-slate-600 border-slate-200',
        default => 'bg-amber-50 text-slate-600 border-slate-200',
    };

    // Si l'Enum possède une méthode label(), on l'utilise, sinon on affiche la valeur brute
    $label = $status instanceof \BackedEnum && method_exists($status, 'label') 
        ? $status->label() 
        : ucfirst($rawValue);
@endphp

<span {{ $attributes->merge(['class' => "px-2.5 py-1 text-xs font-semibold rounded-full border {$styles} select-none inline-flex items-center justify-center"]) }}>
    {{ $label }}
</span>