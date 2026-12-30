<?php
namespace App\Modules\Core\Exceptions;
use Exception;
class DomainException extends Exception
{
    public function __construct(string $userMessage, public int $status = 422, ?\Throwable $previous = null)
    {
        parent::__construct($userMessage, 0, $previous);
        $this->userMessage = $userMessage;
    }
    public readonly string $userMessage;
}
