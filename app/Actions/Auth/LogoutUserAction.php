<?php

declare(strict_types=1);

namespace App\Actions\Auth;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Lorisleiva\Actions\Concerns\AsAction;

class LogoutUserAction
{
    use AsAction;

    public function handle(): void
    {
        Auth::guard('web')->logout();
    }

    public function asController(Request $request): RedirectResponse
    {
        $this->handle();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
