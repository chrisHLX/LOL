<x-app-layout>
    <h1>Current Match Details</h1>
    <pre>{{ json_encode($gameData, JSON_PRETTY_PRINT) }}</pre>
</x-app-layout>