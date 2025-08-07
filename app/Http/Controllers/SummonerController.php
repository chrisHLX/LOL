<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Services\AiService;
use App\Models\Champion;

class SummonerController extends Controller
{

    protected AiService $aiService;

    public function __construct(AiService $aiService)
    {
        $this->aiService = $aiService;
    }

    public function showForm()
    {
        return view('summoner.form');
    }

    public function handleForm(Request $request)
    {
        $request->validate([
            'summoner_name' => 'required|string|max:255',
        ]);

        // Split input like "IS A BABE PSYCH#OCE"
        $input = $request->input('summoner_name');
        if (!str_contains($input, '#')) {
            return back()->withErrors(['summoner_name' => 'Please enter Riot ID in the format: Name#Tagline']);
        }

        [$gameName, $tagLine] = explode('#', $input);

        $riotKey = env('RIOT_API_KEY');
        $platform = 'asia'; // for account-v1

        // Call the Riot API

        $url = "https://{$platform}.api.riotgames.com/riot/account/v1/accounts/by-riot-id/" . rawurlencode($gameName) . "/" . rawurlencode($tagLine);
        $response = Http::withHeaders([
            'X-Riot-Token' => $riotKey
        ])->get($url);

        if (!$response->successful()) {
            dd($url);
            return back()->withErrors(['summoner_name' => 'Summoner not found or API error.']);
        }
        

        $accountData = $response->json();

        return view('summoner.results', [
            'account' => $accountData
        ]);
    }

    public function handleForm2(Request $request)
        {
            $request->validate([
                'summoner_name' => 'required|string|max:255',
            ]);

            // Split input like "IS A BABE PSYCH#OCE"
            $input = $request->input('summoner_name');
            if (!str_contains($input, '#')) {
                return back()->withErrors(['summoner_name' => 'Please enter Riot ID in the format: Name#Tagline']);
            }

            [$gameName, $tagLine] = explode('#', $input);

            $riotKey = env('RIOT_API_KEY');
            $platform = 'asia'; // for account-v1

            // Call the Riot API

            $url = "https://{$platform}.api.riotgames.com/riot/account/v1/accounts/by-riot-id/" . rawurlencode($gameName) . "/" . rawurlencode($tagLine);
            $response = Http::withHeaders([
                'X-Riot-Token' => $riotKey
            ])->get($url);

            if (!$response->successful()) {
                dd($url);
                return back()->withErrors(['summoner_name' => 'Summoner not found or API error.']);
            }
            

            $accountData = $response->json();
            $rank = $this->getRank($accountData['puuid']);
            return $this->getCurrentGame($accountData['puuid'], $rank);
        }

    private function getCurrentGame($puuid, $rank)
    {

        $riotKey = env('RIOT_API_KEY');
        $matchRegion = 'oc1'; // <- OCE/OC1 must use SEA now

        $response = Http::withHeaders([
            'X-Riot-Token' => $riotKey
        ])->get("https://{$matchRegion}.api.riotgames.com/lol/spectator/v5/active-games/by-summoner/{$puuid}");

        if (!$response->successful()) {
            dd("empty");
            return back()->withErrors([
                'error' => 'Could not retrieve match history.',
                'status' => $response->status(),
                'body' => $response->body(),
            ]);
        }
        $champions = Champion::all()->keyBy('champion_id');
        $gameData = $response->json();
  
        if (empty($gameData)) {
            return back()->withErrors(['error' => 'No game data found for this PUUID.']);
        }

    // Return view with gameData as a named variable
    return view('summoner.current_match', ['gameData' => $gameData, 'champions' => $champions, 'rank' => $rank]);
    }

