<?php

declare(strict_types=1);

namespace Codetiv\Upgates\Sdk\Concerns;

use Codetiv\Upgates\Sdk\Resources\SurveysResource;

trait HasSurveysResource
{
    public function surveys(): SurveysResource
    {
        return new SurveysResource($this);
    }
}
