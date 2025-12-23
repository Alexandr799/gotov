<?php

namespace App\Services;

use App\Models\Donation;

class DonationService
{
    public function create(array $data): Donation
    {
        return Donation::create($data);
    }
}

