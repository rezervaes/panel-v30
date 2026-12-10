import { Editor } from '@tiptap/core';
import StarterKit from '@tiptap/starter-kit';

const instances = new WeakMap();

const initializeTextEditor = (container) => {
  if (instances.has(container)) return;

  const input = container.querySelector('[data-text-editor-input]');
  const field = container.querySelector('[data-text-editor-field]');
  const shell = container.querySelector('[data-text-editor-shell]');
  const toolbar = container.querySelector('[data-text-editor-toolbar]');
  const error = container.querySelector('[data-form-error]');
  const buttons = [...toolbar.querySelectorAll('[data-text-editor-action]')];
  const disabled = input.matches(':disabled');
  let clientInvalid = false;

  const editor = new Editor({
    element: field,
    editable: !disabled && !input.readOnly,
    content: input.value,
    extensions: [StarterKit.configure({
      blockquote: false,
      bulletList: false,
      code: false,
      codeBlock: false,
      heading: false,
      horizontalRule: false,
      link: false,
      listItem: false,
      listKeymap: false,
      orderedList: false,
      strike: false,
      underline: false,
    })],
    editorProps: {
      attributes: {
        id: `${input.id}-editor`,
        class: `min-h-40 w-full outline-none ${field.dataset.editorClass}`,
        role: 'textbox',
        tabindex: disabled ? '-1' : '0',
        'data-form-control': '',
        'data-placeholder': input.placeholder,
        'aria-label': input.getAttribute('aria-label') || input.name || 'Editor de texto',
        ...(input.hasAttribute('aria-labelledby') ? { 'aria-labelledby': input.getAttribute('aria-labelledby') } : {}),
        'aria-describedby': input.getAttribute('aria-describedby'),
        'aria-multiline': 'true',
        'aria-required': String(input.required),
        'aria-readonly': String(input.readOnly),
        'aria-disabled': String(disabled),
      },
    },
  });

  const syncValue = (notify = false) => {
    const empty = !editor.getText().trim();
    input.value = empty ? '' : editor.getHTML();
    editor.view.dom.dataset.empty = String(empty);
    if (clientInvalid && input.validity.valid) {
      clientInvalid = false;
      shell.removeAttribute('aria-invalid');
      editor.view.dom.removeAttribute('aria-invalid');
      error.textContent = '';
      error.classList.add('hidden');
      error.setAttribute('aria-hidden', 'true');
    }
    if (notify) input.dispatchEvent(new Event('input', { bubbles: true }));
  };

  const syncToolbar = () => {
    buttons.forEach((button) => {
      button.disabled = !editor.isEditable;
      button.setAttribute('aria-pressed', String(editor.isActive(button.dataset.textEditorAction)));
    });
  };

  const focusEditor = () => {
    if (!disabled) editor.view.focus();
  };

  buttons.forEach((button) => {
    // Keep the text selection when a toolbar button is clicked.
    button.addEventListener('mousedown', (event) => event.preventDefault());
    button.addEventListener('click', () => {
      if (button.dataset.textEditorAction === 'bold') editor.chain().focus().toggleBold().run();
      if (button.dataset.textEditorAction === 'italic') editor.chain().focus().toggleItalic().run();
    });
  });

  editor.on('update', () => syncValue(true));
  editor.on('transaction', syncToolbar);
  editor.on('blur', () => input.dispatchEvent(new Event('change', { bubbles: true })));
  shell.addEventListener('focus', focusEditor);
  input.addEventListener('focus', focusEditor);
  input.addEventListener('invalid', (event) => {
    event.preventDefault();
    clientInvalid = true;
    shell.setAttribute('aria-invalid', 'true');
    editor.view.dom.setAttribute('aria-invalid', 'true');
    error.textContent = input.validationMessage;
    error.classList.remove('hidden');
    error.setAttribute('aria-hidden', 'false');
    focusEditor();
  });
  input.addEventListener('change', () => {
    if (input.value === (editor.getText().trim() ? editor.getHTML() : '')) return;
    editor.commands.setContent(input.value, { emitUpdate: false });
    syncValue();
  });

  input.form?.addEventListener('reset', (event) => {
    // Native controls restore their default values after the reset event.
    window.setTimeout(() => {
      if (event.defaultPrevented) return;
      editor.commands.setContent(input.value, { emitUpdate: false });
      syncValue();
    }, 0);
  });

  input.classList.add('sr-only');
  input.classList.remove('block', 'min-h-40', 'w-full');
  input.tabIndex = -1;
  input.setAttribute('aria-hidden', 'true');
  if (input.hasAttribute('aria-invalid')) {
    editor.view.dom.setAttribute('aria-invalid', 'true');
    input.removeAttribute('aria-invalid');
  }
  field.hidden = false;
  toolbar.hidden = false;
  instances.set(container, editor);
  syncValue();
  syncToolbar();
};

export default function initTextEditors(scope = document) {
  if (scope.matches?.('[data-text-editor]')) initializeTextEditor(scope);
  scope.querySelectorAll('[data-text-editor]').forEach(initializeTextEditor);
}
