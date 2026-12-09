<?php

declare(strict_types=1);

namespace Codetiv\Upgates\Sdk\Concerns;

use Codetiv\Upgates\Sdk\Resources\FormItemsResource;

trait HasFormItemsResource
{
    public function formItems(): FormItemsResource
    {
        return new FormItemsResource($this);
    }
}
