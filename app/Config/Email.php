<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Email extends BaseConfig
{
    /**
     * Sender Information
     */
    public string $fromEmail = '';

    public string $fromName = 'GHOR SAJI';

    public string $recipients = '';

    /**
     * User Agent
     */
    public string $userAgent = 'GHOR SAJI';

    /**
     * Mail Protocol
     */
    public string $protocol = 'smtp';

    /**
     * Sendmail Path
     */
    public string $mailPath = '/usr/sbin/sendmail';

    /**
     * SMTP Configuration
     * Values are loaded from .env
     */
    public string $SMTPHost = '';

    public string $SMTPUser = '';

    public string $SMTPPass = '';

    public int $SMTPPort = 587;

    public int $SMTPTimeout = 10;

    public bool $SMTPKeepAlive = false;

    /**
     * SMTP Encryption
     * Gmail: tls with port 587
     */
    public string $SMTPCrypto = 'tls';

    /**
     * Email Formatting
     */
    public bool $wordWrap = true;

    public int $wrapChars = 76;

    public string $mailType = 'html';

    public string $charset = 'UTF-8';

    public bool $validate = true;

    /**
     * Email Priority
     * 1 = Highest
     * 3 = Normal
     * 5 = Lowest
     */
    public int $priority = 3;

    /**
     * Line Break Configuration
     */
    public string $CRLF = "\r\n";

    public string $newline = "\r\n";

    /**
     * BCC Configuration
     */
    public bool $BCCBatchMode = false;

    public int $BCCBatchSize = 200;

    /**
     * Delivery Status Notification
     */
    public bool $DSN = false;
}
