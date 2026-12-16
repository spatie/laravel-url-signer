<?php

namespace Spatie\UrlSigner\Laravel\Facades;

use DateTime;
use Illuminate\Support\Facades\Facade;

/**
 * @method static string sign(string $url, int|DateTime|null $expiration = null, ?string $signatureKey = null)
 * @method static bool validate(string $url, ?string $signatureKey = null)
 */
class UrlSigner extends Facade
{
    protected static function getFacadeAccessor()
    {
        return 'url-signer';
    }
}
