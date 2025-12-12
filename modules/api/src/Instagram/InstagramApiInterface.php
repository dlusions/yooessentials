<?php
/**
 * @package   Essentials YOOtheme Pro 2.1.3 build 1124.1125
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Api\Instagram;

interface InstagramApiInterface
{
    public function medias(string $userOrPageId, int $limit = 20, array $filters = []): array;

    public function media(string $mediaId): array;

    public function children(string $mediaId): array;
}
