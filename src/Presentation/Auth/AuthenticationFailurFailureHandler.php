<?php

namespace Klsoft\Yii3CmsAuthBootstrap5\Presentation\Auth;

use Klsoft\Yii3CmsAuthBootstrap5\Data\Auth\AuthRepositoryInterface;
use Psr\Http\Message\ResponseFactoryInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;
use Yiisoft\Http\Status;
use Yiisoft\Router\UrlGeneratorInterface;

/** @api*/
final readonly class AuthenticationFailurFailureHandler implements RequestHandlerInterface
{
    public function __construct(
        private AuthRepositoryInterface  $authRepository,
        private ResponseFactoryInterface $responseFactory,
        private UrlGeneratorInterface    $urlGenerator
    ) {}

    #[\Override]
    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        $queryParameters = [$this->authRepository->getRedirectQueryParameterName() => $request->getUri()->__toString()];

        return $this->responseFactory
            ->createResponse(Status::FOUND)
            ->withHeader('Location', $this->urlGenerator->generate('login', [], $queryParameters));
    }
}
