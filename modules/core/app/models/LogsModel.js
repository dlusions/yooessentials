/* Essentials YOOtheme Pro 2.1.3 build 1124.1125; ZOOlanders https://www.zoolanders.com; Copyright (C) Joolanders, SL; http://www.gnu.org/licenses/gpl.html GNU/GPL */

export default {
    name: 'EssentialsLogsModel',

    data: () => ({
        logs: {},
    }),

    events: {
        readyPreview: {
            handler(e, { window = {} }) {
                this.logs = window.$yooesslogs || {};
            },
        },
    },
};
