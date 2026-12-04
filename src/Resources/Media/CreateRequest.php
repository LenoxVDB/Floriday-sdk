<?php

namespace Lennord\FloridaySdk\Resources\Media;

use Saloon\Contracts\Body\HasBody;
use Saloon\Data\MultipartValue;
use Saloon\Enums\Method;
use Saloon\Http\PendingRequest;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasMultipartBody;

class CreateRequest extends Request implements HasBody
{
    use HasMultipartBody;

    public function boot(PendingRequest $pendingRequest): void
    {
        $pendingRequest->headers()->remove('Content-Type');
    }

    protected Method $method = Method::POST;

    public function __construct(
        private string $payload
    )
    {
    }

    public function resolveEndpoint(): string
    {
        return '/media';
    }

    protected function defaultHeaders(): array
    {
        return [
            'Accept' => 'application/json',
        ];
    }

    protected function defaultBody(): array
    {
        return [
            new MultipartValue(
                name: 'image',
                value: fopen($this->payload, 'rb'),
                filename: basename($this->payload),
                headers: [
                    'Content-Type' => mime_content_type($this->payload),
                ],
            ),
        ];
    }
}
