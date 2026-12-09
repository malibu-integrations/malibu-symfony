<?php
declare(strict_types=1);

namespace MalibuSymfony;

final class MalibuProvider
{
    public const BASE_URL = 'https://api.malibu.tech/v1';
    public const DEFAULT_MODEL = 'deepseek/deepseek-v4.1-flash';
    public const TEE_MODEL = 'deepseek/deepseek-v4.1-flash-uncensored-tee';
    public const KEYS_URL = 'https://malibu.tech/console/keys/?ref=ghsymfony';

    public static function chatEndpoint(string $baseUrl = self::BASE_URL): string
    {
        return rtrim($baseUrl, '/') . '/chat/completions';
    }
}
