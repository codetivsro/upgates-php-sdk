<?php

declare(strict_types=1);

namespace Codetiv\Upgates\Sdk\Concerns;

use Codetiv\Upgates\Sdk\Resources\AgreementsResource;

trait HasAgreementsResource
{
    public function agreements(): AgreementsResource
    {
        return new AgreementsResource($this);
    }
}
