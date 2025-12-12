/* Essentials YOOtheme Pro 2.1.3 build 1124.1125; ZOOlanders https://www.zoolanders.com; Copyright (C) Joolanders, SL; http://www.gnu.org/licenses/gpl.html GNU/GPL */

import yootheme from 'yootheme';
import essentials from '../api';

export default {
    name: 'ConditionModel',

    data: () => ({
        rules: essentials.customizer?.condition_rules || [],
    }),

    computed: {
        conditionPanel() {
            return yootheme.customizer.panels['yooessentials-condition'];
        },
    },

    methods: {
        openConditionPanel(props) {
            if (!this.conditionPanel) {
                throw new Error('Condition Panel Not Found');
            }

            this.$trigger('openDynamicPanel', {
                ...this.conditionPanel,
                width: 450,
                props,
            });
        },
    },
};
