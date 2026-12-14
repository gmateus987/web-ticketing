<?php
declare(strict_types=1);
namespace App;

class Response 
{
    private const string CONTENT_TYPE_JSON = 'Content-Type: application/json';
    private const string CONTENT_TYPE_HTML = 'Content-Type: text/html';
    public const int STATUS_CODE_OK = 200;
    public const int STATUS_CODE_NOT_FOUND = 404;
    public const int STATUS_CODE_NOT_ALLOWED = 405;
    public const int STATUS_CODE_SERVER_ERROR = 500;

    private int $status;
    private string $body;

    private function createResponse(int $status, string $body):self
    {
        $this->status = $status;
        $this->body = $body;
        return $this;
    }

    public function handle(?string $body): self
    {
        $response = $body;

        if (empty($body)) {
            $response = json_encode(['message' => 'Not Found']);
            return $this->createResponse(self::STATUS_CODE_NOT_FOUND, $response);
        }

        return $this->createResponse(self::STATUS_CODE_OK, $response);
    }

    public function getStatusCode(): int
    {
        return $this->status;
    }

    public function send(): void
    {
        $viableStatusCode = [
            self::STATUS_CODE_OK,
            self::STATUS_CODE_NOT_FOUND
        ];

        if (in_array($this->status, $viableStatusCode)) {
            header(self::CONTENT_TYPE_JSON);
            http_response_code($this->status);

            echo $this->body;
            return;
        }

        header(self::CONTENT_TYPE_HTML);
        http_response_code(self::STATUS_CODE_SERVER_ERROR);
        echo 'Internal Server Error';
    }
}
