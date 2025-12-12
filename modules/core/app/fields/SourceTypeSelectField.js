/* Essentials YOOtheme Pro 2.1.3 build 1124.1125; ZOOlanders https://www.zoolanders.com; Copyright (C) Joolanders, SL; http://www.gnu.org/licenses/gpl.html GNU/GPL */

import yootheme from 'yootheme';

export default {
    name: 'YooessentialsSourceTypeSelect',

    extends: yootheme.fields.components.FieldSelect,

    methods: {
        filterOptions() {
            const types = yootheme.customizer?.schema?.types;

            return [
                { text: this.$t(this.field?.placeholder || 'None'), value: '' },
                ...types
                    .filter(
                        (type) =>
                            type.kind === 'OBJECT' &&
                            type.name !== 'Query' &&
                            !type.name.startsWith('__')
                    )
                    .map((type) => ({
                        value: type.name,
                        text: type.name,
                    })),
            ];
        },
    },
};
