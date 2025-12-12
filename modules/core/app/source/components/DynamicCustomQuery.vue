<template>
    <DropdownList
        v-if="view === ''"
        :entries="sourcesList"
        @resolve="({ value }) => setQuery({ name: value })"
    >
        <template #nav>
            <a class="uk-margin-left" @click.prevent="$emit('config')">
                <span uk-icon="more-vertical" class="uk-icon-link"></span>
            </a>
        </template>
    </DropdownList>

    <DropdownList
        v-else
        :entries="fields"
        :selected="selectedField"
        @resolve="({ value }) => setField(value)"
    >
        <template #nav>
            <div class="uk-flex uk-flex-right uk-flex-middle">
                <span v-if="selectedField" class="uk-text-meta uk-disabled">{{
                    queryField ? queryField.metadata.label : $t('Custom')
                }}</span>
                <a v-if="selectedField" class="uk-margin-left" @click.prevent="openpanel">
                    <span uk-icon="cog" class="uk-icon-link"></span>
                </a>
                <a v-else class="uk-margin-left" @click.prevent="$emit('config')">
                    <span uk-icon="more-vertical" class="uk-icon-link"></span>
                </a>
            </div>
        </template>
    </DropdownList>
</template>

<script>
import yootheme from 'yootheme';
import { includes } from 'uikit-util';
import { DropdownList } from '../../components';

export default {
    name: 'DynamicCustomQuery',

    components: {
        DropdownList,
    },

    inject: ['Builder', '$node', '$prop'],

    props: {
        // node: {
        //     type: Object,
        //     required: true,
        // },
        // field: {
        //     type: Object,
        //     required: true,
        // },
    },

    data: () => ({
        view: '', // fields|query
        query: {},
    }),

    computed: {
        queryField() {
            const Schema = yootheme.builder.helpers.Schema;
            return Schema.findField(this.query?.name);
        },

        fields() {
            const Schema = yootheme.builder.helpers.Schema;
            const field = Schema.findField(this.query?.name);

            return Schema.getFields(field);
        },

        sourcesList() {
            const Schema = yootheme.builder.helpers.Schema;

            function filterByView(views, view) {
                return !views || includes(views, view);
            }

            const fields = Schema.rootQueryFields
                ?.filter((field) => filterByView(field.metadata?.view, this.Builder?.view))
                ?.filter((field) => field.metadata?.group)
                ?.filter((field) => field.metadata?.group !== 'Parent')
                ?.filter((field) => field.metadata?.group !== 'Page')
                ?.filter((field) => field.metadata?.group !== 'Global')
                ?.filter((field) => field.metadata?.group !== 'Submission')
                .map(({ name, metadata: { label, group } = {} }) => ({
                    value: name,
                    text: label || name,
                    group,
                }));

            return fields;
        },

        selectedField() {
            return this.$prop?.name;
        },
    },

    created() {
        if (this.$prop?.query?.name) {
            this.setQuery(this.$prop.query);
        }
    },

    methods: {
        setQuery(query) {
            this.query = query;
            this.view = 'fields';
        },

        setField(name) {
            if (!this.selectedField) {
                this.openpanel();
            }

            this.$emit('resolve', { name, query: this.query, enforce: true });
        },

        openpanel() {
            this.$trigger('openAdjacentPanel', {
                name: 'custom-query-panel',
                adjacentOf: this.$node,
                fields: {
                    _sourceArgs: {
                        type: 'source-query-args',
                    },
                    _sourceField: {
                        label: 'Multiple Items Source',
                        type: 'source-field-select',
                        description:
                            'Optionally select a related source which has multiple items to map its fields.',
                        show: 'yootheme.builder.helpers.Source.getSourceFieldOptions(this.node)',
                    },
                    _sourceFieldArgs: {
                        type: 'source-field-args',
                    },
                    _sourceFieldDirectives: {
                        type: 'source-field-directives',
                    },
                },
                props: {
                    node: {
                        source: {
                            query: this.query,
                        },
                    },
                    builder: this.Builder,
                    values: {},
                },
            });
        },
    },
};
</script>
