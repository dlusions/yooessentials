/* Essentials YOOtheme Pro 2.1.3 build 1124.1125; ZOOlanders https://www.zoolanders.com; Copyright (C) Joolanders, SL; http://www.gnu.org/licenses/gpl.html GNU/GPL */

import yootheme from 'yootheme';
import { SourceExtended } from '@essentials/core/source';

// workaround for the extended component not available right away
yootheme.hooks.after('app.init', () => {
    const { FieldYooessentialsSourceSelect, FieldSourceSelect } = yootheme.fields.components;

    FieldYooessentialsSourceSelect.extends = FieldSourceSelect;
});

export default {
    name: 'SourceSelect',

    // extends: FieldSourceSelect

    inject: {
        SourceDynamic: {
            from: 'EssentialsSourceDynamic',
        },
    },

    computed: {
        value: {
            get() {
                return yootheme.builder.helpers.Source.getQuery(this.$node);
            },

            set(name) {
                SourceExtended.setQuery(this.$node, name);
            },
        },

        globalFields() {
            return this.SourceDynamic.queries.map(({ id, name }) => ({
                value: SourceExtended.globalQueryKey(id),
                text: name,
                group: 'Global',
            }));
        },
    },

    methods: {
        filterOptions() {
            const { FieldSourceSelect } = yootheme.fields.components;

            const omittedGroups = this.field.omitgroups || [];
            const options = FieldSourceSelect.methods.filterOptions.call(this);

            const grouped = options.filter((opt) => opt.group !== '');

            // set all opts with no group as global
            const globals = options
                .filter((opt) => opt.group === '')
                .map((opt) => ({
                    ...opt,
                    group: opt.group || 'Global',
                }));

            return [
                { text: 'None', value: '' },
                ...grouped.filter((opt) => opt.label === 'Parent'),
                ...grouped.filter((opt) => opt.label === 'Page'),
                {
                    label: 'Global',
                    options: [...globals, ...this.globalFields],
                },
                ...grouped.filter((opt) => opt.label && !opt.label.match(/Parent|Page|Global/)),
            ].filter((opt) => !omittedGroups.includes(opt.label));
        },
    },
};
