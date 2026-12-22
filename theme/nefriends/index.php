<?php
if (!defined('_INDEX_')) define('_INDEX_', true);
if (!defined('_GNUBOARD_')) exit;
include_once(G5_THEME_PATH.'/head.sub.php');
?>
<style>
:root{--sea:#075e73;--deep:#06303d;--sun:#ffcf3f;--foam:#eef7f6;--ink:#17272d;--mute:#5d7278;--bg:#fff}
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:"Pretendard","Apple SD Gothic Neo","Malgun Gothic",sans-serif;color:var(--ink);background:var(--bg);line-height:1.6;word-break:keep-all}
a{color:inherit;text-decoration:none}
.w{max-width:1120px;margin:auto;padding:0 20px}
header{border-bottom:1px solid #dce9e8}
header .w{display:flex;flex-wrap:wrap;gap:12px 32px;align-items:center;justify-content:space-between;min-height:72px}
.logo{font-size:22px;font-weight:800;color:var(--sea)}
nav{display:flex;gap:24px;flex-wrap:wrap;font-weight:600}
.hero{background:linear-gradient(180deg,var(--sea),var(--deep));color:#fff;padding:88px 0 110px}
h1{font-size:clamp(34px,6vw,60px);line-height:1.2;letter-spacing:-.02em}
.hero p{margin:16px 0 32px;font-size:18px}
.search{display:flex;max-width:560px;background:#fff;border-radius:40px;padding:6px}
.search input{flex:1;min-width:0;border:0;padding:0 20px;font-size:16px;background:transparent;color:var(--ink)}
.btn{border:0;background:var(--sun);color:var(--deep);border-radius:32px;padding:12px 26px;font-weight:800;font-size:15px}
.dest{display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-top:-48px}
.dest a{background:#fff;border-radius:16px;padding:22px;box-shadow:0 8px 24px #06303d1f;font-size:20px;font-weight:800}
.dest span{display:block;font-size:13px;color:var(--mute);font-weight:400}
section{padding:72px 0 0}
h2{font-size:28px;margin-bottom:24px}
.grid{display:grid;grid-template-columns:repeat(4,1fr);gap:20px}
.ph{aspect-ratio:4/3;border-radius:14px;background:linear-gradient(160deg,#bfe3df,#5aa9b0);display:grid;place-items:center;color:var(--deep);font-size:13px}
.card h3{font-size:16px;margin:12px 0 4px}
.price{font-weight:800;font-size:18px}
.why{background:var(--foam);margin-top:72px;padding:0 0 64px}
.why ul{list-style:none;display:grid;grid-template-columns:repeat(3,1fr);gap:28px}
.why b{display:block;font-size:18px;color:var(--sea)}
.review{border-top:3px solid var(--sun);padding-top:14px}
footer{background:var(--deep);color:#cfe3e5;padding:40px 0 90px;margin-top:72px;font-size:14px}
.talk{position:fixed;right:20px;bottom:20px;box-shadow:0 6px 18px #0004}
@media(max-width:820px){.dest,.grid{grid-template-columns:repeat(2,1fr)}.why ul{grid-template-columns:1fr}}
.card img{width:100%;height:auto;border-radius:14px}
</style>
<header><div class="w">
 <a class="logo" href="<?php echo G5_URL; ?>">네친구투어</a>
 <nav><a href="<?php echo G5_SHOP_URL; ?>/search.php?q=<?php echo urlencode('세부'); ?>">필리핀</a><a href="<?php echo G5_SHOP_URL; ?>/search.php?q=<?php echo urlencode('다낭'); ?>">베트남</a><a href="<?php echo G5_SHOP_URL; ?>/itemuselist.php">고객후기</a><a href="<?php echo G5_BBS_URL; ?>/board.php?bo_table=notice">이벤트</a><a href="<?php echo G5_BBS_URL; ?>/board.php?bo_table=free">커뮤니티</a><?php if ($is_member) { ?><a href="<?php echo G5_BBS_URL; ?>/logout.php">로그아웃</a><?php } else { ?><a href="<?php echo G5_BBS_URL; ?>/login.php">로그인</a><?php } ?><?php if ($is_admin) { ?><a href="<?php echo G5_ADMIN_URL; ?>">관리자</a><?php } ?></nav>
</div></header>
<main>
<div class="hero"><div class="w">
 <h1>우리 일행만의 속도로<br>떠나는 동남아</h1>
 <p>원하는 일정을 알려주시면 맞춤 견적을 보내드려요.</p>
 <form class="search" action="<?php echo G5_SHOP_URL; ?>/search.php" method="get"><input name="q" aria-label="여행지 검색" placeholder="여행지나 투어 이름"><button class="btn">검색</button></form>
</div></div>
<div class="w dest">
 <a href="<?php echo G5_SHOP_URL; ?>/search.php?q=<?php echo urlencode('세부'); ?>">세부<span>필리핀</span></a><a href="<?php echo G5_SHOP_URL; ?>/search.php?q=<?php echo urlencode('보홀'); ?>">보홀<span>필리핀</span></a><a href="<?php echo G5_SHOP_URL; ?>/search.php?q=<?php echo urlencode('다낭'); ?>">다낭<span>베트남</span></a><a href="<?php echo G5_SHOP_URL; ?>/search.php?q=<?php echo urlencode('나트랑'); ?>">나트랑<span>베트남</span></a>
</div>
<section class="w"><h2>인기 투어</h2><div class="grid">
<?php
$tours = array();
if (defined('G5_USE_SHOP') && G5_USE_SHOP && !empty($g5['g5_shop_item_table'])) {
    $result = sql_query(" select * from {$g5['g5_shop_item_table']} where it_use = '1' order by it_order, it_id desc limit 4 ");
    while ($row = sql_fetch_array($result)) $tours[] = $row;
}
foreach ($tours as $it) { ?>
 <a class="card" href="<?php echo shop_item_url($it['it_id']); ?>"><?php echo get_it_image($it['it_id'], 320, 240); ?><h3><?php echo get_text($it['it_name']); ?></h3><p class="price"><?php echo display_price(get_price($it), $it['it_tel_inq']); ?></p></a>
<?php } ?>
<?php if (!$tours) { ?><p>등록된 상품이 없습니다. 관리자 화면에서 상품을 등록해 주세요.</p><?php } ?>
</div></section>
<section class="why"><div class="w"><h2>이렇게 도와드려요</h2><ul>
 <li><b>맞춤 견적</b>인원과 날짜에 맞춰 일정을 짜드려요.</li>
 <li><b>단독 일정</b>우리 일행끼리 이동하는 상품을 안내해요.</li>
 <li><b>메신저 상담</b>궁금한 점은 채팅으로 물어보세요.</li>
</ul></div></section>
<section class="w"><h2>여행 후기</h2><div class="grid">
 <div class="review">실제 고객 후기가 표시될 자리</div><div class="review">실제 고객 후기가 표시될 자리</div>
 <div class="review">실제 고객 후기가 표시될 자리</div><div class="review">실제 고객 후기가 표시될 자리</div>
</div></section>
<section class="w"><h2>현장 사진</h2><div class="grid">
 <div class="ph">사진</div><div class="ph">사진</div><div class="ph">사진</div><div class="ph">사진</div>
</div></section>
</main>
<footer><div class="w">네친구투어<br>대표자, 사업자등록번호, 연락처를 입력하세요.</div></footer>
<a class="btn talk" href="<?php echo G5_BBS_URL; ?>/qalist.php">상담하기</a>
<?php
include_once(G5_THEME_PATH.'/tail.sub.php');
