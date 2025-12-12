/* Essentials YOOtheme Pro 2.1.3 build 1124.1125; ZOOlanders https://www.zoolanders.com; Copyright (C) Joolanders, SL; http://www.gnu.org/licenses/gpl.html GNU/GPL */

import Vue from 'vue';
import yootheme from 'yootheme';
import Util, * as util from './util';

Util(Vue);

const NAMESPACE = 'yooessentials';

const essentials = (window[NAMESPACE] = window[NAMESPACE] ?? {});

essentials.util = util;
essentials.panels = {};
essentials.models = {};
essentials.components = {};

yootheme.hooks.before('app.init', () => {
    essentials.customizer = yootheme.customizer?.yooessentials || {};
    essentials.version = essentials.customizer.version || '';
});

export default essentials;
