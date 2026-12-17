@use('App\Enums\CourseResult')
@use('App\Enums\ConductLevel')

@php
$date = fn ($d) => $d ? \Illuminate\Support\Carbon::parse($d)->format('d/m/Y') : '—';
$fcfa = fn ($n) => number_format((int) $n, 0, ',', ' ').' FCFA';
$num = fn ($n) => rtrim(rtrim(number_format((float) $n, 2, ',', ''), '0'), ',');

$tones = [
'green' => ['bg' => '#dcfce7', 'text' => '#166534'],
'amber' => ['bg' => '#fef3c7', 'text' => '#92400e'],
'red' => ['bg' => '#fee2e2', 'text' => '#991b1b'],
'blue' => ['bg' => '#dbeafe', 'text' => '#1e40af'],
'slate' => ['bg' => '#f1f5f9', 'text' => '#334155'],
];

$resultTone = fn ($r) => match ($r) {
CourseResult::ADMIS => 'green',
CourseResult::NON_ADMIS => 'red',
CourseResult::EN_ATTENTE => 'amber',
CourseResult::EN_COURS => 'blue',
default => 'slate',
};

$conductTone = fn ($c) => match ($c) {
ConductLevel::GREEN => 'green',
ConductLevel::YELLOW => 'amber',
ConductLevel::RED => 'red',
default => 'slate',
};

$chip = function (string $tone, string $text) use ($tones): string {
$c = $tones[$tone] ?? $tones['slate'];
return '<span class="chip" style="background-color:'.$c['bg'].';color:'.$c['text'].';">'.e($text).'</span>';
};
@endphp
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <title>Fiche étudiant</title>
    <style>
        @page {
            margin: 28px 32px 48px 32px;
        }

        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 10px;
            line-height: 1.45;
            color: #1e293b;
            margin: 0;
            padding: 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        .text-right {
            text-align: right;
        }

        .font-bold {
            font-weight: 700;
        }

        .text-slate-900 {
            color: #0f172a;
        }

        .text-slate-600 {
            color: #475569;
        }

        .text-slate-500 {
            color: #64748b;
        }

        .text-apex {
            color: #4662bf;
        }

        .bg-slate-50 {
            background-color: #f8fafc;
        }

        /* En-tête */
        .header td {
            vertical-align: middle;
        }

        .title {
            font-size: 18px;
            font-weight: 700;
            color: #0f172a;
            letter-spacing: 0.5px;
        }

        .subtitle {
            font-size: 10px;
            color: #64748b;
            margin-top: 2px;
        }

        .rule {
            border-top: 2px solid #4662bf;
            margin: 12px 0 16px;
        }

        /* Bloc identité étudiant */
        .box {
            border: 1px solid #e2e8f0;
            background-color: #f8fafc;
            margin-bottom: 16px;
        }

        .box td {
            padding: 5px 10px;
            vertical-align: top;
        }

        .label-col {
            color: #64748b;
            width: 26%;
            font-size: 9.5px;
        }

        /* Bloc formation */
        .formation {
            border: 1px solid #e2e8f0;
            margin-bottom: 16px;
            page-break-inside: avoid;
        }

        .formation-head {
            background-color: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            border-left: 3px solid #4662bf;
            padding: 7px 10px;
            font-size: 11px;
            font-weight: 700;
            color: #0f172a;
        }

        .formation-head small {
            font-weight: 400;
            font-size: 9.5px;
            color: #64748b;
        }

        .data td {
            border-bottom: 1px solid #f1f5f9;
            padding: 5px 10px;
            vertical-align: middle;
        }

        .data .label-col {
            background-color: #ffffff;
            color: #64748b;
        }

        .chip {
            display: inline-block;
            padding: 2px 7px;
            font-size: 9px;
            font-weight: 700;
            border-radius: 3px;
        }

        /* Tableau des évaluations */
        .grades th {
            background-color: #f8fafc;
            color: #475569;
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            text-align: left;
            padding: 5px 10px;
            border-top: 1px solid #e2e8f0;
            border-bottom: 1px solid #e2e8f0;
        }

        .grades td {
            padding: 5px 10px;
            border-bottom: 1px solid #f1f5f9;
        }

        .grades tr:last-child td {
            border-bottom: none;
        }

        .note {
            color: #64748b;
            font-size: 9px;
            margin: 6px 10px 8px;
        }

        .page-note {
            color: #64748b;
            font-size: 9.5px;
            margin-top: 8px;
        }

        /* Pied de page */
        #footer {
            position: fixed;
            bottom: -30px;
            left: 0;
            right: 0;
            border-top: 1px solid #e2e8f0;
            padding-top: 6px;
            font-size: 8.5px;
            color: #64748b;
        }

        #footer .page:after {
            content: counter(page);
        }
    </style>
