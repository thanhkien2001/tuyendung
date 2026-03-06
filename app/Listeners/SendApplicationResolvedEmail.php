<?php

namespace App\Listeners;

use App\Events\ApplicationStatusChanged;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

use Illuminate\Support\Facades\Mail;
use App\Mail\ApplicationResolved;

class SendApplicationResolvedEmail implements ShouldQueue
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(ApplicationStatusChanged $event): void
    {
        $application = $event->application;

        // Chỉ gửi email khi trạng thái là được chấp nhận hoặc bị từ chối
        if (in_array($application->status, ['accepted', 'rejected'])) {
            if ($application->candidate->email) {
                Mail::to($application->candidate->email)->send(new ApplicationResolved($application));
            }
        }
    }
}
