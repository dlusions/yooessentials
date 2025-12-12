<template>
    <input v-if="attributes.disabled" disabled class="uk-select" :value="selectedText" />

    <div v-else>
        <div
            :class="['uk-select uk-cursor-default', attributes.class, { 'uk-form-danger': error }]"
            @click.prevent="open"
            @keydown.down="open"
        >
            <span v-if="selectedText" class="uk-disabled">{{ selectedText }}</span>
            <span v-else class="uk-disabled uk-text-muted">{{ field.placeholder }}</span>
        </div>
        <span v-if="error" class="uk-text-danger uk-text-small">{{ error }}</span>
    </div>
</template>

<script>
import yootheme from 'yootheme';
import { keyBy } from '../util';
import { includes, isObject, isUndefined } from 'uikit-util';
import { DropdownList } from '../components';

export default {
    name: 'SelectDropdown',

    extends: yootheme.fields.components.FieldText,

    data: () => ({
        error: '',
        search: '',
        entries: [],
    }),

    computed: {
        selected: {
            get() {
                if (!isUndefined(this.value)) {
                    return this.value;
                }

                return this.attributes.multiple ? [] : '';
            },

            set(value) {
                this.value = value;
            },
        },

        selectedText() {
            const entries = keyBy(this.entries, 'value');
            return entries?.[this.selected]?.text;
        },

        optionValues() {
            return this.entries.map(({ value }) => value);
        },

        // invalid() {
        //     return (
        //         !isUndefined(this.value) &&
        //         [].concat(this.selected).some(value => !this.optionValues.includes(value))
        //     );
        // }
    },

    created() {
        if (this.field.options) {
            this.entries = this.flattenOptions(this.field.options);
        }

        if (isUndefined(this.value) && !isUndefined(this.defaultIndex)) {
            this.value = this.optionValues[this.defaultIndex];
        }
    },

    methods: {
        open() {
            this.$dropdown({
                functional: true,
                render: (h, { listeners }) =>
                    h(DropdownList, {
                        props: {
                            search: this.search,
                            selected: this.selected,
                            maxHeight: this.field.dropsize,
                            entries: this.entries.filter(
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
                    !isUndefined(item?.value) && (this.selected = item.value);
                })
                .catch(() => {});
        },

        flattenOptions(options = {}, group = '') {
            return Object.keys(options).reduce((carry, key) => {
                const option = options[key];
                return [
                    ...carry,
                    ...(isObject(option) ? this.flattenOptions(option, key) : [{ text: key, value: option, group }]),
                ];
            }, []);
        },
    },
};
</script>
