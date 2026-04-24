<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use App\Models\InstagramAccount;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use App\Models\FacebookPage;

class FacebookController extends Controller
{
    public function redirect(Request $request)
{
    $from = $request->query('from', 'instagram'); // which page initiated login

    // Save 'from' in session so we can retrieve it in callback
    session(['facebook_from' => $from]);

    return Socialite::driver('facebook')
        ->stateless() // prevents redirect_uri mismatch issues
        ->scopes([
               'email',
'manage_fundraisers',
'read_insights',
'publish_video',
'catalog_management',
'private_computation_access',
'threads_business_basic',
'pages_manage_cta',
'pages_manage_instant_articles',
'pages_show_list',
'read_page_mailboxes',
'ads_management',
'ads_read',
'business_management',
'pages_messaging',
'pages_messaging_phone_number',
'pages_messaging_subscriptions',
'instagram_basic',
'instagram_manage_comments',
'instagram_manage_insights',
'instagram_content_publish',
'leads_retrieval',
'whatsapp_business_management',
'instagram_manage_messages',
'attribution_read',
'page_events',
'commerce_account_read_settings',
'commerce_account_manage_orders',
'commerce_account_read_orders',
'commerce_account_read_reports',
'pages_read_engagement',
'pages_manage_metadata',
'pages_read_user_content',
'pages_manage_ads',
'pages_manage_posts',
'pages_manage_engagement',
'whatsapp_business_messaging',
'instagram_shopping_tag_products',
'instagram_branded_content_brand',
'instagram_branded_content_creator',
'instagram_branded_content_ads_brand',
'instagram_manage_events',
'instagram_manage_upcoming_events',
'manage_app_solution',
'pages_utility_messaging',
'paid_marketing_messages',
'whatsapp_business_manage_events',

           ])
        ->redirectUrl(config('services.facebook.redirect')) // no query params
        ->redirect();
}

    public function callback(Request $request)
{
    // Retrieve 'from' from session
    $from = session('facebook_from', 'instagram');
    $redirectRoute = $from === 'facebook' ? '/facebook-accounts' : '/instagram-accounts';

    if (!$request->has('code')) {
        \Log::warning('Facebook login cancelled or no code returned.');
        return redirect($redirectRoute)->with('error', 'Facebook login was cancelled or failed.');
    }

    try {
        // Use stateless() to match redirect
        $facebookUser = Socialite::driver('facebook')->stateless()->user();
        \Log::info('Facebook user fetched from Socialite:', (array)$facebookUser);

        $shortLivedToken = $facebookUser->token;
        \Log::info('Short-lived token:', ['token' => $shortLivedToken]);

        $longLivedToken = $this->getLongLivedToken($shortLivedToken);
        \Log::info('Long-lived token:', ['token' => $longLivedToken]);

        $pages = $this->getFacebookPages($longLivedToken);
        \Log::info('Fetched Facebook pages:', $pages);

        $connectedCount = 0;
$pageType = $from === 'facebook' ? 'Facebook page' : 'Instagram account';

foreach ($pages as $page) {
    $pageId = $page['id'];
    $pageName = $page['name'] ?? 'Unknown';
    $pageToken = $page['access_token'] ?? null;

    if ($from === 'facebook') {
        // Save Facebook pages regardless of Instagram account
        FacebookPage::updateOrCreate(
            [
                'page_id' => $pageId,
                'user_id' => Auth::id(),
            ],
            [
                'name'             => $pageName,
                'access_token'     => $pageToken,
                'long_lived_token' => $longLivedToken,
                'profile_pic'      => $this->getFacebookPageProfilePic($pageId, $longLivedToken),
            ]
        );
        $connectedCount++;
    } else { 
        // Save only Instagram accounts
        if (isset($page['instagram_business_account']) && $pageToken) {
            $igUserId = $page['instagram_business_account']['id'];

            $igResponse = Http::get("https://graph.facebook.com/v19.0/{$igUserId}", [
                'fields' => 'username,name,profile_picture_url',
                'access_token' => $pageToken
            ])->json();

            InstagramAccount::updateOrCreate(
                [
                    'ig_user_id' => $igUserId,
                    'user_id' => Auth::id(),
                ],
                [
                    'page_name'        => $igResponse['name'] ?? $pageName,
                    'username'         => $igResponse['username'] ?? '(no username)',
                    'profile_pic'      => $igResponse['profile_picture_url'] ?? 'https://via.placeholder.com/150',
                    'access_token'     => $pageToken,
                    'long_lived_token' => $longLivedToken,
                    'token_expires_at' => now()->addDays(60)
                ]
            );
            $connectedCount++;
        }
    }
}


        $successMessage = $connectedCount 
    ? "$connectedCount $pageType(s) connected!" 
    : "No $pageType connected.";

return redirect($redirectRoute)->with('success', $successMessage);
    } catch (\Exception $e) {
        \Log::error('Facebook callback exception: ' . $e->getMessage(), [
            'trace' => $e->getTraceAsString(),
        ]);
        return redirect($redirectRoute)->with('error', 'Failed to connect Pages. Please try again.');
    }
}


    private function getFacebookPages($accessToken)
    {
        $response = Http::get('https://graph.facebook.com/v19.0/me/accounts', [
            'access_token' => $accessToken,
            'fields'       => 'name,access_token,instagram_business_account'
        ]);

        return $response->json()['data'] ?? [];
    }

    private function getLongLivedToken($shortLivedToken)
    {
        
        $response = Http::get('https://graph.facebook.com/v19.0/oauth/access_token', [
            'grant_type'        => 'fb_exchange_token',
            'client_id'         => config('services.facebook.client_id'),
            'client_secret'     => config('services.facebook.client_secret'),
            'fb_exchange_token' => $shortLivedToken,
        ]);

        return $response->json()['access_token'] ?? $shortLivedToken;
    }

    public function delete($id)
    {
        InstagramAccount::where('id', $id)->delete();
        return redirect()->back()->with('success', 'Instagram account deleted!');
    }

    public function deleteFacebookPage($id)
    {
        FacebookPage::where('id', $id)->delete();
        return redirect()->back()->with('success', 'Facebook page deleted!');
    }

    public function showAccounts()
    {
        // Fetch all Instagram accounts (or only for logged-in user)
        $accounts = InstagramAccount::all();
        $fbPages = FacebookPage::where('user_id', Auth::id())->get();

        // Send to Blade
        return view('instagram', compact('accounts', 'fbPages'));
    }

    public function showFacebookPages()
    {
        // Fetch all Facebook pages for the logged-in user
        $fbPages = FacebookPage::where('user_id', Auth::id())->get();
        return view('facebook', compact('fbPages'));
    }



    

    public function redirectToFacebook(Request $request)
    {
        $isReconnect = $request->query('reconnect'); // pass ?reconnect=1 if it's a reconnect

        if ($isReconnect) {
            return Socialite::driver('facebook')->stateless()->redirect();
        }

        return Socialite::driver('facebook')->redirect();
    }
    private function getFacebookPageProfilePic($pageId, $accessToken)
{
    $response = Http::get("https://graph.facebook.com/v19.0/{$pageId}/picture", [
        'redirect' => false,
        'access_token' => $accessToken,
    ]);

    $data = $response->json();

    return $data['data']['url'] ?? 'https://via.placeholder.com/150';
}

    public function handleFacebookCallback(Request $request)
    {
        $isReconnect = $request->query('reconnect');

        if ($isReconnect) {
            $fbUser = Socialite::driver('facebook')->stateless()->user();
        } else {
            $fbUser = Socialite::driver('facebook')->user();
        }

        // Process user (save or update)
    }

}
