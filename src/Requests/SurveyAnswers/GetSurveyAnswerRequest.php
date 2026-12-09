<?php

declare(strict_types=1);

namespace Codetiv\Upgates\Sdk\Requests\SurveyAnswers;

use Saloon\Enums\Method;
use Saloon\Http\Request;

final class GetSurveyAnswerRequest extends Request
{
    protected Method $method = Method::GET;

    public function __construct(
        protected int $id
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/surveys-answers/' . $this->id;
    }
}
