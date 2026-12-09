<?php

declare(strict_types=1);

namespace Codetiv\Upgates\Sdk\Concerns;

use Codetiv\Upgates\Sdk\Resources\FormsResource;

trait HasFormsResource
{
    public function forms(): FormsResource
    {
        return new FormsResource($this);
    }
}
