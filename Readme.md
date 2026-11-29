# 异次元发卡 + V免签（个人收款）同机部署完全指南

> **版本**：v7.1 · 2026-11-28（v6 基础上新增第 17 章调试实录；v7.1 补入案例二「插件图片 404」）
> **适用场景**：一台虚拟主机、一个域名、一个站点、一个运行目录，要把「异次元发卡」和「V免签个人收款」放在一起跑。
> **本文性质**：不是产品文档的翻译，而是**一次真实部署的完整复盘**——包括所有走错的路、被推翻的判断、以及最终验证通过的配置。
>
> 阅读顺序建议：先读第 0 章把结论记住，再按第 3～12 章动手，遇到问题查第 14 章。

---

## 目录

| 章 | 内容 |
|---|---|
| 0 | 结论先行：最终形态与三条铁律 |
| 1 | 方案总览：为什么必须这样放 |
| 2 | 前置条件与信息清单 |
| 3 | 部署异次元发卡 |
| 4 | 部署 V免签（含 PHP 8 兼容史） |
| 5 | 数据库：共用库 + `vmq_` 前缀 |
| 6 | 配置 `.env` |
| 7 | 伪静态：整个方案的心脏 |
| 8 | 权限与 PHP 运行环境 |
| 9 | 首次登录与基础配置 |
| 10 | 监控端 App 绑定 |
| 11 | 与异次元发卡对接 |
| 12 | 全链路验收清单 |
| 13 | 本方案对上游源码的全部改动 |
| 14 | 故障排查（按现象索引） |
| 15 | 运维：日志、备份、升级、迁移、回滚 |
| 16 | 附录：表结构、接口、返回码、术语 |
| 17 | 调试实录：上线之后（根路径下载案例） |

---

# 0. 结论先行

## 0.1 最终形态（一张表）

| 项 | 最终值 |
|---|---|
| 发卡站 | 站点根目录，入口 `站点根/index.php`，**源码零改动** |
| V免签 | 站点根下 `vmq/`，入口 `vmq/public/index.php` |
| 访问 V免签前台 | `http://<域名>/vmq/public/` |
| 访问 V免签后台 | `http://<域名>/vmq/public/aaa.html` |
| 接口基址（填进发卡） | `http://<域名>/vmq/public/` |
| 数据库 | 与发卡共用一个库，V免签四张表全部加 `vmq_` 前缀 |
| 框架 | ThinkPHP 8.1.2（社区 TP8 移植版） |
| PHP | 8.0 ～ 8.2（本次实测 8.2.33） |
| 站点/运行目录 | 只能有一个，均指向发卡根目录 |

## 0.2 三条铁律

**铁律一：访问必须带 `/vmq/public/`。**
`/vmq/`、`/vmq/public`、`www` 子域、`https` 在这些主机上都不保证能用。本方案只用这一个前缀，其它一律当故障处理。

**铁律二：表前缀 `vmq_` 与 `.env` 里的 `PREFIX` 必须同时成立。**
异次元发卡自己就有 `pay_order`、`setting` 表，V免签原版也叫这两个名字。少一个前缀，V免签会读到发卡的订单数据。这是整套方案**唯一会造成数据事故**的误配。

**铁律三：任何"没生效"的问题，先怀疑三件事——传错目录、文件没真正覆盖、OPcache 没刷新。**
线上有两个同名的 `app/controller/admin/Index.php`（发卡一个、V免签一个），路径只差一段 `vmq/`。传错会把发卡后台打崩。

## 0.3 五步清单

```
1. 上传 vmq-final-v6.zip 到站点根 → 解压 → 得到 vmq/（不要多套一层）
2. phpMyAdmin 选中发卡库 → 导入 vmq/vmq_shared.sql → 多出 4 张 vmq_ 表
3. 改 vmq/.env 的 4 个值（库名/用户/密码/PREFIX=vmq_）
4. 配伪静态：.php 白名单 3 个例外 + /vmq/public/ 转发 + /appHeart、/appPush
5. 打开 http://域名/vmq/public/aaa.html → admin/admin → 立刻改密码
```

---

# 1. 方案总览

## 1.1 请求是怎么走的

```
浏览器 / 发卡 / 监控端 App
        │
        ▼
   nginx（面板伪静态）
        │
        ├─ /vmq/public/xxx.html、.css、.js  ──►  Nginx 直接返回静态文件
        │
        ├─ /vmq/public/qr-code/decode.php  ──►  PHP 执行（白名单例外）
        │
        ├─ /vmq/public/createOrder 等无实体路径
        │        └─ try_files 未命中 ──► @vmq_public ──► /vmq/public/index.php?s=/createOrder
        │
        ├─ /appHeart、/appPush（监控端 App 固定请求根路径）
        │        └─ 精确 location ──► /vmq/public/index.php?s=/appHeart
        │
        └─ 其它所有路径 ──► /index.php?s=<路径>  ──►  异次元发卡
```

关键点：**发卡站的兜底规则 `try_files … /index.php?s=$uri` 会吞掉一切无实体文件的路径**。
V免签的接口路径（`createOrder`、`getOrder`…）都没有实体文件，所以不做处理时会被兜底送给发卡站，
浏览器拿到的是一整页 HTML，而期望的是 JSON。第 7 章的 `location /vmq/public/` 就是解决这件事。

## 1.2 目录布局

```
站点根（= 运行目录 = /www/wwwroot/<面板标识>/acgfaka）
├── index.php               发卡入口
├── app/  kernel/  data/    发卡源码（不动）
├── runtime/                发卡运行时
└── vmq/                    ← V免签，本次新增
    ├── .env                环境配置（必改）
    ├── app/
    │   ├── controller/index/Index.php    前台：下单/查单/心跳/推送
    │   └── controller/admin/Index.php    后台：设置/二维码/订单/补单
    ├── config/             ThinkPHP 8 配置
    ├── public/             对外根：入口、后台页、支付页、静态资源
    ├── route/
    ├── vendor/             依赖（已装好）
    ├── runtime/            日志与缓存（需可写）
    ├── vmq_shared.sql      共用库建表
    ├── vmq_standalone.sql  独立库建表
    └── docs/               本文档
```

## 1.3 为什么必须这样放（约束推导）

原始需求里有一组互相冲突的约束，方案是被它们"挤"出来的：

| 约束 | 推导结果 |
|---|---|
| 面板只能有一个站点、一个运行目录 | 不能给 V免签单独建站，只能放子目录 |
| 发卡站已经占了站点根，且不能改动 | V免签只能挂在根下的子目录，不能抢入口 |
| 面板只能建表、不能建库 | 必须与发卡共用库 → 必须加表前缀做隔离 |
| 主机把所有 `.php` 交给框架入口 | V免签的 `index.php` 必须进白名单，否则 404 |
| 主机把无实体路径兜底给发卡 | V免签接口路径必须抢在兜底规则之前命中 |
| 主机把「只有 Location 头的 302」改写成 404 | 跳转一律用 200 + HTML/meta，不用 302 |
| web 根是站点根，`vmq/` 整目录都在 web 内 | 必须显式屏蔽 `.env`、`*.sql`、`runtime/`、`docs/`（见 7.3 [2.1]） |

这六条决定了整套配置的形状。理解它们，迁移到别的主机时才知道哪些能动、哪些不能动。

## 1.4 版本矩阵（含 PHP < 8.0 的历史）

### 为什么原版 V免签在 PHP 8 上必死

原版 V免签（`szvone/vmqphp`）基于 **ThinkPHP 5.1**，那个年代的框架和代码大量使用 PHP 8 已删除的特性：

| 已删除特性 | 移除版本 | 后果 |
|---|---|---|
| `each()` | PHP 8.0 | 框架启动即 `Call to undefined function each()` |
| `create_function()` | PHP 8.0 | 同上，Fatal error |
| `$str{0}` 大括号字符串偏移 | PHP 8.0 | 语法错误 / 运行时报错 |
| `get_magic_quotes_gpc()` | PHP 8.0 | 未定义函数 |
| 字符串与数字的隐式比较规则变更 | PHP 8.0 | 签名比对、`if ($x == "1")` 类判断行为漂移 |
| 严格类型下传入 `null` 给 `int` 形参 | PHP 8.0+ | `TypeError`，列表页直接 500 |

所以：

* **PHP 5.6 / 7.0～7.4**：原版可以跑。这是它当年的目标环境。
* **PHP 8.0 及以上**：原版**无法运行**，不是"配置问题"，是语言层面的删除，改配置无解。
* 若主机只能提供 PHP 8（现在绝大多数面板都是），**必须换框架版本**。

### 本方案的选择

采用社区 TP8 移植版（`hulisang/vmqphp`，ThinkPHP 8.1.2），它在 PHP 8 下可运行，
且保留了原版的数据库结构与接口协议——这正是它能和「按原版协议对接的发卡通道」互通的原因。

| 组件 | 版本要求 | 本次实测 | 说明 |
|---|---|---|---|
| 异次元发卡 | PHP ≥ 8.0 | 8.2.33 | 发卡自身就是 PHP 8 项目 |
| V免签（本方案） | PHP ≥ 8.0 | 8.2.33 | TP 8.1.2 |
| V免签（原版） | PHP 5.6～7.4 | 不使用 | PHP 8 下必 Fatal |
| MySQL / MariaDB | 5.7+ / 10.3+ | MariaDB 10.x | 需 InnoDB、utf8mb4 |
| 浏览器 | 现代浏览器 | — | 后台用 layui，需支持 canvas |

> **本文后续所有步骤一律以 PHP 8 版为准。** 旧版（PHP < 8）的内容只作为历史背景出现在本节和 14.3，
> 不要照它去部署。

---

# 2. 前置条件与信息清单

## 2.1 主机要求

| 项 | 要求 | 怎么确认 |
|---|---|---|
| PHP | 8.0～8.2，建议 8.1/8.2 | 面板「PHP 设置」或 `phpinfo` |
| 扩展 | `pdo_mysql`、`curl`、`gd`、`mbstring`、`openssl`、`zip` | 面板「PHP 扩展」 |
| `fileinfo` | 建议开启；缺失时 TP 的文件响应会报 `finfo` 错误 | 本方案主流程不依赖，缺了也能跑 |
| `exec` 等危险函数 | 可以禁用，本方案不用 | — |
| 伪静态 | **必须可编辑** | 面板「网站 → 伪静态」有输入框 |
| 建库权限 | 不要求（共用发卡库） | — |
| 建表权限 | **必须** | phpMyAdmin 能执行 `CREATE TABLE` |
| 目录写权限 | `vmq/runtime/`、`vmq/public/qr-code/` 可写 | 面板「文件管理」看权限 |
| 磁盘 | ≥ 100 MB（含监控端 APK 1.9 MB、vendor 约 17 MB） | — |

## 2.2 域名与解析

| 项 | 本次实例 | 说明 |
|---|---|---|
| 主域名 | `resfox.dpdns.org` | A 记录 → 主机 IP |
| 主机 IP | `154.222.17.75` | 面板首页可见 |
| `www` 子域 | 存在解析，但**本方案不使用** | `https://www.…/vmq/…` 恒 404 |
| HTTPS | **不可用** | 只能用 `http://` |

先验证解析，再去折腾程序：

```
nslookup <你的域名>
→ 必须返回主机 IP
```

> **教训**：部署期间出现过 `https://www.xxx/...` 全部 404、于是误判"程序坏了"的情况。
> 真实原因只是用错了协议 + 用错了子域。**先用 curl 或浏览器确认根域名 HTTP 能打开发卡站**，
> 再开始改任何配置。

## 2.3 开工前抄下这张表

部署过程中会反复用到，建议先填好（对应 `docs/INFO.md`）：

| 项 | 你的值 |
|---|---|
| 站点根绝对路径 | `/www/wwwroot/____________/acgfaka` |
| 域名 | `________________` |
| 主机 IP | `________________` |
| 数据库名 | `________________` |
| 数据库用户 | `________________` |
| 数据库密码 | `________________` |
| 表前缀 | `vmq_`（固定） |
| V免签后台账号 | `admin` / `________`（部署后改） |

## 2.4 备份（不可跳过）

在动手前完成，成本 5 分钟，能救命：

1. phpMyAdmin → 选中发卡库 → 导出 → SQL → 下载到本地。
2. 面板「文件管理」→ 把站点根目录打包下载（至少下载 `index.php`、`app/`、`config/` 或 `data/`）。
3. 记录当前伪静态全文（复制到记事本）。

> 本次部署中，因为改动入口文件导致发卡站打不开**两次**。
> 最终方案已设计为"不碰发卡任何文件"，但备份仍必须做——因为导入 SQL 会写库。

---

# 3. 部署异次元发卡

> 已有可用的发卡站 → 直接跳到第 4 章。本章面向全新主机，只写与"共存"相关的要点。

## 3.1 上传与目录

1. 面板建站，域名绑定 `resfox.dpdns.org`，**运行目录留空**（即站点根，不要设成 `/public`）。
2. 把发卡程序包解压到站点根，确认 `站点根/index.php` 存在。
3. 目录权限：文件 644、目录 755。可写目录按发卡官方要求（通常是 `runtime/`、`data/`）。

> **运行目录为什么必须是根**：异次元发卡的入口 `index.php` 与 `app/`、`kernel/` 同级，
> 它不像 Laravel 那样有独立 `public/`。若面板把运行目录设成子目录，发卡直接 404。
> 而 V免签又被放在 `vmq/` 下，也不依赖运行目录——两者因此可以共存。

## 3.2 PHP 与扩展

| 项 | 值 |
|---|---|
| PHP | 8.0+（本次 8.2.33） |
| 必需扩展 | `pdo_mysql`、`mbstring`、`curl`、`gd`、`openssl`、`zip`、`fileinfo` |
| 禁用函数 | 不要禁用 `putenv`、`proc_open` 之外的常规函数；发卡安装可能需要 `putenv` |

## 3.3 发卡站伪静态

异次元发卡靠 `index.php?s=<路径>` 路由，必须有兜底：

```nginx
location / {
    try_files $uri $uri/ /index.php?s=$uri&$args;
}
```

再加常见的安全拦截（面板一般自带）：

```nginx
location ~* ^/(runtime|kernel|config|vendor)/ { return 404; }
location ~* ^/(app|extend)/ { return 404; }
if ($uri ~* "^/(?!(?-i:index\.php)(/|$)).*\.php(/|$)") { return 404; }
```

> 注意最后这一行 `.php` 白名单：**本方案要给它加两个例外**（见 7.2）。
> 现在先保持发卡能正常跑，等第 7 章再改。

## 3.4 安装

浏览器打开 `http://<域名>/`，按向导填：

| 项 | 注意 |
|---|---|
| 数据库地址 | 一般 `localhost`；连不上改 `127.0.0.1` |
| 数据库名/用户/密码 | 面板「数据库管理」里的那一组 |
| 管理员账号 | 记下来，后面要用 |
| 站点地址 | 填 `http://<域名>`（**不要填 https**） |

## 3.5 发卡站验收（部署 V免签之前必须通过）

| # | 操作 | 预期 |
|---|---|---|
| 1 | 打开 `http://<域名>/` | 发卡首页正常，样式完整 |
| 2 | 打开后台 | 能登录 |
| 3 | 商品列表 | 有数据或能新建 |
| 4 | 随便下一单（不支付） | 生成订单，后台能看到 |

