<?php

namespace App\Http\Controllers;

use Google_Client;
use Google_Service_YouTube;
use Illuminate\Http\Request;
use App\Models\YouTubeAccount;

class YouTubeController extends Controller
{
    public function index()
    {
        $channels = YouTubeAccount::where('user_id', auth()->id())->get();
        return view('youtube.index', compact('channels'));
    }
    
    private function getClient()
    {
        $client = new Google_Client();
        $client->setClientId(config('services.youtube.client_id'));
        $client->setClientSecret(config('services.youtube.client_secret'));
        $client->setRedirectUri(config('services.youtube.redirect'));
        $client->addScope('https://www.googleapis.com/auth/youtube.upload');
        $client->addScope('https://www.googleapis.com/auth/youtube.readonly');
        $client->setAccessType('offline');
        $client->setPrompt('consent');
        return $client;
    }

    public function redirectToGoogle()
    {
        $client = $this->getClient();
        return redirect()->away($client->createAuthUrl());
    }

    public function handleGoogleCallback(Request $request)
    {
        $client = $this->getClient();

        if ($request->has('code')) {
            $accessToken = $client->fetchAccessTokenWithAuthCode($request->code);

            if (isset($accessToken['error'])) {
                return redirect()->route('youtube.index')
                    ->with('error', 'Google API Error: ' . $accessToken['error']);
            }

            if (!empty($accessToken['refresh_token'])) {
                $client->setAccessToken($accessToken);

                $youtube = new Google_Service_YouTube($client);
                $channelResponse = $youtube->channels->listChannels('snippet', ['mine' => true]);

                if (count($channelResponse->getItems()) > 0) {
                    $channel = $channelResponse->getItems()[0];
                    $snippet = $channel->getSnippet();
                    $tokenData = $client->getAccessToken();

                    // ✅ Check if account already exists for this user and channel_id
                    $existingAccount = YouTubeAccount::where('user_id', auth()->id())
                        ->where('channel_id', $channel->getId())
                        ->first();

                    if ($existingAccount) {
                        // Update tokens and other details
                        $existingAccount->update([
                            'channel_name'  => $snippet->getTitle(),
                            'profile_pic'   => $snippet->getThumbnails()->getDefault()->getUrl(),
                            'handle'        => $snippet->getCustomUrl(),
                            'access_token'  => $tokenData['access_token'],
                            'refresh_token' => $tokenData['refresh_token'] ?? $existingAccount->refresh_token,
                        ]);
                    } else {
                        // Create a new record only if it doesn't exist
                        YouTubeAccount::create([
                            'user_id'       => auth()->id(),
                            'channel_id'    => $channel->getId(),
                            'channel_name'  => $snippet->getTitle(),
                            'profile_pic'   => $snippet->getThumbnails()->getDefault()->getUrl(),
                            'handle'        => $snippet->getCustomUrl(),
                            'access_token'  => $tokenData['access_token'],
                            'refresh_token' => $tokenData['refresh_token'] ?? null,
                        ]);
                    }
                }
            }

            return redirect()->route('youtube.index')
                ->with('success', 'YouTube channel added successfully!');
        }

        return redirect()->route('youtube.index')
            ->with('error', 'Failed to add YouTube channel');
    }


    public function destroy($id)
    {
        $account = YouTubeAccount::findOrFail($id);
        $account->delete();

        return redirect()->route('youtube.index')
            ->with('success', 'YouTube channel deleted successfully.');
    }
}
