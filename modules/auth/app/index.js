/* Essentials YOOtheme Pro 2.1.3 build 1124.1125; ZOOlanders https://www.zoolanders.com; Copyright (C) Joolanders, SL; http://www.gnu.org/licenses/gpl.html GNU/GPL */

import Vue from 'vue';
import yootheme from 'yootheme';
import essentials from 'essentials';
import { AuthModel } from './models';
import { AuthSection } from './components';
import * as fields from './fields';

Vue.component('yooessentials-auths', AuthSection);

Object.assign(yootheme.fields.components, fields);
Object.assign(essentials.models, { EssentialsAuths: AuthModel });
