<?php

declare(strict_types=1);

namespace Codetiv\Upgates\Sdk\Concerns;

use Codetiv\Upgates\Sdk\Resources\UnitsResource;

trait HasUnitsResource
{
    public function units(): UnitsResource
    {
        return new UnitsResource($this);
    }
}