**四项都通过，再继续。** 后面所有改动都以"发卡站不受影响"为红线；
如果发卡本身没装好，后面出问题会无法区分是谁的责任。

---

# 4. 部署 V免签

## 4.1 为什么不能直接用原版

见 1.4。一句话：**原版是 ThinkPHP 5.1，PHP 8 下框架加载即 Fatal，改配置无解。**

如果主机只能给 PHP 7.4，原版可跑，但那意味着发卡站（要求 PHP 8）跑不了——两者无法共存。
所以"同机共存"这件事本身就把答案限定为：**必须用 PHP 8 版的 V免签**。

## 4.2 取得 TP8 移植版

本方案使用的是社区移植版（ThinkPHP 8.1.2）。它相对原版的差异只在于框架与语法适配，
**数据库结构与 HTTP 接口协议保持不变**：

| 保持不变的 | 说明 |
|---|---|
| 四张表结构与字段名 | 发卡通道、监控端 App 都按这个协议工作 |
| 接口路径 | `createOrder`、`getOrder`、`checkOrder`、`appHeart`、`appPush` |
| 签名算法 | `md5(payId+param+type+price+key)` 等 |
| 回调参数 | `payId/param/type/price/reallyPrice/sign` |

> 移植版并非拿来即用。本次部署在它之上又修了 10 处问题（见第 13 章），
> 全部已合并进 `vmq-final-v6.zip`。**不要再用更早的补丁包叠加。**

## 4.3 上传与解压（层级陷阱）

1. 上传 `vmq-final-v6.zip` 到**站点根**。
2. 面板「文件管理」→ 右键压缩包 → 解压到当前目录。
3. 确认结果：

```
站点根/vmq/public/index.php      ✅ 正确
站点根/vmq/vmq/public/index.php  ❌ 多套一层
站点根/public/index.php          ❌ 解压到了根，覆盖了发卡
```

第三种最危险——如果压缩包没有 `vmq/` 顶层，直接解压到站点根会把 `public/`、`app/`、`config/`
铺到发卡根目录，**发卡站立刻打不开**。本包已带 `vmq/` 顶层，正常不会发生。

> **现场记录**：早期用无顶层目录的包，反复出现 `vmq/vmqphp-release/public/...`，
> 表现为"文件明明传了，访问还是 404"。判断方法只有一个：进面板看**实际层级**，不要看压缩包里的结构。

## 4.4 目录核对

解压后逐项确认（缺一个都会出问题）：

| 路径 | 必须存在 | 缺失表现 |
|---|---|---|
| `vmq/public/index.php` | ✅ | `/vmq/public/` 500 或 404 |
| `vmq/vendor/autoload.php` | ✅ | 白屏 / `Failed opening required` |
| `vmq/vendor/composer/autoload_classmap.php` | ✅ | 类找不到 |
| `vmq/app/controller/index/Index.php` | ✅ | 接口全 404 |
| `vmq/app/controller/admin/Index.php` | ✅ | 后台全 500 |
| `vmq/.env` | ✅ | 数据库连不上 |
| `vmq/vmq_shared.sql` | ✅ | 无法建表 |
| `vmq/public/qr-code/decode.php` | ✅ | 上传二维码 404 |
| `vmq/runtime/`（目录） | ✅ 可写 | 白屏 / 无法登录 |

## 4.5 PHP 版本切换

在面板把该站点的 PHP 切到 8.0～8.2，然后确认：

```
http://<域名>/vmq/public/index.php?s=/index/index/getReturn
→ {"code":1,"msg":"成功","data":null}
```

能返回这段 JSON，说明 **PHP 版本、vendor 自动加载、框架启动、入口路径**四件事同时正常。
这是最省事的"第一盏绿灯"。

---

# 5. 数据库

## 5.1 两种模式，先选一种

| 模式 | 前提 | `.env` 的 `PREFIX` | 用哪个 SQL |
|---|---|---|---|
| **A. 共用发卡库**（本方案） | 面板不能新建库 | `vmq_` | `vmq_shared.sql` |
| B. 独立库 | 能新建数据库 | 留空 | `vmq_standalone.sql` |

**两个 SQL 脚本不可混用。** 用 A 的脚本配空的 `PREFIX`，程序会去找 `pay_order`——那是发卡的订单表。
用 B 的脚本配 `vmq_`，程序会找 `vmq_pay_order`——表不存在。

## 5.2 为什么前缀不是可选项

异次元发卡的表：

```
pay_order     pay_user     setting     ...
```

V免签原版的表：

```
pay_order     pay_qrcode   setting     tmp_price
```

**`pay_order` 与 `setting` 完全同名。** 如果按原版脚本导入发卡库：

* `CREATE TABLE pay_order` 会与发卡订单表冲突（导入工具通常直接报错，或在"强制覆盖"下破坏数据）；
* 更隐蔽的情况：表建成了，但 V免签读写的是**发卡的订单**——表现为发卡订单莫名变成"已支付"，
  或 V免签后台出现一堆陌生订单。

加前缀后：

| 项目 | 表名 |
|---|---|
| 发卡 | `pay_order`、`pay_user`、`setting` |
| V免签 | `vmq_pay_order`、`vmq_pay_qrcode`、`vmq_setting`、`vmq_tmp_price` |

物理隔离，互不读写。

> 本包**故意不包含**作者的原始 `vmq.sql`，就是为了让"误导入"这件事在物理上不可能发生。

## 5.3 建表（模式 A）

### 步骤

1. 面板 → 数据库管理 → phpMyAdmin。
2. **左侧树里点中发卡库**（本次是 `8le18cxzi`）。这一步最容易漏——停在 `information_schema` 上导入会报 `#1044 Access denied`。
3. 顶部「导入」→ 选择 `vmq/vmq_shared.sql` → 执行。
4. 看结果：表列表末尾多出 4 张表，原有表数量不变。

```
vmq_pay_order
vmq_pay_qrcode
vmq_setting
vmq_tmp_price
```

5. 点开 `vmq_setting`，应有 **12 行**：

| vkey | vvalue | 含义 |
|---|---|---|
| `user` | `admin` | 后台账号 |
| `pass` | `admin` | 后台密码（明文，登录后改） |
| `notifyUrl` | 空 | 默认异步通知地址 |
| `returnUrl` | 空 | 默认同步跳转地址 |
| `key` | 空 | 通讯密钥，首次进后台自动生成 32 位 |
| `lastheart` | `0` | 最后心跳时间戳 |
| `lastpay` | `0` | 最后收款时间戳 |
| `jkstate` | `-1` | 监控端状态：-1 未绑定 / 0 掉线 / 1 正常 |
| `close` | `5` | 订单超时分钟数 |
| `payQf` | `1` | 金额重复时的微调方向：1 加 / 2 减 |
| `wxpay` | 空 | 默认微信收款码内容 |
| `zfbpay` | 空 | 默认支付宝收款码内容 |

### 完整 SQL（与 `vmq_shared.sql` 一致，便于直接粘贴）

```sql
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET NAMES utf8mb4;
SET time_zone = "+00:00";

CREATE TABLE IF NOT EXISTS `vmq_pay_order` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `close_date` bigint NOT NULL,
  `create_date` bigint NOT NULL,
  `is_auto` int NOT NULL,
  `notify_url` varchar(255) DEFAULT NULL,
  `order_id` varchar(255) DEFAULT NULL,
  `param` varchar(255) DEFAULT NULL,
  `pay_date` bigint NOT NULL,
  `pay_id` varchar(255) DEFAULT NULL,
  `pay_url` varchar(255) DEFAULT NULL,
  `price` double NOT NULL,
  `really_price` double NOT NULL,
  `return_url` varchar(255) DEFAULT NULL,
  `state` int NOT NULL,
  `type` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `vmq_pay_qrcode` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `pay_url` varchar(255) DEFAULT NULL,
  `price` double NOT NULL,
  `type` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `vmq_setting` (
  `vkey` varchar(255) NOT NULL,
  `vvalue` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`vkey`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `vmq_tmp_price` (
  `price` varchar(255) NOT NULL,
  `oid` varchar(255) NOT NULL,
  PRIMARY KEY (`price`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT IGNORE INTO `vmq_setting` (`vkey`, `vvalue`) VALUES
('user', 'admin'),
('pass', 'admin'),
('notifyUrl', ''),
('returnUrl', ''),
('key', ''),
('lastheart', '0'),
('lastpay', '0'),
('jkstate', '-1'),
('close', '5'),
('payQf', '1'),
('wxpay', ''),
('zfbpay', '');
```

### 这个脚本为什么可以反复执行

| 设计 | 作用 |
|---|---|
| 全部表名带 `vmq_` | 与发卡 `pay_` 系列物理隔离 |
| `CREATE TABLE IF NOT EXISTS` | 脚本里**没有任何 `DROP`**，不可能误删表 |
| 主键写在建表语句内，不用 `ALTER … ADD PRIMARY KEY` | 重复执行不会报 "Duplicate primary key" |
| `INSERT IGNORE` | 重复执行**不会把你改过的后台密码重置回 admin** |
| InnoDB + utf8mb4 | 支持事务；`param` 字段可存 emoji |

实测：连续导入两轮，发卡 `pay_order` 数据零变化，`vmq_setting` 中手工改过的 `pass` 与 `notifyUrl` 均保留。

## 5.4 模式 B（独立库）

若面板能建库：

1. 新建库（如 `vmq`），字符集 `utf8mb4`。
2. 导入 `vmq/vmq_standalone.sql`（表名**不带**前缀）。
3. `.env`：`DATABASE` 填新库名，`PREFIX` **留空**。

> 混用是本方案第二大坑：脚本带前缀 + `PREFIX` 留空 → `Table 'vmq.pay_order' doesn't exist`。

---

# 6. 配置 `.env`

## 6.1 全文

编辑 `vmq/.env`（ThinkPHP 8 用 `.env`，不再用 `config/database.php`）：

```ini
APP_DEBUG = false
APP_TRACE = false

[DATABASE]
TYPE = mysql
HOSTNAME = localhost
DATABASE = CHANGE_ME_DB_NAME
USERNAME = CHANGE_ME_DB_USER
PASSWORD = CHANGE_ME_DB_PASSWORD
HOSTPORT = 3306
CHARSET = utf8mb4
PREFIX = vmq_
DEBUG = false

[CACHE]
DRIVER = file

[SESSION]
DRIVER = file

[LOG]
LEVEL = error
```

## 6.2 逐字段

| 字段 | 填什么 | 填错的表现 |
|---|---|---|
| `APP_DEBUG` | 生产环境 **false** | true 会把堆栈和 SQL 暴露给访客 |
| `HOSTNAME` | `localhost`，连不上改 `127.0.0.1` | `SQLSTATE[2002] Connection refused` |
| `DATABASE` | 发卡库名（本次 `8le18cxzi`） | `Unknown database 'xxx'` |
| `USERNAME` | 面板数据库管理里的用户 | `SQLSTATE[1045] Access denied` |
| `PASSWORD` | 该用户的密码（**不是面板登录密码**） | 同上 |
| `CHARSET` | `utf8mb4` | 一般无感；极端情况中文/emoji 写入报错 |
| `PREFIX` | `vmq_`（**结尾下划线不能少**） | 见 6.3 |
| `CACHE`/`SESSION` | `file` | 改 redis 但没装 redis → 登录一直失败 |

## 6.3 三个致命误配

**① `PREFIX` 漏填 → 读到发卡数据**

```
表是 vmq_pay_order，PREFIX 留空 → 程序查 pay_order → 那是发卡的订单表
```

表现：V免签后台订单列表出现发卡订单；发卡订单被改成"已支付"。**发现后立即停用。**

**② `DATABASE` 填成别的库 → 建表建到别处**

表现：导入成功但程序报 `Table 'xxx.vmq_pay_order' doesn't exist`。核对 `.env` 的库名与导入时选中的库是否同一个。

**③ `PASSWORD` 填成面板密码 → 1045**

面板登录密码与数据库密码是两回事。在「数据库管理」里查。

## 6.4 验证

```
http://<域名>/vmq/public/index.php?s=/index/index/getReturn
→ {"code":1,"msg":"成功","data":null}
```

再打开：

```
http://<域名>/vmq/public/aaa.html
→ V免签后台登录页
```

后台能打开 = 数据库通（登录要查 `vmq_setting`）。

---

# 7. 伪静态：整个方案的心脏

## 7.1 一句话原理

> 发卡站的兜底规则会吞掉所有"没有实体文件"的路径；
> 我们要在它之前，为 `/vmq/public/` 和两个 App 路径开三条专用通道。

## 7.2 完整配置

把 `vmq/docs/nginx-vmq.conf` 的内容加进面板「伪静态」。下面是同一份，逐段标注来源：

```nginx
# ---------- [1] .php 白名单（本次要改这一行）----------
if ($uri ~* "^/(?!(?-i:index\.php|vmq/public/index\.php|vmq/public/qr-code/decode\.php)(/|$)).*\.php(/|$)") { return 404; }

# ---------- [2] 敏感目录（发卡自带，原样保留）----------
location ~* ^/(runtime|kernel|config|vendor)/ { return 404; }
location ~* ^/(app|extend)/ { return 404; }

# ---------- [2.1] V免签目录里的配置与依赖（本次新增，必加）----------
location ~* ^/vmq/(app|config|route|runtime|vendor|extend|docs)/ { return 404; }
location ~* ^/vmq/(\.env|\.git|composer\.json|composer\.lock|env\.example|think|build\.php|ver|README\.md)$ { return 404; }
location ~* ^/vmq/.*\.sql$ { return 404; }

# ---------- [3] 发卡兜底（发卡自带，原样保留）----------
location / {
    try_files $uri $uri/ /index.php?s=$uri&$args;
}

# ---------- [4] V免签接口转发（本次新增）----------
location /vmq/public/ {
    try_files $uri $uri/ @vmq_public;
}

location @vmq_public {
    rewrite ^/vmq/public/(.*)$ /vmq/public/index.php?s=/$1&$args last;
}

# ---------- [5] 监控端 App（本次新增）----------
location = /appHeart {
    rewrite ^ /vmq/public/index.php?s=/appHeart&$args last;
}

location = /appPush {
    rewrite ^ /vmq/public/index.php?s=/appPush&$args last;
}
```

### 改法（重要）

| 你的现状 | 怎么改 |
|---|---|
| 面板已有 [1][2][3] | **只替换 [1] 那一行**，再追加 [2.1]、[4]、[5]。整段粘贴会 `duplicate location`，nginx 直接起不来 |
| 全新主机 | 整段粘贴，然后确认面板的 `location ~ \.php$`（PHP 处理段）仍然存在 |

## 7.3 逐条解释

### [1] `.php` 白名单

```nginx
if ($uri ~* "^/(?!(?-i:index\.php|vmq/public/index\.php|vmq/public/qr-code/decode\.php)(/|$)).*\.php(/|$)") { return 404; }
```

* `$uri ~*` 大小写不敏感匹配。
* `(?!...)` 负向前瞻：**不**匹配括号里列出的路径。
* `(?-i:...)` 局部关闭大小写不敏感——`index.php` 必须严格小写，`Index.PHP` 不放行。
* `(/|$)` 要求路径在此结束或跟斜杠，避免 `index.php.bak` 之类被放行。

