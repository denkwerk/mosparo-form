<?php
declare(strict_types=1);

/*
 * This file is part of the "mosparo-form" Extension for TYPO3 CMS.
 *
 * This program is free software; you can redistribute it and/or
 * modify it under the terms of the GNU General Public License
 * as published by the Free Software Foundation; either version 2
 * of the License, or (at your option) any later version.
 *
 * For the full copyright and license information, please read the
 * LICENSE.txt file that was distributed with this source code.
 */

namespace Denkwerk\MosparoForm\Http;

use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use TYPO3\CMS\Core\Http\RequestFactory;

/**
 * Sends the requests of the mosparo API client via the TYPO3 RequestFactory.
 *
 * Uses the TYPO3 HTTP settings ($GLOBALS['TYPO3_CONF_VARS']['HTTP']).
 * Project settings like `sslVerify` override them.
 *
 * Class MosparoHttpClient
 * @package Denkwerk\MosparoForm\Http
 */
final class MosparoHttpClient implements ClientInterface
{
    /**
     * @param array<string, mixed> $options
     */
    public function __construct(
        private readonly RequestFactory $requestFactory,
        private readonly array $options = [],
    ) {
    }

    public function sendRequest(RequestInterface $request): ResponseInterface
    {
        return $this->requestFactory->request(
            (string)$request->getUri(),
            $request->getMethod(),
            array_replace($this->options, [
                'headers' => $request->getHeaders(),
                'body' => (string)$request->getBody(),
                // mosparo API client handles the HTTP status code itself
                'http_errors' => false,
            ])
        );
    }
}
