/* Essentials YOOtheme Pro 2.1.3 build 1124.1125; ZOOlanders https://www.zoolanders.com; Copyright (C) Joolanders, SL; http://www.gnu.org/licenses/gpl.html GNU/GPL */

import yootheme from 'yootheme';
import essentials from 'essentials';
import { isArray } from 'uikit-util';
import { arrify, uuid } from '@essentials/core/util';

export default {
    name: 'LayoutLibraryModel',

    inject: {
        Storage: {
            from: 'EssentialsStorage',
        },
    },

    data: () => ({
        layouts: {},
    }),

    computed: {
        libraries: {
            get() {
                return essentials.Config.get('layout.libraries', []);
            },

            set(values) {
                essentials.Config.set('layout.libraries', values);
            },
        },
    },

    created() {
        essentials.LayoutLibrary = this;
    },

    methods: {
        isWritable(libraryId) {
            const library = this.libraries.find((lib) => lib.id === libraryId);
            return Boolean(this.storageOf(library));
        },

        storageOf(library) {
            return this.Storage.storages.find((s) => s.id === library?.storage);
        },

        saveLibrary(values) {
            const storage = this.Storage.storages.find((s) => s.id === values.storage);
            const libraries = [...this.libraries];

            if (!storage) {
                throw Error(`Unknown Storage: ${values.storage}`);
            }

            if (values.id) {
                libraries[libraries.findIndex(({ id }) => id === values.id)] = values;
            } else {
                values = {
                    ...values,
                    id: uuid(),
                    _meta: {
                        created_at: Date.now(),
                        created_on: essentials.version,
                    },
                };

                libraries.push(values);
            }

            this.libraries = libraries;

            return values;
        },

        deleteLibrary(library) {
            const libraries = [...this.libraries];
            libraries.splice(libraries.indexOf(library), 1);

            this.libraries = libraries;
        },

        getNodesList(library, refresh = 0) {
            return yootheme
                .http('yooessentials/layout/library')
                .post({ library, refresh })
                .json((nodes) => {
                    if (isArray(nodes)) {
                        this.layouts = { ...this.layouts, [library]: nodes };
                        return nodes;
                    }
                });
        },

        getNode(library, nodes) {
            return yootheme
                .http('yooessentials/layout/library/node')
                .post({
                    library,
                    ids: arrify(nodes).map((n) => n.id),
                })
                .json();
        },

        saveNode(library, node) {
            if (library === 'my') {
                return essentials.yooLibrary.saveElement(
                    node,
                    node.type === 'layout'
                        ? essentials.yooLibrary.findElement(node.name, node.type)
                        : undefined
                );
            }

            if (node.created) {
                node.modified = new Date().toISOString();
            }

            return yootheme
                .http('yooessentials/layout/library/node/save')
                .post({ library, node })
                .res(() => {
                    this.getNodesList(library);
                });
        },

        updateNode(library, node) {
            return this.getNode(library, [{ id: node.id }]).then(([oldnode]) =>
                this.saveNode(library, { ...oldnode, ...node })
            );
        },

        deleteNodes(library, ids) {
            return yootheme
                .http('yooessentials/layout/library/node/delete')
                .post({ library, ids })
                .res(() => {
                    this.getNodesList(library);
                });
        },

        findNode(library, node) {
            return this.layouts[library].find(
                ({ name, type }) => node.name === name && node.type === type
            );
        },
    },
};
