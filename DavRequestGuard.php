<?php
/**
 * This code is licensed under AGPLv3 license or Afterlogic Software License
 * if commercial version of the product was purchased.
 * For full statements of the licenses see LICENSE-AFTERLOGIC and LICENSE-AGPL3 files.
 */

namespace Aurora\System;

use Sabre\DAV\Exception\Forbidden;
use Sabre\DAV\Server;
use Sabre\HTTP\RequestInterface;

class DavRequestGuard
{
    public static function register(Server $server): void
    {
        $server->on('beforeMethod:*', static function (RequestInterface $request) use ($server): void {
            self::validatePath($request->getPath());

            $destination = $request->getHeader('Destination');
            if ($destination && in_array($request->getMethod(), ['COPY', 'MOVE'], true)) {
                self::validatePath($server->calculateUri($destination));
            }
        }, 5);

        $server->on('validateTokens', static function (RequestInterface $request, array $conditions): void {
            foreach ($conditions as $condition) {
                self::validatePath($condition['uri']);
            }
        }, 5);
    }

    private static function validatePath(string $path): void
    {
        if (str_contains($path, "\0")) {
            throw new Forbidden('Invalid DAV path');
        }

        $isWindows = DIRECTORY_SEPARATOR === '\\';
        if ($isWindows) {
            $path = str_replace('\\', '/', $path);
        }

        foreach (explode('/', $path) as $segment) {
            $segment = $isWindows ? rtrim($segment, ' ') : $segment;
            if ($segment === '.' || $segment === '..') {
                throw new Forbidden('Invalid DAV path');
            }
        }
    }
}
