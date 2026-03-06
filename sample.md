# Markdown 完整语法示例

这是一份用于测试 **MD → HTML 转换器** 的示例文件，涵盖常见 Markdown 语法。

---

## 1. 文字格式

普通段落文字。这是第一段，包含各种行内格式。

- **粗体**：使用双星号 `**文字**`
- *斜体*：使用单星号 `*文字*`
- ***粗体+斜体***：使用三星号 `***文字***`
- ~~删除线~~：使用双波浪号 `~~文字~~`
- `行内代码`：使用反引号

---

## 2. 标题层级

# H1 一级标题
## H2 二级标题
### H3 三级标题
#### H4 四级标题
##### H5 五级标题
###### H6 六级标题

---

## 3. 列表

### 无序列表

- 苹果
- 香蕉
- 橙子
  - 脐橙
  - 血橙

### 有序列表

1. 第一步：安装 PHP
2. 第二步：启动内置服务器
3. 第三步：浏览器访问
4. 第四步：开始使用

### 任务列表

- [x] 实现 Markdown 解析器
- [x] 添加主题切换
- [x] 支持实时预览
- [ ] 添加更多主题
- [ ] 支持快捷键

---

## 4. 代码块

### Python 示例

```python
def fibonacci(n):
    """生成斐波那契数列"""
    a, b = 0, 1
    result = []
    for _ in range(n):
        result.append(a)
        a, b = b, a + b
    return result

print(fibonacci(10))
# [0, 1, 1, 2, 3, 5, 8, 13, 21, 34]
```

### JavaScript 示例

```javascript
const fetchData = async (url) => {
  try {
    const response = await fetch(url);
    const data = await response.json();
    return data;
  } catch (error) {
    console.error('Error:', error);
  }
};
```

### Bash 示例

```bash
# 启动 PHP 内置服务器
cd /path/to/md2html
php -S localhost:8080

# 后台运行
php -S localhost:8080 &
```

---

## 5. 引用块

> 简单是可靠的先决条件。
> — Edsger W. Dijkstra

> **嵌套引用示例：**
>
> 这是第一层引用。
>
> > 这是第二层引用。

---

## 6. 表格

| 语言 | 年份 | 用途 | 流行度 |
|:-----|:----:|:-----|-------:|
| PHP | 1994 | Web 后端 | 高 |
| JavaScript | 1995 | 前端/全栈 | 极高 |
| Python | 1991 | 通用/AI | 极高 |
| Go | 2009 | 云原生 | 高 |
| Rust | 2010 | 系统编程 | 中 |

---

## 7. 链接与图片

### 链接

- [OpenAI 官网](https://openai.com)
- [GitHub](https://github.com "GitHub 代码托管平台")
- 自动链接：<https://example.com>

### 图片

![PHP Logo](https://www.php.net/images/logos/php-logo.svg)

---

## 8. 水平分割线

使用三个或更多的 `---`、`***` 或 `___`：

---

***

---

## 9. 强调与特殊

这里有一个 **非常重要** 的提示：

> ⚠️ 请在安全的环境中运行此工具，不要在生产环境暴露它。

行内 HTML（直接透传）：

<kbd>Ctrl</kbd> + <kbd>S</kbd> 保存文件。

---

## 10. 混合示例

以下是一个综合使用各种语法的段落：

在 **Markdown** 中，你可以使用 `反引号` 来表示行内代码，使用 *斜体* 来强调某些词语。通过 [链接](https://example.com) 可以跳转到其他页面，使用 ~~删除线~~ 来表示废弃内容。

更多信息请参考：

1. **基础语法**：标题、段落、列表
2. **扩展语法**：表格、任务列表、代码块
3. **最佳实践**：保持文档结构清晰

---

_本文档由 MD2HTML 示例生成，最后更新：2024-01-01_
