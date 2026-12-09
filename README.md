# Quiet

一款干净、克制的极简 WordPress 主题。白底、细边框、圆角卡片、舒适排版——没有霓虹灯，没有赛博风，只有一个愿意让人长期写下去的界面。

![Quiet 预览](screenshot.png)

## 特性

- **视觉**：白色背景 + 细灰边框 + 12px 圆角卡片，系统字体栈（含苹方 / 微软雅黑），无外部字体请求
- **深色模式**：头部月亮 / 太阳按钮切换，默认跟随系统，选择本地记住；无闪屏（首屏前注入）
- **纪念模式**：自定义面板一键全站置灰（含登录页），仅管理员手动开启
- **提示框**：原生古腾堡块「提示框」+ 短代码 `[quiet_notice]`，四个等级：绿色对号（成功）、黄色（警告）、红色（错误）、灰色（提醒），深浅色各有一套配色
- **按钮**：核心按钮块自动适配主题设计（黑色胶囊 / 描边胶囊）
- **登录页**：左图右卡的分栏布局；邮箱 + 密码 + 保持登录；可选外部 SSO 按钮（Authelia 等 OIDC / SSO，可隐藏本地表单只留 SSO）；左侧配图、隐私政策 / 服务条款链接、底部版权均可在自定义面板配置
- **头部**：粘性导航，Logo / 菜单 / 登录入口 / 搜索按钮 / 黑色胶囊按钮（文字与链接可自定义）
- **首页**：站点简介 + 两张动作卡片（文章归档 / 分类浏览）+ 极简文章列表
- **文章页**：面包屑、作者 / 日期 / 阅读时长、代码块一键复制、标签胶囊、上一篇 / 下一篇卡片
- **浮动卡片**：右下角可选的推荐 / 公告卡片，可关闭（会话内记住）
- **块编辑器**：`theme.json` 调色板、宽对齐 / 全对齐、编辑器样式同步
- **零依赖**：无 jQuery、无构建步骤，原生 CSS / JS
- **无障碍**：跳转链接、aria 标签、`:focus-visible` 焦点环、`prefers-reduced-motion`
- **响应式**：移动端折叠菜单，卡片自动堆叠，登录页左栏自动隐藏

## 环境要求

| 项目 | 版本 |
| --- | --- |
| WordPress | 6.6+（已在 7.15 测试） |
| PHP | 7.4+ |

## 安装

**方式一：后台上传**

下载本仓库的 zip（或自行打包主题目录），在「外观 → 主题 → 上传主题」中安装并启用。

**方式二：手动复制**

将主题文件夹复制到 `wp-content/themes/`（建议命名为 `quiet`），然后在后台启用。

**方式三：Git**

```bash
cd wp-content/themes
git clone https://github.com/<your-name>/quiet-wordpress-theme.git quiet
```

## 自定义

启用后进入「外观 → 自定义」：

| 面板 | 选项 |
| --- | --- |
| Quiet · 通用 | 默认外观（跟随系统 / 浅色 / 深色）；纪念模式（全站置灰） |
| Quiet · 头部 | 登录 / 控制台入口开关；黑色按钮的文字与链接（留空隐藏） |
| Quiet · 首页 | 首页简介（留空用站点副标题）；两张卡片的标题 / 描述 / 链接 |
| Quiet · 浮动卡片 | 启用开关、标题、副标题、内容、链接、图标 |
| Quiet · 登录页 | 左侧配图、隐私政策链接、服务条款链接、底部版权文字、外部 SSO（开关 / 地址 / 按钮文字 / 仅 SSO） |
| 站点身份 | Logo、站点图标（首页头像与浮动卡片默认图标会用到） |
| 菜单 | 顶部导航（支持二级下拉）、页脚导航 |

> 发布前请把 `style.css` 头部的 `Theme URI` / `Author URI` 改成你自己的地址。

## 提示框用法

**块编辑器**：插入器搜索「提示框」，在右侧「提示设置」里选等级，标题与正文直接编辑。

**经典编辑器 / 任意位置**：

```text
[quiet_notice level="success" title="成功"]这里写提示内容。[/quiet_notice]
[quiet_notice level="warning"]默认标题为「警告」。[/quiet_notice]
[quiet_notice level="error" title="操作失败"]请检查输入后重试。[/quiet_notice]
```

`level` 可选 `success` / `warning` / `error` / `info`。

## 登录页说明

- 登录表单仍提交到核心 `wp-login.php`，认证、找回口令、注册等流程全部走 WordPress 原生逻辑；主题只替换默认登录界面。
- 登录失败会带错误码跳回登录页，并以红色提示框展示原因。
- 外部 SSO：启用并填写登录地址后，卡片顶部显示跳转按钮，认证在 SSO 站点完成；勾选「隐藏本地邮箱 / 密码表单」可只保留 SSO 入口。按钮是普通链接，不代理凭据，也不影响核心登录流程。

## 目录结构

```
.
├── style.css              # 主题头 + 全部样式（含深色 / 纪念模式 / 提示框）
├── functions.php          # 主题装配
├── theme.json             # 块编辑器设置
├── header.php / footer.php
├── index.php              # 首页文章列表 / 兜底模板
├── single.php / page.php
├── archive.php / search.php / 404.php
├── comments.php / searchform.php
├── inc/
│   ├── customizer.php     # 自定义面板
│   ├── template-tags.php  # 面包屑 / 卡片 / 提示框 / 评论等
│   └── login.php          # 自定义登录页
├── template-parts/
│   └── post-row.php       # 列表行
├── assets/
│   ├── css/editor.css     # 编辑器样式
│   ├── css/login.css      # 登录页样式
│   ├── js/main.js         # 搜索 / 菜单 / 主题切换 / 浮动卡片 / 复制
│   ├── js/login.js        # 登录页辅助脚本（自动聚焦）
│   └── js/blocks.js       # 「提示框」块（无构建）
├── screenshot.png
└── readme.txt
```

## 开发

没有构建步骤。改 `style.css` 与 `assets/js/*.js` 即可，版本号在 `functions.php` 的 `QUIET_VERSION` 常量中维护（用于缓存刷新）。

## 推送到 GitHub

仓库已含初始提交（main 分支）。在 GitHub 创建空仓库后：

```bash
git remote add origin https://github.com/<your-name>/quiet-wordpress-theme.git
git push -u origin main
```

首次推送会由 Git Credential Manager 弹出浏览器完成 GitHub 登录授权；以后更新只需 `git add .`、`git commit`、`git push`。

## 许可证

GPL-2.0-or-later，见 [LICENSE](LICENSE)。WordPress 主题衍生作品需保持 GPL 兼容。
