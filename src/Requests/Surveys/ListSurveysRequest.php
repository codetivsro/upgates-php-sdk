<?php

declare(strict_types=1);

namespace Codetiv\Upgates\Sdk\Requests\Surveys;

use Codetiv\Upgates\Sdk\Contracts\HasCustomPaginatedItems;
use Codetiv\Upgates\Sdk\Support\Helpers;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\PaginationPlugin\Contracts\Paginatable;

final class ListSurveysRequest extends Request implements HasCustomPaginatedItems, Paginatable
{
    protected Method $method = Method::GET;

    public function __construct(
        protected ?array $ids = null,
        protected ?bool $active = null,
        protected ?bool $main = null,
        protected ?string $language = null,
        protected ?string $lastUpdateTimeFrom = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/surveys';
    }

    public function getItemsFromResponse(Response $response): array
    {
        return $response->array('surveys', []);
    }

    protected function defaultQuery(): array
    {
        return [
            'ids' => $this->ids ? implode(';', $this->ids) : null,
            'active_yn' => $this->active,
            'main_yn' => $this->main,
            'language' => $this->language,
            'last_update_time_from' => Helpers::convertQueryDateFormatOrNull($this->lastUpdateTimeFrom),
        ];
    }
}
