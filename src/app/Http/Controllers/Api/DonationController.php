<?php

namespace App\Http\Controllers\Api;

use App\Facades\DonationService;
use App\Http\Controllers\Controller;
use App\Http\Requests\DonateRequest;
use Illuminate\Http\JsonResponse;

class DonationController extends Controller
{
    /**
     * Метод 3: Пожертвовать
     */
    public function donate(DonateRequest $request): JsonResponse
    {
        $data = $request->validated();
        
        // Если дата не передана, используем текущее время
        if (!isset($data['donation_date'])) {
            $data['donation_date'] = now();
        }

        $donation = DonationService::create($data);

        return response()->json([
            'message' => 'Пожертвование успешно создано',
            'data' => [
                'id' => $donation->id,
                'charity_project_id' => $donation->charity_project_id,
                'amount' => (float) $donation->amount,
                'donation_date' => $donation->donation_date->format('Y-m-d H:i:s'),
            ],
        ], 201);
    }
}
