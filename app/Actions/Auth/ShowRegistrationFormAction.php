<?php

declare(strict_types=1);

namespace App\Actions\Auth;

use Inertia\Inertia;
use Inertia\Response;
use Lorisleiva\Actions\Concerns\AsAction;

class ShowRegistrationFormAction
{
    use AsAction;

    public function handle(): Response
    {
        return Inertia::render('Auth/Register');
    }
}
