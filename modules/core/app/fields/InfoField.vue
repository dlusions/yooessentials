<template>
    <div v-html="field.content"></div>
</template>

<script>
import yootheme from 'yootheme';

export default {
    name: 'Info',

    extends: yootheme.fields.components.FieldText,
};
</script>
