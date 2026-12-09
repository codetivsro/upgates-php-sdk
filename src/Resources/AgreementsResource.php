<?php

declare(strict_types=1);

namespace Codetiv\Upgates\Sdk\Resources;

use Codetiv\Upgates\Sdk\Requests\Agreements\CreateAgreementsRequest;
use Codetiv\Upgates\Sdk\Requests\Agreements\DeleteAgreementsRequest;
use Codetiv\Upgates\Sdk\Requests\Agreements\GetAgreementRequest;
use Codetiv\Upgates\Sdk\Requests\Agreements\ListAgreementsRequest;
use Codetiv\Upgates\Sdk\Requests\Agreements\UpdateAgreementsRequest;
use Saloon\Http\BaseResource;

final class AgreementsResource extends BaseResource
{
    public function list(
        ?array $ids = null,
        ?string $type = null,
        ?bool $default = null,
        ?string $formId = null,
        ?string $language = null,
        ?string $lastUpdateTimeFrom = null,
    ): iterable {
        $request = new ListAgreementsRequest($ids, $type, $default, $formId, $language, $lastUpdateTimeFrom);

        return $this->connector->paginate($request)->items();
    }

    public function get(int $id): array
    {
        $request = new GetAgreementRequest($id);

        return $this->connector->send($request)->array('agreement', []);
    }

    public function create(array $data): array
    {
        $request = new CreateAgreementsRequest($data);

        return $this->connector->send($request)->array('agreements', []);
    }

    public function update(array $data): array
    {
        $request = new UpdateAgreementsRequest($data);

        return $this->connector->send($request)->array('agreements', []);
    }

    public function delete(int ...$ids): array
    {
        $request = new DeleteAgreementsRequest($ids);

        return $this->connector->send($request)->array('agreements', []);
    }
}