</head>

<body>

    <div id="footer">
        <table>
            <tr>
                <td>Document généré automatiquement le {{ $issuedAt->format('d/m/Y à H:i') }}</td>
                <td class="text-right">Page <span class="page"></span></td>
            </tr>
        </table>
    </div>

    <table class="header">
        <tr>
            <td>
                <div class="title">FICHE ÉTUDIANT</div>
                <div class="subtitle">Récapitulatif des formations, des résultats et de la conduite</div>
            </td>
            <td class="text-right" style="width: 30%;">
                @if ($logo)
                <img src="{{ $logo }}" alt="Apex" style="height: 44px;">
                @else
                <span class="font-bold text-apex" style="font-size: 18px;">APEX</span>
                @endif
            </td>
        </tr>
    </table>
    <div class="rule"></div>

    <table class="box">
        <tr>
            <td class="label-col">Nom et prénoms</td>
            <td class="font-bold text-slate-900">{{ mb_strtoupper($user->last_name) }} {{ $user->first_name }}</td>
        </tr>
        <tr>
            <td class="label-col">N° étudiant</td>
            <td>{{ str_pad((string) $student->id, 5, '0', STR_PAD_LEFT) }}</td>
        </tr>
        <tr>
            <td class="label-col">E-mail</td>
            <td>{{ $user->email }}</td>
        </tr>
        <tr>
            <td class="label-col">Téléphone</td>
            <td>{{ $user->phone ?: '—' }}</td>
        </tr>
        <tr>
            <td class="label-col">Date de naissance</td>
            <td>{{ $date($user->date_of_birth) }}</td>
        </tr>
    </table>

    @foreach ($enrollments as $enrollment)
    @php
    $s = $stats[$enrollment->id];
    $session = $enrollment->trainingSession;
    $teacher = $session->trainer?->user;
    $rows = $grades->get($session->id, collect());
    @endphp

    <div class="formation">
        <div class="formation-head">
            {{ $session->training?->title ?? 'Formation supprimée' }}
            <small>&nbsp;·&nbsp;{{ $date($session->start_date) }} → {{ $date($session->end_date) }}</small>
        </div>

        <table class="data">
            <tr>
                <td class="label-col">Formateur</td>
                <td>{{ $teacher ? $teacher->first_name.' '.$teacher->last_name : 'Non assigné' }}</td>
            </tr>
            <tr>
                <td class="label-col">Résultat</td>
                <td>{!! $chip($resultTone($s['result']), $s['result']->label()) !!}</td>
            </tr>
            <tr>
                <td class="label-col">Présence</td>
                <td>
                    @if ($s['rate'] !== null)
                    {{ $s['attended'] }} / {{ $s['held'] }} séances ({{ round($s['rate'] * 100) }} %)
                    — {{ $s['late'] }} retard(s), {{ $s['absent'] }} absence(s)
                    @else
                    —
                    @endif
                </td>
            </tr>
            <tr>
                <td class="label-col">Moyenne</td>
                <td class="font-bold">{{ $s['average'] !== null ? $num($s['average']).' / 20' : '—' }}</td>
            </tr>
            <tr>
                <td class="label-col">Conduite</td>
                <td>
                    @if ($s['conduct'])
                    {!! $chip($conductTone($s['conduct']), $s['conduct']->label()) !!}
                    &nbsp;{{ $s['late'] }} retard(s) sur {{ $s['held'] }} séances
                    @else
                    Non évaluée
                    @endif
                </td>
            </tr>
            <tr>
                <td class="label-col">Frais de formation</td>
                <td>{{ $fcfa($s['paid']) }} / {{ $fcfa($s['price']) }} — soldé</td>
            </tr>
        </table>

        @if ($rows->isNotEmpty())
        <table class="grades">
            <thead>
                <tr>
                    <th>Évaluation</th>
                    <th style="width: 20%;">Date</th>
                    <th class="text-right" style="width: 20%;">Note</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($rows as $row)
                <tr>
                    <td>{{ $row->title }}</td>
                    <td class="text-slate-500">{{ $date($row->evaluation_date) }}</td>
                    <td class="text-right font-bold">{{ $row->note !== null ? $num($row->note).' / 20' : 'Non noté' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif

        @if ($s['result'] === CourseResult::EN_COURS)
        <div class="note">Session en cours : les résultats ci-dessus sont provisoires.</div>
        @endif
    </div>
    @endforeach

    @if ($unsettledCount > 0)
    <div class="page-note">{{ $unsettledCount }} inscription(s) non soldée(s) ne figure(nt) pas sur cette fiche.</div>
    @endif

</body>
</html>