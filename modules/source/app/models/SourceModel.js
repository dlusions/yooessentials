/* Essentials YOOtheme Pro 2.1.3 build 1124.1125; ZOOlanders https://www.zoolanders.com; Copyright (C) Joolanders, SL; http://www.gnu.org/licenses/gpl.html GNU/GPL */

import Vue from 'vue';
import yootheme from 'yootheme';
import essentials from 'essentials';
import { uuid } from '@essentials/core/util';

export default {
    name: 'SourceModel',

    data: () => ({
        providers: essentials.customizer?.source_providers || {},
    }),

    computed: {
        sources: {
            get() {
                return essentials.Config.get('source.sources', []);
            },

            set(values) {
                essentials.Config.$watch(
                    'values',
                    () => {
                        // must be executed using the event,
                        // is too early otherwise
                        this.rebuildSourcesSchema();
                    },
                    { deep: true }
                );

                essentials.Config.set('source.sources', values);
            },
        },
    },

    methods: {
        save(values) {
            const sources = [...this.sources];
            const provider = this.providers[values.provider];

            if (!provider) {
                throw Error(`Unknown Provider: ${values.provider}`);
            }

            if (values.id) {
                sources[sources.findIndex(({ id }) => id === values.id)] = values;
            } else {
                sources.push({
                    ...values,
                    id: uuid(),
                    _meta: {
                        ...(values?._meta || {}),
                        created_at: Date.now(),
                        created_on: essentials.version,
                    },
                });
            }

            this.sources = sources;

            return values;
        },

        remove(source) {
            const sources = [...this.sources];
            sources.splice(sources.indexOf(source), 1);

            this.sources = sources;
        },

        rebuildSourcesSchema() {
            Vue.events.trigger('clearCache', [], true).then(() => {
                return yootheme
                    .http('yooessentials/source/rebuild-schema')
                    .post({})
                    .json(({ schema }) => {
                        Vue.set(yootheme.builder, 'schema', schema);
                    });
            });
        },
    },
};
