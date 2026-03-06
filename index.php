<?php
require_once __DIR__ . '/markdown.php';

// CSS endpoint for theme caching (must be before any HTML output)
if (isset($_GET['css']) && in_array($_GET['css'], ['github','dark','docs','minimal'])) {
    header('Content-Type: text/css; charset=utf-8');
    header('Cache-Control: public, max-age=86400');
    echo getThemeCSS($_GET['css']);
    exit;
}

// AJAX: preview
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'preview') {
    header('Content-Type: text/html; charset=utf-8');
    echo convertMarkdown($_POST['markdown'] ?? '');
    exit;
}

// AJAX/form: export
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'export') {
    header('Content-Type: text/html; charset=utf-8');
    header('Content-Disposition: attachment; filename="exported.html"');
    echo buildExportHTML($_POST['markdown'] ?? '', $_POST['theme'] ?? 'github');
    exit;
}

$validThemes  = ['github', 'dark', 'docs', 'minimal'];
$defaultTheme = (isset($_COOKIE['md_theme']) && in_array($_COOKIE['md_theme'], $validThemes))
    ? $_COOKIE['md_theme'] : 'github';
$themeLabels  = ['github' => 'GitHub', 'dark' => '暗色', 'docs' => '文档', 'minimal' => '简约'];
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>MD → HTML 转换器</title>
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
html,body{height:100%}
body{
  font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Helvetica,Arial,sans-serif;
  background:#12131a;color:#c0caf5;
  display:flex;flex-direction:column;overflow:hidden;height:100vh
}

