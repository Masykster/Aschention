<script setup>
import { useEditor, EditorContent } from '@tiptap/vue-3'
import StarterKit from '@tiptap/starter-kit'
import { TextAlign } from '@tiptap/extension-text-align'
import { Color } from '@tiptap/extension-color'
import { TextStyle } from '@tiptap/extension-text-style'
import { Image } from '@tiptap/extension-image'
import { Table } from '@tiptap/extension-table'
import { TableRow } from '@tiptap/extension-table-row'
import { TableHeader } from '@tiptap/extension-table-header'
import { TableCell } from '@tiptap/extension-table-cell'
import { Link } from '@tiptap/extension-link'
import { TaskList } from '@tiptap/extension-task-list'
import { TaskItem } from '@tiptap/extension-task-item'
import { Placeholder } from '@tiptap/extension-placeholder'
import { watch, onBeforeUnmount, ref } from 'vue'

const props = defineProps({
  modelValue: {
    type: String,
    default: '',
  },
  placeholder: {
    type: String,
    default: 'Write something...',
  },
  readonly: {
    type: Boolean,
    default: false,
  }
})

const emit = defineEmits(['update:modelValue'])

const editor = useEditor({
  content: props.modelValue,
  editable: !props.readonly,
  extensions: [
    StarterKit,
    TextStyle,
    Color,
    Image,
    Table.configure({ resizable: true }),
    TableRow,
    TableHeader,
    TableCell,
    Link.configure({ openOnClick: false }),
    TaskList,
    TaskItem.configure({ nested: true }),
    TextAlign.configure({ types: ['heading', 'paragraph'] }),
    Placeholder.configure({ placeholder: props.placeholder }),
  ],
  onUpdate: () => {
    emit('update:modelValue', editor.value.getHTML())
  },
})

watch(() => props.modelValue, (value) => {
  const isSame = editor.value.getHTML() === value
  if (isSame) return
  editor.value.commands.setContent(value, false)
})

watch(() => props.readonly, (value) => {
  editor.value.setEditable(!value)
})

onBeforeUnmount(() => {
  editor.value.destroy()
})

const addImage = () => {
  const url = window.prompt('Image URL')
  if (url) {
    editor.value.chain().focus().setImage({ src: url }).run()
  }
}

const setLink = () => {
  const previousUrl = editor.value.getAttributes('link').href
  const url = window.prompt('URL', previousUrl)
  
  // cancelled
  if (url === null) return
  
  // empty
  if (url === '') {
    editor.value.chain().focus().extendMarkRange('link').unsetLink().run()
    return
  }
  
  // update link
  editor.value.chain().focus().extendMarkRange('link').setLink({ href: url }).run()
}

const insertTable = () => {
  editor.value.chain().focus().insertTable({ rows: 3, cols: 3, withHeaderRow: true }).run()
}
</script>

