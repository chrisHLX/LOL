<x-app-layout>
<h2>Match Details: {{ $match['metadata']['matchId'] }}</h2>

<p>Game Mode: {{ $match['info']['gameMode'] ?? 'Unknown' }}</p>
<p>Game Duration: {{ $match['info']['gameDuration'] }} seconds</p>

<h3>Participants:</h3>
<ul>
    @foreach ($match['info']['participants'] as $participant)
        <li>
            <strong>{{ $participant['summonerName'] }}</strong><br>
            Champion: {{ $participant['championName'] }}<br>
            K/D/A: {{ $participant['kills'] }}/{{ $participant['deaths'] }}/{{ $participant['assists'] }}<br>
            Win: {{ $participant['win'] ? 'Yes' : 'No' }}
        </li>
    @endforeach
</ul>
<form method="POST" action="{{ route('match.analyze') }}">
    @csrf
    <input type="hidden" name="match_data" value="{{ htmlentities(json_encode($match)) }}">
    <button type="submit">Analyze with AI</button>
</form>

</x-app-layout>