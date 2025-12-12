/* Essentials YOOtheme Pro 2.1.3 build 1124.1125; ZOOlanders https://www.zoolanders.com; Copyright (C) Joolanders, SL; http://www.gnu.org/licenses/gpl.html GNU/GPL */

import Vue from 'vue';
import yootheme from 'yootheme';
import essentials from 'essentials';
import { SourceExtended } from '@essentials/core/source';
import { uuid } from '@essentials/core/util';

/**
 * global queries
 */
Vue.events.on('essentialsDynamicOptions', ({ result = [] }) => {
    for (const globalQuery of essentials?.SourceDynamic?.queries || []) {
        const sourceField = yootheme.builder.helpers.Schema.findField(
            globalQuery?.source?.query?.name
        );
        const query = { name: SourceExtended.globalQueryKey(globalQuery.id) };

        result.push({
            group: 'Global',
            name: `global-query.${globalQuery.id}`,
            title: globalQuery.name,
            meta: sourceField?.metadata.label,
            source: () => sourceField,
            match: ({ prop }) => prop?.query?.name === query.name,
            resolve: ({ name }) => {
                return { name, query };
            },
        });
    }

    return result;
});

/**
 * composable source
 */
Vue.events.on(
    'essentialsDynamicOptions',
    ({ result = [] }, { node, field }) => {
        result.push({
            group: '',
            name: 'composable',
            title: 'Composable Source',
            source: () => false,
            match: ({ prop }) => prop?.composed,
            edit({ prop }) {
                Vue.events.trigger('openDynamicPanel', {
                    ...yootheme.customizer.panels['yooessentials-source-composed'],
                    props: {
                        node,
                        values: prop.composed,
                    },
                });
            },
            onSelection(drop) {
                const prop = {
                    composed: { value: '', sources: {} },
                };

                drop.$emit('resolve', prop);

                this.edit({ prop });
            },
            migrateTo() {
                const id = uuid(4).toLowerCase();
                const prop = {
                    composed: {
                        value: `{{ sources.${id} }}`,
                        sources: {
                            [id]: SourceExtended.getProp(node, field.name),
                        },
                    },
                };

                SourceExtended.setExtendedProp(node, field.name, prop);

                this.edit({ prop });
            },
        });
    },
    -50
);
