<?php
session_start();

$admin_user = "admin01";
$admin_pass = "Sdz@Admin88!2026";
$dataFile = __DIR__ . "/data.json";

function e($v){ return htmlspecialchars($v ?? "", ENT_QUOTES, "UTF-8"); }

function uploadOne($field, $old=""){
    if (!empty($_FILES[$field]["name"])) {
        if (!is_dir("uploads")) mkdir("uploads", 0777, true);
        $ext = strtolower(pathinfo($_FILES[$field]["name"], PATHINFO_EXTENSION));
        if (in_array($ext, ["jpg","jpeg","png","webp","gif","avif","mp4","webm","mov"])) {
            $path = "uploads/" . $field . "_" . time() . "." . $ext;
            if (move_uploaded_file($_FILES[$field]["tmp_name"], $path)) return $path;
        }
    }
    return $old;
}

function uploadArray($field, $i, $old=""){
    if (!empty($_FILES[$field]["name"][$i])) {
        if (!is_dir("uploads")) mkdir("uploads", 0777, true);
        $ext = strtolower(pathinfo($_FILES[$field]["name"][$i], PATHINFO_EXTENSION));
        if (in_array($ext, ["jpg","jpeg","png","webp","gif","avif","mp4","webm","mov"])) {
            $path = "uploads/" . $field . "_" . $i . "_" . time() . "." . $ext;
            if (move_uploaded_file($_FILES[$field]["tmp_name"][$i], $path)) return $path;
        }
    }
    return $old;
}

if (isset($_GET["logout"])) {
    session_destroy();
    header("Location: admin.php");
    exit;
}

if (isset($_POST["login"])) {
    if ($_POST["username"] === $admin_user && $_POST["password"] === $admin_pass) {
        $_SESSION["login"] = true;
        header("Location: admin.php");
        exit;
    } else {
        $error = "账号或密码错误";
    }
}

