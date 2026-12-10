<?php

namespace App\Libraries\Sms;

class HttpSmsGateway implements SmsGatewayInterface
{
    public function send(
        string $mobile,
        string $message
    ): bool {

        $url = env('SMS_API_URL');
        $apiKey = env('SMS_API_KEY');

        if (!$url || !$apiKey) {
            log_message('error', 'SMS API not configured');
            return false;
        }

        try {

            $client = \Config\Services::curlrequest();

            $response = $client->post($url, [
                'headers' => [
                    'Authorization' => 'Bearer ' . $apiKey,
                    'Accept' => 'application/json'
                ],

                'form_params' => [
                    'to' => $mobile,
                    'message' => $message
                ],

                'http_errors' => false,
                'timeout' => 15
            ]);

            if ($response->getStatusCode() !== 200) {
                return false;
            }

            $data = json_decode(
                $response->getBody(),
                true
            );

            return isset($data['success'])
                && $data['success'] === true;

        } catch (\Throwable $e) {

            log_message('error', 'SMS Error: ' . $e->getMessage());

            return false;
        }
    }
}