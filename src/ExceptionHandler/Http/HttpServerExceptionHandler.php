<?php

declare(strict_types=1);

namespace Src\ExceptionHandler\Http;

use JsonException;
use Psr\Http\Message\ResponseInterface;
use SuperKernel\Attribute\Autowired;
use SuperKernel\Contract\StdoutLoggerInterface;
use SuperKernel\HttpMessage\Context\RequestContext;
use SuperKernel\HttpMessage\Stream\StringStream;
use SuperKernel\HttpServer\Attribute\HttpExceptionHandler;
use SuperKernel\HttpServer\Contract\HttpExceptionHandlerInterface;
use SuperKernel\HttpServer\Contract\StoppableHttpExceptionHandlerInterface;
use SuperKernel\HttpServer\Exception\HttpException;
use Throwable;

use function json_encode;
use function sprintf;

use const JSON_THROW_ON_ERROR;

#[HttpExceptionHandler(exception: HttpException::class)]
final class HttpServerExceptionHandler implements HttpExceptionHandlerInterface, StoppableHttpExceptionHandlerInterface
{
    #[Autowired]
    protected StdoutLoggerInterface $stdoutLogger;

    /** @throws JsonException When the HTTP error message cannot be encoded */
    public function handle(Throwable $throwable, ResponseInterface $response): ResponseInterface
    {
        $outcome = sprintf('%d %s', $response->getStatusCode(), $throwable->getMessage());
        // A request rejected before routing, such as one with an invalid Host, is not in the context yet. The path
        // leaves out the query string, which may carry credentials.
        $request = RequestContext::has() ? RequestContext::get() : null;

        $this->stdoutLogger->warning(null === $request ? $outcome : sprintf(
            '%s: %s %s',
            $outcome,
            $request->getMethod(),
            $request->getUri()->getPath(),
        ));

        return $response
            ->withoutHeader('Content-Length')
            ->withHeader('Content-Type', 'application/json; charset=utf-8')
            ->withBody(new StringStream(json_encode([
                'error' => $throwable->getMessage(),
            ], JSON_THROW_ON_ERROR)));
    }

    public function isPropagationStopped(Throwable $throwable, ResponseInterface $response): bool
    {
        return true;
    }
}
