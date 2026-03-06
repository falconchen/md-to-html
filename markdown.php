<?php
/**
 * MD2HTML - Pure PHP Markdown Parser
 */

function getThemeCSS(string $theme): string {
    $themes = [
      'github' => '
.md-body{font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Helvetica,Arial,sans-serif;font-size:16px;line-height:1.6;color:#24292e;background:#fff}
.md-body h1,.md-body h2{border-bottom:1px solid #eaecef;padding-bottom:.3em}
.md-body h1,.md-body h2,.md-body h3,.md-body h4,.md-body h5,.md-body h6{margin-top:24px;margin-bottom:16px;font-weight:600;line-height:1.25}
.md-body h1{font-size:2em}.md-body h2{font-size:1.5em}.md-body h3{font-size:1.25em}
.md-body p{margin:0 0 16px}.md-body a{color:#0366d6;text-decoration:none}.md-body a:hover{text-decoration:underline}
.md-body code{padding:.2em .4em;font-size:85%;background:rgba(27,31,35,.05);border-radius:3px;font-family:"SFMono-Regular",Consolas,monospace}
.md-body pre{padding:16px;overflow:auto;font-size:85%;line-height:1.45;background:#f6f8fa;border-radius:3px}
.md-body pre code{padding:0;background:transparent}
.md-body blockquote{margin:0 0 16px;padding:0 1em;color:#6a737d;border-left:.25em solid #dfe2e5}
.md-body table{border-collapse:collapse;width:100%;margin-bottom:16px}
.md-body th,.md-body td{padding:6px 13px;border:1px solid #dfe2e5}
.md-body th{font-weight:600;background:#f6f8fa}.md-body tr:nth-child(even){background:#f6f8fa}
.md-body ul,.md-body ol{padding-left:2em;margin-bottom:16px}.md-body li{margin-bottom:4px}
.md-body img{max-width:100%}.md-body hr{height:1px;padding:0;margin:24px 0;background:#e1e4e8;border:0}
.md-body .task-item{list-style:none}.md-body .task-item input{margin-right:6px}',

      'dark' => '
.md-body{font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Helvetica,Arial,sans-serif;font-size:16px;line-height:1.6;color:#c9d1d9;background:#0d1117}
.md-body h1,.md-body h2{border-bottom:1px solid #21262d;padding-bottom:.3em}
.md-body h1,.md-body h2,.md-body h3,.md-body h4,.md-body h5,.md-body h6{margin-top:24px;margin-bottom:16px;font-weight:600;color:#e6edf3}
.md-body h1{font-size:2em}.md-body h2{font-size:1.5em}.md-body h3{font-size:1.25em}
.md-body p{margin:0 0 16px}.md-body a{color:#58a6ff}.md-body a:hover{text-decoration:underline}
.md-body code{padding:.2em .4em;font-size:85%;background:rgba(110,118,129,.4);border-radius:3px;font-family:"SFMono-Regular",Consolas,monospace;color:#e6edf3}
.md-body pre{padding:16px;overflow:auto;font-size:85%;background:#161b22;border-radius:3px;border:1px solid #30363d}
.md-body pre code{padding:0;background:transparent}
.md-body blockquote{margin:0 0 16px;padding:0 1em;color:#8b949e;border-left:.25em solid #3b434b}
.md-body table{border-collapse:collapse;width:100%;margin-bottom:16px}
.md-body th,.md-body td{padding:6px 13px;border:1px solid #30363d}
.md-body th{font-weight:600;background:#161b22}.md-body tr:nth-child(even){background:#161b22}
.md-body ul,.md-body ol{padding-left:2em;margin-bottom:16px}.md-body li{margin-bottom:4px}
.md-body img{max-width:100%}.md-body hr{height:1px;padding:0;margin:24px 0;background:#21262d;border:0}
.md-body .task-item{list-style:none}.md-body .task-item input{margin-right:6px}',

      'docs' => '
.md-body{font-family:Georgia,"Times New Roman",Times,serif;font-size:17px;line-height:1.8;color:#333;background:#fafaf8}
.md-body h1{font-size:2.2em;border-bottom:2px solid #e07b39;padding-bottom:.2em;color:#e07b39;margin:28px 0 14px}
.md-body h2{font-size:1.6em;border-left:4px solid #e07b39;padding-left:.5em;margin:28px 0 14px}
.md-body h3,.md-body h4,.md-body h5,.md-body h6{font-weight:bold;margin:22px 0 12px;color:#444}
.md-body h3{font-size:1.3em}
.md-body p{margin:0 0 18px;text-align:justify}
.md-body a{color:#e07b39;text-decoration:none}.md-body a:hover{text-decoration:underline}
.md-body code{padding:.15em .35em;font-size:85%;background:#f0ede8;border:1px solid #d9d4cc;border-radius:3px;font-family:"Courier New",Courier,monospace;color:#c0392b}
.md-body pre{padding:18px;overflow:auto;font-size:85%;background:#2c2c2c;color:#f8f8f2;border-radius:5px;box-shadow:0 2px 8px rgba(0,0,0,.15)}
.md-body pre code{padding:0;background:transparent;border:none;color:inherit}
.md-body blockquote{margin:0 0 18px;padding:.8em 1.2em;color:#666;border-left:4px solid #e07b39;background:#fff8f4;font-style:italic}
.md-body table{border-collapse:collapse;width:100%;margin-bottom:18px;box-shadow:0 1px 3px rgba(0,0,0,.1)}
.md-body th,.md-body td{padding:10px 16px;border:1px solid #ddd;text-align:left}
.md-body th{font-weight:bold;background:#e07b39;color:#fff}.md-body tr:nth-child(even){background:#faf6f2}
.md-body ul,.md-body ol{padding-left:2em;margin-bottom:18px}.md-body li{margin-bottom:6px}
.md-body img{max-width:100%;border-radius:4px;box-shadow:0 2px 8px rgba(0,0,0,.12)}
.md-body hr{height:2px;padding:0;margin:28px 0;background:linear-gradient(to right,#e07b39,transparent);border:0}
.md-body .task-item{list-style:none}.md-body .task-item input{margin-right:6px}',

      'minimal' => '
.md-body{font-family:"Segoe UI",system-ui,sans-serif;font-size:16px;line-height:1.7;color:#2d2d2d;background:#fff}
.md-body h1{font-size:2em;letter-spacing:-.03em;margin:2em 0 .8em;font-weight:800;color:#111}
.md-body h2{font-size:1.4em;margin:1.8em 0 .7em;font-weight:700;color:#111}
.md-body h3{font-size:1.2em;margin:1.5em 0 .6em;font-weight:700;color:#111}
.md-body h4,.md-body h5,.md-body h6{margin:1.2em 0 .5em;font-weight:700;color:#111}
.md-body p{margin:0 0 1em}
.md-body a{color:#7c3aed;text-decoration:underline;text-underline-offset:2px}
.md-body code{padding:.15em .4em;font-size:88%;background:#f3f4f6;border-radius:4px;font-family:ui-monospace,monospace;color:#7c3aed}
.md-body pre{padding:1.2em;overflow:auto;background:#1e1e2e;color:#cdd6f4;border-radius:8px}
.md-body pre code{padding:0;background:transparent;color:inherit;font-size:90%}
.md-body blockquote{margin:0 0 1em;padding:.5em 1em;border-left:3px solid #7c3aed;color:#666;background:#f9f7ff}
.md-body table{border-collapse:collapse;width:100%;margin-bottom:1em}
.md-body th,.md-body td{padding:8px 12px;border:1px solid #e5e7eb}
.md-body th{background:#f9fafb;font-weight:600}
.md-body ul,.md-body ol{padding-left:1.8em;margin-bottom:1em}.md-body li{margin-bottom:3px}
.md-body img{max-width:100%;border-radius:6px}
.md-body hr{border:none;border-top:1px solid #e5e7eb;margin:2em 0}
.md-body .task-item{list-style:none}.md-body .task-item input{margin-right:6px}',
    ];
    return $themes[$theme] ?? $themes['github'];
}

function buildExportHTML(string $markdown, string $theme): string {
    $css  = getThemeCSS($theme);
    $body = convertMarkdown($markdown);
    $name = ['github'=>'GitHub','dark'=>'Dark','docs'=>'Docs','minimal'=>'Minimal'][$theme] ?? $theme;
    $ts   = date('Y-m-d H:i:s');
    return "<!DOCTYPE html>\n<html lang=\"zh-CN\">\n<head>\n<meta charset=\"UTF-8\">\n" .
           "<meta name=\"viewport\" content=\"width=device-width,initial-scale=1.0\">\n" .
           "<title>Exported Document</title>\n<style>\nbody{max-width:860px;margin:40px auto;padding:0 24px}\n" .
           "$css\n</style>\n</head>\n<body class=\"md-body\">\n" .
           "<!-- MD2HTML | Theme: $name | $ts -->\n$body\n</body>\n</html>";
}

function convertMarkdown(string $text): string {
    if (trim($text) === '') return '';
    $text = str_replace(["\r\n", "\r"], "\n", $text);

    $store = []; $n = 0;
    $save = function(string $html) use (&$store, &$n): string {
        $k = "\x02P{$n}\x03"; $store[$k] = $html; $n++; return $k;
    };

    // Fenced code blocks
    $text = preg_replace_callback('/^```(\w*)\n(.*?)^```[ \t]*$/ms', function($m) use ($save) {
        $lang = htmlspecialchars($m[1]);
        $code = htmlspecialchars($m[2]);
        $attr = $lang ? " class=\"language-{$lang}\"" : '';
        return $save("<pre><code{$attr}>{$code}</code></pre>");
    }, $text);

    // Indented code blocks
    $text = preg_replace_callback('/(?:^(?:    |\t).+\n?)+/m', function($m) use ($save) {
        $c = preg_replace('/^(?:    |\t)/m', '', $m[0]);
        return $save('<pre><code>' . htmlspecialchars($c) . '</code></pre>');
    }, $text);

    // ATX headings
    $text = preg_replace_callback('/^(#{1,6})[ \t]+(.+?)[ \t]*#*[ \t]*$/m', function($m) {
        $lv  = strlen($m[1]);
        $txt = mdInline($m[2]);
        $id  = preg_replace('/[^a-z0-9\-]/', '', str_replace(' ', '-', strtolower(strip_tags($txt))));
        return "<h{$lv} id=\"{$id}\">{$txt}</h{$lv}>";
    }, $text);

    // Setext headings
    $text = preg_replace_callback('/^(.+)\n([=\-])\2+[ \t]*$/m', function($m) {
        $lv = $m[2] === '=' ? 1 : 2;
        return "<h{$lv}>" . mdInline(trim($m[1])) . "</h{$lv}>";
    }, $text);

    // Horizontal rules
    $text = preg_replace('/^[ ]{0,3}([-*_])(?:[ \t]*\1){2,}[ \t]*$/m', '<hr>', $text);

    // Blockquotes
    $text = preg_replace_callback('/(?:^>[ \t]?.+\n?)+/m', function($m) {
        $inner = preg_replace('/^>[ \t]?/m', '', $m[0]);
        return '<blockquote>' . convertMarkdown(trim($inner)) . '</blockquote>';
    }, $text);

    // GFM tables
    $text = preg_replace_callback('/^\|.+\|\n\|[ \t|:\-]+\|\n(?:\|.+\|\n?)+/m', function($m) {
        $rows = array_values(array_filter(explode("\n", trim($m[0]))));
        if (count($rows) < 2) return $m[0];
        $aligns = array_map(function($s) {
            $s = trim($s);
            $l = str_starts_with($s,':'); $r = str_ends_with($s,':');
            if ($l && $r) return 'center'; if ($r) return 'right'; if ($l) return 'left'; return '';
        }, explode('|', trim($rows[1], '|')));
        $a     = fn($i) => (isset($aligns[$i]) && $aligns[$i]) ? " style=\"text-align:{$aligns[$i]}\"" : '';
        $split = fn($row) => array_map('trim', explode('|', trim($row,'|')));
        $html  = "<table>\n<thead><tr>";
        foreach ($split($rows[0]) as $i => $h) $html .= "<th{$a($i)}>" . mdInline($h) . "</th>";
        $html .= "</tr></thead>\n<tbody>\n";
        for ($i = 2; $i < count($rows); $i++) {
            if (!trim($rows[$i])) continue;
            $html .= '<tr>';
            foreach ($split($rows[$i]) as $j => $c) $html .= "<td{$a($j)}>" . mdInline($c) . "</td>";
            $html .= "</tr>\n";
        }
        return $html . "</tbody>\n</table>";
    }, $text);

    // Lists (ul/ol)
    $listFn = function(string $raw, string $tag): string {
        $re    = $tag === 'ul' ? '/^[ ]{0,3}[-*+] /m' : '/^[ ]{0,3}\d+\. /m';
        $items = preg_split($re, $raw, -1, PREG_SPLIT_NO_EMPTY);
        $html  = "<{$tag}>\n";
        foreach ($items as $it) {
            $it = trim($it);
            if ($it === '') continue;
            if (preg_match('/^\[([xX ])\] (.+)/s', $it, $tm)) {
                $ck    = strtolower($tm[1]) === 'x' ? ' checked' : '';
                $html .= '<li class="task-item"><input type="checkbox" disabled' . $ck . '> ' . mdInline($tm[2]) . "</li>\n";
            } else {
                $html .= '<li>' . mdInline($it) . "</li>\n";
            }
        }
        return $html . "</{$tag}>\n";
    };
    $text = preg_replace_callback('/(?:^[ ]{0,3}[-*+] .+\n?)+/m',  fn($m) => $listFn($m[0],'ul'), $text);
    $text = preg_replace_callback('/(?:^[ ]{0,3}\d+\. .+\n?)+/m', fn($m) => $listFn($m[0],'ol'), $text);

    // Paragraphs
    $blocks = preg_split('/\n{2,}/', $text);
    $out    = [];
    foreach ($blocks as $blk) {
        $blk = trim($blk);
        if ($blk === '') continue;
        if (
            preg_match('/^\x02P\d+\x03$/', $blk) ||
            $blk === '<hr>' ||
            preg_match('/^<(h[1-6]|ul|ol|blockquote|pre|table|div|figure|details)[\s\/>]/i', $blk)
        ) {
            $out[] = $blk;
        } else {
            $out[] = '<p>' . mdInline($blk) . '</p>';
        }
    }
    $text = implode("\n", $out);
    return str_replace(array_keys($store), array_values($store), $text);
}

function mdInline(string $text): string {
    // Protect inline code
    $ic = []; $icn = 0;
    $text = preg_replace_callback('/`([^`\n]+)`/', function($m) use (&$ic, &$icn) {
        $k = "\x02IC{$icn}\x03"; $ic[$k] = '<code>' . htmlspecialchars($m[1]) . '</code>'; $icn++; return $k;
    }, $text);
    $text = preg_replace('/!\[([^\]]*)\]\(([^\s)]+)(?:\s+"[^"]*")?\)/', '<img src="$2" alt="$1">', $text);
    $text = preg_replace('/\[([^\]]+)\]\(([^\s)]+)(?:\s+"([^"]*)")?\)/', '<a href="$2" title="$3">$1</a>', $text);
    $text = preg_replace('/<(https?:\/\/[^\s>]+)>/', '<a href="$1">$1</a>', $text);
    $text = preg_replace('/\*{3}(.+?)\*{3}/', '<strong><em>$1</em></strong>', $text);
    $text = preg_replace('/_{3}(.+?)_{3}/', '<strong><em>$1</em></strong>', $text);
    $text = preg_replace('/\*{2}(.+?)\*{2}/', '<strong>$1</strong>', $text);
    $text = preg_replace('/_{2}(.+?)_{2}/', '<strong>$1</strong>', $text);
    $text = preg_replace('/\*([^\*\n]+)\*/', '<em>$1</em>', $text);
    $text = preg_replace('/_([^_\n]+)_/', '<em>$1</em>', $text);
    $text = preg_replace('/~~(.+?)~~/', '<del>$1</del>', $text);
    $text = preg_replace('/  +\n/', "<br>\n", $text);
    $text = str_replace("\n", ' ', $text);
    return str_replace(array_keys($ic), array_values($ic), $text);
}
