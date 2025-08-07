<x-app-layout>
<h2>Match History for {{ $puuid }}</h2>

<ul>
    @foreach ($matchIds as $matchId)
        <li>
            <a href="{{ route('match.details', ['matchId' => $matchId]) }}">
                {{ $matchId }}
            </a>
        </li>
    @endforeach
</ul>

</x-app-layout>