含义：**除了这三个入口，任何 `.php` 一律 404**。

三个例外各自的用途：

| 例外 | 为什么必须放行 |
|---|---|
| `index.php` | 发卡站入口 |
| `vmq/public/index.php` | V免签入口 |
| `vmq/public/qr-code/decode.php` | 上传微信/支付宝收款码时的识别接口 |

> **现场记录**：这一行是部署前期最大的坑。缺少 `vmq/public/index.php` 时，
> 所有 V免签请求都返回发卡的 404 页，看起来像"文件没上传"，其实文件好好的。
> 后来新增 `decode.php` 时又踩了一次：接口返回 404，前端只显示"识别接口调用失败"。

**`decode.php` 是唯一一个"独立 PHP 文件"白名单。** 以后若再新增独立 `.php`，必须加进来，否则一定 404。

### [2] 敏感目录

防止 `runtime/`（日志、缓存、Session）、`vendor/`（依赖源码）、`config/`（配置）、`app/`（业务代码）
被直接下载。**这一条不是可选的**——`runtime/session` 里是登录态文件。

### [2.1] V免签目录内的敏感文件

```nginx
location ~* ^/vmq/(app|config|route|runtime|vendor|extend|docs)/ { return 404; }
location ~* ^/vmq/(\.env|\.git|composer\.json|composer\.lock|env\.example|think|build\.php|ver|README\.md)$ { return 404; }
location ~* ^/vmq/.*\.sql$ { return 404; }
```

**这一段是本方案特有的，而且必须加。**

原因：常规部署里 web 根是 `…/vmq/public/`，`vmq/` 的其它目录天然在 web 之外。
而本方案把**站点根**当运行目录，`vmq/` 整个目录都落在 web 根内。不加这几条时，以下 URL 会被当静态文件下载：

| URL | 泄露什么 |
|---|---|
| `/vmq/.env` | **数据库账号密码**（最严重） |
| `/vmq/vmq_shared.sql` | 表结构 |
| `/vmq/composer.json` / `.lock` | 依赖版本 |
| `/vmq/runtime/log/*.log` | 错误堆栈、SQL 语句、文件路径 |
| `/vmq/docs/DEPLOY.md` | 部署文档 |
| `/vmq/app/...`、`/vmq/config/...` | 业务代码、配置 |

> 注意上面 [2] 的两条**只管站点根下**的 `runtime/`、`config/`、`vendor/`，
> 正则 `^/(runtime|...)` 匹配不到 `/vmq/runtime/`——这是很容易漏的地方。
> 本次部署就是在自查时才发现的：`/vmq/.env` 返回 200，内容里带着数据库密码。

这些正则都不匹配 `/vmq/public/` 下的正常资源，所以不会误伤静态页与接口。

验证（全部应为 404）：

```
/vmq/.env
/vmq/vmq_shared.sql
/vmq/composer.json
/vmq/docs/DEPLOY.md
/vmq/runtime/log/
```

再确认没误伤（应正常 200）：

```
/vmq/public/aaa.html
/vmq/public/js/global.js
/vmq/public/qr-code/decode.php
```

### [3] 发卡兜底

异次元发卡用 `index.php?s=<路径>` 路由，所有无实体路径必须交给它。
**它同时也是问题的来源**：它不区分"这是发卡的路径"还是"这是 V免签的接口"，一律吞下。

### [4] V免签接口转发（核心）

```nginx
location /vmq/public/ {
    try_files $uri $uri/ @vmq_public;
}
```

* 前缀比 [3] 的 `/` 更长 → nginx 优先用它。
* `try_files` 先找实体文件：`aaa.html`、`js/global.js`、`qr-code/decode.php` 都直接命中，走静态/PHP 处理。
* 找不到（`createOrder`、`getOrder`、`checkOrder`、`appHeart`…）→ `@vmq_public`。

```nginx
location @vmq_public {
    rewrite ^/vmq/public/(.*)$ /vmq/public/index.php?s=/$1&$args last;
}
```

* 把 `/vmq/public/createOrder` 改写成 `/vmq/public/index.php?s=/createOrder`。
* `&$args` 必须保留：下单参数（`payId`、`sign`…）全在查询串里，丢了就变成"缺少参数"。
* 用 `last` 重新走一遍 location 匹配，让 PHP 处理段接手。

**两个必须注意的点：**

| 写法 | 后果 |
|---|---|
| `location ^~ /vmq/public/` | `^~` 会让该前缀下**所有**请求跳过正则匹配，包括 `location ~ \.php$` → PHP 不执行，`decode.php` 源码被当文本下载 |
| 忘记 `&$args` | 接口全部返回"请传入商户订单号"这类缺参错误 |

### [5] 监控端 App

监控端 App 不请求 `/vmq/public/appHeart`，而是请求**站点根**的 `/appHeart`、`/appPush`。
必须用 `location =`（精确匹配，优先级最高）：

```nginx
location = /appHeart {
    rewrite ^ /vmq/public/index.php?s=/appHeart&$args last;
}
```

> **现场记录**：后台「监控端设置」里显示的绑定内容是 `域名/密钥`（只有主机名，没有路径）。
> App 扫到后就去 `http://域名/appHeart` 心跳。缺这两条 location 时，心跳打到发卡站，
> 返回一整页 HTML，App 判定"服务器无响应"，后台一直显示"监控端未绑定"。

## 7.4 location 匹配优先级（为什么顺序不能随便调）

nginx 不是"从上到下"，而是：

```
1. location = /path     精确匹配         ← 最高
2. location ^~ /prefix/ 前缀且停止正则
3. location ~ / ~*      正则（按出现顺序）
4. location /prefix/    普通前缀（最长者优先）
```

所以：

* `location = /appHeart` 一定命中，不会被 `location /` 抢走。
* `location /vmq/public/`（普通前缀，比 `/` 长）在"无正则命中"时优先于 `/`。
* `decode.php` 的请求同时满足 `/vmq/public/` 前缀与 `\.php$` 正则 → **正则赢** → PHP 执行。

> **验证正则不要用 Python**：`(?-i:)` 是 PCRE 专有语法，Python `re` 会报错。
> 用 `php -r "var_dump(preg_match('...', $uri));"` 验证。

## 7.5 验证（不用猜，看返回内容）

| # | 请求 | 正确返回 | 错误返回的含义 |
|---|---|---|---|
| 1 | `/vmq/public/createOrder` | `{"code":-1,"msg":"请传入商户订单号","data":null}` | 一整页发卡 HTML → [4] 没生效 |
| 2 | `/vmq/public/getOrder` | `{"code":-1,"msg":"云端订单编号不存在","data":null}` | 同上 |
| 3 | `/vmq/public/checkOrder` | `{"code":-1,"msg":"订单ID不能为空","data":null}` | 同上 |
| 4 | `/vmq/public/qr-code/decode.php` | `{"code":-1,"msg":"请使用 POST 方式提交","data":null}` | 404 → [1] 白名单没加 |
| 5 | `/vmq/public/aaa.html` | 后台登录页 | 404 → 解压层级错 |
| 6 | `/vmq/public/js/global.js` | JS 源码，类型 `application/javascript` | 404 → 层级错 |
| 7 | `/` | 发卡首页 | 异常 → 改动误伤发卡 |

**判断口诀：**

* 返回 **JSON**（哪怕是"参数缺失"）→ 已经进入 V免签业务层，链路通。
* 返回 **整页 HTML**（发卡站页面）→ 没进 V免签，是伪静态问题。
* 返回 **404 纯文本/发卡 404 页** → 是白名单或层级问题。

## 7.6 回滚

| 想撤什么 | 操作 |
|---|---|
| 只撤 V免签转发 | 删除 `location /vmq/public/` 与 `@vmq_public` |
| 只撤 App 转发 | 删除两条 `location = /appHeart|appPush` |
| 撤白名单改动 | 把 [1] 那一行还原成只有 `index\.php` 的版本 |

删掉 [4] 后，V免签接口会重新退回"返回发卡 HTML"的状态，但**已支付订单与数据不受影响**。

## 7.7 为什么不用 `.htaccess`

早期尝试过在 `vmq/` 下放 `.htaccess` 做跳转与重写。实测：请求 `.htaccess` 直接返回文件原文
（`rewrite-ok`），说明 **Apache 的 rewrite 模块没有接管这个站点**，Nginx 也不会读 `.htaccess`。
这条路在本类面板上完全无效。

`.htaccess` 文件留在包里无害（`public/.htaccess` 是上游自带的），但**不要指望它生效**。

---

# 8. 权限与 PHP 运行环境

## 8.1 权限

| 路径 | 权限 | 说明 |
|---|---|---|
| 所有文件 | 644 | 打包时应写入 644；600 会导致 nginx 读不到 → 403 |
| 所有目录 | 755 | |
| `vmq/runtime/` | 755 且可写 | 日志、缓存、Session；不可写会白屏 |
| `vmq/public/qr-code/` | 755 且可写 | 解码时可能写临时文件 |

> **现场记录**：早期包里文件权限是 600（Windows 打包的默认值），上传后整站 HTML 全部 403。
> 现象极具误导性——"HTML 都打不开"通常先怀疑伪静态，实际是文件属主/权限。
> 判断方法：面板文件管理看权限列；`chmod 644` 后立刻恢复。

## 8.2 扩展

| 扩展 | 用途 | 缺失表现 |
|---|---|---|
| `pdo_mysql` | 数据库 | 启动即报错 |
| `curl` | 回调商户、补单 | 补单"无响应或超时" |
| `gd` | 生成/校验二维码图片 | 上传二维码报"缺少 GD 扩展" |
| `mbstring` | 中文截断、编码 | 日志乱码，`mb_substr` 报错 |
| `openssl` | HTTPS（如启用） | — |
| `zip` | 解压/打包 | 面板解压失败 |
| `fileinfo` | 框架文件响应 | 报 `finfo` 相关错误（本方案主流程不依赖） |

## 8.3 禁用函数

本方案不使用 `exec`、`system`、`shell_exec`、`passthru`。
可保持面板默认禁用状态；**不要**为了"排查方便"去开 `exec`。

## 8.4 OPcache（最容易"改了等于没改"的原因）

虚拟主机常设：

```ini
opcache.enable=1
opcache.validate_timestamps=0
```

`validate_timestamps=0` 意味着 **PHP 永不检查文件是否被修改**，改完代码仍执行旧字节码。

表现：

* 覆盖了 `Index.php`，但 `build=` 还是旧的
* 改了 HTML（HTML 不过 OPcache，通常没问题）
* 改了 `.env`，配置不生效

处理：

1. 面板「PHP 设置」→ 重载 / 重启 PHP；
2. 或临时把 `opcache.validate_timestamps` 设为 1 并设 `revalidate_freq=2`；
3. 或改文件名再改回来（触发 mtime 变化），但这只是权宜。

**判断顺序**：改了 PHP 无效 → ① 传错目录？② 字节数对不对？③ OPcache 刷新了吗？三件事排查完再改代码。

---

# 9. 首次登录与基础配置

## 9.1 入口

```
http://<域名>/vmq/public/aaa.html
```

默认 `admin` / `admin`，登录后弹使用协议，确认进入后台。

> **为什么是 `aaa.html` 而不是 `admin/`**：伪装入口，减少被扫描。
> 真正的后台页在 `public/admin/` 下，但都是**片段**（没有 `<html>`、没有 `<meta charset>`），
> 直接访问会乱码——见 9.6。

## 9.2 立刻改密码

「系统设置」→ 修改账号密码 → 保存 → **退出重登验证**。

密码明文存在 `vmq_setting.pass`，没有哈希。这是原版设计，不要以为它加密了。

## 9.3 通讯密钥（key）

「系统设置」页首次加载时，如果 `key` 为空，程序会自动生成 32 位随机串并写库。

这个 key 是**整套系统对接的根**：

| 用途 | 算法 |
|---|---|
| 下单验签 | `md5(payId + param + type + price + key)` |
| 回调商户 | `md5(payId + param + type + price + reallyPrice + key)` |
| 监控端心跳 | `md5(t + key)` |
| 监控端推送 | `md5(type + price + t + key)` |

必须与**异次元发卡对应支付通道里填的密钥**逐字节一致。差一个空格、一个换行、大小写不同，都会导致：

* 下单：`{"code":-1,"msg":"签名错误"}`
* 回调：发卡返回 `{"code":0,"msg":"fail"}`

> **现场记录**：补单时反复出现 `{"code":0,"msg":"fail"}`，最初怀疑是签名算法写错，
> 实际算法与官方一致；真正原因是两边 key 不一致（或一边为空）。
> 排查工具：补单返回的 `data.keyLen`——如果为 0，说明 V免签这边 key 是空的。

## 9.4 收款码

两条路径，任选：

**A. 系统设置页**（推荐，单人单码）

「系统设置」→ 微信/支付宝 → 点「上传二维码」→ 选一张带金额的收款码截图 → 自动识别内容 → 保存。

**B. 收款码管理**（多金额多码）

「微信二维码 → 添加」→ 可一次选多张 → 逐行填金额 → 保存。
这类页面支持批量，适合"固定金额"场景。

识别原理：先用浏览器本地库（`llqrcode.js`）解码；解不出再 POST 到 `public/qr-code/decode.php`。

> **现场记录**：微信上传一直"处理中"转圈，查了三层原因：
> ① 原接口 `test.php` 开头检查 `$_SESSION['think']`（TP5.1 的键名，TP8 没有）→ 直接输出 `error`；
> ② 原接口先调远程 `cli.im`（超时 60 秒），再把临时文件写到不存在的 `./image/`；
> ③ 原解码库是 PHP 5/7 时代代码，PHP 8 下抛 `Object of class GdImage could not be converted to string`。
> 最终新增 `decode.php`（用 vendor 里的 `\Zxing\QrReader`）替代，前端只改微信分支。

**上传 413 的预防**：手机截图常 2～5 MB，base64 后再涨 1/3。前端已做压缩：
最长边 1400px、JPEG 0.92，通常压到 200～400 KB。

## 9.5 订单与超时

| 设置 | 默认 | 说明 |
|---|---|---|
| `close` | 5 | 订单超时分钟数；每次下单时顺带清理过期未支付单 |
| `payQf` | 1 | 金额重复时的微调方向 |

**关于"实际付款金额和下单金额不一样"**：这是设计如此，不是 bug。

```
下单 0.01 元 → 转成分 1 → 写入 tmp_price 占位（主键 price=1-1，即"1分/微信"）
若 1 分已被占用 → 按 payQf 调整：1 变 2 分（0.02 元）
```

所以你会看到 `price=0.01` 而 `reallyPrice=0.02`。**用户实际扫出来的是 0.02，回调里两个值都带**，
商户侧应对 `reallyPrice` 做金额校验。

## 9.6 片段页为什么乱码（这不是故障）

`public/admin/setting.html`、`jk.html`、`wxqrcodelist.html`、`zfbqrcodelist.html`
都**不是完整 HTML**：没有 `<html>`、没有 `<meta charset>`。它们由后台主页通过

```js
$('#LAY_preview').load('admin/setting.html')
```

