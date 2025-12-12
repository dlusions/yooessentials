/* Essentials YOOtheme Pro 2.1.3 build 1124.1125; ZOOlanders https://www.zoolanders.com; Copyright (C) Joolanders, SL; http://www.gnu.org/licenses/gpl.html GNU/GPL */

import './events';
import yootheme from 'yootheme';
import essentials from '../api';
import SourceExtended from './SourceExtended';

import * as fields from './fields';
import * as components from './components';

Object.assign(essentials.components, components);
Object.assign(yootheme.fields.components, fields);
essentials.SourceExtended = SourceExtended;

export * from './components';
export { SourceExtended };
