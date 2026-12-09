<?php

declare(strict_types=1);

namespace Codetiv\Upgates\Sdk\Requests\SurveyAnswers;

use Codetiv\Upgates\Sdk\Contracts\HasCustomPaginatedItems;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\PaginationPlugin\Contracts\Paginatable;

final class ListSurveyAnswersRequest extends Request implements HasCustomPaginatedItems, Paginatable
{
    protected Method $method = Method::GET;

    public function __construct(
        protected ?array $ids = null,
        protected ?int $surveyId = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/surveys-answers';
    }

    public function getItemsFromResponse(Response $response): array
    {
        return $response->array('survey_answers', []);
    }

    protected function defaultQuery(): array
    {
        return [
            'ids' => $this->ids ? implode(';', $this->ids) : null,
            'survey_id' => $this->surveyId,
        ];
    }
}
