# MD → HTML 转换器

一个基于 PHP 的 Markdown 转 HTML Web 工具，支持实时预览和多主题切换。

## 功能特性

- ✏️ 左侧 Markdown 编辑区 + 右侧实时 HTML 预览
- 🎨 **4 套主题**：GitHub 风格、暗色主题、文档风格、简约风格
- ⬇️ 一键导出完整 HTML 文件（含主题样式，可独立分享）
- 📋 一键复制生成的 HTML 代码
- 📐 拖拽调整编辑区与预览区宽度比例
- 🔤 Tab 键缩进支持
- 📊 实时显示字符数、行数、单词数统计
- 📱 响应式布局，支持移动端

## 支持的 Markdown 语法

| 语法 | 示例 |
|------|------|
| 标题 H1-H6 | `# H1` `## H2` |
| 粗体 / 斜体 | `**粗体**` `*斜体*` |
| 粗体+斜体 | `***粗体斜体***` |
| 删除线 | `~~删除~~` |
| 行内代码 | `` `code` `` |
| 代码块（围栏式） | ` ```lang ``` ` |
| 无序列表 | `- item` |
| 有序列表 | `1. item` |
| 任务列表 | `- [x] done` |
| 表格（GFM） | `\| a \| b \|` |
| 引用块 | `> 引用` |
| 链接 | `[文字](url)` |
| 图片 | `![alt](url)` |
| 水平线 | `---` |
| 硬换行 | 行末两个空格 |

## 系统要求

- **PHP >= 8.0**（使用了 `str_starts_with` / `str_ends_with`）
- 无需安装任何第三方依赖，纯 PHP 实现

### 安装 PHP（如未安装）

```bash
# Ubuntu / Debian
sudo apt install php-cli

# macOS (Homebrew)
brew install php

# CentOS / RHEL
sudo yum install php-cli
```

## 快速启动

### 方式一：PHP 内置服务器（推荐开发）

```bash
cd /home/falcon/.openclaw/workspace/md2html
php -S localhost:8080
```

然后打开浏览器访问：**http://localhost:8080**

### 方式二：指定其他端口

```bash
php -S 0.0.0.0:3000
```

访问：http://localhost:3000

### 方式三：部署到 Apache/Nginx

将 `md2html/` 目录放到 Web 服务器的 `DocumentRoot` 下，直接访问即可。

## 文件结构

```
md2html/
├── index.php      # 主应用（UI + 路由 + JavaScript）
├── markdown.php   # Markdown 解析器 + 主题 CSS 定义
├── sample.md      # 示例 Markdown 文件（用于测试）
└── README.md      # 本说明文件
```

## 使用说明

1. **编辑**：在左侧文本区输入 Markdown，右侧自动实时预览
2. **切换主题**：点击工具栏中的 `GitHub` / `暗色` / `文档` / `简约` 按钮
3. **导出**：点击 `⬇ 导出 HTML` 下载包含主题样式的完整 HTML 文件
4. **复制**：点击 `📋 复制 HTML` 将 HTML 代码复制到剪贴板
5. **清空**：点击 `🗑 清空` 清除编辑器内容
6. **调整宽度**：拖动中间分割线调整左右区域比例
7. **Tab 缩进**：在编辑器中按 Tab 键插入 4 个空格

## 主题说明

| 主题 | 风格 | 适用场景 |
|------|------|----------|
| GitHub | 白底蓝链，经典简洁 | 技术文档、README |
| 暗色 | GitHub Dark 风格 | 夜间阅读、代码文档 |
| 文档 | 暖色衬线字体，橙色强调 | 正式文档、报告 |
| 简约 | 无衬线字体，紫色强调 | 个人笔记、博客 |

## 测试

使用提供的示例文件进行测试：

1. 启动服务器后打开浏览器
2. 清空编辑器
3. 将 `sample.md` 的内容粘贴到编辑器中
4. 或直接在编辑器中使用各种 Markdown 语法测试

---

MIT License · 无需任何依赖 · 纯 PHP 实现
