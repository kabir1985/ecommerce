<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Shop kitchenware and home appliances at ghorsaji.com">
  <title> ঘরসাজি | আপনার ঘর, আপনার পছন্দ</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Nunito+Sans:wght@400;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>
<body>
  <div class="announcement">প্রতিদিনের ঘরের প্রয়োজনীয় পণ্য <span>•</span> সারা বাংলাদেশে ডেলিভারি</div>
  <header class="site-header">
    <a class="brand" href="<?= base_url('/')?>"><span class="brand-mark"><img src="<?= base_url('assets/images/logo.png')?>"></span><span>ঘর<span class="brand-accent">সাজি</span><small>আপনার ঘর, আপনার পছন্দ</small></span></a>
    <button class="menu-toggle" id="menu-toggle" aria-label="Toggle navigation">☰</button>
    <nav id="main-nav"><a href="<?= base_url('/')?>">হোম</a><a href="#categories">ক্যাটাগরি</a><a href="#products">শপ</a><a href="#about">আমাদের সম্পর্কে</a><a href="#footer">যোগাযোগ</a></nav>
    <button class="header-cart" id="cart-toggle" aria-label="Open shopping cart"><span class="cart-icon">🛒</span><span>Cart</span><b id="cart-count">0</b></button>
  </header>

