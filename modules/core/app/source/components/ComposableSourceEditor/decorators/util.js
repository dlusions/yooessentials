/* Essentials YOOtheme Pro 2.1.3 build 1124.1125; ZOOlanders https://www.zoolanders.com; Copyright (C) Joolanders, SL; http://www.gnu.org/licenses/gpl.html GNU/GPL */

import { uuid as generateUuid } from '../../../../util';

export function uuid() {
    return generateUuid(4).toLowerCase();
}
