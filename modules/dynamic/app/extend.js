/* Essentials YOOtheme Pro 2.1.3 build 1124.1125; ZOOlanders https://www.zoolanders.com; Copyright (C) Joolanders, SL; http://www.gnu.org/licenses/gpl.html GNU/GPL */

import yootheme from 'yootheme';
import essentials from 'essentials';
import { DynamicField } from '@essentials/core/source';
import { flattenChildren } from '@essentials/core/util';

yootheme.hooks.before('app.init', ({ extend }) => {
    extend({
        events: {
            prepareFields: {
                handler({ origin: { builder, node } }, fields) {
                    if (!builder || !node) {
                        return;
                    }

                    for (const field of fields) {
                        if (!field.source) {
                            continue;
                        }

                        const prop = essentials.SourceExtended.getProp(node, field.name);

                        field.buttons = field.buttons || [];

                        // filter out other dynamic buttons
                        field.buttons = field.buttons.filter((btn) => btn.action !== 'pickSource');
                        field.buttons = field.buttons.filter(
                            (btn) => btn.action !== 'essentialsPickSource'
                        );

                        // replace with essentials dynamic button
                        field.buttons = field.buttons.concat([
                            {
                                label: this.$t('Dynamic'),
                                action: 'essentialsPickSource',
                                show: () => !prop?.composed,
                            },
                        ]);

                        if (prop) {
                            field.component = DynamicField;
                        }
                    }
                },
                priority: -5, // execute latest
            },

            evaluateExpression(e, expression, values) {
                const { builder, node } = e.origin;

                if (builder && node?.source_extended?.props) {
                    e.params[1] = { ...values, ...node.source_extended.props };
                }
            },
        },
    });
});

// override Source functions
yootheme.hooks.after('app.init', () => {
    const { Source } = yootheme.builder.helpers;
    const { SourceExtended, SourceDynamic } = essentials;

    // override getQuery
    const getQueryFn = Source.getQuery.bind(Source);
    Source.getQuery = function (node) {
        const query = getQueryFn(node);

        // if global query
        if (query?.startsWith(SourceExtended.globalQueryKey(''))) {
            const globalQueryId = query.replace(SourceExtended.globalQueryKey(''), '');

            return SourceDynamic.getGlobalQuery(globalQueryId)?.source?.query?.name || query;
        }

        return query;
    };

    // override hasSource
    const hasSourceFn = Source.hasSource.bind(Source);
    Source.hasSource = function (node, ...args) {
        const result = hasSourceFn(node, ...args);

        return result || hasSourcedFields(node);
    };

    // override hasInvalidSource
    const hasInvalidSourceFn = Source.hasInvalidSource.bind(Source);
    Source.hasInvalidSource = function (node, ...args) {
        let result = hasInvalidSourceFn(node, ...args);

        // node has source but is the props doing the mapping
        if (result === 'empty-props' && hasInheritingProps(node)) {
            return false;
        }

        // props are inheriting, checking if inheritable node exists
        if (result && hasInheritingProps(node)) {
            return !SourceExtended.getClosestInheritableNode(node);
        }

        if (hasSourcedFields(node)) {
            const props = node?.source_extended?.props || {};
            return validateProps(props, ...args);
        }

        return result;
    };

    function validateProps(props, ...args) {
        return Object.keys(props).some((key) => {
            const prop = props[key];

            if (!prop?.query?.name) {
                return false;
            }

            if (prop.query.name === SourceExtended.closestKey) {
                return false;
            }

            // emulate node to validate query
            const n = {
                type: 'mocked',
                source: {
                    props: {
                        [key]: prop,
                    },
                    query: prop.query,
                },
            };

            return hasInvalidSourceFn(n, ...args);
        });
    }

    function hasSourcedFields(node) {
        const props = node?.source_extended?.props || {};

        return Object.keys(props).some((key) => {
            const prop = props[key];
            return prop?.query?.name || prop?.composed;
        });
    }

    function hasInheritingProps(node) {
        const nodes = [node, ...flattenChildren(node)];

        return nodes.some((child) => {
            const props = child?.source_extended?.props || {};
            return Object.keys(props).some(
                (key) => props[key]?.query?.name === SourceExtended.closestKey
            );
        });
    }
});
