/* Essentials YOOtheme Pro 2.1.3 build 1124.1125; ZOOlanders https://www.zoolanders.com; Copyright (C) Joolanders, SL; http://www.gnu.org/licenses/gpl.html GNU/GPL */

import Vue from 'vue';
import yootheme from 'yootheme';
import { closest } from 'uikit-util';
import { DynamicCustomQuery, DynamicDropdown } from './components';
import SourceExt from './SourceExtended';

yootheme.hooks.before('app.init', ({ extend }) => {
    extend({
        events: {
            essentialsPickSource({ origin: { node } }, field, { target }) {
                const options = SourceExt.getDynamicOptions({ node, field });
                const prop = SourceExt.getProp(node, field.name);

                this.$dropdown(DynamicDropdown, {
                    options,
                    field,
                    node,
                    prop,
                })
                    .show(target, {
                        classes: 'yo-dropdown',
                        boundaryX: closest(target, '.yo-sidebar-fields > *') || target,
                    })
                    .then((value) => {
                        if (value) {
                            SourceExt.setExtendedProp(node, field.name, value);
                        }
                    });
            },

            yePickComposableSource({ origin: { node } }, field, { target }) {
                const prop = SourceExt.getProp(node, field.name);
                const options = SourceExt.getDynamicOptions({ node }).filter(
                    (opt) => opt.name !== 'composable'
                );

                this.$dropdown(DynamicDropdown, {
                    options,
                    node,
                    prop,
                })
                    .show(target, {
                        classes: 'yo-dropdown',
                        boundaryX: closest(target, '.yo-sidebar-fields > *') || target,
                    })
                    .then((value) => {
                        if (value) {
                            Vue.events.trigger('yeAddComposableSource', value);
                        }
                    });
            },

            prepareFields: {
                handler({ origin: { builder, node } }, fields) {
                    if (!builder || !node) {
                        return;
                    }

                    // add composable source field buttons
                    for (const field of fields) {
                        if (field.type === 'yooessentials-composable-source') {
                            field.buttons = field.buttons || [];
                            field.buttons = field.buttons.concat([
                                // {
                                //     label: this.$t('Condition'),
                                //     action: 'essentialsAddComposableCondition',
                                //     show: () => true,
                                // },
                                {
                                    label: this.$t('Add Dynamic'),
                                    action: 'yePickComposableSource',
                                    show: () => true,
                                },
                            ]);
                        }
                    }
                },
                priority: -5, // execute latest
            },
        },
    });
});

/**
 * inherit node
 */
Vue.events.on('essentialsDynamicOptions', ({ result = [] }, { node, field }) => {
    const { Source } = yootheme.builder.helpers;
    const activeNode = SourceExt.resolveAdjacentNode(node);
    const queryName = Source.getQuery(activeNode);

    if (!queryName) {
        return result;
    }

    const source = Source.getSourceField(SourceExt.path(activeNode));

    result.push({
        group: 'Inherit',
        name: 'inherit.node',
        title: 'Node',
        crumb: 'Node',
        priority: 10,
        meta: source?.type?.ofType?.name || source?.metadata?.label,
        source: () => source,
        match: ({ prop }) => {
            // if no prop, this option is assumed default
            if (!prop && queryName) {
                return true;
            }

            // if prop has query or has no name, it's not inheriting node
            if (prop?.query || !prop.name) {
                return false;
            }

            return queryName && prop;
        },
        resolve: ({ name }) => {
            if (!field) {
                return { name };
            }

            Source.setProp(SourceExt.path(node), field.name, {
                name,
            });

            return false;
        },
    });

    return result;
});

/**
 * inherit closest
 */
Vue.events.on('essentialsDynamicOptions', ({ result = [] }, { node }) => {
    const { Schema } = yootheme.builder.helpers;
    const closest = SourceExt.getClosestInheritableNode(node);

    if (!closest) {
        return result;
    }

    const source = Schema.findField(SourceExt.getQueryPath(closest));
    const isMulti = source?.type?.kind === 'LIST';
    const label = source?.metadata?.label;
    const ofType = source?.type?.ofType?.name;

    result.push({
        group: 'Inherit',
        name: 'inherit.closest',
        title: 'Closest',
        crumb: 'Closest',
        priority: 5,
        meta: isMulti ? `${label} (${ofType})` : label,
        source: () => source,
        match: ({ prop }) => prop?.query?.name === SourceExt.closestKey,
        resolve: ({ name }) => ({
            name,
            query: { name: SourceExt.closestKey },
        }),
    });

    return result;
});

/**
 * page queries
 */
Vue.events.on('essentialsDynamicOptions', ({ result = [] }) => {
    const { Schema } = yootheme.builder.helpers;

    for (const pageQuery of SourceExt.getPageQueries()) {
        const query = { name: pageQuery.name };
        const source = Schema.findField(pageQuery.name);

        result.push({
            group: 'Page',
            name: `page.${pageQuery.name}`,
            title: source?.metadata.label,
            source: () => source,
            match: ({ prop }) => prop?.query?.name === pageQuery.name,
            resolve: ({ name }) => ({ name, query }),
        });
    }

    return result;
});

/**
 * global sources
 */
Vue.events.on('essentialsDynamicOptions', ({ result = [] }) => {
    const { Schema } = yootheme.builder.helpers;

    for (const globalSource of SourceExt.globalSources) {
        const query = { name: globalSource.name };
        const source = Schema.findField(globalSource.name);

        result.push({
            group: 'Global',
            name: `global.${globalSource.name}`,
            title: source?.metadata.label,
            source: () => source,
            match: ({ prop }) => prop?.query?.name === globalSource.name,
            resolve: ({ name }) => ({ name, query }),
        });
    }

    return result;
});

/**
 * custom query
 */
Vue.events.on(
    'essentialsDynamicOptions',
    ({ result = [] }) => {
        const { Schema } = yootheme.builder.helpers;

        result.push({
            group: '',
            name: 'query',
            title: 'Custom Query',
            component: DynamicCustomQuery,
            source: ({ prop }) => {
                return Schema.findField(prop?.query?.name || '');
            },
            match: ({ prop }) => {
                return Schema.findField(prop?.query?.name || '');
            },
            resolve: ({ name, query }) => ({ name, query }),
        });
    },
    -50
);