注入到一个 `<div>` 里（不是 iframe）。所以：

* 单独访问 `…/vmq/public/admin/setting.html` → 乱码 / 无样式 → **正常**
* 从 `aaa.html` 点菜单进入 → 正常

唯一完整的是 `payPage/pay.html`（它是给用户直接打开的支付页）。

---

# 10. 监控端 App 绑定

## 10.1 它是什么

V免签的收款靠一台 Android 手机：

```
用户扫码付款 → 手机收到微信/支付宝的到账通知
                    │
                    ▼
            监控端 App 读取通知
                    │  匹配金额与类型
                    ▼
        POST /appPush  →  V免签置订单为已支付 → 回调发卡站发货
```

App 不监听网络流量，只读**通知栏**。所以必须给通知读取权限，并保证 App 不被系统杀后台。

## 10.2 下载

后台「监控端设置」页底部两个按钮：

| 按钮 | 指向 |
|---|---|
| 下载监控端 | `../v.apk`（即 `vmq/public/v.apk`，包内自带，约 1.9 MB） |
| 最新版监控端下载 | GitHub `szvone/vmqApk` releases |

## 10.3 绑定：二维码里到底是什么

后台「监控端设置」页会显示两样东西：

```
配置数据：resfox.dpdns.org/3f2a9c8e1b7d4a6f...
配置二维码：一张二维码，内容与上面完全一致
```

这行内容的生成逻辑（`public/admin/jk.html`）：

```js
var img = window.location.host + "/" + data.data.key;
$("#input").val(img);
$("#pzqrcode").attr("src", "index.php?s=/enQrcode&url=" + encodeURIComponent(img));
```

即 **`主机名/通讯密钥`**。注意：**它只带主机名，不带 `/vmq/public/` 路径。**

App 解析出 `主机名` 后，固定请求：

```
GET http://<主机名>/appHeart?t=<时间戳>&sign=md5(t+key)
```

这就是第 7 章必须加 `location = /appHeart` 的原因——否则心跳打到发卡站，返回 HTML，
App 认为"服务器无响应"，后台一直显示"监控端未绑定"。

> **现场记录**：该页原本用 `location.href` 拼地址，在带路径的部署下会把 `/vmq/public/` 带进二维码，
> 导致 App 请求 `/vmq/public/appHeart`（该路径不存在）。改为 `location.host` 后，
> 二维码只剩主机名，再由伪静态把根路径 `/appHeart` 转发到 V免签——两边对齐。

## 10.4 绑定步骤

1. 后台「监控端设置」→ 用 App 扫描「配置二维码」。
2. App 提示绑定成功 → 后台刷新，状态应变为「运行正常」。
3. 保持 App 在后台常驻：

| 手机设置 | 值 |
|---|---|
| 通知使用权 | 允许（Android 5+「通知读取权限」） |
| 电池优化 | 不限制 / 允许后台 |
| 自启动 | 允许 |
| 锁屏清理 | 加入白名单 |

## 10.5 状态判读

`vmq_setting.jkstate` 三态：

| 值 | 后台显示 | 含义 |
|---|---|---|
| `-1` | 监控端未绑定，请您扫码绑定 | 从未收到过心跳 |
| `0` | 监控端已掉线，请您检查 App 是否正常运行 | 收到过，但超过阈值没心跳 |
| `1` | 运行正常 | 心跳正常 |

`lastheart` / `lastpay` 是时间戳，后台会格式化成 `YYYY-MM-DD HH:mm:ss`。

> **下单前置条件**：`createOrder` 会检查 `jkstate`，不等于 `1` 直接返回
> `{"code":-1,"msg":"监控端状态异常，请检查"}`。所以"下单报监控端异常"时，
> 先解决心跳，不要怀疑发卡或密钥。

## 10.6 推送（真正的到账判定）

App 收到到账通知后调用：

```
POST/GET /appPush?t=<时间戳>&type=<1|2>&price=<金额，元>&sign=md5(type+price+t+key)
```

服务端行为：

1. 校验签名（容错三种拼接方式）。
2. 更新 `lastpay`。
3. 按 `really_price = price` + `state = 0` + `type = type` 找订单。
4. **找到** → 先立即返回 `{"code":1,"msg":"成功"}`（避免 App 超时），再置 `state=1`、清理 `tmp_price`、回调商户。
5. **找不到** → 插入一条 `order_id` 以「无订单转账-」开头的记录，`state=1`，返回"无匹配订单，已记录为无订单转账"。

第 5 种情况是"有人给你转了钱但没有对应订单"，后台能看到，便于对账。

---

# 11. 与异次元发卡对接

## 11.1 在发卡后台配置通道

异次元发卡 → 支付设置/支付通道 → 新增 → 选择 **V免签**（不同版本可能叫「个人免签」「V免签收款」）。

| 字段 | 填什么 | 注意事项 |
|---|---|---|
| 接口地址 / 网关 | `http://<域名>/vmq/public/` | **结尾斜杠不能少** |
| 商户ID | 可留空或填任意标识 | V免签不校验商户ID，`payId` 由发卡生成 |
| 通讯密钥 | 与 V免签后台 `key` **逐字节一致** | 差一个字符就 `fail` |

**为什么结尾斜杠不能少**：发卡会把 `createOrder` 直接拼在接口地址后面。
填 `…/vmq/public/` → `…/vmq/public/createOrder` ✅
填 `…/vmq/public` → `…/vmq/publiccreateOrder` ❌（落到发卡站或 404）

## 11.2 接口契约

### 下单

```
GET/POST  http://<域名>/vmq/public/createOrder
```

| 参数 | 必填 | 说明 |
|---|---|---|
| `payId` | ✅ | 商户订单号（发卡的订单号） |
| `type` | ✅ | `1` 微信，`2` 支付宝 |
| `price` | ✅ | 订单金额（元），必须 > 0 |
| `sign` | ✅ | `md5(payId + param + type + price + key)` |
| `param` | ❌ | 自定义参数，原样回传 |
| `notifyUrl` | ❌ | 异步通知地址；不传用后台默认 |
| `returnUrl` | ❌ | 同步跳转地址；不传用后台默认 |
| `isHtml` | ❌ | `1` 返回跳转到支付页的 JS，`0`（默认）返回 JSON |

成功响应：

```json
{"code":1,"msg":"成功","data":{
  "payId":"202611270001",
  "orderId":"202611271530451234",
  "payType":"1",
  "price":"0.01",
  "reallyPrice":"0.02",
  "payUrl":"wxp://f2f0...",
  "isAuto":1,
  "state":0,
  "timeOut":"5",
  "date":1795851045
}}
```

| 字段 | 注意 |
|---|---|
| `orderId` | **V免签内部订单号**，查单/关单都用它，不是 `payId` |
| `price` | 下单金额 |
| `reallyPrice` | 实际扫码金额（可能因去重微调 ±0.01） |
| `payUrl` | 收款码**内容**字符串，不是网址。支付页用它生成二维码 |
| `timeOut` | 超时分钟数 |

常见失败响应：

| 返回 | 原因 |
|---|---|
| `请传入商户订单号` | 缺 `payId` |
| `签名错误` | key 不一致或拼接顺序错 |
| `监控端状态异常，请检查` | `jkstate != 1` |
| `微信支付未配置` / `支付宝支付未配置` | `vmq_setting.wxpay`/`zfbpay` 为空 |
| `订单号已存在` | 同一 `payId` 重复下单 |
| `订单超出负荷，请稍后重试` | `tmp_price` 连续 10 次都抢占失败（金额区间被占满） |

### 查单

```
http://<域名>/vmq/public/getOrder?orderId=<V免签订单号>
```

返回订单详情，含 `state`。**参数是 `orderId`，不是 `payId`。**

### 查支付状态

```
http://<域名>/vmq/public/checkOrder?orderId=<V免签订单号>
```

### 支付页

```
http://<域名>/vmq/public/payPage/pay.html?orderId=<V免签订单号>
```

静态页；页面内轮询 `checkOrder`，并展示二维码。

## 11.3 签名算法汇总

| 场景 | 算法 | 参数顺序 |
|---|---|---|
| 下单 | `md5(payId + param + type + price + key)` | 固定，`param` 为空则空串 |
| 回调商户 | `md5(pay_id + param + type + price + really_price + key)` | 注意 `really_price` 是数据库字段值 |
| 心跳 | `md5(t + key)` | |
| 推送 | `md5(type + price + t + key)` | |

**调试签名**：把两边参与拼接的字符串打印出来逐字符比对（长度、尾部空格、换行）。
PHP 的 `md5()` 输出 32 位小写十六进制。

## 11.4 异步回调（V免签 → 发卡）

付款确认后，V免签请求商户的 `notify_url`：

```
GET http://<域名>/user/pay/notify/xxx?payId=...&param=...&type=1&price=0.01&reallyPrice=0.02&sign=...
```

商户必须返回 **纯文本 `success`**（小写，无引号、无 JSON）才算确认。

| 商户返回 | V免签的处理 |
|---|---|
| `success` | 订单保持 `state=1` |
| 其它任何内容（`fail`、JSON、HTML） | 订单置 `state=2`（已收款但通知失败） |

`state=2` 的订单不会自动重试，需要到发卡站手动补单，或在 V免签后台点「补单」。

> **发卡返回 `{"code":0,"msg":"fail"}` 的含义**：请求到了，但验签或订单匹配没过。
> 按概率排序：① 两边通讯密钥不一致 ② 该单在发卡侧已处理过（拒绝重复回调）③ 金额不符。

## 11.5 补单（后台「订单列表 → 补单」）

### 语义

补单 = **管理员确认这笔钱确实到了**。所以正确顺序是：先在本系统置为已支付，再通知商户。
商户没确认，不该让"确认收款"这件事本身作废。

### 三种结果

| 情况 | 后端返回 | 后端动作 | 前端提示 |
|---|---|---|---|
| 商户返回 `success` | `code=1`，`callback=success` | 置已支付 + 清 `tmp_price` | 「操作成功」 |
| 商户返回其它 | `code=1`，`callback=fail` | **仍然置已支付**，并写 `runtime/setbd_notify.log` | 弹窗显示 `msg`（含商户原文，如 `{"code":0,"msg":"fail"}`） |
| 订单没有 `notify_url` | `code=1`，`callback=skipped` | 只置已支付 | 弹窗显示「已标记支付；该订单无通知地址」 |

### 可选参数

| 参数 | 作用 |
|---|---|
| `strict=1` | 严格模式：商户没确认就**回滚**成未支付（旧行为） |
| `mode=local` | 只在本系统置已支付，不通知商户 |
| `method=post` | 改用 POST 回调（应对只认 POST 的通道） |

请求示例：

```
http://<域名>/vmq/public/index.php?s=/admin/index/setBd&id=12
http://<域名>/vmq/public/index.php?s=/admin/index/setBd&id=12&method=post
```

### 返回里的诊断字段

```json
{"code":1,"msg":"已标记支付，发卡站未确认：{\"code\":0,\"msg\":\"fail\"}",
 "data":{"method":"GET","notifyUrl":"http://.../user/pay/notify/xxx",
         "requestUrl":"http://...&sign=...","price":"0.01","reallyPrice":"0.02",
         "sign":"3f2a...","keyLen":32,"callback":"fail","resp":"{\"code\":0,\"msg\":\"fail\"}"}}
```

| 字段 | 怎么用 |
|---|---|
| `keyLen` | **0 表示 V免签这边通讯密钥是空的** |
| `notifyUrl` | 确认打的是发卡的支付回调入口，不是首页 |
| `method` | 通道是否只认 POST |
| `sign` / `requestUrl` | 与发卡侧日志比对签名 |

### 为什么原来的补单会报"页面错误"

移植版早期把补单实现成"更新 `pay_qrcode.state`"，而该表**没有 `state` 列**：

```
SQLSTATE[42S22]: Column not found: 1054 Unknown column 'state'
```

TP 未捕获异常 → `app_debug=false` 时统一显示「页面错误！请稍后再试～」。
所以看到这句话，**先查 SQL 与 PHP，不要查权限**。

现在的 `setBd()` 外层包了 `try/catch (\Throwable)`，任何异常都返回 JSON（`code=-9`）并写
`runtime/setbd_error.log`，不会再出现白屏。

## 11.6 全链路时序

```
发卡站                          V免签                        监控端 App
  │                              │                              │
  ├─ createOrder(payId,sign) ───►│                              │
  │                              ├─ 校验 sign / jkstate          │
  │                              ├─ tmp_price 占位（金额去重）    │
  │◄── orderId, reallyPrice ─────┤                              │
  ├─ 展示二维码（payUrl）        │                              │
  │        用户扫码付款 ──────────────────────────────────────►│
  │                              │◄── appPush(type,price,sign) ──┤
  │                              ├─ 匹配 really_price+type+state=0
  │                              ├─ state=1，清 tmp_price        │
  │◄── notify(payId,...,sign) ───┤                              │
  ├─ 验签 + 校金额               │                              │
  ├─ 发货（返回卡密）            │                              │
  ├── "success" ────────────────►│                              │
  │                              │  (非 success → state=2)      │
```

---

# 12. 全链路验收清单

按顺序做，前一组不过不要进下一组。

## A. 基础可达（5 项）

| # | 操作 | 预期 |
|---|---|---|
| A1 | `http://<域名>/` | 发卡首页正常 |
| A2 | `http://<域名>/vmq/public/aaa.html` | V免签登录页 |
| A3 | `http://<域名>/vmq/public/js/global.js` | 返回 JS，非 404 |
| A4 | `http://<域名>/vmq/public/index.php?s=/admin/index/index` | `by:vone build=v5-20261127` |
| A5 | `http://<域名>/vmq/.env` | **404**（能下载 = [2.1] 未加，数据库密码已泄露） |

## B. 接口路由（4 项）

| # | 操作 | 预期 |
|---|---|---|
| B1 | `/vmq/public/createOrder` | `{"code":-1,"msg":"请传入商户订单号"}` |
| B2 | `/vmq/public/getOrder` | `{"code":-1,"msg":"云端订单编号不存在"}` |
| B3 | `/vmq/public/checkOrder` | `{"code":-1,"msg":"订单ID不能为空"}` |
| B4 | `/vmq/public/qr-code/decode.php` | `{"code":-1,"msg":"请使用 POST 方式提交"}` |

> B1–B3 若返回整页发卡 HTML → 伪静态 [4] 未生效；B4 若 404 → 白名单未加 `decode.php`。

## C. 后台功能（6 项）

| # | 操作 | 预期 |
|---|---|---|
| C1 | 登录（admin/admin） | 进入后台，弹出使用协议 |
| C2 | 改密码 → 退出 → 新密码登录 | 成功 |
| C3 | 系统设置页 | 正常渲染，通讯密钥为 32 位 |
| C4 | 上传微信收款码 | 识别成功，显示二维码预览 |
| C5 | 上传支付宝收款码 | 同上 |
| C6 | 微信二维码 → 添加（批量页） | 选图后能识别出内容，填金额可保存 |

## D. 监控端（3 项）

| # | 操作 | 预期 |
|---|---|---|
| D1 | App 扫码绑定 | 绑定成功 |
| D2 | 后台刷新 | 状态「运行正常」，最后心跳有值 |
| D3 | 手机收一笔小额转账 | 最后收款时间更新；若无对应订单，出现「无订单转账-」记录 |

