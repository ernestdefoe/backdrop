<?php

namespace ErnestDefoe\Backdrop\Api;

use ErnestDefoe\Backdrop\Covers;
use Flarum\Api\Context;
use Flarum\Api\Endpoint;
use Illuminate\Contracts\Container\Container;
use Illuminate\Support\Arr;

class UserEndpoints
{
    /**
     * Covers is built on first use, not here: endpoints are collected while the
     * routes are built, and CoverStore's disk needs the URL generator, which
     * needs those routes.
     */
    public function __construct(
        protected Container $container,
    ) {
    }

    protected function covers(): Covers
    {
        return $this->container->make(Covers::class);
    }

    /**
     * @return array<Endpoint\Endpoint>
     */
    public function __invoke(): array
    {
        return [
            // Multipart: a "cover" file plus optional x, y and zoom.
            Endpoint\Endpoint::make('backdrop.upload')
                ->route('POST', '/{id}/backdrop')
                ->authenticated()
                ->action(fn (Context $context) => $this->covers()->upload(
                    $context->getActor(),
                    $context->model,
                    Arr::get($context->request->getUploadedFiles(), 'cover'),
                    (array) $context->request->getParsedBody(),
                )),

            // JSON: preset (a gallery id) plus optional x, y and zoom.
            Endpoint\Endpoint::make('backdrop.choose')
                ->route('POST', '/{id}/backdrop/preset')
                ->authenticated()
                ->action(fn (Context $context) => $this->covers()->choose(
                    $context->getActor(),
                    $context->model,
                    (array) $context->request->getParsedBody(),
                )),

            // JSON: x, y and zoom. Moves the existing cover without re-uploading.
            Endpoint\Endpoint::make('backdrop.frame')
                ->route('PATCH', '/{id}/backdrop')
                ->authenticated()
                ->action(fn (Context $context) => $this->covers()->reframe(
                    $context->getActor(),
                    $context->model,
                    (array) $context->request->getParsedBody(),
                )),

            Endpoint\Endpoint::make('backdrop.remove')
                ->route('DELETE', '/{id}/backdrop')
                ->authenticated()
                ->action(fn (Context $context) => $this->covers()->remove(
                    $context->getActor(),
                    $context->model,
                )),
        ];
    }
}
