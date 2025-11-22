<?php

namespace App\Providers;

use App\Events\RequestLogged;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class LogRequest
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param  \App\Events\RequestLogged  $event
     * @return void
     */
    public function handle(RequestLogged $event)
    {
        //
    }
}
