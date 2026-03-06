<?php

namespace App\Listeners;

use App\Events\NewApplicationReceived;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

use Illuminate\Support\Facades\Mail;
use App\Mail\NewApplicationMail;

class SendNewApplicationEmail implements ShouldQueue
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
    public function handle(NewApplicationReceived $event): void
    {
        $application = $event->application;
        $companyEmail = $application->job->company->email;

        if ($companyEmail) {
            Mail::to($companyEmail)->send(new NewApplicationMail($application));
        }
    }
}
