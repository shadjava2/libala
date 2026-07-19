<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Liste des confirmations</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #111827; }
        h1 { margin: 0 0 8px; font-size: 20px; }
        .meta { margin-bottom: 12px; color: #4b5563; font-size: 11px; }
        .pill { display: inline-block; padding: 2px 7px; border-radius: 12px; font-size: 10px; }
        .pill-yes { background: #dcfce7; color: #166534; }
        .pill-no { background: #ffe4e6; color: #9f1239; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #e5e7eb; padding: 6px; vertical-align: top; }
        th { background: #f8fafc; text-align: left; font-size: 11px; }
    </style>
</head>
<body>
    <h1>Liste des confirmations</h1>
    <div class="meta">
        Genere le {{ $generatedAt->format('d/m/Y H:i') }}
        @if ($filters['q'] || $filters['attendance'])
            | Filtres:
            @if ($filters['q']) recherche "{{ $filters['q'] }}" @endif
            @if ($filters['attendance']) presence "{{ $filters['attendance'] === 'yes' ? 'Oui' : 'Non' }}" @endif
        @endif
    </div>

    <table>
        <thead>
            <tr>
                <th>Invite</th>
                <th>Presence</th>
                <th>Pers.</th>
                <th>Boisson</th>
                <th>Invitation</th>
                <th>Contact</th>
                <th>Message</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($guests as $guest)
                <tr>
                    <td>{{ $guest->full_name }}</td>
                    <td>
                        @if ($guest->attendance === 'yes')
                            <span class="pill pill-yes">Oui</span>
                        @else
                            <span class="pill pill-no">Non</span>
                        @endif
                    </td>
                    <td>{{ $guest->people_count }}</td>
                    <td>{{ $guest->drinkLabel() }}</td>
                    <td>{{ $guest->invitation->bride_name }} &amp; {{ $guest->invitation->groom_name }}</td>
                    <td>{{ $guest->phone ?: '—' }}<br>{{ $guest->email ?: '—' }}</td>
                    <td>{{ $guest->message ?: '—' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">Aucune reponse.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
