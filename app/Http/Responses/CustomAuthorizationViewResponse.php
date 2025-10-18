<?php

namespace App\Http\Responses;

use Laravel\Passport\Contracts\AuthorizationViewResponse as AuthorizationViewResponseContract;

class CustomAuthorizationViewResponse implements AuthorizationViewResponseContract
{
    protected array $parameters = [];

    /**
     * اضافه کردن پارامترها (client, user, scopes و غیره)
     */
    public function withParameters(array $parameters = []): static
    {
        $clone = clone $this;
        $clone->parameters = $parameters;
        return $clone;
    }

    /**
     * نمایش ویو اصلی authorize
     */
    public function toResponse($request)
    {
        return response()->view('vendor.passport.authorize', [
            'client' => $request->client,
            'user' => $request->user(),
            'scopes' => $request->scopes,
        ]);
    }
}
