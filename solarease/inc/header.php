<?php /* inc/header.php */ $u=me(); $cur=basename($_SERVER['SCRIPT_NAME']);
function nav_link($file,$label){global $cur;$on=$cur===$file?' class="on" aria-current="page"':'';return '<a href="'.BASE.'/'.$file.'"'.$on.'>'.$label.'</a>';} ?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="theme-color" content="#0f3f2c"><meta name="c" content="<?=csrf()?>"><title><?=e($title??'SolarEase')?> | D.P. Integrated Services</title><link rel="preconnect" href="https://fonts.googleapis.com"><link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500;600;800&display=swap" rel="stylesheet"><link rel="stylesheet" href="<?=BASE?>/assets/style.css?v=<?=@filemtime(__DIR__.'/../assets/style.css')?>"><script src="<?=BASE?>/assets/app.js"></script><style>
header{background:#0f3f2c!important;padding:.9rem 1.4rem!important}
header a,header a:visited,header a:hover,header a:active{color:#ffffff!important;text-decoration:none!important}
header a.logo,header a.logo:visited{color:#ffc41f!important;font-family:Poppins,"Segoe UI",system-ui,sans-serif!important;font-size:2.6rem!important;font-weight:800!important;line-height:1!important;letter-spacing:.5px}
header a.logo::before{width:1.7rem!important;height:1.7rem!important}
header nav a:not(.btn){color:#ffffff!important;font-family:Poppins,"Segoe UI",system-ui,sans-serif!important;font-size:1.05rem!important;font-weight:500!important;padding:.5rem .85rem!important}
header nav a.on{background:rgba(255,255,255,.22)!important}
header nav a.btn,header nav a.btn:visited{color:#1d1a05!important;background:#ffc41f!important;padding:.6rem 1.2rem!important;min-height:0!important}
@media(max-width:760px){header a.logo{font-size:1.9rem!important}}
</style></head><body>
<header><a class="logo" href="<?=BASE?>/">SolarEase</a><button id="menu" type="button" aria-label="Menu" aria-expanded="false">Menu</button><nav>
<?=nav_link('index.php','Home')?><?=nav_link('about.php','About')?><?=nav_link('services.php','Services')?><?=nav_link('scheme.php','PM Surya Ghar')?><?=nav_link('contact.php','Contact')?>
<?php if($u): ?><a href="<?=BASE?>/<?=$u['role']=='admin'?'admin/':'dashboard.php'?>">My dashboard</a><a href="<?=BASE?>/logout.php">Log out</a>
<?php else: ?><a href="<?=BASE?>/login.php">Log in</a><a class="btn" href="<?=BASE?>/register.php">Register</a><?php endif; ?></nav></header><main>