    public function getMatchHistory($puuid)
    {
        $riotKey = env('RIOT_API_KEY');
        $matchRegion = 'sea'; // <- OCE/OC1 must use SEA now

        $response = Http::withHeaders([
            'X-Riot-Token' => $riotKey
        ])->get("https://{$matchRegion}.api.riotgames.com/lol/match/v5/matches/by-puuid/{$puuid}/ids", [
            'start' => 0,
            'count' => 20,
        ]);

        if (!$response->successful()) {
            return back()->withErrors([
                'error' => 'Could not retrieve match history.',
                'status' => $response->status(),
                'body' => $response->body(),
            ]);
        }

        $matchIds = $response->json();

        if (empty($matchIds)) {
            return back()->withErrors(['error' => 'No match history found for this PUUID.']);
        }

        return view('summoner.match_history', [
            'matchIds' => $matchIds,
            'puuid' => $puuid,
        ]);
    }

    public function getMatchDetails($matchId)
    {
        $riotKey = env('RIOT_API_KEY');
        $matchRegion = 'sea'; // Adjust this if you're dealing with other regions later

        $response = Http::withHeaders([
            'X-Riot-Token' => $riotKey
        ])->get("https://{$matchRegion}.api.riotgames.com/lol/match/v5/matches/{$matchId}");

        if (!$response->successful()) {
            return back()->withErrors([
                'error' => 'Could not retrieve match details.',
                'status' => $response->status(),
                'body' => $response->body(),
            ]);
        }

        $matchData = $response->json();

        return view('summoner.match_details', [
            'match' => $matchData,
        ]);
    }

    public function analyzeMatch(Request $request)
    {
        $matchDataJson = $request->input('match_data');

        try {
            $matchData = json_decode(html_entity_decode($matchDataJson), true);
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Invalid match data.']);
        }

        // Now you can format a prompt and send to your AI function
        $prompt = $this->buildMatchAnalysisPrompt($matchData);

        // Step 2: Get AI response
        $aiResponse = $this->aiService->match($prompt);
        $content = $aiResponse['content'] ?? 'No content returned';
        return view('summoner.match_analysis', [
            'response' => $content,
            'matchId' => $matchData['metadata']['matchId'],
        ]);
    }

    private function getRank($puuid)
    {
        $riotKey = env('RIOT_API_KEY');
        $platform = 'oc1'; // Adjust this if needed

        $response = Http::withHeaders([
            'X-Riot-Token' => $riotKey
        ])->get("https://{$platform}.api.riotgames.com/lol/league/v4/entries/by-puuid/{$puuid}");

        if (!$response->successful()) {
            return null; // Handle error appropriately
        }
        $rank = $response->json();

        return $rank[0]['tier'] ?? 'Unranked';
    }

    private function buildMatchAnalysisPrompt(array $match): string
    {
        $participants = $match['info']['participants'];
        $gameMode = $match['info']['gameMode'] ?? 'unknown';
        $duration = $match['info']['gameDuration'];

        // Group players by teamId (100 = Blue, 200 = Red)
        $teams = [
            100 => [],
            200 => []
        ];

        foreach ($participants as $p) {
            $teams[$p['teamId']][] = [
                'summonerName' => $p['summonerName'],
                'championName' => $p['championName']
            ];
        }

        // Build team summaries
        $summary = "Game Mode: $gameMode\nDuration: {$duration}s\n\n";
        $summary .= "Team 1 (Blue Side):\n";
        foreach ($teams[100] as $player) {
            $summary .= "- {$player['summonerName']} playing {$player['championName']}\n";
        }

        $summary .= "\nTeam 2 (Red Side):\n";
        foreach ($teams[200] as $player) {
            $summary .= "- {$player['summonerName']} playing {$player['championName']}\n";
        }

        // Prompt for AI
        return <<<PROMPT
    Analyze this League of Legends match (Bronze/Silver Elo) based only on the champion compositions and give a prediction of which team is more likely to win and why. Keep the response concise, just a couple of paragraphs on what you imagined happened. Pretend you are one of the best players ever.

    $summary
    PROMPT;
    }



}
