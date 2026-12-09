<?php

declare(strict_types=1);

namespace Codetiv\Upgates\Sdk\Resources;

use Codetiv\Upgates\Sdk\Requests\SurveyAnswers\CreateSurveyAnswersRequest;
use Codetiv\Upgates\Sdk\Requests\SurveyAnswers\DeleteSurveyAnswersRequest;
use Codetiv\Upgates\Sdk\Requests\SurveyAnswers\GetSurveyAnswerRequest;
use Codetiv\Upgates\Sdk\Requests\SurveyAnswers\ListSurveyAnswersRequest;
use Codetiv\Upgates\Sdk\Requests\SurveyAnswers\UpdateSurveyAnswersRequest;
use Saloon\Http\BaseResource;

final class SurveyAnswersResource extends BaseResource
{
    public function list(?array $ids = null, ?int $surveyId = null): iterable
    {
        $request = new ListSurveyAnswersRequest($ids, $surveyId);

        return $this->connector->paginate($request)->items();
    }

    public function get(int $id): array
    {
        $request = new GetSurveyAnswerRequest($id);

        return $this->connector->send($request)->array('survey_answer', []);
    }

    public function create(array $data): array
    {
        $request = new CreateSurveyAnswersRequest($data);

        return $this->connector->send($request)->array('survey_answers', []);
    }

    public function update(array $data): array
    {
        $request = new UpdateSurveyAnswersRequest($data);

        return $this->connector->send($request)->array('survey_answers', []);
    }

    public function delete(int ...$ids): array
    {
        $request = new DeleteSurveyAnswersRequest($ids);

        return $this->connector->send($request)->array('survey_answers', []);
    }
}
