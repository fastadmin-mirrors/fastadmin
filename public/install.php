<?php

// +----------------------------------------------------------------------
// | ThinkPHP [ WE CAN DO IT JUST THINK ]
// +----------------------------------------------------------------------
// | Copyright (c) 2006-2016 http://thinkphp.cn All rights reserved.
// +----------------------------------------------------------------------
// | Licensed ( http://www.apache.org/licenses/LICENSE-2.0 )
// +----------------------------------------------------------------------
// | Author: liu21st <liu21st@gmail.com>
// +----------------------------------------------------------------------
// [ 安装文件 ]
// 建议安装完成后移除此文件
// 定义应用目录
define('APP_PATH', __DIR__ . '/../application/');

// 依赖预检（不加载框架）：目录缺失时给出中文提示，避免白屏 500
// 检测清单与 Install::checkenv() 保持一致：thinkphp、vendor、public/assets/libs
$installRoot = dirname(realpath(APP_PATH));
$installDeps = [
    'thinkphp/'           => ['thinkphp', '框架内核', 'composer install'],
    'vendor/'             => ['vendor', 'PHP 依赖包', 'composer install'],
    'public/assets/libs/' => ['public/assets/libs', '前端静态资源', 'npm install && npm run build'],
];
$installMissing = [];
foreach ($installDeps as $path => $dep) {
    if (!is_dir($installRoot . '/' . $dep[0])) {
        $installMissing[$path] = $dep;
    }
}
if ($installMissing) {
    $rows = '';
    foreach ($installMissing as $path => $dep) {
        $rows .= '<tr><td><code>' . htmlspecialchars($path, ENT_QUOTES, 'UTF-8') . '</code></td>'
            . '<td>' . htmlspecialchars($dep[1], ENT_QUOTES, 'UTF-8') . '</td>'
            . '<td><code>' . htmlspecialchars($dep[2], ENT_QUOTES, 'UTF-8') . '</code></td></tr>';
    }
    header('Content-Type: text/html; charset=utf-8');
    $retry = time();
    echo <<<HTML
<!doctype html>
<html lang="zh-CN">
<head>
<meta charset="utf-8">
<title>FastAdmin · 运行环境未就绪</title>
<style>
body{margin:0;background:#f1f6fd;font:14px/1.7 -apple-system,"PingFang SC","Microsoft YaHei",Arial,sans-serif;color:#3C5675}
.card{max-width:600px;margin:0 auto;padding:44px 20px}
.box{background:#fff;border-radius:8px;padding:26px 30px;box-shadow:0 2px 12px rgba(60,86,117,.08)}
h1{margin:0 0 6px;font-size:22px}
p{margin:6px 0;color:#7E96B3}
table{width:100%;border-collapse:collapse;margin:14px 0}
th,td{padding:9px 6px;border-bottom:1px solid #eef2f8;text-align:left;font-size:13px}
th{color:#7E96B3;font-weight:600}
code{background:#f4f7fc;border-radius:4px;padding:2px 5px;font:12px Menlo,Consolas,monospace;color:#4e73df}
ul{margin:6px 0 0;padding-left:18px;color:#7E96B3}
a{color:#4e73df}
</style>
</head>
<body>
<div class="card"><div class="box">
<h1>运行环境未就绪</h1>
<p>当前项目缺少安装所需的依赖，安装程序无法启动。</p>
<table>
<tr><th>缺失目录</th><th>用途</th><th>修复命令</th></tr>
{$rows}
</table>
<ul>
<li>通过 <code>git clone</code> 获取的源码，请在<strong>项目根目录</strong>依次执行上表命令。</li>
<li>命令执行完成后，点击下方【重新检测】。</li>
</ul>
<a class="btn" href="./install.php?r={$retry}">重新检测</a>
</div></div>
</body>
</html>
HTML;
    exit;
}

// 加载框架引导文件
require __DIR__ . '/../thinkphp/base.php';

// 绑定到安装控制器
\think\Route::bind('\app\admin\command\Install', 'controller');

// 开启路由
\think\App::route(true);

// 设置根url
\think\Url::root('');

// 执行应用
\think\App::run()->send();