if (!isset($_SESSION["login"])) {
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
<meta charset="UTF-8">
<title>三德子后台登录</title>
<style>
*{box-sizing:border-box}body{margin:0;height:100vh;font-family:"Microsoft YaHei";background:linear-gradient(120deg,rgba(49,95,59,.9),rgba(247,241,230,.75)),url("image/山.jpg") center/cover;display:flex;align-items:center;justify-content:center}.login{width:430px;background:white;border-radius:34px;padding:45px;text-align:center;box-shadow:0 30px 90px rgba(0,0,0,.25)}.login img{width:92px;height:92px;border-radius:50%;object-fit:cover}.login h1{color:#244b2c;font-size:32px}.login input{width:100%;padding:16px;border:1px solid #ddd;border-radius:18px;margin:10px 0;font-size:16px}.login button{width:100%;padding:16px;border:0;border-radius:18px;background:#315f3b;color:white;font-size:18px;font-weight:900}.err{background:#ffe5e5;color:#b00020;padding:12px;border-radius:14px;margin-bottom:10px}
</style>
</head>
<body>
<div class="login">
<img src="image/logo.jpg">
<h1>三德子 CMS</h1>
<p>品牌官网内容管理系统</p>
<?php if(isset($error)) echo "<div class='err'>$error</div>"; ?>
<form method="post">
<input name="username" placeholder="账号" required>
<input type="password" name="password" placeholder="密码" required>
<button name="login">登录后台</button>
</form>
</div>
</body>
</html>
<?php exit; }

$data = file_exists($dataFile) ? json_decode(file_get_contents($dataFile), true) : [];

$defaultProductGroups = [
    [
        "id" => "chicken",
        "title" => "生态土鸡系列",
        "desc" => "100天至500天生态慢养，适合家庭蒸煮、炖汤与滋补。",
        "color" => "red",
        "items" => [
            ["name"=>"100天元气小鲜鸡", "image"=>"products/product-100.jpeg"],
            ["name"=>"120天少年公鸡", "image"=>"products/product-150.jpeg"],
            ["name"=>"200天青年公鸡", "image"=>"products/product-200.jpeg"],
            ["name"=>"300天壮年公鸡", "image"=>"products/product-300.jpeg"],
            ["name"=>"350天壮年母鸡", "image"=>"products/product-350.jpeg"],
            ["name"=>"500天田间泥鸭", "image"=>"products/product-500.jpeg"]
        ]
    ],
    [
        "id" => "pig",
        "title" => "内江黑猪系列",
        "desc" => "地标产品，慢养周期，肉香浓郁，适合家庭精致烹饪。",
        "color" => "brown",
        "items" => [
            ["name"=>"内江黑猪介绍", "image"=>"products/product-pig1.jpeg"],
            ["name"=>"内江黑猪分割系列", "image"=>"products/product-pig2.jpeg"]
        ]
    ],
    [
        "id" => "egg",
        "title" => "生态鸡蛋系列",
        "desc" => "严选品质，生态养殖，适合日常家庭餐桌。",
        "color" => "gold",
        "items" => [
            ["name"=>"生鲜鸡蛋", "image"=>"products/product-egg.jpeg"]
        ]
    ],
    [
        "id" => "cooked",
        "title" => "熟食与调味料系列",
        "desc" => "好料好味，开袋即食，一料到味，适合家庭便捷烹饪。",
        "color" => "gold",
        "items" => [
            ["name"=>"精品熟食系列", "image"=>"products/product-cooked1.jpeg"],
            ["name"=>"调味料系列一", "image"=>"products/product-cooked2.jpeg"],
            ["name"=>"调味料系列二", "image"=>"products/product-cooked3.jpeg"],
            ["name"=>"调味料系列三", "image"=>"products/product-cooked4.jpeg"]
        ]
    ]
];

if (!isset($data["product_groups"]) || !is_array($data["product_groups"])) {
    $data["product_groups"] = $defaultProductGroups;
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["save"])) {

    $data["site_title"] = $_POST["site_title"] ?? "";
    $data["brand_name"] = $_POST["brand_name"] ?? "";
    $data["hero_badge"] = $_POST["hero_badge"] ?? "";
    $data["hero_title"] = $_POST["hero_title"] ?? "";
    $data["hero_subtitle"] = $_POST["hero_subtitle"] ?? "";
    $data["about_title"] = $_POST["about_title"] ?? "";
    $data["about_text"] = $_POST["about_text"] ?? "";
    $data["shop_link"] = $_POST["shop_link"] ?? "";
    $data["whatsapp"] = $_POST["whatsapp"] ?? "";
    $data["phone"] = $_POST["phone"] ?? "";
    $data["email"] = $_POST["email"] ?? "";
    $data["address"] = $_POST["address"] ?? "";
    $data["seo_title"] = $_POST["seo_title"] ?? "";
    $data["seo_description"] = $_POST["seo_description"] ?? "";
    $data["seo_keywords"] = $_POST["seo_keywords"] ?? "";
    $data["google_map"] = $_POST["google_map"] ?? "";

    $data["logo"] = uploadOne("logo", $data["logo"] ?? "");
    $data["hero_image"] = uploadOne("hero_image", $data["hero_image"] ?? "");
    $data["hero_card_image"] = uploadOne("hero_card_image", $data["hero_card_image"] ?? "");
    $data["hero_video"] = uploadOne("hero_video", $data["hero_video"] ?? "");
$data["about_video"] = uploadOne("about_video", $data["about_video"] ?? "");

    $data["stats"] = [];
    for($i=0;$i<count($_POST["stat_num"] ?? []);$i++){
        $data["stats"][] = [
            "num" => $_POST["stat_num"][$i],
            "label" => $_POST["stat_label"][$i]
        ];
    }

    // 产品中心 products.php：保存分组产品资料到 product_groups
    $data["product_groups"] = [];
    $data["products"] = []; // 同时保留首页产品区可读取的扁平 products

    $groupTitles = $_POST["group_title"] ?? [];

    for($g=0; $g<count($groupTitles); $g++){
        $groupId = trim($_POST["group_id"][$g] ?? "");
        $groupTitle = trim($_POST["group_title"][$g] ?? "");
        $groupDesc = trim($_POST["group_desc"][$g] ?? "");
        $groupColor = trim($_POST["group_color"][$g] ?? "gold");

        if($groupId === ""){
            $groupId = "group_" . ($g + 1);
        }

        $items = [];
        $itemNames = $_POST["item_name_" . $g] ?? [];

        for($i=0; $i<count($itemNames); $i++){
            $oldImage = $_POST["old_item_image_" . $g][$i] ?? "";
            $itemName = trim($_POST["item_name_" . $g][$i] ?? "");
            $itemImage = uploadArray("item_image_" . $g, $i, $oldImage);

            // 空白产品不保存
            if($itemName === "" && $itemImage === ""){
                continue;
            }

            $items[] = [
                "name" => $itemName,
                "image" => $itemImage
            ];

            // 给首页 index.php 的产品区使用
            $data["products"][] = [
                "category" => $groupTitle,
                "name" => $itemName,
                "desc" => $groupDesc,
                "price" => "",
                "image" => $itemImage
            ];
        }

        // 空白分类不保存
        if($groupTitle === "" && $groupDesc === "" && empty($items)){
            continue;
        }

        $data["product_groups"][] = [
            "id" => $groupId,
            "title" => $groupTitle,
            "desc" => $groupDesc,
            "color" => $groupColor,
            "items" => $items
        ];
    }

    $data["quality"] = [];
    for($i=0;$i<count($_POST["quality_title"] ?? []);$i++){
        $old = $_POST["old_quality_image"][$i] ?? "";
        $data["quality"][] = [
            "title" => $_POST["quality_title"][$i],
            "text" => $_POST["quality_text"][$i],
            "image" => uploadArray("quality_image", $i, $old)
        ];
    }

    $data["culture"] = [];
    for($i=0;$i<count($_POST["culture_title"] ?? []);$i++){
        $data["culture"][] = [
            "title" => $_POST["culture_title"][$i],
            "text" => $_POST["culture_text"][$i]
        ];
    }

 $data["news"] = [];

for($i=0; $i<count($_POST["news_title"] ?? []); $i++){
    $old = $_POST["old_news_image"][$i] ?? "";
    $title = trim($_POST["news_title"][$i] ?? "");
    $date = trim($_POST["news_date"][$i] ?? "");
    $text = trim($_POST["news_text"][$i] ?? "");
    $hot = trim($_POST["news_hot"][$i] ?? "");
    $views = trim($_POST["news_views"][$i] ?? "");
  $image = uploadArray("news_image", $i, $old);

if ($image === "") {
    $image = $old;
}

    // 完全空白的新新闻不保存
    if ($title === "" && $date === "" && $text === "" && $hot === "" && $views === "" && $image === "") {
        continue;
    }

    $data["news"][] = [
        "title" => $title,
        "date" => $date,
        "text" => $text,
        "image" => $image,
        "hot" => $hot,
        "views" => $views
    ];
}


    $data["gallery"] = [];
    for($i=0;$i<count($_POST["old_gallery"] ?? []);$i++){
        $data["gallery"][] = uploadArray("gallery_image", $i, $_POST["old_gallery"][$i]);
    }

    file_put_contents($dataFile, json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
    echo "<script>alert('保存成功，网站已更新');location.href='admin.php';</script>";
    exit;
}

$productGroups = $data["product_groups"] ?? $defaultProductGroups;
$products = $data["products"] ?? [];
$quality = $data["quality"] ?? [];
$culture = $data["culture"] ?? [];
$news = $data["news"] ?? [];
$gallery = $data["gallery"] ?? [];
$stats = $data["stats"] ?? [];
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
<meta charset="UTF-8">
<title>三德子 Dashboard CMS</title>
<style>
:root{--g:#315f3b;--g2:#638b58;--cream:#f7f1e6;--card:#fffdf7;--wood:#b8844d;--text:#243226}
*{box-sizing:border-box}body{margin:0;font-family:"Microsoft YaHei";background:var(--cream);color:var(--text)}a{text-decoration:none;color:inherit}.layout{display:flex}.side{width:290px;position:fixed;top:0;bottom:0;left:0;background:linear-gradient(180deg,#183c24,#315f3b);color:white;padding:32px 24px}.brand{text-align:center;margin-bottom:34px}.brand img{width:88px;height:88px;border-radius:50%;object-fit:cover}.brand h2{font-size:32px;margin:14px 0 4px}.brand p{opacity:.75}.menu a{display:block;padding:18px 20px;border-radius:20px;background:rgba(255,255,255,.12);margin-bottom:14px;font-weight:900}.menu a:hover{background:rgba(255,255,255,.24)}.main{margin-left:290px;width:calc(100% - 290px);padding:38px}.hero{background:linear-gradient(120deg,rgba(255,253,247,.96),rgba(255,253,247,.7)),url("<?= e($data['hero_image'] ?? 'image/山.jpg') ?>") center/cover;border-radius:40px;padding:48px;margin-bottom:28px;display:flex;justify-content:space-between;align-items:center;box-shadow:0 22px 60px rgba(0,0,0,.09)}.hero h1{font-size:54px;color:#244b2c;margin:0}.hero p{font-size:19px;color:#647064}.hero a{display:inline-block;padding:14px 26px;border-radius:999px;font-weight:900;margin-left:10px}.dark{background:var(--g);color:white}.light{background:white;color:var(--g)}.dash{display:grid;grid-template-columns:repeat(6,1fr);gap:16px;margin-bottom:30px}.dash a{background:white;border-radius:28px;padding:24px;box-shadow:0 14px 40px rgba(0,0,0,.07)}.dash span{font-size:34px}.dash h3{margin:12px 0 5px;color:var(--g)}.section{background:white;border-radius:34px;padding:34px;margin-bottom:30px;box-shadow:0 18px 55px rgba(0,0,0,.07)}.section h2{font-size:34px;color:#244b2c;margin:0 0 6px}.section>p{color:#6f796b;margin-bottom:24px}.grid{display:grid;grid-template-columns:1fr 1fr;gap:22px}.field label{font-weight:900;display:block;margin-bottom:8px}.field small{color:#777;display:block;margin-bottom:8px}input,textarea{width:100%;padding:15px;border:1px solid #ddd;border-radius:18px;font-size:16px}textarea{min-height:105px}.preview{width:100%;height:220px;object-fit:cover;border-radius:24px;background:#eee;margin-bottom:12px}.item{background:#f8f5ee;border-radius:28px;padding:24px;margin-bottom:22px;display:grid;grid-template-columns:260px 1fr;gap:24px}.save{position:fixed;right:38px;bottom:30px;background:white;border-radius:28px;padding:16px;box-shadow:0 18px 50px rgba(0,0,0,.18);z-index:50}.save button{border:0;background:var(--g);color:white;font-size:18px;font-weight:900;padding:18px 38px;border-radius:999px}@media(max-width:1000px){.layout{display:block}.side{position:relative;width:100%}.main{margin-left:0;width:100%;padding:22px}.dash,.grid,.item{grid-template-columns:1fr}.hero{display:block}}

/* ===== 后台紧凑整齐版 ===== */

.main{
    margin-left:290px;
    width:calc(100% - 290px);
    padding:26px;
}

.hero{
    padding:30px 36px;
    border-radius:28px;
    margin-bottom:22px;
}

.hero h1{
    font-size:38px;
}

.hero p{
    font-size:16px;
}

.dash{
    grid-template-columns:repeat(6,1fr);
    gap:12px;
    margin-bottom:22px;
}

.dash a{
    border-radius:20px;
    padding:16px;
}

.dash span{
    font-size:26px;
}

.dash h3{
    font-size:18px;
    margin:8px 0 3px;
}

.dash p{
    font-size:13px;
    margin:0;
}

.section{
    border-radius:24px;
    padding:24px;
    margin-bottom:22px;
}

.section h2{
    font-size:26px;
}

.section>p{
    font-size:14px;
    margin-bottom:18px;
}

.grid{
    grid-template-columns:repeat(2,1fr);
    gap:16px;
}

.field label{
    font-size:14px;
    margin-bottom:6px;
}

input,
textarea{
    padding:11px 13px;
    border-radius:12px;
    font-size:14px;
}

textarea{
    min-height:72px;
}

/* 图片缩小 */
.preview{
    width:120px;
    height:90px;
    object-fit:cover;
    border-radius:12px;
    background:#eee;
    margin-bottom:8px;
}

/* 产品/新闻/品质编辑卡片变紧凑 */
.item{
    background:#f8f5ee;
    border-radius:20px;
    padding:16px;
    margin-bottom:14px;
    display:grid;
    grid-template-columns:140px 1fr;
    gap:18px;
    align-items:start;
}

.item .preview{
    width:140px;
    height:105px;
}

.item input[type="file"]{
    font-size:12px;
    padding:8px;
}

/* 上传区不要太大 */
input[type="file"]{
    padding:9px;
    border-radius:10px;
    font-size:13px;
}

/* 保存按钮缩小但明显 */
.save{
    right:28px;
    bottom:22px;
    border-radius:22px;
    padding:12px;
}

.save button{
    font-size:16px;
    padding:14px 28px;
}

/* 左边菜单也压缩一点 */
.side{
    width:260px;
    padding:24px 18px;
}

.main{
    margin-left:260px;
    width:calc(100% - 260px);
}

.brand img{
    width:68px;
    height:68px;
}

.brand h2{
    font-size:26px;
}

.menu a{
    padding:13px 16px;
    border-radius:15px;
    margin-bottom:9px;
    font-size:15px;
}

/* ===== 高级 Input ===== */

input,
textarea,
select{
    width:100%;
    padding:13px 16px;
    border:1px solid #dfe7dc;
    border-radius:14px;
    font-size:14px;
    background:white;
    transition:.2s;
    outline:none;
    color:#243226;
    font-family:"Microsoft YaHei";
}

input:focus,
textarea:focus,
select:focus{
    border-color:#315f3b;
    box-shadow:0 0 0 4px rgba(49,95,59,.08);
}

/* ===== Placeholder ===== */

input::placeholder,
textarea::placeholder{
    color:#aaa;
}

/* ===== Textarea ===== */

textarea{
    min-height:90px;
    resize:vertical;
    line-height:1.7;
}

/* ===== Upload Button 美化 ===== */

input[type="file"]{
    background:#f7f9f6;
    border:1px dashed #bfd0b9;
    padding:12px;
    border-radius:14px;
    cursor:pointer;
    transition:.2s;
    font-size:13px;
}

input[type="file"]:hover{
    background:#edf6e9;
    border-color:#315f3b;
}

/* Chrome choose file button */
input[type="file"]::-webkit-file-upload-button{

    background:#315f3b;
    color:white;
    border:none;
    padding:10px 18px;
    border-radius:10px;
    cursor:pointer;
    font-weight:700;
    margin-right:12px;
    transition:.2s;
}

input[type="file"]::-webkit-file-upload-button:hover{
    background:#244b2c;
}

/* ===== 小标题 ===== */

.field label{
    font-size:13px;
    font-weight:800;
    margin-bottom:7px;
    color:#315f3b;
}

/* ===== 卡片更高级 ===== */

.item{
    background:white;
    border:1px solid #edf0eb;
    box-shadow:0 8px 24px rgba(0,0,0,.04);
}

/* ===== 图片 Preview ===== */

.preview{
    border:1px solid #eee;
    box-shadow:0 4px 14px rgba(0,0,0,.05);
}

/* ===== Section Header ===== */

.section h2{
    display:flex;
    align-items:center;
    gap:10px;
    font-size:28px;
}

.notice{
    background:#fff7e6;
    border:1px solid #ffd591;
    color:#7a4b00;
    padding:14px 18px;
    border-radius:16px;
    margin:12px 0 18px;
    font-size:14px;
    line-height:1.7;
}

/* ===== Save Button ===== */

.save button{
    background:linear-gradient(135deg,#315f3b,#4d7a57);
    box-shadow:0 12px 30px rgba(49,95,59,.25);
    transition:.2s;
}

.save button:hover{
    transform:translateY(-2px);
    box-shadow:0 16px 36px rgba(49,95,59,.32);
}

input[type="file"]{
    background:#f7f9f6;
    border:1px dashed #bfd0b9;
    padding:12px;
    border-radius:14px;
    cursor:pointer;
    transition:.2s;
    font-size:13px;
    color:transparent; /* 隐藏 No file chosen */
}
/* 修正图片上传区域，不要一整条太长 */
input[type="file"]{
    width:auto;
    max-width:220px;
    display:inline-block;
    background:#f7f9f6;
    border:1px dashed #bfd0b9;
    padding:10px;
    border-radius:14px;
    color:transparent;
}

/* 图片和上传按钮放得更整齐 */
.preview{
    display:block;
    width:130px;
    height:90px;
    object-fit:cover;
    border-radius:14px;
    margin-bottom:10px;
}

/* 上传按钮本身 */
input[type="file"]::-webkit-file-upload-button{
    background:#315f3b;
    color:white;
    border:0;
    padding:10px 18px;
    border-radius:10px;
    font-weight:800;
    cursor:pointer;
    margin-right:0;
}
</style>
</head>
<body>

<div class="layout">
<aside class="side">
  <div class="brand">
    <img src="<?= e($data['logo'] ?? 'image/logo.jpg') ?>">
    <h2>三德子 CMS</h2>
    
  </div>
  <div class="menu">
    <a href="#home">🏡 控制首页 index.php</a>
    <a href="#products">🐔 控制产品 products.php</a>
    <a href="#quality">✅ 品质保障</a>
    <a href="#culture">🌿 品牌文化</a>
    <a href="#news">📰 控制新闻 news.php</a>
    <a href="#contact">📍 联系方式</a>
    <a href="#seo">🔍 SEO / 地图</a>
    <a href="index.php" target="_blank">👀 查看官网</a>
    <a href="admin.php?logout=1">🚪 退出登录</a>
  </div>
</aside>

<main class="main">
<div class="hero">
  <div>
    <h1>三德子品牌管理中心</h1>
    <p>点选功能卡，像手机后台一样更新官网内容。</p>
  </div>
  <div>
    <a class="light" href="index.php" target="_blank">预览官网</a>
    <a class="dark" href="#home">开始编辑</a>
  </div>
</div>

<div class="dash">
  <a href="#home"><span>🏡</span><h3>首页</h3><p>Banner / Logo</p></a>
  <a href="#products"><span>🐔</span><h3>产品</h3><p><?= count($productGroups) ?> 个分类</p></a>
  <a href="#quality"><span>✅</span><h3>品质</h3><p>检测 / 溯源</p></a>
  <a href="#culture"><span>🌿</span><h3>文化</h3><p>品牌故事</p></a>
  <a href="#news"><span>📰</span><h3>新闻</h3><p>媒体动态</p></a>
  <a href="#contact"><span>📍</span><h3>联系</h3><p>电话 / 地址</p></a>
</div>

<form method="post" enctype="multipart/form-data">

<section class="section" id="home">
<h2>🏡 首页管理 index.php</h2><p>这里控制 index.php 的 Logo、首页标题、Banner、关于三德子、企业数字。</p>
<div class="grid">
<div class="field"><label>网站标题</label><input name="site_title" value="<?= e($data['site_title'] ?? '') ?>"></div>
<div class="field"><label>品牌名称</label><input name="brand_name" value="<?= e($data['brand_name'] ?? '') ?>"></div>
<div class="field"><label>首页标签</label><input name="hero_badge" value="<?= e($data['hero_badge'] ?? '') ?>"></div>
<div class="field"><label>首页大标题</label><input name="hero_title" value="<?= e($data['hero_title'] ?? '') ?>"></div>
<div class="field" style="grid-column:1/-1"><label>首页介绍</label><textarea name="hero_subtitle"><?= e($data['hero_subtitle'] ?? '') ?></textarea></div>
<div><label>Logo</label><img class="preview" src="<?= e($data['logo'] ?? '') ?>"><input type="file" name="logo"></div>
<div><label>首页背景图</label><img class="preview" src="<?= e($data['hero_image'] ?? '') ?>"><input type="file" name="hero_image"></div>
<div>
    <label>首页背景影片</label>
    <p><?= e($data['hero_video'] ?? '') ?></p>
    <input type="file" name="hero_video" accept="video/mp4">
</div>
<div><label>右侧卡片图</label><img class="preview" src="<?= e($data['hero_card_image'] ?? '') ?>"><input type="file" name="hero_card_image"></div>
</div>
</section>

<section class="section" id="about">
<h2>🌿 关于三德子</h2><p>这里控制品牌故事。</p>
<div class="grid">
<div class="field"><label>关于标题</label><input name="about_title" value="<?= e($data['about_title'] ?? '') ?>"></div>
<div class="field"><label>关于文字</label><textarea name="about_text"><?= e($data['about_text'] ?? '') ?></textarea></div>
</div>
<h3>企业数字</h3>
<div class="grid">
<?php for($i=0;$i<3;$i++): $s=$stats[$i] ?? ["num"=>"","label"=>""]; ?>
<div class="field"><label>数字 <?= $i+1 ?></label><input name="stat_num[]" value="<?= e($s['num']) ?>"></div>
<div class="field"><label>说明 <?= $i+1 ?></label><input name="stat_label[]" value="<?= e($s['label']) ?>"></div>

<?php endfor; ?>
<div>
    <label>关于我们影片</label>
    <p><?= e($data['about_video'] ?? '') ?></p>
    <input type="file" name="about_video" accept="video/mp4">
</div>
</div>
</section>

<section class="section" id="products">
<h2>🐔 产品中心管理 products.php</h2>
<p>这里会直接控制 products.php 的产品分类、介绍、产品海报和名称。</p>
<div class="notice">保存后会写入 data.json 的 <b>product_groups</b>，products.php 会自动读取。图片上传后会进入 uploads 文件夹。</div>

<?php foreach($productGroups as $g=>$group): ?>
<div class="section" style="background:#f8fbf6;border:1px solid #e2ecdf;">
    <h3 style="margin-top:0;">📦 分类 <?= $g+1 ?>：<?= e($group['title'] ?? '') ?></h3>

    <div class="grid">
        <div class="field">
            <label>分类 ID</label>
            <input name="group_id[]" value="<?= e($group['id'] ?? '') ?>" placeholder="例如：chicken">
        </div>

        <div class="field">
            <label>颜色</label>
            <select name="group_color[]">
                <?php $color = $group['color'] ?? 'gold'; ?>
                <option value="red" <?= $color==='red'?'selected':'' ?>>red 红色</option>
                <option value="brown" <?= $color==='brown'?'selected':'' ?>>brown 棕色</option>
                <option value="gold" <?= $color==='gold'?'selected':'' ?>>gold 金色</option>
            </select>
        </div>

        <div class="field">
            <label>分类标题</label>
            <input name="group_title[]" value="<?= e($group['title'] ?? '') ?>" placeholder="例如：生态土鸡系列">
        </div>

        <div class="field" style="grid-column:1/-1">
            <label>分类介绍</label>
            <textarea name="group_desc[]" placeholder="分类介绍"><?= e($group['desc'] ?? '') ?></textarea>
        </div>
    </div>

    <h4>产品海报</h4>

    <?php foreach(($group['items'] ?? []) as $i=>$item): ?>
    <div class="item">
        <div>
            <img class="preview" src="<?= e($item['image'] ?? '') ?>">
            <input type="hidden" name="old_item_image_<?= $g ?>[]" value="<?= e($item['image'] ?? '') ?>">
            <input type="file" name="item_image_<?= $g ?>[]">
        </div>

        <div class="grid">
            <div class="field" style="grid-column:1/-1">
                <label>产品名称</label>
                <input name="item_name_<?= $g ?>[]" value="<?= e($item['name'] ?? '') ?>" placeholder="产品名称">
            </div>
        </div>
    </div>
    <?php endforeach; ?>

    <div class="item" style="background:#edf6e9;">
        <div>
            <img class="preview" src="">
            <input type="hidden" name="old_item_image_<?= $g ?>[]" value="">
            <input type="file" name="item_image_<?= $g ?>[]">
        </div>

        <div class="grid">
            <div class="field" style="grid-column:1/-1">
                <label>➕ 新增产品名称</label>
                <input name="item_name_<?= $g ?>[]" placeholder="新增产品名称">
            </div>
        </div>
    </div>
</div>
<?php endforeach; ?>

<div class="section" style="background:#edf6e9;">
    <h3 style="margin-top:0;">➕ 新增产品分类</h3>
    <?php $g = count($productGroups); ?>

    <div class="grid">
        <div class="field">
            <label>分类 ID</label>
            <input name="group_id[]" placeholder="例如：new_group">
        </div>

        <div class="field">
            <label>颜色</label>
            <select name="group_color[]">
                <option value="gold">gold 金色</option>
                <option value="red">red 红色</option>
                <option value="brown">brown 棕色</option>
            </select>
        </div>

        <div class="field">
            <label>分类标题</label>
            <input name="group_title[]" placeholder="例如：新品系列">
        </div>

        <div class="field" style="grid-column:1/-1">
            <label>分类介绍</label>
            <textarea name="group_desc[]" placeholder="分类介绍"></textarea>
        </div>
    </div>

    <div class="item">
        <div>
            <img class="preview" src="">
            <input type="hidden" name="old_item_image_<?= $g ?>[]" value="">
            <input type="file" name="item_image_<?= $g ?>[]">
        </div>

        <div class="grid">
            <div class="field" style="grid-column:1/-1">
                <label>产品名称</label>
                <input name="item_name_<?= $g ?>[]" placeholder="产品名称">
            </div>
        </div>
    </div>
</div>

</section>

<section class="section" id="quality">
<h2>✅ 品质保障</h2><p>源头追溯、检测报告、认证体系。</p>
<?php foreach($quality as $i=>$q): ?>
<div class="item">
<div><img class="preview" src="<?= e($q['image']) ?>"><input type="hidden" name="old_quality_image[]" value="<?= e($q['image']) ?>"><input type="file" name="quality_image[]"></div>
<div class="grid">
<div class="field"><label>标题</label><input name="quality_title[]" value="<?= e($q['title']) ?>"></div>
<div class="field" style="grid-column:1/-1"><label>说明</label><textarea name="quality_text[]"><?= e($q['text']) ?></textarea></div>
</div>
</div>
<?php endforeach; ?>
</section>

<section class="section" id="culture">
<h2>🌿 品牌文化</h2><p>企业文化、公益故事、媒体内容。</p>
<div class="grid">
<?php foreach($culture as $c): ?>
<div class="field"><label>标题</label><input name="culture_title[]" value="<?= e($c['title']) ?>"><label>内容</label><textarea name="culture_text[]"><?= e($c['text']) ?></textarea></div>
<?php endforeach; ?>
</div>
</section>

<section class="section" id="news">

<h2>📰 新闻管理 news.php</h2>
<p>这里控制首页热搜榜、news.php 新闻列表、news-detail.php 详情页内容。</p>

<?php foreach($news as $i=>$n): ?>

<div class="item">

    <div>
       <img class="preview" src="<?= e($n['image'] ?? 'image/logo.jpg') ?>">

        <input 
            type="hidden" 
            name="old_news_image[]" 
            value="<?= e($n['image'] ?? '') ?>"
        >

        <input type="file" name="news_image[]">
    </div>

    <div class="grid">

        <div class="field">
            <label>新闻标题</label>

            <input 
                name="news_title[]" 
                value="<?= e($n['title'] ?? '') ?>"
            >
        </div>

        <div class="field">
            <label>发布日期</label>

            <input 
                name="news_date[]" 
                value="<?= e($n['date'] ?? '') ?>"
            >
        </div>

        <div class="field">
            <label>热搜标签</label>

            <input 
                name="news_hot[]" 
                value="<?= e($n['hot'] ?? '热') ?>"
                placeholder="热 / 新 / 推荐"
            >
        </div>

        <div class="field">
            <label>阅读量</label>

            <input 
                name="news_views[]" 
                value="<?= e($n['views'] ?? '100000') ?>"
            >
        </div>

        <div class="field" style="grid-column:1/-1">

            <label>新闻内容</label>

            <textarea name="news_text[]"><?= e($n['text'] ?? '') ?></textarea>

        </div>

    </div>

</div>

<?php endforeach; ?>

<!-- 新增新闻 -->
<div class="section" style="background:#edf6e9;">
    
    
    <input type="hidden" name="old_news_image[]" value="">

<h3 style="margin-top:0;">➕ 新增新闻</h3>

<div class="grid">

    <div class="field">
        <label>标题</label>
        <input name="news_title[]" placeholder="输入新闻标题">
    </div>

    <div class="field">
        <label>日期</label>
        <input name="news_date[]" placeholder="2026-05-01">
    </div>

    <div class="field">
        <label>热搜标签</label>
        <input name="news_hot[]" placeholder="热 / 新 / 推荐">
    </div>

    <div class="field">
        <label>阅读量</label>
        <input name="news_views[]" placeholder="582331">
    </div>

    <div class="field" style="grid-column:1/-1">
        <label>内容</label>
        <textarea name="news_text[]"></textarea>
    </div>

  <div class="field" style="grid-column:1/-1">
    <label>上传图片</label>
    <input type="hidden" name="old_news_image[]" value="">
    <input type="file" name="news_image[]">
</div>

</div>

</div>

</section>

<section class="section">
<h2>🖼 图片画廊</h2>
<div class="grid">
<?php for($i=0;$i<6;$i++): $g=$gallery[$i] ?? ""; ?>
<div><img class="preview" src="<?= e($g) ?>"><input type="hidden" name="old_gallery[]" value="<?= e($g) ?>"><input type="file" name="gallery_image[]"></div>
<?php endfor; ?>
</div>
</section>

<section class="section" id="contact">
<h2>📍 联系方式</h2>
<div class="grid">
<div class="field"><label>官方商城</label><input name="shop_link" value="<?= e($data['shop_link'] ?? '') ?>"></div>
<div class="field"><label>WhatsApp</label><input name="whatsapp" value="<?= e($data['whatsapp'] ?? '') ?>"></div>
<div class="field"><label>电话</label><input name="phone" value="<?= e($data['phone'] ?? '') ?>"></div>
<div class="field"><label>邮箱</label><input name="email" value="<?= e($data['email'] ?? '') ?>"></div>
<div class="field" style="grid-column:1/-1"><label>地址</label><textarea name="address"><?= e($data['address'] ?? '') ?></textarea></div>
</div>
</section>

<section class="section" id="seo">
<h2>🔍 SEO / Google Map</h2>
<div class="grid">
<div class="field"><label>SEO 标题</label><input name="seo_title" value="<?= e($data['seo_title'] ?? '') ?>"></div>
<div class="field"><label>关键词</label><input name="seo_keywords" value="<?= e($data['seo_keywords'] ?? '') ?>"></div>
<div class="field"><label>SEO 描述</label><textarea name="seo_description"><?= e($data['seo_description'] ?? '') ?></textarea></div>
<div class="field"><label>Google Map iframe src</label><textarea name="google_map"><?= e($data['google_map'] ?? '') ?></textarea></div>
</div>
</section>

<div class="save"><button name="save" type="submit">保存并发布</button></div>
</form>
</main>
</div>
</body>
</html>