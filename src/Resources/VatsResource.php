<?php

declare(strict_types=1);

namespace Codetiv\Upgates\Sdk\Resources;

use Codetiv\Upgates\Sdk\Requests\Vats\CreateVatsRequest;
use Codetiv\Upgates\Sdk\Requests\Vats\DeleteVatsRequest;
use Codetiv\Upgates\Sdk\Requests\Vats\GetVatRequest;
use Codetiv\Upgates\Sdk\Requests\Vats\ListVatsRequest;
use Codetiv\Upgates\Sdk\Requests\Vats\UpdateVatsRequest;
use Saloon\Http\BaseResource;

final class VatsResource extends BaseResource
{
    public function list(
        ?array $ids = null,
        ?bool $default = null,
        ?float $value = null,
        ?string $countryId = null,
        ?string $lastUpdateTimeFrom = null,
    ): iterable {
        $request = new ListVatsRequest($ids, $default, $value, $countryId, $lastUpdateTimeFrom);

        return $this->connector->paginate($request)->items();
    }

    public function get(int $id): array
    {
        $request = new GetVatRequest($id);

        return $this->connector->send($request)->array('vat', []);
    }

    public function create(array $data): array
    {
        $request = new CreateVatsRequest($data);

        return $this->connector->send($request)->array('vats', []);
    }

    public function update(array $data): array
    {
        $request = new UpdateVatsRequest($data);

        return $this->connector->send($request)->array('vats', []);
    }

    public function delete(int ...$ids): array
    {
        $request = new DeleteVatsRequest($ids);

        return $this->connector->send($request)->array('vats', []);
    }
}