## E. 下单与支付（5 项）

| # | 操作 | 预期 |
|---|---|---|
| E1 | 发卡站下一单（1 分钱） | 跳转/展示支付二维码 |
| E2 | V免签后台订单列表 | 出现该订单，金额含微调（如 0.02） |
| E3 | 扫码实付 | 订单变已支付 |
| E4 | 发卡站订单 | 自动变为已支付并给出卡密 |
| E5 | V免签订单 `state` | `1`（若回调失败为 `2`） |

## F. 补单（4 项）

| # | 操作 | 预期 |
|---|---|---|
| F1 | 对未支付订单点「补单」 | 弹窗提示结果（成功 / 发卡未确认 / 无通知地址） |
| F2 | 提示成功后刷新列表 | 该单已支付 |
| F3 | 对 `state=2` 的订单补单 | 商户确认后变 `1` |
| F4 | 传 `strict=1` 且商户拒绝 | 回滚为未支付，提示「已回滚为未支付」 |

## G. 回滚能力（3 项）

| # | 操作 | 预期 |
|---|---|---|
| G1 | 临时改坏 `vmq/app/controller/admin/Index.php`（加个语法错） | 发卡首页仍 200（互不影响）；后台报错 |
| G2 | 改回后重载 PHP | 恢复正常 |
| G3 | 删掉 `vmq/docs/` | 前后台均不受影响 |

---

# 13. 本方案对上游源码的全部改动

> 这一章是"为什么不能直接用上游包"的答案。所有改动均已在 PHP 8.2 + MariaDB 下验证。

## 13.1 代码改动

| # | 文件 | 改动 | 原因 |
|---|---|---|---|
| 1 | `app/controller/index/Index.php` | 分页参数加默认值 `(int)…?:1` | PHP 8 严格类型下 `page(null)` 抛 `TypeError`，订单/二维码列表直接 500 |
| 2 | 同上 | `tmp_price` 的原生 SQL 改为跟随表前缀 | 共用库必须带 `vmq_` 前缀，写死表名会污染发卡库 |
| 3 | 同上 | 构造函数里检测 `tmp_price` 是否存在，缺则建 | 共用库少导入一张表时给出明确报错，而不是 500 |
| 4 | `app/controller/admin/Index.php` | 重写 `setBd()` | 移植版误更新 `pay_qrcode.state`（该表无此列）→ 1054 |
| 5 | 同上 | 加 `SETBD_BUILD` 常量 + `try/catch` + 错误日志 | 让"是否生效"可自证，异常不再白屏 |
| 6 | `public/qr-code/decode.php` | **新增** | 旧 `test.php` 在 PHP 8 下三重失效（见 9.4） |
| 7 | `public/admin/setting.html` | 微信分支改调 `decode.php`，加 canvas 压缩 | 上传转圈 / 413 |
| 8 | `public/admin/addwxqrcode.html`<br>`public/admin/addzfbqrcode.html` | 兜底识别改调 `decode.php`，加压缩与错误提示 | 菜单「添加二维码」页仍调旧的 `test.php`，PHP 8 下必坏 |
| 9 | 11 个前端 HTML | 接口前缀统一为 `index.php?s=/xxx` | 本机房 `index.php/xxx`（PATH_INFO）不可用 |
| 10 | 同上 | 二维码图片地址从相对 `enQrcode?url=` 改为 `index.php?s=/enQrcode&url=` | 相对路径会落到不存在的子目录 |
| 11 | 同上 | `url` 参数统一 `encodeURIComponent()` | 收款码内容含 `://`、`?`，不编码会被截断 |
| 12 | `vendor/composer/*` 三件套 | 重新生成优化 classMap | 上游在 Windows 生成，classmap 路径大小写与 Linux 磁盘不一致 → 类找不到 |
| 13 | `.env` | 新增 | TP8 用 `.env`，不再用 `config/database.php` |
| 14 | 根 `index.php` / `index.html` | 改为 200 + HTML/meta 跳转 | 本机房把「只有 Location 头的 302」改写为 404 并丢弃响应体 |
| 15 | 移除作者原始 `vmq.sql` | 删除 | 表名与发卡同名，误导入会破坏发卡数据 |

## 13.2 交付文件中已固定的字节数

上传后可用于核对"是否真的覆盖成功"：

| 文件 | 字节数 |
|---|---|
| `app/controller/admin/Index.php` | **20354** |
| `public/admin/orderlist.html` | **10441** |
| `public/admin/setting.html` | **17255** |
| `public/admin/jk.html` | **3788** |
| `public/admin/wxqrcodelist.html` | **2577** |
| `public/admin/zfbqrcodelist.html` | **2576** |
| `public/payPage/pay.html` | **9179** |
| `public/qr-code/decode.php` | **2985** |
| `public/admin/addwxqrcode.html` | **7516** |
| `public/admin/addzfbqrcode.html` | **7305** |

> 差异哪怕 1 字节，都说明覆盖的不是这一版。面板文件管理里能直接看到大小。

## 13.3 明确**不要**做的事

以下几件事在部署过程中被验证为错误方向，写下来避免重犯：

| 不要做 | 为什么 |
|---|---|
| 改 `站点根/index.php` 做入口分流 | 会把发卡站打挂。实测两次事故都源于此。正确做法是伪静态 + 子目录 |
| 用 `.htaccess` 做跳转 | 本类面板不加载 `.htaccess`，请求它只会返回文件原文 |
| 用 302 做跳转 | 本机房把无 body 的 302 改写为 404 |
| 用 `index.php/xxx`（PATH_INFO） | 该形式在本机房 404，必须用 `?s=/xxx` |
| 删除 `declare(strict_types=1)` 来"绕过报错" | 它必须是文件第一条语句；报错应改调用方，不是删声明 |
| 给 `location /vmq/public/` 加 `^~` | 会跳过 `\.php$` 正则，PHP 不执行 |
| 直接导入作者原始 `vmq.sql` | 表名与发卡冲突 |
| 叠加多个历史补丁包 | 会互相覆盖，最终版本不可控。只用 `vmq-final-v6.zip` |

---

## 13.4 关键代码：补单通知（最终实现）

文件：`app/controller/admin/Index.php` → `setBdRun()`。这段是整套系统里最容易出错、也最需要"可自证"的地方。

**① 先置已支付，再通知**（顺序是这一版的核心改动）

```php
$strict    = ((string) Request::param('strict', '')) === '1';
$mode      = (string) Request::param('mode', '');
$wasPaid   = ((int) $order['state'] === 1);
$notifyUrl = isset($order['notify_url']) ? trim((string) $order['notify_url']) : '';

// 补单的本质是"管理员确认这笔钱到了"，所以先落地，再通知商户
if (!$wasPaid) {
    Db::name('pay_order')->where('id', $id)->update(array(
        'state'    => 1,
        'pay_date' => time()
    ));
    if (!empty($order['order_id'])) {
        Db::name('tmp_price')->where('oid', $order['order_id'])->delete();
    }
}

if ($mode === 'local' || $notifyUrl === '') {
    return json($this->getReturn(1,
        ($notifyUrl === '') ? '已标记支付；该订单无通知地址' : '已标记支付；已跳过通知',
        array('id' => $id, 'build' => self::SETBD_BUILD, 'callback' => 'skipped')));
}
```

**② 签名与请求**（与原版协议完全一致，`really_price` 用下划线字段）

```php
$keyRow = Db::name('setting')->where('vkey', 'key')->find();
$key    = $keyRow ? (string) $keyRow['vvalue'] : '';

$payId       = isset($order['pay_id'])       ? (string) $order['pay_id']       : '';
$param       = isset($order['param'])        ? (string) $order['param']        : '';
$type        = isset($order['type'])         ? (string) $order['type']         : '';
$price       = isset($order['price'])        ? (string) $order['price']        : '';
$reallyPrice = isset($order['really_price']) ? (string) $order['really_price'] : '';

$sign = md5($payId . $param . $type . $price . $reallyPrice . $key);

$qs = 'payId='      . urlencode($payId)
    . '&param='     . urlencode($param)
    . '&type='      . urlencode($type)
    . '&price='     . urlencode($price)
    . '&reallyPrice=' . urlencode($reallyPrice)
    . '&sign='      . $sign;

$url = (strpos($notifyUrl, '?') === false) ? $notifyUrl . '?' . $qs : $notifyUrl . '&' . $qs;

$method = strtolower((string) Request::param('method', 'get'));
if ($method === 'post') {
    $re = $this->getCurl($notifyUrl, $qs);   // 第二个参数非 0 即 POST
} else {
    $method = 'get';
    $re = $this->getCurl($url);
}
$txt = is_string($re) ? trim($re) : '';
```

**③ 结果分支**（`success` 才算商户确认；其余仍然保留已支付，除非 `strict`）

```php
if ($txt !== '' && strtolower($txt) === 'success') {
    return json($this->getReturn(1, '补单成功', $diag));
}

// 商户没确认：记日志，供事后比对
@file_put_contents(app()->getRuntimePath() . 'setbd_notify.log',
    date('Y-m-d H:i:s') . ' id=' . $id . ' url=' . $url . ' resp=' . $txt . "\n", FILE_APPEND);

if ($strict) {
    Db::name('pay_order')->where('id', $id)->update(array('state' => 0, 'pay_date' => 0));
    return json($this->getReturn(-2, '已回滚为未支付：' . $snip, $diag));
}

return json($this->getReturn(1, '已标记支付，发卡站未确认：' . $snip, $diag));
```

**④ 外层兜底**（保证任何异常都是 JSON，不再出现白页）

```php
public function setBd() {
    try {
        return $this->setBdRun();
    } catch (\Throwable $e) {
        $where = basename($e->getFile()) . ':' . $e->getLine();
        @file_put_contents(app()->getRuntimePath() . 'setbd_error.log',
            date('Y-m-d H:i:s') . ' [' . self::SETBD_BUILD . '] ' . $e->getMessage() . ' @' . $where . "\n",
            FILE_APPEND);
        return json(array(
            'code' => -9,
            'msg'  => '补单异常[' . self::SETBD_BUILD . ']：' . $e->getMessage(),
            'data' => array('where' => $where, 'build' => self::SETBD_BUILD)
        ));
    }
}
```

**⑤ 前端配套**（`public/admin/orderlist.html`，只保留两类反馈）

```js
function showBdResult(res){
    res = res || {};
    var d = res.data || {};
    // skipped 表示"订单没有通知地址"，属于必须告知的情况，不能当成功静默
    if (res.code == 1 && d.callback !== 'fail' && d.callback !== 'skipped'){
        layer.msg('操作成功');
        return;
    }
    var msg = res.msg || '补单失败，请稍后重试';
    msg = String(msg).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;');
    layer.alert(msg, {title:'补单结果', area:['420px','auto'], shadeClose:true});
}
```

> 旧版写法是 `if (data.code==1){ layer.msg("操作成功！"); }`——把 `msg` 和 `data` 全丢了；
> 异常分支又是 `alert(data.data)`，弹出 `[object Object]`。结果就是"点了不知道成功没有"。

---

# 14. 故障排查

## 14.1 排查方法论（比清单更重要）

**第一步：看返回内容的"种类"，而不是内容本身。**

| 返回 | 说明你处在哪一层 |
|---|---|
| 一整页发卡站 HTML | 请求根本没进 V免签 → 伪静态 / 层级 / 路径问题 |
| `404` + 发卡 404 页 | 同上，且命中了发卡的路由 |
| JSON（哪怕 `code:-1`） | 已进入 V免签业务层 → 看 `msg` |
| 白屏 / `500` | 进了 PHP 但抛异常 → 查 `runtime/log` 或 `setbd_error.log` |
| 「页面错误！请稍后再试～」 | TP 未捕获异常（`app_debug=false`）→ 查 SQL / PHP |

**第二步：区分请求层失败与业务层失败。**

```js
$.ajax(...).fail(...)   // 请求层：404 / 413 / 500 / 非 JSON
$.ajax(...).done(data => if (data.code != 1) ...)  // 业务层：签名、状态、金额
```

`fail` 里的提示通常是"接口调用失败"，`done` 里的是具体业务原因。

**第三步：确认代码真的生效。**

```
访问 …?s=/admin/index/index → 看 build=
```

拿不到 `build=`：传错目录 / 没覆盖 / OPcache。

## 14.2 按现象索引

### A. 打不开 / 403 / 404

| 现象 | 真因 | 修复 |
|---|---|---|
| 整个站点 HTML 都 403 | 文件权限 600（打包默认） | `chmod 644`，目录 755 |
| `/vmq/public/aaa.html` 404 | 解压多套一层，实际在 `vmq/vmq/public/` | 把内层内容移到 `vmq/` |
| `/vmq/public/index.php` 返回发卡 404 页 | `.php` 白名单没加 `vmq/public/index.php` | 替换白名单那一行（7.2 [1]） |
| `/vmq/public/qr-code/decode.php` 404 | 白名单没加 `decode.php`，或文件没上传 | 两件都查 |
| `/vmq/` 404 | 正常。本方案只支持 `/vmq/public/` | 用完整前缀 |
| `https://` 全 404 | 本主机 HTTPS 不可用 | 用 `http://` |
| `www.` 域名全 404 | 该子域未绑定到站点 | 用主域名 |
| `/vmq/public/` 500 且提示"入口缺失" | `public/index.php` 不存在 | 查层级 |
| 打开 HTML 变下载 / 显示源码 | `location ^~` 让 PHP 处理段失效 | 去掉 `^~` |
| **访问 `/` 弹下载，但 `/public/aaa.html` 正常** | 站点根 `index.php` 被静态处理器当文件返回（`Content-Type: application/octet-stream`） | 见 **17.1**：`index index.html index.php;` + 静态 `index.html` |
| **`/app/Plugin/.../xxx.jpg` 图片 404、客服头像破图** | [2] 敏感路径规则把发卡站自己的 `app/` 一起 404 了（误伤） | 见 **17.2**：在 [2] 之前放行 `app/` 下的静态扩展名 |
| 改伪静态后整站 502 | `duplicate location`：新增段与原有重复 | 只加缺的那几段 |
| **`/vmq/.env`、`/vmq/*.sql`、`/vmq/runtime/` 能直接从浏览器下载** | 缺 [2.1] 屏蔽段（`^/(runtime...)` 管不到 `/vmq/` 子目录） | **立即加上 [2.1] 三条 location** |

### B. 数据库 / 登录

| 现象 | 真因 | 修复 |
|---|---|---|
| `SQLSTATE[2002]` | 连不上数据库 | `localhost` 改 `127.0.0.1`；查端口 |
| `SQLSTATE[1045]` | 密码错（填了面板密码） | 用「数据库管理」里的密码 |
| `Unknown database` | `.env` 库名错 | 与面板核对 |
| `Table 'xxx.vmq_pay_order' doesn't exist` | 没导入 SQL，或 `PREFIX` 不符 | 重新导入 `vmq_shared.sql`，确认 `PREFIX=vmq_` |
| `#1044 Access denied`（导入时） | phpMyAdmin 左侧没选中目标库 | 先点中库再导入 |
| 后台能开但列表空白/500 | 旧版 `app/controller/admin/Index.php` | 覆盖成 20354 字节版本 |
| 登录一直"账号或密码错误" | 字段名是 `user`/`pass`；或 `vmq_setting` 未导入 | 查表是否有 12 行 |
| 登录成功但立刻掉线 | `runtime/` 不可写，Session 存不住 | 目录 755 可写 |
| **V免签里出现发卡订单** | **`PREFIX` 漏填** | **立即停用，改回 `vmq_`，核对数据** |

