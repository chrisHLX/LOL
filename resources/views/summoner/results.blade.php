 <x-app-layout>
    <h3>Summoner Info</h3>
    <ul>
        <li><strong>Game Name:</strong> {{ $account['gameName'] }}</li>
        <li><strong>Tag Line:</strong> {{ $account['tagLine'] }}</li>
        <li><strong>PUUID:</strong> {{ $account['puuid'] }}</li>
    </ul>

    <a href="{{ route('summoner.match_history', ['puuid' => $account['puuid']]) }}" class="btn btn-primary">
        View Match History
    </a>
</x-app-layout>