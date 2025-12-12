<?php
/**
 * @package   Essentials YOOtheme Pro 2.1.3 build 1124.1125
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Source\Provider\GoogleSheet;

return [
    'routes' => [
        ['post', GoogleSheetController::PRESAVE_ENDPOINT, GoogleSheetController::class . '@presave'],
        ['post', GoogleSheetController::GET_SHEETS_ENDPOINT, GoogleSheetController::class . '@sheets'],
        ['post', GoogleSheetController::GET_SPREADSHEETS_ENDPOINT, GoogleSheetController::class . '@spreadsheets'],
    ],

    'yooessentials-sources' => [
        'google_sheet' => GoogleSheetSource::class,
    ],
];
