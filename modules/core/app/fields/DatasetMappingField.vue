<template>
    <div v-if="fetchError && !attributes.disabled" class="uk-text-danger">
        {{ fetchError }}
    </div>

    <ul
        v-else-if="!isEmpty(fetched)"
        :class="[
            'uk-nav uk-nav-default yo-sidebar-marginless uk-margin uk-margin-remove-bottom',
            { 'yo-nav-iconnav': !attributes.disabled },
        ]"
    >
        <ResourceListItem
            v-for="({ item, title, icon, meta, error, disabled, actions, indications }, i) in items"
            :key="i"
            :title="title"
            :icon="icon"
            :meta="meta"
            :error="error"
            :actions="actions"
            :indications="indications"
            :disabled="Boolean(attributes.disabled || disabled)"
            @edit="edit(item)"
            @copy="copy(item)"
            @delete="remove(item)"
            @toggle="toggle(item)"
        />
    </ul>
</template>

<script>
import yootheme from 'yootheme';
import DatasetField from './DatasetField.vue';
import { DynamicPanel } from '../source/components';
import { isArray, isEmpty, isString } from 'uikit-util';
import { debounce, get } from '../util';

export default {
    name: 'DatasetMappingField',

    extends: DatasetField,

    data: () => ({
        fetched: [],
        fetchError: false,
    }),

    computed: {
        items() {
            return this.value.map((item) => {
                const fetched = this.fetched.find(({ id }) => id === item.id);
                const isMapped = Boolean(item.props?.value || item.source?.props || item.source_extended?.props);
                const isDisabled = item.props?.status === 'disabled';
                const isRequired = Boolean(fetched.required);

                return {
                    item,
                    title: this.getTitle(item),
                    icon: get(fetched, this.field.iconMap || 'icon'),
                    meta: get(fetched, this.field.metaMap || 'meta'),
                    disabled: isDisabled,
                    indications: [
                        !isDisabled && {
                            title: 'Mapping Status',
                            icon: `ye--${isMapped ? 'check-circle' : 'circle-dashed'}`,
                        },
                    ].filter(Boolean),
                    actions: [
                        !isRequired && {
                            title: 'Toggle Mapping',
                            emit: 'toggle',
                            icon: `ye--toggle-${isDisabled ? 'off' : 'on'}`,
                            stack: true,
                        },
                    ].filter(Boolean),
                };
            });
        },
    },

    watch: {
        fetched(fetched) {
            this.value = [...fetched]
                .sort((a, b) => {
                    return a.required === b.required ? 0 : a.required ? -1 : 1;
                })
                .map(({ id, required }) => {
                    const item = this.value.find((v) => v.id === id) || {
                        props: {
                            status: !required ? 'disabled' : '',
                        },
                    };

                    return { id, ...item };
                });
        },
    },

    mounted() {
        // this.$watch('attributes.disabled', disabled => {
        //     disabled || this.fetch();
        // }, {immediate: true});

        if (this.field.watch) {
            this.field.watch.split(',').forEach((watch) => {
                this.$watch(
                    `values.${watch}`,
                    debounce(() => {
                        this.fetch();
                    }, 100)
                );
            });
        }

        if (!this.attributes.disabled) {
            this.fetch();
        }
    },

    methods: {
        isEmpty,

        fetch() {
            yootheme.http(this.field.endpoint)
                .post({})
                .json((data) => {
                    if (isArray(data)) {
                        this.fetched = data;
                        this.fetchError = data.length === 0 ? 'No Mapping Fields' : false;
                    } else {
                        this.fetched = [];
                        this.fetchError = isString(data) ? data : 'Error';
                    }
                })
                .catch((e) => {
                    this.fetched = [];
                    this.fetchError = e?.json || 'Error';
                });
        },

        toggle(item) {
            if (!item.props) {
                this.$set(item, 'props', {});
            }

            const isDisabled = item.props.status === 'disabled';

            this.$set(item.props, 'status', isDisabled ? '' : 'disabled');
        },

        edit(item) {
            if (!item.props) {
                this.$set(item, 'props', {});
            }

            const title = this.getTitle(item);
            const meta = this.getMeta(item);

            this.openPanel({
                ...this.getPanel(item),
                name: 'dataset-panel',
                title: meta ? `${title}: ${meta}` : title,
                props: {
                    node: item,
                    values: item.props,
                },
            });
        },

        getTitle(item) {
            const fetched = this.fetched.find(({ id }) => id === item.id);
            const map = this.field.titleMap || 'title';
            return get(fetched, map) || get(item, map) || this.field.titleFallback || 'Item';
        },

        getMeta(item) {
            const fetched = this.fetched.find(({ id }) => id === item.id);
            return get(fetched, this.field.metaMap || 'meta');
        },

        getPanel(item) {
            let panel = this.field.panel;

            if (!panel) {
                return {
                    title: 'Content',
                    fields: {
                        value: {
                            label: 'Value',
                            source: true,
                            description: 'The value for this data entry.',
                        },
                    },
                };
            }

            const getPanel = (panel) => this.Sidebar?.panel?.panels?.[panel] || this.Sidebar?.panels?.[panel];

            if (isString(panel)) {
                const panelName = panel;

                panel = this.resolvePanelName(panelName, item);

                if (!getPanel(panel)) {
                    panel = this.resolvePanelName(panelName);
                }

                panel = getPanel(panel);
            }

            panel.component = DynamicPanel;

            return panel;
        },

        resolvePanelName(panel, item = {}) {
            const matches = Array.from(panel.matchAll(/\{(.*?[a-zA-Z]+.*?)\}/g));

            matches.forEach((match) => {
                const fetched = this.fetched.find(({ id }) => id === item.id);
                const path = match[1];

                panel = panel.replace(match[0], get(fetched, path) || get(item, path) || '');
            });

            return panel;
        },
    },
};
</script>
