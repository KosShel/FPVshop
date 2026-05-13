<?php

declare(strict_types=1);

namespace App\Actions\Auth;

use App\Actions\Cart\SyncGuestCartAction;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Lorisleiva\Actions\Concerns\AsAction;

class LoginUserAction
{
    use AsAction;

    public function handle(LoginRequest $request): void
    {
        $request->authenticate();
    }

    public function asController(LoginRequest $request): RedirectResponse
    {
        $sessionId = session()->getId();

        $this->handle($request);

        $request->session()->regenerate();

        SyncGuestCartAction::run(Auth::user(), $sessionId);

        return redirect()->intended(route('dashboard', absolute: false));
    }
}