<template>
  <div class="border border-gray-300 rounded-md overflow-hidden bg-white shadow-sm flex flex-col">
    <!-- Toolbar -->
    <div v-if="editor && !readonly" class="bg-gray-50 border-b border-gray-200 flex items-center p-1 space-x-1 overflow-x-auto">
      
      <button type="button" @click="editor.chain().focus().toggleHeading({ level: 1 }).run()" :class="[editor.isActive('heading', { level: 1 }) ? 'bg-gray-200 text-gray-900' : 'text-gray-600 hover:bg-gray-200 hover:text-gray-900', 'p-1.5 rounded min-w-[32px] text-sm font-bold']" title="Heading 1">
        H1
      </button>
      
      <button type="button" @click="editor.chain().focus().setParagraph().run()" :class="[editor.isActive('paragraph') ? 'bg-gray-200 text-gray-900' : 'text-gray-600 hover:bg-gray-200 hover:text-gray-900', 'p-1.5 rounded min-w-[32px] text-sm font-bold']" title="Paragraph">
        T
      </button>

      <div class="w-px h-4 bg-gray-300 mx-1"></div>
      
      <button type="button" @click="editor.chain().focus().toggleBold().run()" :class="[editor.isActive('bold') ? 'bg-gray-200 text-gray-900' : 'text-gray-600 hover:bg-gray-200 hover:text-gray-900', 'p-1.5 rounded min-w-[32px] text-sm font-bold']" title="Bold">
        B
      </button>
      
      <button type="button" @click="editor.chain().focus().toggleItalic().run()" :class="[editor.isActive('italic') ? 'bg-gray-200 text-gray-900' : 'text-gray-600 hover:bg-gray-200 hover:text-gray-900', 'p-1.5 rounded min-w-[32px] text-sm italic font-serif']" title="Italic">
        I
      </button>

      <div class="w-px h-4 bg-gray-300 mx-1"></div>

      <button type="button" @click="editor.chain().focus().toggleBulletList().run()" :class="[editor.isActive('bulletList') ? 'bg-gray-200 text-gray-900' : 'text-gray-600 hover:bg-gray-200 hover:text-gray-900', 'p-1.5 rounded min-w-[32px] text-sm']" title="Bullet List">
        ≡·
      </button>

      <button type="button" @click="editor.chain().focus().toggleOrderedList().run()" :class="[editor.isActive('orderedList') ? 'bg-gray-200 text-gray-900' : 'text-gray-600 hover:bg-gray-200 hover:text-gray-900', 'p-1.5 rounded min-w-[32px] text-sm font-mono']" title="Ordered List">
        1.
      </button>

      <button type="button" @click="editor.chain().focus().toggleTaskList().run()" :class="[editor.isActive('taskList') ? 'bg-gray-200 text-gray-900' : 'text-gray-600 hover:bg-gray-200 hover:text-gray-900', 'p-1.5 rounded min-w-[32px] text-sm']" title="Task List">
        ☑
      </button>

      <div class="w-px h-4 bg-gray-300 mx-1"></div>

      <button type="button" @click="editor.chain().focus().setTextAlign('left').run()" :class="[editor.isActive({ textAlign: 'left' }) ? 'bg-gray-200 text-gray-900' : 'text-gray-600 hover:bg-gray-200 hover:text-gray-900', 'p-1.5 rounded min-w-[32px] text-sm']" title="Align Left">
        ≡←
      </button>

      <button type="button" @click="editor.chain().focus().setTextAlign('center').run()" :class="[editor.isActive({ textAlign: 'center' }) ? 'bg-gray-200 text-gray-900' : 'text-gray-600 hover:bg-gray-200 hover:text-gray-900', 'p-1.5 rounded min-w-[32px] text-sm']" title="Align Center">
        ≡↔
      </button>

      <button type="button" @click="editor.chain().focus().setTextAlign('right').run()" :class="[editor.isActive({ textAlign: 'right' }) ? 'bg-gray-200 text-gray-900' : 'text-gray-600 hover:bg-gray-200 hover:text-gray-900', 'p-1.5 rounded min-w-[32px] text-sm']" title="Align Right">
        ≡→
      </button>

      <div class="w-px h-4 bg-gray-300 mx-1"></div>

      <input 
        type="color" 
        @input="editor.chain().focus().setColor($event.target.value).run()" 
        :value="editor.getAttributes('textStyle').color || '#000000'"
        class="w-8 h-8 rounded cursor-pointer border-0 p-0 m-0"
        title="Text Color"
      />

      <div class="w-px h-4 bg-gray-300 mx-1"></div>

      <button type="button" @click="addImage" class="text-gray-600 hover:bg-gray-200 hover:text-gray-900 p-1.5 rounded min-w-[32px] text-sm" title="Image">
        🖼
      </button>

      <button type="button" @click="insertTable" class="text-gray-600 hover:bg-gray-200 hover:text-gray-900 p-1.5 rounded min-w-[32px] text-sm" title="Table">
        ⊟
      </button>

      <button type="button" @click="editor.chain().focus().setHorizontalRule().run()" class="text-gray-600 hover:bg-gray-200 hover:text-gray-900 p-1.5 rounded min-w-[32px] text-sm" title="Horizontal Rule">
        —
      </button>

      <button type="button" @click="setLink" :class="[editor.isActive('link') ? 'bg-gray-200 text-gray-900' : 'text-gray-600 hover:bg-gray-200 hover:text-gray-900', 'p-1.5 rounded min-w-[32px] text-sm']" title="Link">
        ⛓
      </button>

      <button type="button" @click="editor.chain().focus().toggleBlockquote().run()" :class="[editor.isActive('blockquote') ? 'bg-gray-200 text-gray-900' : 'text-gray-600 hover:bg-gray-200 hover:text-gray-900', 'p-1.5 rounded min-w-[32px] text-sm font-serif']" title="Blockquote">
        "
      </button>

      <button type="button" @click="editor.chain().focus().toggleCodeBlock().run()" :class="[editor.isActive('codeBlock') ? 'bg-gray-200 text-gray-900' : 'text-gray-600 hover:bg-gray-200 hover:text-gray-900', 'p-1.5 rounded min-w-[32px] text-sm font-mono']" title="Code Block">
        &lt;&gt;
      </button>
    </div>

    <!-- Editor Area -->
    <EditorContent 
      :editor="editor" 
      class="prose prose-sm max-w-none p-4 flex-1 min-h-[200px] outline-none" 
    />
  </div>
</template>

<style>
/* Tiptap styles */
.ProseMirror {
  outline: none !important;
  min-height: 200px;
}

.ProseMirror p.is-editor-empty:first-child::before {
  color: #adb5bd;
  content: attr(data-placeholder);
  float: left;
  height: 0;
  pointer-events: none;
}

.ProseMirror table {
  border-collapse: collapse;
  table-layout: fixed;
  width: 100%;
  margin: 0;
  overflow: hidden;
}

.ProseMirror table td,
.ProseMirror table th {
  min-width: 1em;
  border: 1px solid #e5e7eb;
  padding: 3px 5px;
  vertical-align: top;
  box-sizing: border-box;
  position: relative;
}

.ProseMirror table th {
  font-weight: bold;
  text-align: left;
  background-color: #f9fafb;
}

.ProseMirror ul[data-type="taskList"] {
  list-style: none;
  padding: 0;
}

.ProseMirror ul[data-type="taskList"] li {
  display: flex;
  align-items: center;
}

.ProseMirror ul[data-type="taskList"] li > label {
  flex: 0 0 auto;
  margin-right: 0.5rem;
  user-select: none;
}

.ProseMirror ul[data-type="taskList"] li > div {
  flex: 1 1 auto;
}
</style>
