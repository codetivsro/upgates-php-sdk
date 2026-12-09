<?php

declare(strict_types=1);

namespace Codetiv\Upgates\Sdk\Concerns;

use Codetiv\Upgates\Sdk\Resources\SurveyAnswersResource;

trait HasSurveyAnswersResource
{
    public function surveyAnswers(): SurveyAnswersResource
    {
        return new SurveyAnswersResource($this);
    }
}
