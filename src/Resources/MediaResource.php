<?php

namespace Lennord\FloridaySdk\Resources;

use Lennord\FloridaySdk\Resources\Base\BaseResource;
use Lennord\FloridaySdk\Resources\Media\CreateRequest;
use Saloon\Http\Response;

class MediaResource extends BaseResource
{
    /**
     * Creates a new media item.
     */
    public function create(string $payload): Response
    {
        return $this->connector->withAuthorization()->send(new CreateRequest($payload));
    }
}
