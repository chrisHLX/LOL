<x-app-layout>
<h2>AI Analysis for Match {{ $matchId }}</h2>

<h2>Match Analysis</h2>

<div class="ai-response">
    {!! nl2br(e($response)) !!}
</div>


<a href="{{ url()->previous() }}">← Back to Match Details</a>
</x-app-layout>