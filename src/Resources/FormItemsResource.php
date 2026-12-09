<?php

declare(strict_types=1);

namespace Codetiv\Upgates\Sdk\Resources;

use Codetiv\Upgates\Sdk\Requests\FormItems\CreateFormItemsRequest;
use Codetiv\Upgates\Sdk\Requests\FormItems\DeleteFormItemsRequest;
use Codetiv\Upgates\Sdk\Requests\FormItems\GetFormItemRequest;
use Codetiv\Upgates\Sdk\Requests\FormItems\ListFormItemsRequest;
use Codetiv\Upgates\Sdk\Requests\FormItems\UpdateFormItemsRequest;
use Saloon\Http\BaseResource;

final class FormItemsResource extends BaseResource
{
    public function list(?array $ids = null, ?string $formId = null): iterable
    {
        $request = new ListFormItemsRequest($ids, $formId);

        return $this->connector->paginate($request)->items();
    }

    public function get(string $id): array
    {
        $request = new GetFormItemRequest($id);

        return $this->connector->send($request)->array('form_item', []);
    }

    public function create(array $data): array
    {
        $request = new CreateFormItemsRequest($data);

        return $this->connector->send($request)->array('form_items', []);
    }

    public function update(array $data): array
    {
        $request = new UpdateFormItemsRequest($data);

        return $this->connector->send($request)->array('form_items', []);
    }

    public function delete(string ...$ids): array
    {
        $request = new DeleteFormItemsRequest($ids);

        return $this->connector->send($request)->array('form_items', []);
    }
}
