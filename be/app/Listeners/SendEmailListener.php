<?php

namespace App\Listeners;

use App\Events\SendEmailEvent;
use App\Mail\SendEmailMail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;

class SendEmailListener implements ShouldQueue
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
    public function handle(SendEmailEvent $event): void
    {
        Mail::to($event->data["email"])->queue(
            new SendEmailMail(
                $event->data
            )
        );
    }
}
