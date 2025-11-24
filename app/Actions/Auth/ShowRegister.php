<?php

namespace App\Actions\Auth;

use Lorisleiva\Actions\Concerns\AsAction;

class ShowRegister
{
    use AsAction;

    public function handle()
    {
        return view('auth.register');
    }

    public function asController()
    {
        return $this->handle();
    }
}