### C. 二维码

| 现象 | 真因 | 修复 |
|---|---|---|
| 二维码图片破图 | 用了相对路径 `enQrcode?url=`，解析到错误目录 | 改成 `index.php?s=/enQrcode&url=` |
| 二维码图片破图（支付页） | 支付页在 `payPage/` 下，需要 `../index.php?s=…` | 用 `../` 前缀 |
| 二维码内容被截断 | `url` 参数未 `encodeURIComponent` | 加编码 |
| 后台页单独访问乱码 | 片段页，无 `<html>`/`charset` | 正常现象，从 `aaa.html` 进入 |
| 上传一直转圈 | 调用旧 `test.php`（PHP 8 下失效） | 用 `decode.php` |
| 提示"识别接口调用失败" | 404（白名单）/ 413（图太大）/ 非 JSON | 看 HTTP 状态码，见 9.4 |
| 支付宝上传正常、微信不正常 | 支付宝用浏览器本地 `llqrcode.js`，从不请求服务端 | 只修微信分支即可，别一起改 |
| 提示"请换一张更清晰的原图" | 服务端确实没解出来 | 用草料二维码识别内容后重新生成图 |

### D. 下单

| 现象 | 真因 | 修复 |
|---|---|---|
| `createOrder` 返回整页 HTML | 伪静态 [4] 未生效 | 加 `location /vmq/public/` |
| `请传入商户订单号` | 参数没传到（常见于 `&$args` 丢失） | 检查 rewrite 是否带 `&$args` |
| `签名错误` | key 不一致 | 两边比对 |
| `监控端状态异常` | `jkstate != 1` | 先修心跳（第 10 章） |
| `微信支付未配置` | `vmq_setting.wxpay` 为空 | 上传微信收款码 |
| `订单超出负荷` | `tmp_price` 占满 | 清理 `vmq_tmp_price` 后重试 |
| 下单成功但发卡不跳转 | 发卡侧接口地址少了结尾 `/` | 补斜杠 |
| 实际付款金额与下单金额不符 | 金额去重微调（`payQf`） | 正常设计，按 `reallyPrice` 校验 |

### E. 心跳 / 推送

| 现象 | 真因 | 修复 |
|---|---|---|
| 后台一直"未绑定" | App 请求根 `/appHeart`，被发卡兜底 | 加 `location = /appHeart` |
| 心跳返回 HTML | 同上 | 同上 |
| App 提示"服务器地址错误" | 二维码内容带了路径 | 用 `location.host` 生成 |
| 收到钱但订单不变 | 金额/类型不匹配；App 没通知权限 | 查 `lastpay` 是否更新；查 App 权限 |
| 出现大量"无订单转账" | 手动转账、或金额与订单不符 | 用于对账，不影响正常单 |

### F. 回调 / 补单

| 现象 | 真因 | 修复 |
|---|---|---|
| 发卡返回 `{"code":0,"msg":"fail"}` | 密钥不一致 / 重复回调 / 金额不符 | 先比对 key，再用补单看 `keyLen` |
| 补单"页面错误！" | 未捕获异常（旧版误更新列） | 换成 20354 字节版本 |
| 补单成功但发卡没发货 | 只是本系统置了已支付，商户未确认 | 看弹窗文案；去发卡站再补一次 |
| 补单没任何提示 | 旧前端只弹"操作成功！"，丢弃 `msg` | 换成 10441 字节 `orderlist.html` |
| 弹窗显示 `[object Object]` | 旧前端 `alert(data.data)` | 同上 |
| 补单后订单变回未支付 | 传了 `strict=1` 且商户拒绝 | 去掉 `strict` |
| 通道只认 POST | 默认 GET | 加 `&method=post` |

### G. 其他

| 现象 | 真因 | 修复 |
|---|---|---|
| 改了代码没效果 | 传错目录 / 未覆盖 / OPcache | 三件事逐个排（8.4） |
| 发卡后台打不开 | `Index.php` 传到发卡站那个同名文件了 | 传回备份；正确的是 `vmq/app/...` |
| 报 `finfo` 错误 | 缺 `fileinfo` 扩展 | 面板开启 |
| 中文乱码 | 库/表不是 `utf8mb4` | 检查建表字符集与 `.env` 的 `CHARSET` |
| 日志目录暴涨 | `APP_DEBUG=true` 记录全量 | 改 false，清理 `runtime/log` |

## 14.3 PHP < 8 的历史故障（仅供理解，不要照做）

| 现象 | 原因 | 当时处理 | 现在怎么做 |
|---|---|---|---|
| 全站 `Call to undefined function each()` | TP5.1 用了 PHP 8 删除的 `each()` | 试图逐个函数 polyfill | **换 TP8 版**，不 polyfill |
| `create_function()` 报错 | PHP 8 删除 | 改框架源码 | 同上 |
| 二维码识别 `Object of class GdImage…` | 旧解码库 PHP 8 不兼容 | 改用 `\Zxing\QrReader` | 已在 `decode.php` 内置 |
| 列表页 500 `TypeError: page(): Argument #1 must be of type int, null given` | PHP 8 严格类型 | 给默认值 | 已修 |
| 给文件加 `declare(strict_types=1)` 后大面积报错 | 老代码类型不严 | 曾试图删掉声明 | 不要加，也不要删已有声明 |

---

# 15. 运维

## 15.1 日志在哪里

| 日志 | 路径 | 内容 |
|---|---|---|
| 框架日志 | `vmq/runtime/log/<日期>.log` | 异常堆栈、SQL 错误 |
| 补单异常 | `vmq/runtime/setbd_error.log` | `[build] 消息 @文件:行号` |
| 补单回调 | `vmq/runtime/setbd_notify.log` | `id / url / 商户响应` |
| nginx 访问日志 | 面板「网站 → 日志」 | 看是否 404/500，以及请求落到哪个路径 |

`APP_DEBUG=false` 时页面只有「页面错误」，真正的错误在上面的日志里。

## 15.2 备份

| 频率 | 对象 | 方式 |
|---|---|---|
| 每日 | 数据库 | phpMyAdmin 定时导出 / 面板计划任务 |
| 每周 | `vmq/` 与站点根 | 面板打包下载 |
| 变更前 | 伪静态全文、`.env`、`Index.php` | 手动另存 |

**备份必须能恢复**：至少演练一次"下载 → 在测试目录导入 → 能打开"。

## 15.3 升级

| 想升级 | 做法 | 风险 |
|---|---|---|
| 发卡站 | 按官方说明覆盖，保留 `data/`、`config/` | 可能覆盖伪静态需求，升级后重跑验收 A 组 |
| V免签 | **不要直接覆盖**。先备份 `.env`、`app/controller/`、`public/admin/`，再比对改动 | 上游不含本方案的 15 处修复，覆盖即回退 |
| PHP | 8.0 → 8.2 一般安全；升到 8.3+ 需回归测试 | deprecation 可能变报错 |

## 15.4 回滚

| 场景 | 操作 | 影响 |
|---|---|---|
| 后台报错 | 恢复 `app/controller/admin/Index.php` 备份 | 仅后台 |
| 前台接口异常 | 恢复 `app/controller/index/Index.php` 备份 | 仅前台 |
| 页面显示异常 | 恢复对应 HTML | 仅该页 |
| 伪静态改坏 | 粘贴回备份的伪静态全文，保存 | 全站，立即生效 |
| 想彻底停用 V免签 | 把 `vmq/` 改名（如 `vmq_off`） | 发卡不受影响；接口 404 |
| 想删数据 | `DROP TABLE vmq_pay_order, vmq_pay_qrcode, vmq_setting, vmq_tmp_price;` | **只删这四张**，删前逐一核对前缀 |

> 发卡的 `pay_order`、`pay_user`、`setting` **绝对不能删**。

## 15.5 迁移到新主机（完整 checklist）

**迁移前**

- [ ] 导出数据库全量 SQL（含发卡表）
- [ ] 打包站点根整目录（含 `vmq/`）
- [ ] 单独保存 `.env`
- [ ] 抄下通讯密钥、后台账号
- [ ] 保存伪静态全文截图/文本

**新主机**

- [ ] 建站，域名解析到新 IP，**运行目录留空**
- [ ] PHP 切到 8.0～8.2，装齐扩展
- [ ] 上传站点包，解压，核对层级
- [ ] 建库 / 或复用已有库，导入完整 SQL
- [ ] 改 `.env` 的库名、用户、密码（`PREFIX` 保持 `vmq_`）
- [ ] 粘贴伪静态（本方案配置不含写死域名，可直接用）
- [ ] 目录权限 644/755，`runtime/`、`qr-code/` 可写
- [ ] **重载 PHP**（清 OPcache）
- [ ] 跑第 12 章 A→F 全部验收
- [ ] 发卡后台把通道接口地址改成新域名
- [ ] 监控端 App 重新扫码绑定（域名变了，旧二维码失效）

**迁移后常见遗漏**

| 遗漏 | 表现 |
|---|---|
| 忘了改发卡通道地址 | 下单打到旧服务器，新站看不到订单 |
| 忘了重绑 App | 心跳指向旧域名，新站一直"未绑定" |
| 忘了改 `.env` | 连到旧库，看到的是旧数据 |
| `PREFIX` 被清空 | 读到发卡订单表 |

---

# 16. 附录

## 16.1 表结构

### `vmq_pay_order`（订单）

| 字段 | 类型 | 说明 |
|---|---|---|
| `id` | bigint PK AI | 自增主键（后台补单按它操作） |
| `close_date` | bigint | 关闭时间戳；0 表示未关 |
| `create_date` | bigint | 创建时间戳 |
| `is_auto` | int | 1 用系统默认收款码，0 用 `pay_qrcode` 里匹配到的码 |
| `notify_url` | varchar | 商户异步通知地址 |
| `order_id` | varchar | V免签内部订单号（查单用） |
| `param` | varchar | 商户自定义参数，原样回传 |
| `pay_date` | bigint | 支付时间戳 |
| `pay_id` | varchar | 商户订单号（发卡的订单号） |
| `pay_url` | varchar | 收款码内容 |
| `price` | double | 下单金额 |
| `really_price` | double | 实际金额（微调后） |
| `return_url` | varchar | 同步跳转地址 |
| `state` | int | `0` 未支付 / `1` 已支付 / `2` 已支付但通知商户失败 |
| `type` | int | `1` 微信 / `2` 支付宝 |

### `vmq_pay_qrcode`（固定金额收款码）

| 字段 | 说明 |
|---|---|
| `id` | 主键 |
| `pay_url` | 二维码内容 |
| `price` | 该码对应的金额 |
| `type` | 1 微信 / 2 支付宝 |

> 注意：这张表**没有** `state` 列。任何 `UPDATE … state` 的写法都会 1054 报错——这正是早期补单故障的原因。

### `vmq_setting`（键值配置）

`vkey` 为主键，`vvalue` 为值。12 行初始数据见 5.3。

### `vmq_tmp_price`（金额占位）

| 字段 | 说明 |
|---|---|
| `price` | 主键，形如 `2-1`（2 分 / 微信） |
| `oid` | 占位的订单号（**字段名是 `oid`，不是 `order_id`**） |

用于避免两笔订单金额相同导致无法区分。冲突时按 `payQf` ±1 分重试，最多 10 次。

## 16.2 返回码

| code | 含义 |
|---|---|
| `1` | 成功 |
| `-1` | 参数/签名/状态错误（`msg` 说明具体原因） |
| `-2` | 补单严格模式下商户未确认，已回滚 |
| `-9` | 补单未捕获异常（带 `where` 定位） |

## 16.3 常用 URL 一览

| 用途 | URL |
|---|---|
| 前台 | `http://<域名>/vmq/public/` |
| 后台 | `http://<域名>/vmq/public/aaa.html` |
| 登录接口 | `…/vmq/public/index.php?s=/login` |
| 版本自证 | `…/vmq/public/index.php?s=/admin/index/index` |
| 后台数据 | `…/vmq/public/index.php?s=/admin/index/getMain` |
| 订单列表 | `…/vmq/public/index.php?s=/admin/index/getOrders` |
| 补单 | `…/vmq/public/index.php?s=/admin/index/setBd&id=<id>` |
| 下单 | `…/vmq/public/createOrder` |
| 查单 | `…/vmq/public/getOrder?orderId=<id>` |
| 支付页 | `…/vmq/public/payPage/pay.html?orderId=<id>` |
| 解码接口 | `…/vmq/public/qr-code/decode.php`（POST `base64`） |
| 心跳 | `http://<域名>/appHeart?t=<ts>&sign=<md5(t+key)>` |
| 推送 | `http://<域名>/appPush?t=&type=&price=&sign=` |

## 16.4 前端路径规则（写页面时必看）

前端资源该用哪个前缀，取决于**浏览器地址栏的 URL**，而不是文件所在目录：

| 页面 | 文档 URL | 正确的接口前缀 |
|---|---|---|
| `aaa.html` 及其注入的 `admin/*.html` | `/vmq/public/aaa.html` | `index.php?s=/…` |
| `payPage/pay.html` | `/vmq/public/payPage/pay.html` | `../index.php?s=/…` |

因为后台子页是通过 `$('#LAY_preview').load('admin/xxx.html')` **注入到 div**（不是 iframe），
文档 URL 仍是 `aaa.html` 那一层。

**验证方法**：看该文件里已经跑通的 AJAX 前缀是什么，跟着写。

## 16.5 术语

| 术语 | 含义 |
|---|---|
| `payId` | 商户订单号（发卡侧订单号） |
| `orderId` | V免签内部订单号 |
| `reallyPrice` | 实际扫码金额（可能微调） |
| `payUrl` | 收款码**内容**字符串，不是网址 |
| `tmp_price` | 金额占位表，防同额冲突 |
| `jkstate` | 监控端状态：-1/0/1 |
| 补单 | 管理员手工确认收款并通知商户 |
| 片段页 | 只有 `<div>` 和 `<script>`、没有 `<html>` 的后台子页 |

## 16.6 版本自证速查

```bash
# 1. 代码版本
curl "http://<域名>/vmq/public/index.php?s=/admin/index/index"
# → by:vone build=v5-20261127

# 2. 路由是否通
curl "http://<域名>/vmq/public/createOrder"
# → {"code":-1,"msg":"请传入商户订单号","data":null}

# 3. 白名单是否放行解码接口
curl "http://<域名>/vmq/public/qr-code/decode.php"
# → {"code":-1,"msg":"请使用 POST 方式提交","data":null}

# 4. 发卡是否受影响
curl -I "http://<域名>/"
# → HTTP/1.1 200
```

---

## 16.7 用独立域名（www）直接指向 V免签

主方案让 V免签挂在 `/vmq/public/` 子路径下。如果希望它有自己的域名，
例如后台用 `http://www.<域名>/public/aaa.html` 访问，做法是**再建一个站点**，
并把那套伪静态换成 `docs/nginx-www-vmq.conf`。

