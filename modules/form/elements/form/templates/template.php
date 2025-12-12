<?php
/**
 * @package   Essentials YOOtheme Pro 2.1.3 build 1124.1125
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

$config = [
    'html5validation' => $node->form->config['html5validation'] ?? null,
    'reset_after_submit' => $node->form->config['reset_after_submit'] ?? true,
    'errors_display' => (object) array_filter([
        'modal' => $node->form->config['errors_display_modal'] ?? false,
        'modal_content' => $node->form->config['errors_display_modal_content'] ?? false,
        'modal_center' => $node->form->config['errors_display_modal_center'] ?? false,
    ]),
];

$form = $this->el('form', [
    'id' => $node->form->domId,

    'name' => $node->form->domName,

    'action' => $node->form->action,

    'method' => $node->form->method,

    'validate-action' => $node->form->validateAction,

    'data-uk-yooessentials-form' => json_encode(compact('config')),

    'data-uk-yooessentials-form-id' => $node->id,

    'novalidate' => true,

    'class' => ['uk-form', $node->form->domClass],

    // disable email cloaking (joomla)
    'data-emailcloak' => '{emailcloak=off}',
]);

$errors = $this->el(
    'div',
    [
        'class' => ['uk-text-danger', 'uk-text-small'],
        'data-yooessentials-form-errors' => true,
    ],
    ''
);

$scripts = array_filter($node->form->hooks ?? []);
?>

<?= $form($props, array_filter($attrs)) ?>
    <?= $builder->render($children) ?>
    <input type="hidden" name="formid" value="<?= $node->id ?>"/>
    <?= $node->form->csrf ?>
    <?= $errors() ?>
<?= $form->end() ?>

<?php if ($scripts): ?>
<script type="text/javascript">
    var form = UIkit.util.$('[data-uk-yooessentials-form-id="<?php echo $node->id; ?>"]');

    <?php if ($scripts['onsubmit'] ?? false): ?>
    UIkit.util.on(form, 'form:submit', function (event) {
        var form = event.target;

        <?= $scripts['onsubmit'] ?>

    });
    <?php endif; ?>

    <?php if ($scripts['onsubmitted'] ?? false): ?>
    UIkit.util.on(form, 'form:submitted', function (event, ctx) {
        var data = ctx.data;
        var response = ctx.response;
        var form = event.target;

        <?= $scripts['onsubmitted'] ?>

    });
    <?php endif; ?>

    <?php if ($scripts['onvalidationerror'] ?? false): ?>
    UIkit.util.on(form, 'form:validation-error', function (event, ctx) {
        var data = ctx.data;
        var form = event.target;

        <?= $scripts['onvalidationerror'] ?>

    });
    <?php endif; ?>

    <?php if ($scripts['onsubmissionerror'] ?? false): ?>
    UIkit.util.on(form, 'form:submission-error', function (event, ctx) {
        var data = ctx.data;
        var error = ctx.error;
        var errors = ctx.errors;
        var validation = ctx.validation;
        var form = event.target;

        <?= $scripts['onsubmissionerror'] ?>

    });
    <?php endif; ?>
</script>
<?php endif; ?>
