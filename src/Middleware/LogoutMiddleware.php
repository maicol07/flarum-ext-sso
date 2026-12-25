<?php

namespace Maicol07\SSO\Middleware;

use Flarum\Foundation\Config;
use Flarum\Http\Rememberer;
use Flarum\Http\RequestUtil;
use Flarum\Http\SessionAuthenticator;
use Flarum\Settings\SettingsRepositoryInterface;
use Flarum\User\Event\LoggedOut;
use Illuminate\Contracts\Events\Dispatcher;
use Illuminate\Support\Arr;
use Laminas\Diactoros\Response\RedirectResponse;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;

class LogoutMiddleware implements MiddlewareInterface
{
    public function __construct(
        private readonly Config $config,
        private readonly SettingsRepositoryInterface $settings,
        private readonly SessionAuthenticator $authenticator,
        private readonly Rememberer $rememberer,
        private readonly Dispatcher $events
    ) {
    }

    final public function process(ServerRequestInterface $request, RequestHandlerInterface $handler): ResponseInterface
    {
        $actor = RequestUtil::getActor($request);
        if ($actor->isGuest()) {
            return $handler->handle($request);
        }

        // Logout from the Flarum button
        if ($request->getAttribute('routeName') === 'logout') {
            $response = $handler->handle($request);
            $logout_url = $this->settings->get('maicol07-sso.logout_url');

            return $logout_url && $this->settings->get('maicol07-sso.provider_mode') !== '1'
                ? $response->withHeader('Location', $logout_url)
                : $response;
        }

        // Logout from the SSO
        $prefix = $this->settings->get('maicol07-sso.cookies_prefix', 'flarum');
        if (Arr::exists($request->getCookieParams(), "{$prefix}_logout")) {
            $this->authenticator->logOut($request->getAttribute('session'));
            $this->events->dispatch(new LoggedOut($actor));

            $uri = $request->getUri();
            $url = $this->config->url();

            return $this->rememberer->forget(
                new RedirectResponse($url->withPath($url->getPath() . $uri->getPath())->withQuery($uri->getQuery()))
            );
        }

        return $handler->handle($request);
    }
}
