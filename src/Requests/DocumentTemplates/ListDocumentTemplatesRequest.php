<?php

declare(strict_types=1);

namespace Codetiv\Upgates\Sdk\Requests\DocumentTemplates;

use Codetiv\Upgates\Sdk\Contracts\HasCustomPaginatedItems;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\PaginationPlugin\Contracts\Paginatable;

final class ListDocumentTemplatesRequest extends Request implements HasCustomPaginatedItems, Paginatable
{
    protected Method $method = Method::GET;

    public function __construct(
        protected ?array $ids = null,
        protected ?string $type = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/document-templates';
    }

    public function getItemsFromResponse(Response $response): array
    {
        return $response->array('document_templates', []);
    }

    protected function defaultQuery(): array
    {
        return [
            'ids' => $this->ids ? implode(';', $this->ids) : null,
            'type' => $this->type,
        ];
    }
}
