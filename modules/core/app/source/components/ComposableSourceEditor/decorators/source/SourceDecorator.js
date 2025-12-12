/* Essentials YOOtheme Pro 2.1.3 build 1124.1125; ZOOlanders https://www.zoolanders.com; Copyright (C) Joolanders, SL; http://www.gnu.org/licenses/gpl.html GNU/GPL */

import Vue from 'vue';
import { uuid } from '../util';
import { deepCopy } from '../../../../../util';
import { $, addClass, closest, on } from 'uikit-util';
import { EditorState } from '@codemirror/state';
import WidgetType from '../WidgetType';
import SourceWidgetDropdown from './SourceWidgetDropdown.vue';
import { composed } from '../state';
import { Decoration, EditorView, MatchDecorator, ViewPlugin } from '@codemirror/view';
import SourceWidgetComponent from './SourceWidget.vue';

let activeWidget;
const widgets = {};
const removedWidgetsData = {};

const regexp = /\{\{ sources\.(\w{4}) \}\}/g;

class SourceWidget extends WidgetType {
    constructor({ id, range }) {
        super({ range });

        this.id = id;
        this.type = 'source';
        this.literal = `{{ sources.${id} }}`;

        widgets[this.id] = this;
    }
    toDOM(view) {
        const wrap = this.createWrapperDom(view);
        const { vm, sources } = view.state.field(composed);

        addClass(wrap, 'uk-button-default');

        this.vm = new Vue({
            parent: vm,
            el: wrap.appendChild($('<span/>')),
            extends: SourceWidgetComponent,
            propsData: { value: sources[this.id] },
        });

        return (this.dom = wrap);
    }
    showdrop() {
        const { vm, sources } = this.view.state.field(composed);

        this.drop = vm.$dropdown(SourceWidgetDropdown, {
            values: sources[this.id],
        });

        const off = on(this.drop.$el, 'hide', () => {
            if (activeWidget === this) {
                this.blur();
                activeWidget = null;
            }

            off();
        });

        const target = vm.$el;

        this.drop.show(target, {
            classes: 'yo-dropdown',
            boundaryX: closest(target, '.yo-sidebar-fields > *') || target,
        });
    }
    focus() {
        super.focus();
        this.showdrop();

        activeWidget = this;
    }
    remove() {
        this.view.dispatch({
            changes: { ...this.range, insert: '' },
            selection: { anchor: this.range.from },
        });

        this.view.focus();
    }
    destroy() {
        super.destroy();
        this.drop?.$destroy();
        this.vm.$destroy();

        delete widgets[this.id];
    }
}

const SourceMatcher = new MatchDecorator({
    regexp,
    decoration: (match, view, pos) =>
        Decoration.replace({
            widget: new SourceWidget({
                id: match[1],
                range: {
                    from: pos,
                    to: pos + match[0].length,
                },
            }),
        }),
});

const handleDuplicates = EditorState.transactionFilter.of((tr) => {
    const { sources } = tr.state.field(composed);

    const inputPaste = tr.annotations.find((e) => e.value === 'input.paste');

    if (inputPaste) {
        const doc = tr.newDoc.toString();
        const duplicates = getDuplicates(matchAll(doc, regexp));

        const changes = [];

        duplicates.forEach((id) => {
            const regexp = new RegExp(`{{ sources.${id} }}`);
            const match = doc.match(regexp);
            const newId = uuid();

            sources[newId] = deepCopy(sources[id]);

            // replace id
            changes.push({
                from: match.index,
                to: match.index + match[0].length,
                insert: `{{ sources.${newId} }}`,
            });
        });

        if (changes) {
            return [tr, { changes }];
        }
    }

    return [tr];
});

const handleDeletions = EditorState.transactionExtender.of((tr) => {
    if (!tr.docChanged) {
        return [tr];
    }

    const { sources } = tr.state.field(composed);
    const widgets = matchAll(tr.startState.doc.toString(), regexp);
    const newWidgets = matchAll(tr.newDoc.toString(), regexp);

    const removed = widgets.filter((x) => newWidgets.indexOf(x) === -1);
    const added = newWidgets.filter((x) => widgets.indexOf(x) === -1);

    if (removed?.length) {
        removed.forEach((id) => {
            removedWidgetsData[id] = sources[id];
            delete sources[id];
        });
    }

    if (added?.length) {
        added.forEach((id) => {
            sources[id] = sources[id] || removedWidgetsData[id] || {};
        });
    }

    return [tr];
});

export default ViewPlugin.fromClass(
    class {
        decorations;
        constructor(view) {
            this.decorations = SourceMatcher.createDeco(view);
        }
        update(update) {
            this.decorations = SourceMatcher.updateDeco(update, this.decorations);
        }
    },
    {
        decorations: (v) => v.decorations,
        provide: (plugin) => [
            EditorView.atomicRanges.of((view) => {
                return view.plugin(plugin)?.decorations || Decoration.none;
            }),
            handleDeletions,
            handleDuplicates,
        ],
    }
);

function matchAll(doc, regexp) {
    let match;
    const matches = [];

    while ((match = regexp.exec(doc)) !== null) {
        matches.push(match[1]);
    }

    return matches;
}

function getDuplicates(array) {
    return array.filter((item, index, self) => self.indexOf(item) !== index);
}
