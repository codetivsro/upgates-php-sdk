<?php

declare(strict_types=1);

namespace Codetiv\Upgates\Sdk\Requests\FormItems;

use Codetiv\Upgates\Sdk\Contracts\HasCustomPaginatedItems;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\PaginationPlugin\Contracts\Paginatable;

final class ListFormItemsRequest extends Request implements HasCustomPaginatedItems, Paginatable
{
    protected Method $method = Method::GET;

    public function __construct(
        protected ?array $ids = null,
        protected ?string $formId = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/forms-items';
    }

    public function getItemsFromResponse(Response $response): array
    {
        return $response->array('form_items', []);
    }

    protected function defaultQuery(): array
    {
        return [
            'ids' => $this->ids ? implode(';', $this->ids) : null,
            'form_id' => $this->formId,
        ];
    }
}
