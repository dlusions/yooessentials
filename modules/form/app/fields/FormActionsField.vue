<script>
import yootheme from 'yootheme';

export default {
    name: 'FormActionsFields',

    extends: yootheme.fields.components.FieldYooessentialsDatasetMulti,

    inject: {
        Form: {
            from: 'EssentialsForm',
        },
    },

    methods: {
        initOptions() {
            const actions = this.Form.actions;

            for (const name in actions) {
                const action = actions[name];
                this.options[name] = {
                    ...action,
                    panel: action,
                    titleFallback: action.title
                };
            }
        },
    },
};
</script>
