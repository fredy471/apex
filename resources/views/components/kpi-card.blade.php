@props([
'title',
'value',
'trend' => null,
'trendType' => 'up', // up, down, neutral
'trendLabel' => 'par rapport au mois dernier',
'iconBg' => 'bg-indigo-50 text-indigo-600'
])

<div class="bg-white border border-slate-200/80 rounded-2xl p-5 flex flex-col justify-between space-y-4">
    <div class="flex items-center justify-between">
        <!-- Icon Container -->
        <div class="w-10 h-10 rounded-xl flex items-center justify-center font-bold text-lg {{ $iconBg }}">
            {{ $slot }}
        </div>
    </div>

    <div>
        <p class="text-xs font-semibold text-slate-500 tracking-wide">{{ $title }}</p>
        <p class="text-2xl font-display font-bold text-slate-900 mt-1">{{ $value }}</p>

        @if($trend)
        <div class="flex items-center space-x-1 mt-2 text-xs font-medium">
            @if($trendType === 'up')
            <span class="text-emerald-600 font-bold flex items-center">
                ↑ {{ $trend }}
            </span>
            @elseif($trendType === 'down')
            <span class="text-rose-600 font-bold flex items-center">
                ↓ {{ $trend }}
            </span>
            @else
            <span class="text-slate-500 font-bold flex items-center">
                → {{ $trend }}
            </span>
            @endif
            <span class="text-slate-400 text-[11px]">{{ $trendLabel }}</span>
        </div>
        @endif
    </div>
</div>