<?php

declare(strict_types=1);

namespace Codetiv\Upgates\Sdk\Requests\FormItems;

use Saloon\Enums\Method;
use Saloon\Http\Request;

final class GetFormItemRequest extends Request
{
    protected Method $method = Method::GET;

    public function __construct(
        protected string $id
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/forms-items/' . $this->id;
    }
}
