<?php

namespace App\Services;

use GuzzleHttp\Client;

class FCMService
{
    protected $httpClient;
    protected $fcmUrl;

    public function __construct(Client $httpClient)
    {
        $this->httpClient = $httpClient;
        $this->fcmUrl = 'https://fcm.googleapis.com/v1/projects/auth-tops/messages:send';
    }

    public function sendNotification($token, $data)
    {
        $headers = [
            'Authorization' => 'Bearer '.$token, // Use the access token generated from the service account key.
            'Content-Type' => 'application/json',
        ];

        $body = [
            'message' => [
                //'token' => $token,
				'token' => 'eIP64SRPRvSsWriFsbd57O:APA91bG3l6Il_HafY8m5pBGbtHYjLAMblmselP1ccZG0C8coO2P7_n8yToGwS9dxdnhv8KA66bHm2syVKwkISC79xZIXC9SbozHNqtCyaGpld4BojKl5FM2vaNhcSHEmGrG9zh-_CRtw',
                'notification' => [
                    'title' => $data['title'],
                    'body' => $data['body'],
                ],
            ],
        ];

        $response = $this->httpClient->post($this->fcmUrl, [
            'headers' => $headers,
            'json' => $body,
        ]);

        return $response->getBody();
    }
}
