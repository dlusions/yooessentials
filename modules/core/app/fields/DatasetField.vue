<template>
    <div v-if="isEmpty(value)" class="uk-margin">
        <div>{{ $t(field.txtEmpty || 'No items yet.') }}</div>

        <button class="uk-button uk-button-default uk-margin-top" type="button" @click.prevent="add">
            {{ $t(field.txtAdd || 'Add') }}
        </button>
    </div>

    <div v-else>
        <ResourceList :sortable="isSortable" :disabled="isDisabled">
            <ResourceListItem
                v-for="{ item, id, disabled, ...props } in items"
                :key="id"
                v-bind="props"
                :disabled="Boolean(isDisabled || disabled)"
                @edit="edit(item)"
                @copy="copy(item)"
                @delete="remove(item)"
            />
        </ResourceList>

        <hr class="uk-margin-remove" />

        <div class="uk-flex uk-flex-left uk-margin-small-top">
            <button :disabled="isDisabled" type="button" class="uk-button uk-button-small uk-button-default" @click.prevent="add">
                {{ $t(field.txtAdd || 'Add') }}
            </button>
        </div>
    </div>
</template>

<script>
import yootheme from 'yootheme';
import ResourcesMixin from './mixins/resources';
import { get, uuid } from '../util';
import { DynamicPanel } from '../source/components';
import { isEmpty, isString, isUndefined } from 'uikit-util';

export default {
    name: 'DatasetField',

    extends: yootheme.fields.components.FieldText,

    mixins: [ResourcesMixin],

    inject: {
        Sidebar: { default: () => ({}) },
        Builder: { default: undefined },
        $node: { default: undefined },
    },

    computed: {
        items() {
            return this.value.map((item) => ({
                item,
                id: uuid(),
                title: this.getTitle(item),
                disabled: item.props?.status === 'disabled',
                actions: this.isDisabled ? [] : [this.isCopyable ? 'copy' : null, this.isDeletable ? 'delete' : null],
            }));
        },

        isDisabled() {
            return Boolean(this.field.attrs?.disabled)
        },

        isSortable() {
            return isUndefined(this.field.sortable) || this.field.sortable;
        },

        isCopyable() {
            return isUndefined(this.field.copyable) || this.field.copyable;
        },

        isDeletable() {
            return isUndefined(this.field.deletable) || this.field.deletable;
        },
    },

    methods: {
        isEmpty,

        add() {
            this.push({});
            this.edit(this.value[this.value.length - 1]);
        },

        edit(item) {
            if (!item.props) {
                this.$set(item, 'props', {});
            }

            this.openPanel({
                title: this.getTitle(item),
                name: 'dataset-panel',
                ...this.getPanel(this.field.panel),
                props: {
                    node: item,
                    values: item.props,
                },
            });
        },

        openPanel(panel) {
            this.$trigger('openAdjacentPanel', {
                ...panel,
                adjacentOf: this.$node
            });
        },

        getTitle(item) {
            const prop = this.field?.titleMap || 'name';
            return get(item.props, prop) || get(item, prop) || this.field.titleFallback || 'Item';
        },

        getPanel(panel) {
            if (isString(panel)) {
                panel = this.Sidebar?.panel?.panels?.[panel] || this.Sidebar?.panels?.[panel];
            }

            if (!panel) {
                return {};
            }

            panel.component = DynamicPanel;

            return panel;
        },
    },
};
</script>
