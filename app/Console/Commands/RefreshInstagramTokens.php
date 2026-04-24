<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\InstagramAccount;
use Illuminate\Support\Facades\Http;

class RefreshInstagramTokens extends Command
{
    protected $signature = 'instagram:refresh-tokens';
    protected $description = 'Refresh long-lived Instagram/Facebook tokens';

    public function handle()
    {
        $accounts = InstagramAccount::all();

        foreach ($accounts as $account) {
            if (!$account->long_lived_token) {
                $this->error("❌ No long-lived token for {$account->page_name}");
                continue;
            }

            $this->info("🔄 Refreshing token for: {$account->page_name}");

            $response = Http::get('https://graph.facebook.com/v19.0/oauth/access_token', [
                'grant_type'        => 'fb_exchange_token',
                'client_id'         => config('services.facebook.client_id'),
                'client_secret'     => config('services.facebook.client_secret'),
                'fb_exchange_token' => $account->long_lived_token,
            ])->json();

            if (isset($response['access_token'])) {
                $account->long_lived_token = $response['access_token'];
                $account->token_expires_at = now()->addDays(60);
                $account->save();

                $this->info("✅ Token refreshed for {$account->page_name}");
            } else {
                $this->error("❌ Failed to refresh token for {$account->page_name}");
            }
        }
    }
}
