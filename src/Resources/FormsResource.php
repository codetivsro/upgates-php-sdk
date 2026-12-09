<?php

declare(strict_types=1);

namespace Codetiv\Upgates\Sdk\Resources;

use Codetiv\Upgates\Sdk\Requests\Forms\CreateFormsRequest;
use Codetiv\Upgates\Sdk\Requests\Forms\DeleteFormsRequest;
use Codetiv\Upgates\Sdk\Requests\Forms\GetFormRequest;
use Codetiv\Upgates\Sdk\Requests\Forms\ListFormsRequest;
use Codetiv\Upgates\Sdk\Requests\Forms\UpdateFormsRequest;
use Saloon\Http\BaseResource;

final class FormsResource extends BaseResource
{
    public function list(
        ?array $ids = null,
        ?bool $system = null,
        ?bool $active = null,
        ?string $language = null,
        ?string $lastUpdateTimeFrom = null,
    ): iterable {
        $request = new ListFormsRequest($ids, $system, $active, $language, $lastUpdateTimeFrom);

        return $this->connector->paginate($request)->items();
    }

    public function get(string $id): array
    {
        $request = new GetFormRequest($id);

        return $this->connector->send($request)->array('form', []);
    }

    public function create(array $data): array
    {
        $request = new CreateFormsRequest($data);

        return $this->connector->send($request)->array('forms', []);
    }

    public function update(array $data): array
    {
        $request = new UpdateFormsRequest($data);

        return $this->connector->send($request)->array('forms', []);
    }

    public function delete(string ...$ids): array
    {
        $request = new DeleteFormsRequest($ids);

        return $this->connector->send($request)->array('forms', []);
    }
}
