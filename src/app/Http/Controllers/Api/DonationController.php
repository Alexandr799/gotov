<?php

namespace App\Http\Controllers\Api;

use App\Facades\DonationService;
use App\Http\Controllers\Controller;
use App\Http\Requests\DonateRequest;
use App\Http\Resources\DonationResource;
use Illuminate\Http\JsonResponse;

class DonationController extends Controller
{
    
    /**
     * Пожертвовать
     * @return JsonResponse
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
            'data' => new DonationResource($donation),
        ], 201);
    }
}
