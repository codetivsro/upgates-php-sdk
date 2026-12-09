<?php

declare(strict_types=1);

namespace Codetiv\Upgates\Sdk\Resources;

use Codetiv\Upgates\Sdk\Requests\DocumentTemplates\CreateDocumentTemplateRequest;
use Codetiv\Upgates\Sdk\Requests\DocumentTemplates\DeleteDocumentTemplateRequest;
use Codetiv\Upgates\Sdk\Requests\DocumentTemplates\GetDocumentTemplateRequest;
use Codetiv\Upgates\Sdk\Requests\DocumentTemplates\ListDocumentTemplatesRequest;
use Codetiv\Upgates\Sdk\Requests\DocumentTemplates\UpdateDocumentTemplateRequest;
use Saloon\Http\BaseResource;

final class DocumentTemplatesResource extends BaseResource
{
    public function list(?array $ids = null, ?string $type = null): iterable
    {
        $request = new ListDocumentTemplatesRequest($ids, $type);

        return $this->connector->paginate($request)->items();
    }

    public function get(int $id): array
    {
        $request = new GetDocumentTemplateRequest($id);

        return $this->connector->send($request)->array('document_template', []);
    }

    public function create(array $data): array
    {
        $request = new CreateDocumentTemplateRequest($data);

        return $this->connector->send($request)->array('document_template', []);
    }

    public function update(int $id, array $data): array
    {
        $request = new UpdateDocumentTemplateRequest($id, $data);

        return $this->connector->send($request)->array('document_template', []);
    }

    public function delete(int $id): array
    {
        $request = new DeleteDocumentTemplateRequest($id);

        return $this->connector->send($request)->array(default: []);
    }
}
