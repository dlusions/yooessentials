<template>
    <div v-if="isEmpty(adapters)" class="uk-modal-body uk-text-danger">No Storage Adapters Found</div>

    <ModalForm v-else-if="values.adapter" :values="values" :panel="adapter" @resolve="save" />

    <ResourcePicker v-else :items="Object.values(adapters)" @resolve="({ name }) => setAdapter(name)" />
</template>

<script>
import { $, isEmpty } from 'uikit-util';
import { ModalForm, ResourcePicker } from '@essentials/core/components';

export default {
    name: 'StorageModal',

    components: { ModalForm, ResourcePicker },

    props: {
        adapters: {
            type: Object,
            required: true,
        },

        values: {
            type: Object,
            required: true,
        },
    },

    computed: {
        adapter() {
            return this.adapters?.[this.values.adapter];
        },
    },

    watch: {
        'values.adapter': function () {
            this.$nextTick(() => {
                const focus = $('[autofocus]', this.$el);
                focus && focus.focus();
            });
        },
    },

    methods: {
        isEmpty,

        save(values) {
            this.$emit('resolve', values);
        },

        setAdapter(adapter) {
            this.$set(this.values, 'adapter', adapter);
        },
    },
};
</script>
