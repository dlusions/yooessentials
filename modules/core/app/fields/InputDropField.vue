<template>
    <input v-if="attributes.disabled" disabled class="uk-input" />

    <div v-else>
        <div class="uk-inline uk-width-1-1">
            <div class="uk-position-center-right uk-position-small">
                <ul class="uk-iconnav uk-flex-nowrap">
                    <li>
                        <a
                            tabindex="-1"
                            :title="$t('Pick')"
                            class="uk-icon-link uk-preserve-width"
                            uk-icon="album"
                            uk-tooltip="delay: 500"
                            @click.prevent="open"
                        ></a>
                    </li>
                </ul>
            </div>

            <input v-model="value" type="text" class="uk-input yo-input-iconnav-right" v-bind="attributes" />
        </div>
    </div>
</template>

<script>
import yootheme from 'yootheme';
import { includes, isUndefined } from 'uikit-util';
import { DropdownList } from '../components';

export default {
    name: 'InputDrop',

    extends: yootheme.fields.components.FieldText,

    inject: {
        Sidebar: {
            default: {},
        },
    },

    data: () => ({
        items: [],
        search: '',
    }),

    created() {
        if (this.field.items) {
            this.items = this.field.items;
        }
    },

    methods: {
        open() {
            const params = { ...this.field.params };

            this.$trigger('yooessentials-resolve-field-argument', params);

            this.$dropdown({
                functional: true,
                render: (h, { listeners }) =>
                    h(DropdownList, {
                        props: {
                            search: this.search,
                            maxHeight: this.field.dropsize,
                            entries: this.items.filter(
                                (item) => !this.search || includes(item.text.toLowerCase(), this.search.toLowerCase())
                            ),
                        },
                        on: {
                            'update:search': (val) => {
                                this.search = val;
                            },
                            resolve: (item) => {
                                listeners.resolve(item);
                            },
                        },
                    }),
            })
                .show(this.$el, { classes: 'yo-dropdown' })
                .then((item) => {
                    isUndefined(item) || (this.value = item.value);
                })
                .catch(() => {});
        },
    },
};
</script>
