<?php
/**
 * @package   Essentials YOOtheme Pro 2.1.3 build 1124.1125
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Auth\Driver\Facebook;

use function YOOtheme\app;
use YOOtheme\Http\Request;
use YOOtheme\Http\Response;
use YOOtheme\HttpClientInterface;
use ZOOlanders\YOOessentials\Api\Facebook\FacebookBaseApi;

class FacebookAuthDriverController
{
    /**
     * @var string
     */
    public const PRE_SAVE_ENDPOINT = 'yooessentials/auth/facebook';

    public function presave(Request $request, Response $response, HttpClientInterface $client)
    {
        $form = $request('form');
        $accessToken = $form['accessToken'] ?? null;

        if (!$accessToken) {
            return $response->withJson('Access Token must be specified.', 400);
        }

        try {
            $api = app(FacebookBaseApi::class);
            $result = $api->debugToken($accessToken);

            $form['scopes'] = $result['scopes'] ?? [];
            $form['userId'] = $result['user_id'] ?? null;
            $form['expiresAt'] = $result['data_access_expires_at'] ?? null;
        } catch (\Exception $e) {
            return $response->withJson($e->getMessage(), 400);
        }

        return $response->withJson(200);
    }
}
