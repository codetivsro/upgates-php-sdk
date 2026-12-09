<?php

declare(strict_types=1);

namespace Codetiv\Upgates\Sdk\Concerns;

use Codetiv\Upgates\Sdk\Resources\VatsResource;

trait HasVatsResource
{
    public function vats(): VatsResource
    {
        return new VatsResource($this);
    }
}
