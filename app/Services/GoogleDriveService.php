<?php

namespace App\Services;

use Google_Client;
use Google_Service_Drive;

class GoogleDriveService
{
    protected $service;

    public function __construct()
    {
        $client = new Google_Client();
        $client->setAuthConfig(storage_path('app/google/service_account.json'));
        $client->addScope(Google_Service_Drive::DRIVE_READONLY);

        $this->service = new Google_Service_Drive($client);
    }

    // ✅ List video files in a folder
    public function listFilesInFolder($folderId)
    {
        $response = $this->service->files->listFiles([
            'q' => "'$folderId' in parents and mimeType contains 'video/'",
            'fields' => 'files(id, name, mimeType, webContentLink)'
        ]);

        return $response->getFiles();
    }

    // ✅ Download a video file
    public function downloadFile($fileId, $savePath)
    {
        $response = $this->service->files->get($fileId, ['alt' => 'media']);
        file_put_contents($savePath, $response->getBody()->getContents());
        return $savePath;
    }
}