### 16.7.1 先确认三件事

| 项 | 必须是 | 判断方法 |
|---|---|---|
| 站点根目录 | `.../acgfaka/vmq`（vmq 本身，**不是** acgfaka） | 能看到 `app/`、`vendor/`、`public/`、`.env` 四个同级项 |
| 运行目录 | `/` | 后台地址是 `/public/aaa.html`；若变成 `/aaa.html` 就是 `/public`，配置不适用 |
| 数据库 | 与主站同一个库、同一个 `vmq_` 前缀 | `.env` 不动即可，两套入口共用一份数据 |

### 16.7.2 唯一需要改的是这一行

| 站点形态 | `.php` 白名单 |
|---|---|
| 主方案（根 = acgfaka） | `index\.php\|vmq/public/index\.php\|vmq/public/qr-code/decode\.php` |
| 独立域名（根 = vmq） | `index\.php\|public/index\.php\|public/qr-code/decode\.php` |

**把主站那份伪静态直接拷过来，就是这个故障**：

```
静态页打得开 → 说明 nginx 在正常发文件
页面里没有任何数据、下拉框空、点按钮无反应 → 所有 AJAX 都 404
```

因为后台页的 AJAX 都是相对路径 `index.php?s=/admin/...`，
在文档 `/public/aaa.html` 下会解析成 `/public/index.php`。
而主站那份白名单里只有 `vmq/public/index.php`，`/public/index.php` 首段不是 `index.php`，
被 [1] 判为非法 `.php` 直接 404。请求层失败，jQuery 的 `$.post` 没有 `.fail()`，
所以页面上**什么提示都没有**，表现为"打开了但空"。

### 16.7.3 配置与验证

完整配置见 `docs/nginx-www-vmq.conf`，粘进 www 站点的伪静态即可。
与主站版相比只有三处差异：白名单前缀、敏感路径（`/app/` 而不是 `/vmq/app/`）、
兜底入口（`/public/index.php` 而不是 `/index.php`）。

验证（全部通过才算成）：

| URL | 期望 |
|---|---|
| `/public/index.php?s=/admin/index/index` | `by:vone build=v5-20261127` |
| `/public/aaa.html` | 后台登录页，登录后各页有数据 |
| `/createOrder`（POST） | `{"code":-1,"msg":"支付方式错误=>1\|微信 2\|支付宝"}` |
| `/public/createOrder`（POST） | 同上（说明 `/public` 前缀被正确剥掉） |
| `/appHeart`（带 `t` 与 `sign`） | `{"code":1,"msg":"成功"}` |
| `/.env`、`/vmq_shared.sql`、`/app/...` | 404 |

### 16.7.4 换域名必须重扫码

二维码内容是 `window.location.host + "/" + key`，即**当前访问的域名 + 通讯密钥**。
用 www 进后台，生成的就是 `www.<域名>/<key>`，监控端会去请求 `http://www.<域名>/appHeart`。

所以：

1. 换成 www 后，必须**重新打开「监控端」页扫码绑定**，旧码绑的是主域名。
2. 一台监控端只能绑一个地址。两套入口共用一份数据库，配置、订单是同一套，
   但**心跳来源只能有一个**——不要两个域名同时当主入口。
3. 发卡后台的 V免签通道地址要同步改成 www 那个，否则下单仍走老入口。

### 16.7.5 两套入口并存时的注意点

| 事项 | 说明 |
|---|---|
| 登录态 | Cookie 按域名隔离，www 下要重新登录一次，属正常 |
| 支付页地址 | `pay_url` 存的是收款码地址，与域名无关；支付页用相对路径，两个入口都正确 |
| 回调 | 回调发给发卡站，地址由下单时传入的 `notify_url` 决定，换 V免签域名不影响 |
| HTTPS | 若 www 上了证书，发卡通道里也统一用 `https://`，否则页面会被浏览器拦混合内容 |

---

# 17. 调试实录：上线之后

第 3～12 章写的是"怎么把它装起来"，这一章写的是"装起来之后又踩了什么"。

差别在于：部署期的故障大多是**缺文件、缺配置**，有明确的对照物；上线后的故障往往是
**配置写对了但没生效**，或者**生效了但走的是另一条分支**。这类问题只能靠"看响应"而不是"看配置"。

## 17.1 案例：访问 `http://www.<域名>/` 触发浏览器下载

### 17.1.1 现象

| 操作 | 结果 |
|---|---|
| 访问 `http://www.<域名>/` | 浏览器弹出下载框，不显示页面 |
| 访问 `http://www.<域名>/public/aaa.html` | 后台登录页正常，功能可用 |
| 访问 `http://<主域名>/` | 发卡站首页正常 |

三条信息合起来看，结论很明确：

- 静态文件（`aaa.html`）返回正常 → **Nginx 的 `mime.types` 与文件权限没问题**
- 主域名正常 → **这份伪静态本身是通的，不是整份失效**
- 只有根路径 `/` 异常，且异常形式是"下载" → **`/` 拿到的 `Content-Type` 不是可渲染类型**

### 17.1.2 第一层判断：谁在返回这个响应

`www.<域名>` 的站点根是 `.../acgfaka/vmq`（所以 `/public/aaa.html` 才对得上）。
宝塔默认的 `index` 指令顺序是：

```nginx
index index.php index.html index.htm;
```

`index.php` 排在最前，于是 `/` 的处理链路是：

```
GET /
  → location / { try_files $uri $uri/ ... }        # $uri/ 命中目录
  → index 指令 → 内部重定向到 /index.php
  → 该请求由静态文件处理器接手（没有进 PHP-FPM）
  → Content-Type 取 default_type（宝塔默认 application/octet-stream）
  → 浏览器：这不是网页，是文件 → 弹下载
```

**判据**：`application/octet-stream` 正是"没进 PHP 又被当文件发出去"的典型特征。
如果 PHP 真的执行了，`vmq/index.php` 里那句 `header('Content-Type: text/html; charset=utf-8')`
不可能让它变成下载。

### 17.1.3 第一版方案（后被推翻）

思路是"用最高优先级的精确匹配抢走 `/`，由 Nginx 自己吐 HTML"：

```nginx
location = / {
    default_type text/html;
    if (-f $document_root/vmq/public/index.php) {
        rewrite ^ /index.php?s=/&$args last;      # 主站形态保持原行为
    }
    return 200 '<!DOCTYPE html>...<meta http-equiv="refresh" content="0;url=/public/aaa.html">...';
}
```

理由看上去充分：精确匹配优先级最高、`default_type` 显式给 `text/html`、`return 200` 绕开
本机房"302 被改写成 404"的毛病、`if` 里用文件存在性区分两种形态。

**上线结果：依然下载。**

### 17.1.4 为什么第一版无效（三条推断，未做单变量验证）

| 假设 | 机制 | 支持证据 | 如何证伪 |
|---|---|---|---|
| ① `duplicate location "/"` | 面板站点配置里已有 `location = /`，再定义一个 → `nginx -t` 失败 → 整份伪静态没重载，还是旧的 | 现象正是"改了等于没改"；14.2 A 表里已有"改伪静态后整站 502 = duplicate location"的记录 | 保存伪静态时看面板是否报错；或在服务器上 `nginx -t` |
| ② `return 200 "长字符串"` 不被支持 | `return code text` 需要 nginx ≥ 1.7.5 | 概率低（宝塔通常 ≥1.14） | `nginx -V` 看版本 |
| ③ 浏览器/代理缓存 | `/` 的下载响应被缓存，重试时没发新请求 | 常见 | 无痕窗口或 `Ctrl+Shift+R` |

三条假设的公共点：**问题不在"配置写得对不对"，而在"这份配置有没有真的跑起来"。**

所以第二版不再和 `location` 匹配较劲，而是换了一条**不依赖 location 匹配、不依赖
`return 200`、也不依赖 PHP 执行**的路。

### 17.1.5 可复用的诊断页：`probe.html`

上线后最难的是"拿不到服务器的返回头"。外部抓取被主机拒绝，面板日志又太粗。
最省事的办法是**把探针放进站点里，用浏览器同源 fetch 自己读**：

```html
<!-- 上传到站点根，访问 http://www.<域名>/probe.html -->
<script>
["/", "/index.php", "/index.html",
 "/public/aaa.html",
 "/public/index.php?s=/index/index/getReturn"].forEach(function (u) {
  fetch(u, {cache: "no-store"}).then(function (r) {
    return r.text().then(function (t) {
      console.log(u, r.status, r.headers.get("content-type"), t.slice(0, 160));
    });
  });
});
</script>
```

完整版见交付文件 `final-src/probe.html`（带成表格渲染，直接截图即可）。

读法只有一条：

| `/` 的 Content-Type | 结论 |
|---|---|
| `text/html` | 已经修好，问题在别处（缓存/客户端） |
| `application/octet-stream` | `/` 仍在走"静态返回 PHP"那条路 |
| 响应体以 `<?php` 开头 | 确认 PHP 没有被执行，拿到的是源码 |

> 探针文件是纯静态 `.html`，不受 `.php` 白名单限制，也不写库，用完删掉即可。

### 17.1.6 最终方案（三处组合，任一生效即可止血）

**① 伪静态：把 `index` 顺序调换**

```nginx
index index.html index.php;
```

`index` 可以在 `server` 上下文声明，写进伪静态文件即可。调换后 `/` 先命中静态
`index.html`，`Content-Type` 由 `mime.types` 判定，**必然是 `text/html`**，从根上消除下载。
主站不受影响：`acgfaka/` 根下没有 `index.html`，会自然回落到 `index.php`（发卡入口）。

**② 站点根 `index.html`：静态跳转页**

上传 `final-src/index.html` 到 `.../acgfaka/vmq/index.html`（覆盖原文件，原文件也是跳转页，
只是跳的是 `public/index.html`，还得再登录一次）。内容要点：

- `<meta http-equiv="refresh" content="0;url=/public/aaa.html">`
- `<script>location.replace("/public/aaa.html")</script>`
- 用**绝对路径** `/public/aaa.html`，不要用相对路径 `public/aaa.html`（相对路径依赖文档 URL）

**③ 站点根 `index.php`：把跳转目标改成后台页**

上传 `final-src/index.php` 覆盖 `.../acgfaka/vmq/index.php`。与旧版**只差一行**：

```diff
- $target = 'public/index.html';
+ $target = 'public/aaa.html';
```

保留原有的 `?s=` 透传分支（`/index.php?s=/xxx` 仍直接进 TP 入口），也保留 200 + meta 的写法。

**为什么三处要同时做**：它们覆盖三条不同的执行分支——

| 分支 | 谁生效 |
|---|---|
| 伪静态生效，`/` 走 index 指令 | ① + ② |
| 伪静态没生效，`/` 仍落到 `index.php` 但 PHP 在执行 | ③ |
| PHP 也完全不执行 | ①②③ 都不生效 → 见 17.1.9 的兜底 |

### 17.1.7 验证

**首选：浏览器 DevTools**（本主机对非浏览器请求可能直接返回 404，命令行结果不可靠）

```text
1. 无痕窗口打开 http://www.<域名>/  （普通窗口先 Ctrl+Shift+R，避免读到旧的下载响应）
2. F12 → Network → 选中那条 "/" 请求
3. 读三个字段：
   - Status            → 200
   - Content-Type      → text/html
   - 地址栏最终 URL    → /public/aaa.html
```

**辅助：确认后台功能**

```text
- 登录后「订单列表」有数据（说明 AJAX 走的是 /public/index.php）
- 「监控端」页二维码正常显示
- 「设置」页保存一次，无报错
```

判定要点：**地址栏必须变成 `/public/aaa.html`**。
如果停在 `/` 而页面能显示（内部 rewrite 的做法），`aaa.html` 里的相对资源
（`layui/`、`assets/` 等）会按域根解析成 `/layui/...`，样式和脚本全 404，页面会散架。
所以这里要的是**浏览器端跳转**，不是服务端内部映射。

### 17.1.8 回滚

| 改动 | 回滚方式 |
|---|---|
| `index index.html index.php;` | 删掉该行，保存（回到面板默认顺序） |
| `vmq/index.html` | 恢复原 678 字节版本（`testsite5/acgfaka/vmq/index.html`） |
| `vmq/index.php` | 把 `$target` 改回 `public/index.html` |

三处互不依赖，可以单独回滚。

### 17.1.9 归因说明与兜底

三处是**同时落地**的，没有做单变量对比，因此不能断言"是其中哪一处起的作用"。
按 17.1.6 的分支表判断：只要伪静态真的生效，① 就足以消除下载；③ 是伪静态没生效时的保险。

若探针显示 `/` 仍返回 `application/octet-stream` 且响应体是 `<?php` 开头，说明
**该站点根本不在执行 PHP**，此时只剩最后一条路：

```text
1. 把 vmq/index.php 改名为 vmq/index.php.bak
2. 保留 vmq/index.html（17.1.6 ② 的静态跳转页）
3. / 只能命中静态 index.html，不可能再下载
```

代价：`/index.php?s=/xxx` 这个通道失效（PATH_INFO 与 `s=` 透传都走不了）。
如果发卡后台的 V免签通道地址填的是 `http://www.<域名>/index.php`，需要改成
`http://www.<域名>/public/index.php`；`[0.6]` 里的 `/index.php/xxx` 兼容段也随之失效。
所以这条路只在"PHP 确实不执行"时用，不要当首选。

## 17.2 案例二：客服插件图片 404（`app/` 静态资源被误伤）

### 17.2.1 现象

| 观察 | 内容 |
|---|---|
| 页面表现 | 「在线客服」头像显示为一个蓝色圆形 + 左上角破图图标 |
| 图片地址 | `http://<域名>/app/Plugin/KFFS/TB/cshtb.jpg` |
| 直接访问 | 提示"页面不存在" |

蓝色圆形是容器的 CSS 背景色，说明样式正常、只有 `<img>` 的 `src` 失败。
也就是说：**问题在图片这个 HTTP 请求上，不在页面渲染上。**

### 17.2.2 定位：一条规则误伤了自己的目录

把 URL 与伪静态 [2] 放在一起看，冲突一目了然：

```nginx
location ~* ^/(vmq/)?(app|config|route|runtime|vendor|extend|docs)/ { return 404; }
```

`^/(vmq/)?(app|...)` 匹配 `/app/` → 直接 `return 404`。

这条规则的本意是**屏蔽 ThinkPHP 的源码目录**（`app/` 里是控制器、`vendor/` 里是依赖），
防止有人直接下载 `.php` 源码。但异次元发卡**自己也用 `app/` 作为应用目录**，
插件的图片、模板的 css/js 全在里面：

```
acgfaka/app/Plugin/KFFS/TB/cshtb.jpg     ← 客服插件图片（被误伤）
acgfaka/app/Plugin/.../xxx.css           ← 插件样式（同样被误伤）
acgfaka/app/Controller/...php            ← 这才是应该拦的
```

所以这不是"图片丢了"，而是"图片存在但被规则挡在门外"。这类问题的特征：
**同目录下其它非 `app/` 路径的图片都正常，只有 `app/` 下的全 404。**

### 17.2.3 修复：在 [2] 之前放行静态扩展名

