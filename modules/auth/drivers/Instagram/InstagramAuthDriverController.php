<?php
/**
 * @package   Essentials YOOtheme Pro 2.1.3 build 1124.1125
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Auth\Driver\Instagram;

use function YOOtheme\app;
use YOOtheme\Http\Request;
use YOOtheme\Http\Response;
use ZOOlanders\YOOessentials\Api\Instagram\InstagramPersonalApi;

class InstagramAuthDriverController
{
    /**
     * @var string
     */
    public const PRE_SAVE_ENDPOINT = 'yooessentials/auth/instagram-basic';

    public function presave(Request $request, Response $response)
    {
        $form = $request('form');
        $custom = $form['custom'] ?? null;
        $accessToken = $form['accessToken'] ?? null;

        if (!$accessToken) {
            return $response->withJson('Access Token must be specified.', 400);
        }

        try {
            /** @var InstagramPersonalApi $api */
            $api = app(InstagramPersonalApi::class);
            $result = $api->debugToken($accessToken);

            $form['userId'] = $result['id'] ?? null;
        } catch (\Exception $e) {
            return $response->withJson('Invalid or expired Access Token, please re-authenticate.', 400);
        }

        if ($custom) {
            // api doesn't allow us to know the granted scopes,
            // assuming all scopes granted as alternative
            if ($scopes = $request->getParam('requiredScopes') ?? null) {
                $form['scopes'] = $scopes;
            }
        }

        return $response->withJson($form, 200);
    }
}
