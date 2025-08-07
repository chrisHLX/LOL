 <x-app-layout>
 <div class="container">
        <h1>Find Riot Account</h1>

        @if($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('summoner.lookup') }}">
            @csrf
            <div class="mb-3">
                <label for="summoner_name" class="form-label">Riot ID (e.g. IS A BABE PSYCH#OCE)</label>
                <input type="text" name="summoner_name" id="summoner_name" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary">Lookup</button>
        </form>

        <form method="POST" action="{{ route('summoner.match') }}">
            @csrf
            <div class="mb-3">
                <label for="summoner_name" class="form-label">Riot ID (e.g. IS A BABE PSYCH#OCE)</label>
                <input type="text" name="summoner_name" id="summoner_name" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary">Lookup Current Match</button>
        </form>
</div>
</x-app-layout>