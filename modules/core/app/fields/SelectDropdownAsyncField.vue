<script>
import yootheme from 'yootheme';
import { debounce, keyBy, set } from '../util';
import { DropdownList } from '../components';
import SelectDropdown from './SelectDropdownField.vue';
import { isArray, isString } from 'uikit-util';

export default {
    name: 'SelectDropdownAsync',

    extends: SelectDropdown,

    inject: ['Fields'],

    data: () => ({
        fetching: false,
        lastFetched: null,
    }),

    computed: {
        selectedText() {
            const entries = keyBy(this.entries, 'value');

            return entries?.[this.selected]?.text || this.metadata.name || this.selected;
        },
        metadata: {
            get() {
                return this.values._meta?.fields?.[this.field.name] || {};
            },

            set(val) {
                if (this.field.meta === false) {
                    return;
                }

                const meta = this.values._meta || {};

                set(meta, `fields.${this.field.name}`, val);

                this.$set(this.values, '_meta', meta);
            },
        },
    },

    watch: {
        selected() {
            if (this.selectedText) {
                this.metadata = { name: this.selectedText };
            }
        },

        entries() {
            if (this.selectedText) {
                this.metadata = { name: this.selectedText };
            }
        },
    },

    mounted() {
        if (this.attributes?.disabled) {
            this.$watch('attributes.disabled', (disabled) => {
                disabled || this.fetch();
            });
        }

        if (this.field.watch) {
            this.field.watch.split(',').forEach((watch) => {
                this.$watch(
                    `values.${watch}`,
                    debounce(() => {
                        this.fetch({}, true);
                    }, 100)
                );
            });
        }

        if (!this.selected && this.field.autoSelect && !this.watch) {
            this.fetch().then(() => {
                if (this.entries.length === 1) {
                    this.selected = this.entries[0].value;
                }
            });
        }
    },

    methods: {
        open() {
            const watchedValue = this.values[this.watch];

            if (this.watch && !watchedValue) {
                const fieldslit = this.flattenFields(this.Fields.fieldset);
                const label = fieldslit[this.watch]?.label;

                this.error = `${label} must be specified`;
                return;
            }

            this.fetch();

            this.$dropdown({
                functional: true,
                render: (h, { listeners }) =>
                    h(DropdownList, {
                        props: {
                            search: this.search,
                            entries: this.entries,
                            selected: this.selected,
                            fetching: this.fetching,
                            maxHeight: this.field.dropsize,
                        },
                        on: {
                            'update:search': (val) => {
                                this.search = val;
                                this.fetch({ query: val }, true);
                            },
                            resolve: (item) => {
                                listeners.resolve(item);
                            },
                        },
                    }),
            })
                .show(this.$el, { classes: 'yo-dropdown' })
                .then((selection) => {
                    if (selection?.value) {
                        this.selected = selection.value;
                    }
                });
        },

        fetch(params = {}, force = false) {
            const msSinceLastFetch = Date.now() - this.lastFetched;

            if (!force && msSinceLastFetch < 20000) {
                return;
            }

            params = { ...params, ...(this.field.params || {}) };
            this.$trigger('yooessentials-resolve-field-argument', params);

            this.error = false;
            this.fetching = true;

            return yootheme
                .http(this.field.endpoint)
                .post(params)
                .json((options) => {
                    if (isArray(options)) {
                        this.entries = this.flattenOptions(options);
                        this.lastFetched = Date.now();
                    } else {
                        this.error = isString(options) ? options : 'Invalid Options';
                    }

                    this.fetching = false;
                    return options;
                })
                .catch((e) => {
                    this.error = e?.json;
                    this.fetching = false;
                });
        },

        flattenOptions(options = [], group = '') {
            return options.reduce((carry, option) => {
                return [
                    ...carry,
                    ...(option.group ? this.flattenOptions(option.group, option.text) : [{ ...option, group }]),
                ];
            }, []);
        },

        flattenFields(obj, result = {}) {
            const fields = obj.fields;

            for (const key in fields) {
                const field = fields[key];

                if (field.fields) {
                    this.flattenFields(field, result);
                } else {
                    result[key] = field;
                }
            }

            return result;
        },
    },
};
</script>
