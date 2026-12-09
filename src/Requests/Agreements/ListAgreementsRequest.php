<?php

declare(strict_types=1);

namespace Codetiv\Upgates\Sdk\Requests\Agreements;

use Codetiv\Upgates\Sdk\Contracts\HasCustomPaginatedItems;
use Codetiv\Upgates\Sdk\Support\Helpers;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\PaginationPlugin\Contracts\Paginatable;

final class ListAgreementsRequest extends Request implements HasCustomPaginatedItems, Paginatable
{
    protected Method $method = Method::GET;

    public function __construct(
        protected ?array $ids = null,
        protected ?string $type = null,
        protected ?bool $default = null,
        protected ?string $formId = null,
        protected ?string $language = null,
        protected ?string $lastUpdateTimeFrom = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/agreements';
    }

    public function getItemsFromResponse(Response $response): array
    {
        return $response->array('agreements', []);
    }

    protected function defaultQuery(): array
    {
        return [
            'ids' => $this->ids ? implode(';', $this->ids) : null,
            'type' => $this->type,
            'default_yn' => $this->default,
            'form_id' => $this->formId,
            'language' => $this->language,
            'last_update_time_from' => Helpers::convertQueryDateFormatOrNull($this->lastUpdateTimeFrom),
        ];
    }
}
