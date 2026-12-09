<?php

declare(strict_types=1);

namespace Codetiv\Upgates\Sdk\Resources;

use Codetiv\Upgates\Sdk\Requests\Units\CreateUnitsRequest;
use Codetiv\Upgates\Sdk\Requests\Units\DeleteUnitsRequest;
use Codetiv\Upgates\Sdk\Requests\Units\GetUnitRequest;
use Codetiv\Upgates\Sdk\Requests\Units\ListUnitsRequest;
use Codetiv\Upgates\Sdk\Requests\Units\UpdateUnitsRequest;
use Saloon\Http\BaseResource;

final class UnitsResource extends BaseResource
{
    public function list(
        ?array $ids = null,
        ?bool $default = null,
        ?string $lastUpdateTimeFrom = null,
    ): iterable {
        $request = new ListUnitsRequest($ids, $default, $lastUpdateTimeFrom);

        return $this->connector->paginate($request)->items();
    }

    public function get(int $id): array
    {
        $request = new GetUnitRequest($id);

        return $this->connector->send($request)->array('unit', []);
    }

    public function create(array $data): array
    {
        $request = new CreateUnitsRequest($data);

        return $this->connector->send($request)->array('units', []);
    }

    public function update(array $data): array
    {
        $request = new UpdateUnitsRequest($data);

        return $this->connector->send($request)->array('units', []);
    }

    public function delete(int ...$ids): array
    {
        $request = new DeleteUnitsRequest($ids);

        return $this->connector->send($request)->array('units', []);
    }
}
