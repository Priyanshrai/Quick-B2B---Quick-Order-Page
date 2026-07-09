<?php

namespace App\Exceptions;

class ShoplineApiException extends \Exception
{
    public int $status;
    public ?string $responseBody;

    public function __construct(int $status, ?string $responseBody = null, ?string $message = null)
    {
        $this->status = $status;
        $this->responseBody = $responseBody;
        parent::__construct($message ?? ("Shopline API error: $status"));
    }
}
