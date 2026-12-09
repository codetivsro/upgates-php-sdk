<?php

declare(strict_types=1);

namespace Codetiv\Upgates\Sdk\Requests\Vats;

use Codetiv\Upgates\Sdk\Contracts\HasCustomPaginatedItems;
use Codetiv\Upgates\Sdk\Support\Helpers;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\PaginationPlugin\Contracts\Paginatable;

final class ListVatsRequest extends Request implements HasCustomPaginatedItems, Paginatable
{
    protected Method $method = Method::GET;

    public function __construct(
        protected ?array $ids = null,
        protected ?bool $default = null,
        protected ?float $value = null,
        protected ?string $countryId = null,
        protected ?string $lastUpdateTimeFrom = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/vats';
    }

    public function getItemsFromResponse(Response $response): array
    {
        return $response->array('vats', []);
    }

    protected function defaultQuery(): array
    {
        return [
            'ids' => $this->ids ? implode(';', $this->ids) : null,
            'default_yn' => $this->default,
            'value' => $this->value,
            'country_id' => $this->countryId,
            'last_update_time_from' => Helpers::convertQueryDateFormatOrNull($this->lastUpdateTimeFrom),
        ];
    }
}
