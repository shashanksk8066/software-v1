<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use App\Models\InstagramAccount;
use Illuminate\Support\Facades\Log;

class InstagramController extends Controller
{
    private $appId;
    private $appSecret;
    private $redirectUri;

    public function __construct()
    {
        // 🔒 Move these to your .env file in production!
        $this->appId = '745071361879368';
        $this->appSecret = '3a738136c29ae9c223fa66d0f6509fc4';
        $this->redirectUri = 'https://localhost:8000/instagram/callback';
    }

    /**
     * Step 1: Redirect user to Instagram Business Login
     */
    public function redirectToInstagram()
    {
        $scopes = implode(',', [
            'instagram_business_basic',
            'instagram_business_manage_messages',
            'instagram_business_manage_comments',
            'instagram_business_content_publish',
            'instagram_business_manage_insights',
        ]);

        $url = "https://www.instagram.com/oauth/authorize"
            . "?client_id={$this->appId}"
            . "&redirect_uri={$this->redirectUri}"
            . "&response_type=code"
            . "&scope={$scopes}"
            . "&force_reauth=true";

        Log::info('Redirecting user to Instagram OAuth URL', ['url' => $url]);
        return redirect()->away($url);
    }

    /**
     * Step 2: Handle Instagram callback
     */
    public function handleCallback(Request $request)
    {
        Log::info('Instagram callback hit', $request->all());

        if (!$request->has('code')) {
            Log::warning('Instagram callback missing code', ['query' => $request->query()]);
            return redirect('/instagram-accounts')->with('error', 'Instagram login failed or was cancelled.');
        }

        $code = $request->get('code');
        Log::info('Instagram authorization code received', ['code' => $code]);

        /**
         * Step 3: Exchange code for short-lived access token
         */
        try {
            $tokenResponse = Http::asForm()->post('https://api.instagram.com/oauth/access_token', [
                'client_id' => $this->appId,
                'client_secret' => $this->appSecret,
                'grant_type' => 'authorization_code',
                'redirect_uri' => $this->redirectUri,
                'code' => $code,
            ]);

            Log::info('Instagram short-lived token raw response', ['body' => $tokenResponse->body()]);

            $tokenData = $tokenResponse->json();
        } catch (\Exception $e) {
            Log::error('Exception during short-lived token request', ['message' => $e->getMessage()]);
            return redirect('/instagram-accounts')->with('error', 'Error contacting Instagram API.');
        }

        if (!isset($tokenData['access_token'])) {
            Log::error('Failed to obtain short-lived token', ['response' => $tokenData]);
            return redirect('/instagram-accounts')->with('error', 'Unable to get access token.');
        }

        $shortToken = $tokenData['access_token'];
        Log::info('Short-lived access token obtained', ['token' => substr($shortToken, 0, 10) . '...']);

        /**
         * Step 4: Exchange for long-lived token
         */
        try {
            $longResponse = Http::get('https://graph.instagram.com/access_token', [
                'grant_type' => 'ig_exchange_token',
                'client_secret' => $this->appSecret,
                'access_token' => $shortToken,
            ]);

            Log::info('Instagram long-lived token raw response', ['body' => $longResponse->body()]);
            $longData = $longResponse->json();
        } catch (\Exception $e) {
            Log::error('Exception during long-lived token request', ['message' => $e->getMessage()]);
            $longData = [];
        }

        $longToken = $longData['access_token'] ?? $shortToken;
        $expiresIn = $longData['expires_in'] ?? 5184000; // ~60 days
        Log::info('Long-lived token obtained', [
            'token' => substr($longToken, 0, 10) . '...',
            'expires_in' => $expiresIn
        ]);

        /**
         * Step 5: Fetch Instagram user info
         */
        try {
            $userResponse = Http::get('https://graph.instagram.com/me', [
                'fields' => 'id,username,account_type',
                'access_token' => $longToken,
            ]);

            Log::info('Instagram user info raw response', ['body' => $userResponse->body()]);
            $userData = $userResponse->json();
        } catch (\Exception $e) {
            Log::error('Exception during user info fetch', ['message' => $e->getMessage()]);
            $userData = [];
        }

        if (!isset($userData['id'])) {
            Log::error('Failed to fetch user info', ['response' => $userData]);
            return redirect('/instagram-accounts')->with('error', 'Failed to fetch account details.');
        }

        /**
         * Step 6: Save or update in database
         */
        $account = InstagramAccount::updateOrCreate(
            [
                'ig_user_id' => $userData['id'],
                'user_id' => Auth::id(),
            ],
            [
                'username' => $userData['username'] ?? 'Unknown',
                'page_name' => $userData['account_type'] ?? 'Business',
                'access_token' => $longToken,
                'token_expires_at' => now()->addSeconds($expiresIn),
                'profile_pic' => $userData['profile_picture_url'] ?? '',

            ]
        );

        Log::info('Instagram account saved successfully', [
            'ig_user_id' => $account->ig_user_id,
            'username' => $account->username,
            'token_expires_at' => $account->token_expires_at
        ]);

        return redirect('/instagram-accounts')->with('success', 'Instagram account connected successfully!');
    }
}
