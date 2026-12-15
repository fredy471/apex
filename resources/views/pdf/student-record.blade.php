@use('App\Enums\CourseResult')
@use('App\Enums\ConductLevel')

@php
$date = fn ($d) => $d ? \Illuminate\Support\Carbon::parse($d)->format('d/m/Y') : '—';
$fcfa = fn ($n) => number_format((int) $n, 0, ',', ' ').' FCFA';
$num = fn ($n) => rtrim(rtrim(number_format((float) $n, 2, ',', ''), '0'), ',');

$tones = [
'green' => ['#dcfce7', '#166534'], 'amber' => ['#fef3c7', '#92400e'], 'red' => ['#fee2e2', '#991b1b'],
'blue' => ['#dbeafe', '#1e40af'], 'slate' => ['#f1f5f9', '#334155'],
];
$resultTone = fn ($r) => match ($r) {
CourseResult::ADMIS => 'green', CourseResult::NON_ADMIS => 'red',
CourseResult::EN_ATTENTE => 'amber', CourseResult::EN_COURS => 'blue', default => 'slate',
};
$conductTone = fn ($c) => match ($c) {
ConductLevel::GREEN => 'green', ConductLevel::YELLOW => 'amber', ConductLevel::RED => 'red', default => 'slate',
};
// Le texte vient toujours d'un enum : il est échappé avant d'être inséré
$chip = fn (string $tone, string $text) => '<span style="background:'.$tones[$tone][0].';color:'.$tones[$tone][1].';padding:2px 8px;font-weight:bold;">'.e($text).'</span>';
@endphp
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <title>Fiche étudiant</title>
    <style>
        @page {
            margin: 30px 34px 50px 34px;
        }

        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 10.5px;
            color: #1e293b;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        .header td {
            vertical-align: middle;
        }

        .title {
            font-size: 20px;
            font-weight: bold;
            color: #0f172a;
            letter-spacing: 1px;
        }

        .subtitle {
            color: #64748b;
            margin-top: 3px;
        }

        .rule {
            border-top: 3px solid #1d4ed8;
            margin: 10px 0 14px;
        }

        .box {
            border: 1px solid #cbd5e1;
            padding: 8px 10px;
            margin-bottom: 14px;
        }

        .box td {
            padding: 2px 0;
        }

        .label {
            color: #64748b;
            width: 28%;
        }

        .formation {
            margin-bottom: 16px;
            page-break-inside: avoid;
        }

        .formation-head {
            background: #0f172a;
            color: #ffffff;
            padding: 6px 10px;
            font-size: 12px;
            font-weight: bold;
        }

        .formation-head small {
            font-weight: normal;
            color: #cbd5e1;
        }

        .data td {
            border-bottom: 1px solid #e2e8f0;
            padding: 4px 10px;
        }

        .data .label {
            background: #f8fafc;
        }

        .grades th {
            background: #f1f5f9;
            text-align: left;
            padding: 4px 10px;
            border-bottom: 1px solid #cbd5e1;
        }

        .grades td {
            padding: 4px 10px;
            border-bottom: 1px solid #e2e8f0;
        }

        .note {
            color: #64748b;
            font-size: 9.5px;
            margin-top: 6px;
        }

        #footer {
            position: fixed;
            bottom: -32px;
            left: 0;
            right: 0;
            font-size: 9px;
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
                <td style="text-align:right;">Page <span class="page"></span></td>
            </tr>
        </table>
    </div>

    <table class="header">
        <tr>
            <td>
                <div class="title">FICHE ÉTUDIANT</div>
                <div class="subtitle">Récapitulatif des formations, des résultats et de la conduite</div>
            </td>
            <td style="text-align:right; width:30%;">
                @if ($logo)
                <img src="{{ $logo }}" alt="Apex" style="height:48px;">
                @else
                <span style="font-size:20px; font-weight:bold; color:#1d4ed8;">APEX</span>
                @endif
            </td>
        </tr>
    </table>
    <div class="rule"></div>

    <table class="box">
        <tr>
            <td class="label">Nom et prénoms</td>
            <td><strong>{{ mb_strtoupper($user->last_name) }} {{ $user->first_name }}</strong></td>
        </tr>
        <tr>
            <td class="label">N° étudiant</td>
            <td>{{ str_pad((string) $student->id, 5, '0', STR_PAD_LEFT) }}</td>
        </tr>
        <tr>
            <td class="label">E-mail</td>
            <td>{{ $user->email }}</td>
        </tr>
        <tr>
            <td class="label">Téléphone</td>
            <td>{{ $user->phone ?: '—' }}</td>
        </tr>
        <tr>
            <td class="label">Date de naissance</td>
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
                <td class="label">Formateur</td>
                <td>{{ $teacher ? $teacher->first_name.' '.$teacher->last_name : 'Non assigné' }}</td>
            </tr>
            <tr>
                <td class="label">Résultat</td>
                <td>{!! $chip($resultTone($s['result']), $s['result']->label()) !!}</td>
            </tr>
            <tr>
                <td class="label">Présence</td>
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
                <td class="label">Moyenne</td>
                <td>{{ $s['average'] !== null ? $num($s['average']).' / 20' : '—' }}</td>
            </tr>
            <tr>
                <td class="label">Conduite</td>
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
                <td class="label">Frais de formation</td>
                <td>{{ $fcfa($s['paid']) }} / {{ $fcfa($s['price']) }} — soldé</td>
            </tr>
        </table>

        @if ($rows->isNotEmpty())
        <table class="grades">
            <thead>
                <tr>
                    <th>Évaluation</th>
                    <th style="width:20%;">Date</th>
                    <th style="width:20%;">Note</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($rows as $row)
                <tr>
                    <td>{{ $row->title }}</td>
                    <td>{{ $date($row->evaluation_date) }}</td>
                    <td>{{ $row->note !== null ? $num($row->note).' / 20' : 'Non noté' }}</td>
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
    <div class="note">{{ $unsettledCount }} inscription(s) non soldée(s) ne figure(nt) pas sur cette fiche.</div>
    @endif

</body>

</html>