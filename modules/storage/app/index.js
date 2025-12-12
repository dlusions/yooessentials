/* Essentials YOOtheme Pro 2.1.3 build 1124.1125; ZOOlanders https://www.zoolanders.com; Copyright (C) Joolanders, SL; http://www.gnu.org/licenses/gpl.html GNU/GPL */

import Vue from 'vue';
import yootheme from 'yootheme';
import essentials from 'essentials';
import { StorageModel } from './models';
import { StoragesSection } from './components';
import * as fields from './fields';

Vue.component('yooessentials-storages', StoragesSection);

Object.assign(yootheme.fields.components, fields);
Object.assign(essentials.models, { EssentialsStorage: StorageModel });
