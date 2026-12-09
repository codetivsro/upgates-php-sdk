<?php

declare(strict_types=1);

namespace Codetiv\Upgates\Sdk\Resources;

use Codetiv\Upgates\Sdk\Requests\Surveys\CreateSurveysRequest;
use Codetiv\Upgates\Sdk\Requests\Surveys\DeleteSurveysRequest;
use Codetiv\Upgates\Sdk\Requests\Surveys\GetSurveyRequest;
use Codetiv\Upgates\Sdk\Requests\Surveys\ListSurveysRequest;
use Codetiv\Upgates\Sdk\Requests\Surveys\UpdateSurveysRequest;
use Saloon\Http\BaseResource;

final class SurveysResource extends BaseResource
{
    public function list(
        ?array $ids = null,
        ?bool $active = null,
        ?bool $main = null,
        ?string $language = null,
        ?string $lastUpdateTimeFrom = null,
    ): iterable {
        $request = new ListSurveysRequest($ids, $active, $main, $language, $lastUpdateTimeFrom);

        return $this->connector->paginate($request)->items();
    }

    public function get(int $id): array
    {
        $request = new GetSurveyRequest($id);

        return $this->connector->send($request)->array('survey', []);
    }

    public function create(array $data): array
    {
        $request = new CreateSurveysRequest($data);

        return $this->connector->send($request)->array('surveys', []);
    }

    public function update(array $data): array
    {
        $request = new UpdateSurveysRequest($data);

        return $this->connector->send($request)->array('surveys', []);
    }

    public function delete(int ...$ids): array
    {
        $request = new DeleteSurveysRequest($ids);

        return $this->connector->send($request)->array('surveys', []);
    }
}
