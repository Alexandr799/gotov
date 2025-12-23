<?php

namespace App\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static \App\Models\Donation create(array $data)
 */
class DonationService extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'donation_service';
    }
}

