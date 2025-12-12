<?php
/**
 * @package   Essentials YOOtheme Pro 2.1.3 build 1124.1125
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

use ZOOlanders\YOOessentials\Auth\AuthManager;
use ZOOlanders\YOOessentials\Config\ConfigEncrypter;
use ZOOlanders\YOOessentials\Form\Action\SaveDatabase\SaveDatabaseAction;
use ZOOlanders\YOOessentials\Util\Arr;
use function YOOtheme\app;
use ZOOlanders\YOOessentials\Form\Action\Action;
use ZOOlanders\YOOessentials\Form\Action\ActionManager;

return [
    'nodes' => [
        // Move action keys from class name to action name
        '1.5.2' => function ($node) {
            if (!isset($node->props['yooessentials_form'], $node->formid)) {
                return;
            }

            /** @var ActionManager $manager */
            $manager = app(ActionManager::class);

            $config = $node->props['yooessentials_form'] ?? [];

            foreach ($config->after_submit_actions ?? [] as $action) {
                // Old Action Key, and we still know the class
                if (class_exists($action->type ?? '')) {
                    $actionClass = app($action->type);
                    if ($actionClass instanceof Action) {
                        $actionClass = $manager->actionFromClassName(get_class($actionClass));
                        $action->type = $actionClass->name() ?? '';
                    }
                }
            }

            $node->props['yooessentials_form'] = $config;
        },

        // Generate Ids for Form actions
        '1.5.3' => function ($node) {
            if (!isset($node->props['yooessentials_form'], $node->formid)) {
                return;
            }

            $config = $node->props['yooessentials_form'] ?? [];

            foreach ($config->after_submit_actions ?? [] as $action) {
                $action->id = $action->id ?? uniqid();
            }

            $node->props['yooessentials_form'] = $config;
        },

        // Move external SaveToDatabase connection to auths
        '2.0.16' => function ($node) {
            if (!isset($node->props['yooessentials_form'], $node->formid)) {
                return;
            }

            /** @var AuthManager $authManager */
            $authManager = app(AuthManager::class);

            $formConfig = (object) ($node->props['yooessentials_form'] ?? []);

            /** @var ConfigEncrypter */
            $encrypter = app(ConfigEncrypter::class);

            // move database custom connections to db driver
            $formConfig->after_submit_actions = array_map(function ($action) use ($encrypter, $authManager) {
                if (($action->type ?? '') !== SaveDatabaseAction::NAME) {
                    return $action;
                }

                if (!($action->props->external ?? false)) {
                    return $action;
                }

                $keysToMove = ['db_user', 'db_password', 'db_port', 'db_host'];

                $actionConfig = (array) ($action->props ?? []);
                $connectionConfig = Arr::pick($actionConfig, $keysToMove);

                if (empty($connectionConfig)) {
                    return $action;
                }

                foreach ($keysToMove as $key) {
                    unset($actionConfig[$key]);
                }

                $connectionConfig['driver'] = 'database';
                $connectionConfig['id'] = uniqid();
                $connectionConfig['db_password'] = $encrypter->encrypt($connectionConfig['db_password']);

                $actionConfig['db_connection'] = $connectionConfig['id'];

                $auths = $authManager->authConfigs();
                $auths[] = $connectionConfig;

                $authManager->saveAuths($auths);

                $action->props = (object) $actionConfig;

                return $action;
            }, $formConfig->after_submit_actions ?? []);

            $node->props['yooessentials_form'] = $formConfig;
        },
    ],
];
