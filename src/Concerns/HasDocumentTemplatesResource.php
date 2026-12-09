<?php

declare(strict_types=1);

namespace Codetiv\Upgates\Sdk\Concerns;

use Codetiv\Upgates\Sdk\Resources\DocumentTemplatesResource;

trait HasDocumentTemplatesResource
{
    public function documentTemplates(): DocumentTemplatesResource
    {
        return new DocumentTemplatesResource($this);
    }
}
