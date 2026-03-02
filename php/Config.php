<?php

declare(strict_types=1);

namespace Lns;

final class Config
{
    private array $config;

    public function __construct(array $config = [])
    {
        // Default configuration - update these with your actual SMTP settings
        $this->config = array_merge([
            'smtp_host' => 'smtp.gmail.com',
            'smtp_port' => 587,
            'sender_email' => 'likhithballa4537@gmail.com',
            'sender_password' => 'rdqm wiug ytlf pnid',
            'receiver_email' => 'sunchurahul01@gmail.com',
        ], $config);
    }

    public function get(string $key): mixed
    {
        return $this->config[$key] ?? null;
    }

    public function set(string $key, mixed $value): void
    {
        $this->config[$key] = $value;
    }
}