```nginx
location ~* ^/(?:vmq/)?app/.*\.(?:png|jpe?g|gif|webp|svg|ico|bmp|css|js|woff2?|ttf|eot)$ {
    try_files $uri =404;
}
```

三个要点：

1. **必须放在 [2] 那几行之前。** nginx 的正则 location 按**出现顺序**匹配，先匹配先生效。
   写在后面等于没写。
2. **只放行静态扩展名，不放开整个 `app/`。** `app/` 下的 `.php` 不匹配这条正则，
   [1] 的 `.php` 白名单会先把它 404 掉，[2] 再兜一层。源码暴露面没有扩大。
3. **`try_files $uri =404;`** 明确"文件不存在就 404"，避免被后续的兜底规则接管成
   发卡站首页（那会让人误判成"路径写错了"）。

完整片段见 `final-src/docs/plugin-static-snippet.conf`，也可用 `nginx-both-v3.conf` 的 `[2.0]` 段。

### 17.2.4 验证

| 检查 | 期望 |
|---|---|
| 直接访问该图片 URL | 200，`Content-Type: image/jpeg` |
| 页面上的客服头像 | 正常显示 |
| 抽测一个 `app/` 下的 `.php`，如 `/app/Controller/Index.php` | 仍是 404（确认没放开源码） |
| 抽测 `/app/Plugin/.../xxx.css`（若有） | 200，`text/css` |

### 17.2.5 两条分支

| 情况 | 说明 |
|---|---|
| 放行后仍 404 | 说明文件真的不在了。按 URL 逐级核对目录名与文件名**大小写**（Linux 区分大小写），并确认插件是否完整上传 |
| 放行后返回 200 但内容是代码/乱码 | 该路径被 PHP 或别的处理段接管了。查是否有更早的正则 location 命中，或该文件其实是 `.php` 伪装成 `.jpg` |

## 17.3 本章涉及的新增/变更文件

| 文件 | 位置 | 作用 |
|---|---|---|
| `root-fix-snippet.conf` | 贴进伪静态框 | 只有一行 `index index.html index.php;` |
| `plugin-static-snippet.conf` | 贴进伪静态框，位于 `[2]` 之前 | 放行 `app/` 下静态扩展名 |
| `nginx-both-v3.conf` | 整份替换用 | v2 + `[2.0]` 放行段 + `[6]` 段 |
| `index.html` | `.../acgfaka/vmq/index.html` | 静态跳转页，跳 `/public/aaa.html` |
| `index.php` | `.../acgfaka/vmq/index.php` | `$target` 改为 `public/aaa.html` |
| `probe.html` | 站点根，用完可删 | 同源 fetch 自检，读 `/` 的真实响应头 |

## 17.4 从这次调试里提炼的规则

1. **根路径不要依赖 PHP 执行。** 让 `/` 落到静态 HTML，是唯一不需要赌"PHP 处理段有没有匹配上"的做法。
2. **"改了没反应"先查四件事**：传错目录 / 没真正覆盖（看字节数）/ OPcache / **伪静态没重载**。
   第四项是这次新增的：`nginx -t` 失败时，面板可能保存成功但重载失败，配置仍是旧的。
3. **不要在伪静态里新增 `location = /`。** 面板站点配置自带同名精确 location 的概率很高，
   冲突一次就是整份伪静态失效，排查成本远高于收益。
4. **判断"哪一层出错"看 `Content-Type`，不看页面截图。**
   `text/html` = 渲染层；`application/octet-stream` = 静态返回；`application/json` = 已进业务层。
5. **探针优于猜测。** 自己写一个同源 fetch 页面，比反复让人描述现象快一个数量级。
6. **客户端跳转 ≠ 服务端内部映射。** 文档 URL 决定了页面里所有相对路径的解析结果，
   该改变地址栏的时候就必须改变。

## 17.5 三分钟定位表

| 现象 | 最可能的位置 | 下一步 |
|---|---|---|
| `/` 弹下载 | `index` 顺序 / PHP 未执行 | 跑 `probe.html`，看 `/` 的 `Content-Type` |
| `/` 白屏但地址栏停在 `/` | 用了内部 rewrite 而非客户端跳转 | 改成 meta/JS 跳转 |
| 改伪静态后整站 502 / 打不开 | `duplicate location` | 删掉重复段，看面板是否报错 |
| 改伪静态后毫无变化 | 未保存 / 未重载 / 改了另一个域名 | 确认伪静态框归属，`nginx -t` |
| 后台页样式散架、按钮无反应 | 文档 URL 不对，相对路径全错 | 检查地址栏是否为 `/public/aaa.html` |
| 只有某个 AJAX 失败 | 白名单缺该入口 | 对照 7.2 `[1]` 补前缀 |

---

**文档结束。**

> 这份文档记录的是"已经跑通的那一条路"，以及沿途所有被验证为错的岔路。

> 迁移到其他主机时，第 1.3 节的六条约束是判断依据：只要约束相同，配置就能照搬；
> 约束变了（比如能建库、能建多站点、支持 HTTPS），按第 5、7 章的"可选分支"调整即可。

**最终伪静态：**

```
# ============================================================================
# V免签 × 异次元发卡 · 共用一个伪静态框 · v3（2026-11-27）
#   适用：面板只能填一份伪静态，同时服务
#         主站  resfox.dpdns.org         → 站点根 acgfaka/
#         www   www.resfox.dpdns.org     → 站点根 acgfaka/vmq/
#
#   v3.2 追加 = [2.0] 放行 app/ 下静态资源（修「在线客服图片 404」）。
#   v3.1 改动 = 文件末尾 [6]：把 index 顺序调为 html 优先（原先尝试的
#   location = / 因可能与面板已有的同名精确 location 冲突、导致整份伪静态
#   不生效，已弃用）。配套文件：站点根 index.html（静态跳转页）+ index.php（guide）。
#   成因见 [6] 注释。
#   v1 → v2 的三处改动见 [0]、[0.6] 注释。
# ============================================================================

# [0] 形态探测
#     主站根有 vmq/public/index.php  →  主站形态：$vmq_public=/vmq/public，兜底给发卡站 /index.php
#     否则（www 根就是 vmq）        →  www 形态：$vmq_public=/public，     兜底给 TP 入口 /public/index.php
set $vmq_public "/public";
set $site_entry "/public/index.php";

if (-f $document_root/vmq/public/index.php) {
    set $vmq_public "/vmq/public";
    set $site_entry "/index.php";
}

# [0.5] 主站域名下禁止直接访问 /vmq/public/
#       用 $request_uri（原始请求行）：内部转发后不变，因此 /appHeart、/appPush 不会被误伤
if ($request_uri ~* "^/vmq/public(?:/|\?|$)") { return 404; }

# [0.6] PATH_INFO 兼容（v2 新增，关键）
#       发卡站插件若把通道地址填成 http://www.xxx/index.php，
#       它会拼出 /index.php/createOrder —— 旧配置下不被识别，落兜底 → TP 路由 404
#       → 页面显示「页面错误！请稍后再试～」+ ThinkPHP 页脚，且控制器代码根本不会执行
location ~ ^/index\.php/ {
    rewrite ^/index\.php/(.*)$ $site_entry?s=/$1&$args last;
}
location ~ ^/(?:vmq/)?public/index\.php/ {
    rewrite ^/(?:vmq/)?public/index\.php/(.*)$ $site_entry?s=/$1&$args last;
}

# [1] .php 白名单（(?-i:) 别删，用于区分大小写）
if ($uri ~* "^/(?!(?-i:index\.php|vmq/public/index\.php|public/index\.php|vmq/public/qr-code/decode\.php|public/qr-code/decode\.php)(/|$)).*\.php(/|$)") { return 404; }

# [2.0] 放行 app/ 下的静态资源（发卡站插件图片、模板 css/js）
#       必须写在 [2] 之前：nginx 正则 location 按出现顺序匹配，先匹配先生效。
#       起因：在线客服图片 /app/Plugin/KFFS/TB/cshtb.jpg 被 [2] 整体 404 ——
#       [2] 本意是屏蔽 TP 源码目录，但发卡站自己的应用目录也叫 app/，属于误伤。
#       只放行静态扩展名；app/ 下的 .php 仍由 [1] 白名单与 [2] 拦。
location ~* ^/(?:vmq/)?app/.*\.(?:png|jpe?g|gif|webp|svg|ico|bmp|css|js|woff2?|ttf|eot)$ {
    try_files $uri =404;
}

# [2] 敏感路径
location ~* ^/(vmq/)?(app|config|route|runtime|vendor|extend|docs)/ { return 404; }
location ~* ^/(vmq/)?\.git(/|$) { return 404; }
location ~* ^/(vmq/)?(\.env|composer\.json|composer\.lock|env\.example|think|build\.php|ver|README\.md)$ { return 404; }
location ~* ^/(vmq/)?.*\.sql$ { return 404; }

# [3] 站点根兜底：按形态交给 $site_entry
#     主站 → /index.php（发卡站入口，/admin/ 等无实体路径靠它）
#     www  → /public/index.php（TP 真入口，不经过 vmq/index.php 中间层）
location / {
    try_files $uri $uri/ @site_entry;
}
location @site_entry {
    rewrite ^ $site_entry?s=$uri&$args last;
}

# [4] 两个 public 前缀共用一个转发口（不能写 ^~，不能写正则）
location /vmq/public/ { try_files $uri $uri/ @vmq_root; }
location /public/     { try_files $uri $uri/ @vmq_root; }
location @vmq_root {
    rewrite ^/(?:vmq/)?public/(.*)$ $vmq_public/index.php?s=/$1&$args last;
}

# [4.5] 支付页（必加，否则 www 形态下扫码页打不开）
#   createOrder 用相对路径跳转：window.location.href = 'payPage/pay.html?...'
#   主站形态下它落在 /vmq/public/payPage/ 有实体文件，所以一直正常；
#   www 形态下请求地址是 /createOrder，相对解析成 /payPage/pay.html，
#   域根没有这个文件 → 被 [3] 兜底给 ThinkPHP → 「页面错误！请稍后再试～」
#   这里把 /payPage/ 映射到 $vmq_public/payPage/，两种形态同时正确。
#   不会死循环：重写后 URI 以 /public 或 /vmq/public 开头，不再匹配本段。
location ^~ /payPage/ {
    rewrite ^/payPage/(.*)$ $vmq_public/payPage/$1 last;
}

# [5] 监控端心跳 / 收款推送（精确匹配，优先于 [3]）
location = /appHeart { rewrite ^ $vmq_public/index.php?s=/appHeart&$args last; }
location = /appPush  { rewrite ^ $vmq_public/index.php?s=/appPush&$args last; }
```

# Cloudflare + 虚拟主机配置 SSL 证书与 HTTPS 访问指南

本文档总结了在域名托管于 Cloudflare 的情况下，为虚拟主机配置 SSL 证书（PEM/KEY）并实现 HTTPS 正常访问的完整流程，以及常见问题的排查方案。

---

## 第一部分：配置步骤

### 1. 申请 Cloudflare Origin CA 证书
这是专门用于加密 Cloudflare 边缘节点与源站（虚拟主机）之间流量的免费证书。
1. 登录 Cloudflare 控制台，进入 **SSL/TLS** > **源服务器**。
2. 点击 **创建证书**。
3. 私钥类型选择 **RSA**。
4. 密钥格式**必须选择 PEM**（兼容绝大多数虚拟主机面板）。
5. 点击创建后，**立即复制并妥善保存**“源证书”和“私钥”两段文本（私钥关闭页面后将无法再次查看）。

### 2. 在虚拟主机面板配置证书
1. 登录虚拟主机控制面板（如 cPanel、宝塔面板等）。
2. 找到 **SSL/TLS** 或 **HTTPS 配置** 页面。
3. 在对应的输入框中粘贴内容：
   - **证书(PEM格式)**：粘贴 Cloudflare 提供的“源证书”完整内容（包含 `-----BEGIN CERTIFICATE-----` 和 `-----END CERTIFICATE-----`）。
   - **密钥(KEY)**：粘贴 Cloudflare 提供的“私钥”完整内容。
4. 保存配置并启用 HTTPS。

### 3. 配置 Cloudflare DNS 与 SSL 模式
1. **开启代理**：进入 Cloudflare **DNS** 页面，确保你的域名 A 记录（或 CNAME 记录）指向源站 IP，且代理状态（小黄云）为**橙色（已代理）**。如果为灰色，流量将绕过 Cloudflare 直连源站。
2. **设置 SSL 模式**：进入 **SSL/TLS** > **概述**，将加密模式设置为 **“完全 (严格)”**。这样 Cloudflare 会严格验证源站证书，确保端到端加密安全。

### 4. 检查边缘证书状态
1. 在 Cloudflare **SSL/TLS** > **边缘证书** 页面，确认 Universal SSL（通用证书）状态为 **“有效”**。
2. 确认证书覆盖的主机名包含你的根域名和 `www` 子域名。

---

## 第二部分：可能遇到的问题及解决方案

### 问题 1：网站打不开，提示 526 错误 (Invalid SSL certificate)
**原因**：Cloudflare 处于“完全 (严格)”模式，但无法验证源站虚拟主机上的 SSL 证书（证书未正确加载、证书链不完整或主机面板不支持）。
**解决方案**：

1. **临时验证**：将 Cloudflare SSL 模式临时切换为 **“完全”**。如果能打开，说明是证书链信任问题。
2. **补全根证书**：下载 [Cloudflare Origin CA 根证书](https://developers.cloudflare.com/ssl/static/origin_ca_rsa_root.pem)，尝试追加到虚拟主机面板的“证书(PEM格式)”末尾（部分主机可能不支持此拼接格式）。
3. **终极方案**：如果还不行，放弃 Origin CA，直接使用虚拟主机面板自带的 **“Let's Encrypt证书”** 功能申请签发。Let's Encrypt 是公共信任的 CA，自带完整证书链，无兼容性问题。

### 问题 2：HTTP 正常，HTTPS 无法访问（解析错误/连接超时）
**原因**：DNS 记录缺失/错误，或源站 443 端口未开放、防火墙拦截了 Cloudflare IP。
**解决方案**：

1. 检查 Cloudflare DNS 记录是否指向正确的源站 IP，且小黄云为橙色。
2. 使用本地 `curl` 命令直连源站测试 443 端口连通性：
   ```bash
   curl -svo /dev/null --resolve 你的域名:443:源站IP https://你的域名/
   ```

### 问题 3：根域名提示“不安全”，但 `www` 子域名提示安全

**原因**：Cloudflare 免费通用 SSL 证书对根域名的覆盖出现异常或延迟（常见于 `dpdns.org` 等特殊公共后缀域名）。
**解决方案**：

1. **检查 HSTS 缓存**：在浏览器地址栏输入 `chrome://net-internals/#hsts`，在底部“Delete domain security policies”中输入根域名并删除。

2. **触发重新签发**：在 Cloudflare 边缘证书页面，尝试禁用再启用 Universal SSL，触发证书重新部署。

3. **验证证书详情**：点击边缘证书查看详情，确认“使用者”和“备用名称”中是否明确包含根域名。若确实缺失，建议为根域名单独配置高级证书管理器（付费），或改用 Let's Encrypt 证书。

   