<?php

namespace Klsoft\Yii3CmsAuthBootstrap5\Presentation\Auth;

use Klsoft\Yii3CmsAuthBootstrap5\Data\Auth\AuthKeyRepositoryInterface;
use Klsoft\Yii3CmsAuthBootstrap5\Data\Auth\AuthRepositoryInterface;
use Klsoft\Yii3CmsAuthBootstrap5\Data\Auth\CookieLoginIdentity;
use Klsoft\Yii3CmsAuthBootstrap5\Data\Messages\App;
use Klsoft\Yii3CmsAuthBootstrap5\Domain\Auth\AuthManagerInterface;
use Klsoft\Yii3CmsAuthBootstrap5\TranslatorInterface;
use Exception;
use Psr\Http\Message\ResponseFactoryInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Yiisoft\FormModel\FormHydrator;
use Yiisoft\Http\Status;
use Yiisoft\View\WebView;
use Yiisoft\Widget\WidgetFactory;
use Yiisoft\Yii\Auth\Session\AuthManager;
use Yiisoft\Yii\Auth\Session\Login\Cookie\CookieLogin;
use Yiisoft\Yii\View\Renderer\WebViewRenderer;

/** @api*/
final class AuthController
{
    public function __construct(
        private readonly AuthManagerInterface       $authManager,
        private readonly AuthRepositoryInterface    $authRepository,
        private readonly AuthKeyRepositoryInterface $authKeyRepository,
        private readonly AuthManager                $authManagerYii,
        private readonly FormHydrator               $formHydrator,
        private readonly CookieLogin                $cookieLogin,
        private readonly TranslatorInterface        $translator,
        private readonly ResponseFactoryInterface   $responseFactory,
        WebView                    $webView,
        private WebViewRenderer                     $viewRenderer
    ) {
        $layout = $this->authRepository->getLayout();
        if ($layout !== null) {
            $this->viewRenderer = $this->viewRenderer
                ->withLayout($layout);
        }
        WidgetFactory::setDefaultTheme('bootstrap5');
        $webView->setParameter('translator', $this->translator);
    }

    public function login(ServerRequestInterface $request): ResponseInterface
    {
        if ($this->authManagerYii->isAuthenticated()) {
            return $this->homePageResponse();
        }

        $form = new LoginForm();
        if (!$this->formHydrator->populateFromPostAndValidate($form, $request)) {
            return $this->renderLoginForm($form);
        }

        $authResult = $this->authManager->validateCredentials($form->login, $form->password);
        if ($authResult->identity === null
            || $authResult->user === null) {
            foreach ($authResult->errors as $error) {
                $form->addError($error);
            }
            return $this->renderLoginForm($form);
        } elseif (!$this->authManagerYii->login($authResult->identity)) {
            $form->addError($this->translator->translate(App::SIGN_IN_FAILED));
            return $this->renderLoginForm($form);
        }

        $response = $this->redirectResponse($request);
        if ($form->rememberMe) {
            try {
                $this->authManager->refreshAuthKey($authResult->user);
                $response = $this->cookieLogin->addCookie(
                    new CookieLoginIdentity(
                        $authResult->identity,
                        $authResult->user,
                        $this->authKeyRepository
                    ),
                    $response
                );
            } catch (Exception $exception) {
                $form->addError($exception->getMessage());
                return $this->renderLoginForm($form);
            }
        }

        return $response;
    }

    private function homePageResponse(): ResponseInterface
    {
        return $this->responseFactory
            ->createResponse(Status::FOUND)
            ->withHeader('Location', '/');
    }

    private function redirectResponse(ServerRequestInterface $request): ResponseInterface
    {
        $redirectUri = $this->getRedirectUri($request);
        if ($redirectUri !== null) {
            return $this->responseFactory->createResponse()
                ->withStatus(Status::FOUND)
                ->withHeader('Location', $redirectUri);
        }
        return $this->homePageResponse();
    }

    private function getRedirectUri(ServerRequestInterface $request): ?string
    {
        $redirectQueryParameterName = $this->authRepository->getRedirectQueryParameterName();
        $queryParams = $request->getQueryParams();
        if (isset($queryParams[$redirectQueryParameterName])) {
            return (string) $queryParams[$redirectQueryParameterName];
        }
        return null;
    }

    private function renderLoginForm(LoginForm $form): ResponseInterface
    {
        return $this->viewRenderer->render(
            __DIR__ . '/login_template',
            [
                'form' => $form,
            ]
        );
    }

    public function logout(): ResponseInterface
    {
        $this->authManagerYii->logout();
        return $this->cookieLogin->expireCookie($this->homePageResponse());
    }
}
