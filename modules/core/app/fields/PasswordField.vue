<template>
    <input v-if="attributes.disabled" disabled class="uk-input" />

    <input v-else v-model="value" type="password" class="uk-input" v-bind="attributes" />
</template>

<script>
import yootheme from 'yootheme';

export default {
    name: 'Password',

    extends: yootheme.fields.components.FieldText,
};
</script>
