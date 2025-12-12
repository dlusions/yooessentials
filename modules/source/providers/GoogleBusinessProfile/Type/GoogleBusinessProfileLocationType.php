<?php
/**
 * @package   Essentials YOOtheme Pro 2.1.3 build 1124.1125
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Source\Provider\GoogleBusinessProfile\Type;

use YOOtheme\Str;
use ZOOlanders\YOOessentials\Source\GraphQL\AbstractObjectType;
use ZOOlanders\YOOessentials\Source\GraphQL\HasSourceInterface;

class GoogleBusinessProfileLocationType extends AbstractObjectType implements HasSourceInterface
{
    public const TYPE_NAME = 'GoogleMyBusinessLocation';
    public const TYPE_LABEL = 'Profile Location';

    protected const WEEKDAYS = [
        'Sunday',
        'Monday',
        'Tuesday',
        'Wednesday',
        'Thursday',
        'Friday',
        'Saturday',
    ];

    public function name(): string
    {
        return self::TYPE_NAME;
    }

    public function label(): string
    {
        return self::TYPE_LABEL;
    }

    public function config(): array
    {
        return [
            'metadata' => [
                'type' => true,
                'label' => $this->label(),
            ],
            'fields' => [
                'name' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => 'ID',
                    ],
                ],
                'title' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => 'Title',
                        'filters' => ['limit'],
                    ],
                ],
                'description' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => 'Description',
                        'filters' => ['limit'],
                    ],
                    'extensions' => [
                        'call' => __CLASS__ . '::resolveDescription',
                    ],
                ],
                'primaryPhone' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => 'Phone',
                    ],
                    'extensions' => [
                        'call' => __CLASS__ . '::resolvePhone',
                    ],
                ],
                'websiteUri' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => 'Website',
                    ],
                ],
                'primaryCategory' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => 'Category',
                    ],
                    'extensions' => [
                        'call' => __CLASS__ . '::resolveCategory',
                    ],
                ],
                'labels_string' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => 'Labels',
                    ],
                    'extensions' => [
                        'call' => __CLASS__ . '::resolveLabels',
                    ],
                ],
                'languageCode' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => 'Language',
                    ],
                ],
                'storeCode' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => 'Store Code',
                    ],
                ],
                'coordinates' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => 'Coordinates',
                    ],
                    'extensions' => [
                        'call' => __CLASS__ . '::resolveCoordinates',
                    ],
                ],
                'latitude' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => 'Coordinates (Latitude)',
                    ],
                    'extensions' => [
                        'call' => __CLASS__ . '::resolveLatitude',
                    ],
                ],
                'longitude' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => 'Coordinates (Longitude)',
                    ],
                    'extensions' => [
                        'call' => __CLASS__ . '::resolveLongitude',
                    ],
                ],
                'totalReviewCount' => [
                    'type' => 'Int',
                    'metadata' => [
                        'label' => 'Total Reviews',
                    ],
                ],
                'averageRating' => [
                    'type' => 'Float',
                    'metadata' => [
                        'label' => 'Average Rating',
                    ],
                    'extensions' => [
                        'call' => __CLASS__ . '::resolveAverageRating',
                    ],
                ],
                'reviewsUri' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => 'Reviews URI',
                    ],
                    'extensions' => [
                        'call' => __CLASS__ . '::resolveReviewsUri',
                    ],
                ],
                'newReviewUri' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => 'New Review URI',
                    ],
                    'extensions' => [
                        'call' => __CLASS__ . '::resolveNewReviewUri',
                    ],
                ],
                'mapsUri' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => 'Google Maps URI',
                    ],
                    'extensions' => [
                        'call' => __CLASS__ . '::resolveMapsUri',
                    ],
                ],
                'placeId' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => 'Google Maps Place ID',
                    ],
                    'extensions' => [
                        'call' => __CLASS__ . '::resolvePlaceId',
                    ],
                ],
                'storefrontAddress' => [
                    'type' => GoogleBusinessProfilePostalAddressType::TYPE_NAME,
                    'metadata' => [
                        'label' => 'Address',
                    ],
                ],
                // 'additionalPhones' => [
                //     'type' => ['listOf' => 'String'],
                //     'metadata' => [
                //         'label' => 'Additional Phones',
                //     ],
                //     'extensions' => [
                //         'call' => __CLASS__ . '::resolvePhones',
                //     ]
                // ],
                // 'additionalCategories' => [
                //     'type' => ['listOf' => 'String'],
                //     'metadata' => [
                //         'label' => 'Additional Categories',
                //     ],
                //     'extensions' => [
                //         'call' => __CLASS__ . '::resolveCategories',
                //     ]
                // ],
                // 'labels' => [
                //     'type' => ['listOf' => 'String'],
                //     'metadata' => [
                //         'label' => 'Labels',
                //     ],
                // ],
                'regularHours' => [
                    'type' => ['listOf' => GoogleBusinessProfilePeriodType::TYPE_NAME],
                    'args' => [
                        'startday' => [
                            'type' => 'Int',
                        ],
                    ],
                    'metadata' => [
                        'label' => 'Opening Hours',
                        'arguments' => [
                            'startday' => [
                                'label' => 'Start Day',
                                'type' => 'select',
                                'default' => 1,
                                'options' => array_flip(self::WEEKDAYS),
                            ],
                        ],
                    ],
                    'extensions' => [
                        'call' => __CLASS__ . '::resolveRegularHours',
                    ],
                ],
                'specialHours' => [
                    'type' => ['listOf' => GoogleBusinessProfilePeriodType::TYPE_NAME],
                    'args' => [
                        'startday' => [
                            'type' => 'Int',
                        ],
                    ],
                    'metadata' => [
                        'label' => 'Special Hours',
                        'arguments' => [
                            'startday' => [
                                'label' => 'Start Day',
                                'type' => 'select',
                                'default' => 1,
                                'options' => array_flip(self::WEEKDAYS),
                            ],
                        ],
                    ],
                    'extensions' => [
                        'call' => __CLASS__ . '::resolveSpecialHours',
                    ],
                ],
            ],
        ];
    }

    public static function resolveAverageRating(array $location): string
    {
        return round($location['averageRating'] ?? 0, 1);
    }

    public static function resolveCoordinates(array $location): string
    {
        return self::resolveLatitude($location) . ',' . self::resolveLongitude($location);
    }

    public static function resolveLatitude(array $location): string
    {
        return $location['latlng']['latitude'] ?? '';
    }

    public static function resolveDescription(array $location): string
    {
        return $location['profile']['description'] ?? '';
    }

    public static function resolveLongitude(array $location): string
    {
        return $location['latlng']['longitude'] ?? '';
    }

    public static function resolvePhone(array $location): string
    {
        return $location['phoneNumbers']['primaryPhone'] ?? '';
    }

    public static function resolvePhones(array $location): array
    {
        return $location['phoneNumbers']['additionalPhones'] ?? [];
    }

    public static function resolveCategory(array $location): string
    {
        return $location['categories']['primaryCategory']['displayName'] ?? '';
    }

    public static function resolveCategories(array $location): array
    {
        $categories = $location['categories']['additionalCategories'] ?? [];

        return array_filter(
            array_map(function ($category) {
                return $category['displayName'] ?? null;
            }, $categories)
        );
    }

    public static function resolveLabels(array $location): string
    {
        return implode(', ', $location['labels'] ?? []);
    }

    public static function resolvePlaceId(array $location): string
    {
        return $location['metadata']['placeId'] ?? '';
    }

    public static function resolveMapsUri(array $location): string
    {
        return $location['metadata']['mapsUri'] ?? '';
    }

    public static function resolveReviewsUri(array $location): string
    {
        $placeId = self::resolvePlaceId($location);

        return "https://search.google.com/local/reviews?placeid=$placeId";
    }

    public static function resolveNewReviewUri(array $location): string
    {
        return $location['metadata']['newReviewUri'] ?? '';
    }

    public static function resolveRegularHours($location, array $args): array
    {
        return self::parsePeriods($location['regularHours']['periods'] ?? [], $args);
    }

    public static function resolveSpecialHours($location, array $args): array
    {
        return self::parsePeriods($location['specialHours']['periods'] ?? [], $args);
    }

    protected static function parsePeriods(array $periods, array $args = []): array
    {
        $days = array_map(fn ($v) => null, array_flip(self::WEEKDAYS));
        $startday = $args['startday'] ?? 1;

        foreach ($periods as $i => &$period) {
            $prevIndex = $i === 0 ? count($periods) - 1 : $i - 1;

            if (empty($period['openTime'])) {
                $periods[$prevIndex]['overTime'] = $period['closeTime'];

                continue;
            }

            $key = Str::upperFirst(Str::lower($period['openDay']));

            $days[$key] = &$period;
        }

        // sort as per week start day
        $days = array_merge(array_slice($days, $startday), array_slice($days, 0, $startday));

        return array_values($days);
    }
}
