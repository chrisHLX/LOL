<x-app-layout>
    <h1>Current Match Details</h1>

    <h2>Team 1 vs Team 2 {{ $rank }} Match</h2>

    <div style="display: flex; gap: 2rem;">
        <div>
            <h3>Team 1</h3>
            <ul>
                @foreach ($gameData['participants'] as $participant)
                    @if ($participant['teamId'] === 100)
                        <li>
                            {{ $champions[$participant['championId']]->name ?? 'Unknown Champion' }}
                        </li>
                    @endif
                @endforeach
            </ul>
        </div>

        <div>
            <h3>Team 2</h3>
            <ul>
                @foreach ($gameData['participants'] as $participant)
                    @if ($participant['teamId'] === 200)
                        <li>
                            {{ $champions[$participant['championId']]->name ?? 'Unknown Champion' }}
                        </li>
                    @endif
                @endforeach
            </ul>
        </div>
    </div>
    <pre>{{ json_encode($gameData, JSON_PRETTY_PRINT) }}</pre>
</x-app-layout>