<?php

namespace App\Libraries\Sms;

interface SmsGatewayInterface
{
    public function send(
        string $mobile,
        string $message
    ): bool;
}