<?php

namespace App\Observers;

use App\Facades\CharityProjectService;
use App\Models\Donation;

class DonationObserver
{
    /**
     * Handle the Donation "created" event.
     */
    public function created(Donation $donation): void
    {
        $this->updateProjectTotalDonations($donation->charity_project_id);
    }

    /**
     * Handle the Donation "updated" event.
     */
    public function updated(Donation $donation): void
    {
        // Обновляем общую сумму для текущего проекта
        $this->updateProjectTotalDonations($donation->charity_project_id);

        // Если изменился проект, обновляем и старый проект
        if ($donation->wasChanged('charity_project_id')) {
            $this->updateProjectTotalDonations($donation->getOriginal('charity_project_id'));
        }
    }

    /**
     * Handle the Donation "deleted" event.
     */
    public function deleted(Donation $donation): void
    {
        $this->updateProjectTotalDonations($donation->charity_project_id);
    }

    /**
     * Обновить общую сумму пожертвований проекта
     */
    private function updateProjectTotalDonations(int $projectId): void
    {
        CharityProjectService::updateTotalDonations($projectId);
    }
}
