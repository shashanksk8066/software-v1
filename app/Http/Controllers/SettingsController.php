<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;


class SettingsController extends Controller
{
    public function index()
    {
        $settings = Setting::first(); // Always only one row
        return view('settings', compact('settings'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'facebook_client_id' => 'nullable|string',
            'facebook_client_secret' => 'nullable|string',
            'google_gemini_api_key' => 'nullable|string',
            'google_client_id' => 'nullable|string',
            'google_client_secret' => 'nullable|string',
        ]);

        // Get the first row or create a new one
        $settings = Setting::first();
        if (!$settings) {
            $settings = new Setting();
        }

        // Update only provided fields while keeping old values intact
        foreach ($validated as $key => $value) {
            if ($value !== null && $value !== '') {
                $settings->$key = $value;
            }
        }

        $settings->save();

        return back()->with('success', 'Settings saved successfully.');
    }

    public function uploadServiceAccount(Request $request)
    {
        $request->validate([
            'service_account' => 'required|file|mimes:json|max:2048',
        ]);

        try {
            // Create the google folder if it doesn't exist
            $folderPath = storage_path('app/google');
            if (!file_exists($folderPath)) {
                mkdir($folderPath, 0777, true);
            }

            // Define the destination file path
            $destination = $folderPath . '/service_account.json';

            // Move (overwrite existing file if present)
            $request->file('service_account')->move($folderPath, 'service_account.json');

            return back()->with('success', 'Service account JSON uploaded successfully!');
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to upload file: ' . $e->getMessage());
        }
    }

}
