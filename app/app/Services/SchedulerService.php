<?php

namespace App\Services;

use App\Models\Draft;
use Carbon\Carbon;

class SchedulerService
{
    /**
     * Get the next available slot for a specific format.
     * 
     * @param string $format
     * @return Carbon
     */
    public function getNextSlot(string $format)
    {
        $lastScheduled = Draft::where('format', $format)
            ->whereNotNull('scheduled_at')
            ->orderBy('scheduled_at', 'desc')
            ->first();

        $baseDate = $lastScheduled ? Carbon::parse($lastScheduled->scheduled_at) : Carbon::now();

        if ($format === 'story') {
            return $this->getNextStorySlot($baseDate);
        }

        return $this->getNextMainFeedSlot($baseDate);
    }

    protected function getNextStorySlot(Carbon $date): Carbon
    {
        $next = $date->copy()->addDay()->setTime(9, 0, 0);
        if ($next->isPast()) $next->addDay();
        return $next;
    }

    protected function getNextMainFeedSlot(Carbon $date): Carbon
    {
        // Martes o Jueves a las 18:00
        $next = $date->copy()->addDay();
        
        while (!in_array($next->dayOfWeek, [Carbon::TUESDAY, Carbon::THURSDAY])) {
            $next->addDay();
        }

        return $next->setTime(18, 0, 0);
    }
}