/* ── Toolbar ── */
.toolbar{
  background:#1a1b26;border-bottom:1px solid #2a2c3e;
  padding:0 16px;height:52px;
  display:flex;align-items:center;gap:12px;flex-shrink:0
}
.brand{font-weight:800;font-size:17px;letter-spacing:-.02em;color:#7aa2f7;white-space:nowrap;user-select:none}
.brand em{color:#565f89;font-style:normal}
.sep{width:1px;height:22px;background:#2a2c3e;flex-shrink:0}
.slabel{font-size:11px;font-weight:600;color:#565f89;text-transform:uppercase;letter-spacing:.07em;white-space:nowrap}
.theme-switcher{display:flex;gap:5px}
.tbtn{
  padding:4px 11px;border-radius:16px;
  border:1px solid rgba(122,162,247,.3);background:rgba(122,162,247,.08);
  color:#c0caf5;font-size:12px;font-weight:500;cursor:pointer;transition:all .18s;opacity:.65
}
.tbtn:hover{opacity:1;border-color:#7aa2f7}
.tbtn.active{background:rgba(122,162,247,.25);border-color:#7aa2f7;color:#7aa2f7;opacity:1;font-weight:700}
.actions{margin-left:auto;display:flex;gap:8px}
.btn{
  padding:6px 14px;border-radius:6px;
  border:1px solid rgba(122,162,247,.3);background:rgba(122,162,247,.08);
  color:#c0caf5;font-size:12.5px;font-weight:500;cursor:pointer;transition:all .18s;
  display:flex;align-items:center;gap:5px;white-space:nowrap
}
.btn:hover{border-color:#7aa2f7;color:#7aa2f7;background:rgba(122,162,247,.18)}
.btn.primary{background:#7aa2f7;border-color:#7aa2f7;color:#1a1b26;font-weight:700}
.btn.primary:hover{background:#89b4fa;border-color:#89b4fa}

/* ── Main layout ── */
.main{display:flex;flex:1;overflow:hidden}
.pane{flex:1;display:flex;flex-direction:column;overflow:hidden;min-width:180px}
.pane-hd{
  background:#1a1b26;border-bottom:1px solid #2a2c3e;
  padding:6px 16px;font-size:11px;font-weight:600;
  color:#565f89;letter-spacing:.06em;text-transform:uppercase;
  flex-shrink:0;display:flex;align-items:center;justify-content:space-between
}
.stat{font-size:10.5px;font-weight:400;text-transform:none;letter-spacing:0;opacity:.65}

/* Drag handle */
.split-handle{
  width:4px;background:#2a2c3e;cursor:col-resize;flex-shrink:0;transition:background .15s
}
.split-handle:hover,.split-handle.dragging{background:#7aa2f7}

/* Editor */
#editor{
  flex:1;width:100%;border:none;outline:none;resize:none;
  background:#1e2030;color:#c0caf5;
  font-family:"JetBrains Mono","Cascadia Code","Fira Code",Consolas,monospace;
  font-size:13.5px;line-height:1.75;padding:18px 22px;
  tab-size:4;overflow-y:auto;caret-color:#7aa2f7
}
#editor::placeholder{color:rgba(192,202,245,.2)}
#editor::-webkit-scrollbar{width:5px}
#editor::-webkit-scrollbar-track{background:transparent}
#editor::-webkit-scrollbar-thumb{background:#2a2c3e;border-radius:3px}

/* Preview */
.preview-wrap{flex:1;overflow-y:auto}
.preview-wrap::-webkit-scrollbar{width:5px}
.preview-wrap::-webkit-scrollbar-track{background:#f0f0f0}
.preview-wrap::-webkit-scrollbar-thumb{background:#ccc;border-radius:3px}
#preview{padding:28px 36px;min-height:100%}
#preview .task-item{list-style:none}
#preview .task-item input{margin-right:6px;accent-color:#7aa2f7}

/* Preview background per theme */
.preview-wrap.t-github,.preview-wrap.t-minimal{background:#fff}
.preview-wrap.t-dark{background:#0d1117}
.preview-wrap.t-docs{background:#fafaf8}

/* Status bar */
.statusbar{
  height:22px;background:#0f1014;border-top:1px solid #1a1b26;
  display:flex;align-items:center;padding:0 16px;gap:20px;flex-shrink:0
}
.sitem{font-size:10.5px;color:#565f89}
.sitem strong{color:#c0caf5}

/* Toast */
#toast{
  position:fixed;bottom:32px;left:50%;transform:translateX(-50%) translateY(10px);
  background:#7aa2f7;color:#1a1b26;
  padding:8px 22px;border-radius:20px;font-size:13px;font-weight:600;
  opacity:0;transition:opacity .25s,transform .25s;pointer-events:none;z-index:999
}
#toast.show{opacity:1;transform:translateX(-50%) translateY(0)}

/* Responsive */
@media(max-width:720px){
  .main{flex-direction:column}
  .split-handle{display:none}
  .pane{flex:none;height:50%}
  .actions .btn-label{display:none}
}
</style>
</head>
<body>

<div class="toolbar">
  <div class="brand">MD<em> → </em>HTML</div>
  <div class="sep"></div>
  <span class="slabel">主题</span>
  <div class="theme-switcher">
    <?php foreach ($themeLabels as $key => $label): ?>
    <button class="tbtn<?= $defaultTheme === $key ? ' active' : '' ?>" data-theme="<?= $key ?>"><?= $label ?></button>
    <?php endforeach; ?>
  </div>
  <div class="actions">
    <button class="btn" id="btn-clear">🗑 <span class="btn-label">清空</span></button>
    <button class="btn" id="btn-copy">📋 <span class="btn-label">复制 HTML</span></button>
    <button class="btn primary" id="btn-export">⬇ <span class="btn-label">导出 HTML</span></button>
  </div>
</div>

<div class="main">
  <div class="pane" id="editor-pane">
    <div class="pane-hd">
      <span>✏️ Markdown 编辑</span>
      <span class="stat" id="stat-info">0 字符 · 0 行</span>
    </div>
    <textarea id="editor" spellcheck="false"
      placeholder="在此输入 Markdown，右侧实时预览...&#10;&#10;支持：标题、列表、代码块、表格、图片、粗体、斜体等"></textarea>
  </div>

  <div class="split-handle" id="split-handle"></div>

  <div class="pane" id="preview-pane">
    <div class="pane-hd">
      <span>👁 HTML 预览</span>
      <span class="stat" id="stat-html">0 标签</span>
    </div>
    <div class="preview-wrap t-<?= $defaultTheme ?>" id="preview-wrap">
      <div id="preview" class="md-body"></div>
    </div>
  </div>
</div>

<div class="statusbar">
  <span class="sitem">主题: <strong id="sb-theme"><?= $themeLabels[$defaultTheme] ?></strong></span>
  <span class="sitem">字符: <strong id="sb-chars">0</strong></span>
  <span class="sitem">行数: <strong id="sb-lines">0</strong></span>
  <span class="sitem">单词: <strong id="sb-words">0</strong></span>
</div>

<div id="toast"></div>

<!-- Hidden export form -->
<form id="export-form" method="POST" action="" style="display:none">
  <input type="hidden" name="action" value="export">
  <input type="hidden" name="theme" id="export-theme" value="<?= $defaultTheme ?>">
  <textarea name="markdown" id="export-md"></textarea>
</form>

<style id="theme-style"><?= getThemeCSS($defaultTheme) ?></style>

<script>
(function() {
  'use strict';

  const editor       = document.getElementById('editor');
  const preview      = document.getElementById('preview');
  const previewWrap  = document.getElementById('preview-wrap');
  const themeStyle   = document.getElementById('theme-style');
  const statInfo     = document.getElementById('stat-info');
  const statHtml     = document.getElementById('stat-html');
  const sbChars      = document.getElementById('sb-chars');
  const sbLines      = document.getElementById('sb-lines');
  const sbWords      = document.getElementById('sb-words');
  const sbTheme      = document.getElementById('sb-theme');
  const toast        = document.getElementById('toast');
  const splitHandle  = document.getElementById('split-handle');
  const editorPane   = document.getElementById('editor-pane');
  const previewPane  = document.getElementById('preview-pane');
  const exportForm   = document.getElementById('export-form');
  const exportTheme  = document.getElementById('export-theme');
  const exportMd     = document.getElementById('export-md');

  let currentTheme = '<?= $defaultTheme ?>';
  let previewTimeout = null;
  let previewXhr = null;

  // ── Theme CSS cache ──────────────────────────────────────────────
  const cssCache = { '<?= $defaultTheme ?>': <?= json_encode(getThemeCSS($defaultTheme)) ?> };

  const themeLabels = {
    github:  'GitHub',
    dark:    '暗色',
    docs:    '文档',
    minimal: '简约'
  };

  function applyTheme(theme) {
    if (currentTheme === theme && cssCache[theme]) {
      // re-apply class changes only
      refreshPreviewClass(theme);
      return;
    }
    currentTheme = theme;
    exportTheme.value = theme;
    document.cookie = 'md_theme=' + theme + ';path=/;max-age=31536000';
    sbTheme.textContent = themeLabels[theme] || theme;

    // Update active button
    document.querySelectorAll('.tbtn').forEach(b => {
      b.classList.toggle('active', b.dataset.theme === theme);
    });

    refreshPreviewClass(theme);

    // Load CSS from server if not cached
    if (cssCache[theme]) {
      themeStyle.textContent = cssCache[theme];
    } else {
      fetch('?css=' + theme).then(r => r.text()).then(css => {
        cssCache[theme] = css;
        themeStyle.textContent = css;
      });
    }
  }

  function refreshPreviewClass(theme) {
    previewWrap.className = 'preview-wrap t-' + theme;
  }

  // ── Stats ────────────────────────────────────────────────────────
  function updateStats() {
    const val   = editor.value;
    const chars = val.length;
    const lines = val === '' ? 0 : val.split('\n').length;
    const words = val.trim() === '' ? 0 : val.trim().split(/\s+/).length;
    statInfo.textContent = chars + ' 字符 · ' + lines + ' 行';
    sbChars.textContent  = chars;
    sbLines.textContent  = lines;
    sbWords.textContent  = words;
  }

  // ── Preview (AJAX) ───────────────────────────────────────────────
  function schedulePreview() {
    clearTimeout(previewTimeout);
    previewTimeout = setTimeout(doPreview, 300);
  }

  function doPreview() {
    if (previewXhr) { previewXhr.abort(); previewXhr = null; }
    const md = editor.value;
    if (md.trim() === '') { preview.innerHTML = ''; statHtml.textContent = '0 标签'; return; }

    const fd = new FormData();
    fd.append('action', 'preview');
    fd.append('markdown', md);
    previewXhr = new XMLHttpRequest();
    previewXhr.open('POST', '');
    previewXhr.onload = function() {
      if (this.status === 200) {
        preview.innerHTML = this.responseText;
        const tagCount = (this.responseText.match(/<[a-z]/gi) || []).length;
        statHtml.textContent = tagCount + ' 标签';
      }
    };
    previewXhr.send(fd);
  }

  // ── Toolbar buttons ──────────────────────────────────────────────
  document.getElementById('btn-clear').addEventListener('click', function() {
    if (editor.value && !confirm('确认清空编辑器内容？')) return;
    editor.value = '';
    preview.innerHTML = '';
    updateStats();
    statHtml.textContent = '0 标签';
    editor.focus();
  });

  document.getElementById('btn-copy').addEventListener('click', function() {
    if (!preview.innerHTML.trim()) { showToast('预览为空，无 HTML 可复制'); return; }
    navigator.clipboard.writeText(preview.innerHTML).then(function() {
      showToast('HTML 已复制到剪贴板！');
    }).catch(function() {
      showToast('复制失败，请手动复制');
    });
  });

  document.getElementById('btn-export').addEventListener('click', function() {
    if (!editor.value.trim()) { showToast('内容为空，无法导出'); return; }
    exportMd.value     = editor.value;
    exportTheme.value  = currentTheme;
    exportForm.submit();
  });

  // Theme buttons
  document.querySelectorAll('.tbtn').forEach(function(btn) {
    btn.addEventListener('click', function() {
      applyTheme(this.dataset.theme);
    });
  });

  // ── Toast ────────────────────────────────────────────────────────
  let toastTimer;
  function showToast(msg) {
    toast.textContent = msg;
    toast.classList.add('show');
    clearTimeout(toastTimer);
    toastTimer = setTimeout(function() { toast.classList.remove('show'); }, 2200);
  }

  // ── Drag-to-resize ───────────────────────────────────────────────
  let dragging = false, startX, startLeftW;
  splitHandle.addEventListener('mousedown', function(e) {
    dragging  = true;
    startX    = e.clientX;
    startLeftW = editorPane.getBoundingClientRect().width;
    splitHandle.classList.add('dragging');
    document.body.style.userSelect = 'none';
    document.body.style.cursor     = 'col-resize';
  });
  document.addEventListener('mousemove', function(e) {
    if (!dragging) return;
    const total = editorPane.parentElement.getBoundingClientRect().width - splitHandle.offsetWidth;
    const newW  = Math.min(Math.max(startLeftW + (e.clientX - startX), 200), total - 200);
    editorPane.style.flex   = 'none';
    editorPane.style.width  = newW + 'px';
    previewPane.style.flex  = '1';
  });
  document.addEventListener('mouseup', function() {
    if (!dragging) return;
    dragging = false;
    splitHandle.classList.remove('dragging');
    document.body.style.userSelect = '';
    document.body.style.cursor     = '';
  });

  // ── Tab key support ──────────────────────────────────────────────
  editor.addEventListener('keydown', function(e) {
    if (e.key === 'Tab') {
      e.preventDefault();
      const s = this.selectionStart, en = this.selectionEnd;
      this.value = this.value.substring(0, s) + '    ' + this.value.substring(en);
      this.selectionStart = this.selectionEnd = s + 4;
    }
  });

  // ── Input handler ────────────────────────────────────────────────
  editor.addEventListener('input', function() {
    updateStats();
    schedulePreview();
  });

  // ── CSS endpoint for theme cache ─────────────────────────────────
  // (handled server-side: ?css=<theme>)

  // ── Init ─────────────────────────────────────────────────────────
  updateStats();

  // Load sample content
  const sample = `# Markdown 转 HTML 示例

欢迎使用 **MD → HTML 转换器**！在左侧编辑 Markdown，右侧将实时预览。

## 文字格式

- **粗体文字** 和 *斜体文字*
- ~~删除线~~ 和 \`行内代码\`
- ***粗体加斜体***

## 代码块

\`\`\`javascript
function greet(name) {
  console.log(\`Hello, \${name}!\`);
}
greet('World');
\`\`\`

## 表格

| 功能 | 支持 | 说明 |
|:-----|:----:|-----:|
| 标题 | ✅ | H1-H6 |
| 列表 | ✅ | 有序/无序 |
| 代码 | ✅ | 围栏式 |
| 表格 | ✅ | GFM 表格 |
| 图片 | ✅ | 支持 alt |
| 任务 | ✅ | 复选框 |

## 任务列表

- [x] 实现 Markdown 解析器
- [x] 添加主题切换功能
- [x] 支持实时预览
- [ ] 添加更多主题

## 引用

> 工具的价值不在于它有多复杂，而在于它能多好地完成任务。

## 有序列表

1. 打开浏览器访问工具
2. 在左侧输入 Markdown 内容
3. 右侧实时看到 HTML 效果
4. 点击"导出 HTML"下载文件

---

🎉 **开始使用吧！** 清空此内容，输入你自己的 Markdown。`;

  editor.value = sample;
  updateStats();
  doPreview();

  editor.focus();
})();
</script>
</body>
</html>

