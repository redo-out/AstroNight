<?php
session_start();

require __DIR__ . "/../config/database.php";

if (!isset($_SESSION["email"])) {
    header("Location: login.php");
    exit();
}
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#080a14">
  <title>Your space — NOVA</title>
  <link rel="stylesheet" href="assets/styles.css">
</head>
<body class="ambient-bg min-h-screen bg-slate-950 text-slate-100 antialiased selection:bg-violet-400/30">
  <div class="mx-auto flex min-h-screen w-full max-w-7xl flex-col px-5 py-6 sm:px-8 lg:px-12">
    <header class="flex items-center justify-between border-b border-white/10 pb-6">
      <a href="index.php" class="inline-flex items-center gap-3 text-sm font-semibold tracking-[0.22em] text-white no-underline">
        <span class="brand-mark inline-flex h-10 w-10 items-center justify-center rounded-2xl border border-white/15 bg-white/10"><svg viewBox="0 0 32 32" class="h-6 w-6" fill="none" aria-hidden="true"><path d="M16 3.5 19.8 12.2 28.5 16l-8.7 3.8L16 28.5l-3.8-8.7L3.5 16l8.7-3.8L16 3.5Z" fill="#C4B5FD"/></svg></span>
        NOVA<span class="text-violet-300">.</span>
      </a>
      <div class="flex items-center gap-3">
        <span class="hidden text-xs text-slate-500 sm:inline">Your personal space</span>
        <a href="login.php" class="logout-btn inline-flex items-center gap-2 rounded-xl border border-white/15 bg-white/[0.04] px-4 py-2.5 text-xs font-semibold text-slate-200 no-underline transition hover:border-rose-300/40 hover:bg-rose-300/10 hover:text-rose-100">Log out <svg viewBox="0 0 20 20" class="h-4 w-4" fill="none" aria-hidden="true"><path d="M8 3.5H4.5v13H8m3-3 3.5-3.5L11 6.5M7 10h8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
      </div>
    </header>

    <main class="flex flex-1 flex-col justify-center py-14 sm:py-20">
      <section class="dashboard-hero relative overflow-hidden rounded-3xl border border-white/10 px-7 py-12 sm:px-12 sm:py-16 lg:px-16">
        <div class="hero-glow pointer-events-none absolute"></div>
        <div class="relative z-10 max-w-3xl">
          <p class="mb-5 inline-flex items-center gap-2 rounded-full border border-emerald-300/20 bg-emerald-300/10 px-3 py-1.5 text-[10px] font-semibold uppercase tracking-[0.22em] text-emerald-200"><span class="h-1.5 w-1.5 rounded-full bg-emerald-300"></span> You’re right where you need to be</p>
          <h1 class="text-5xl font-semibold leading-[1.02] tracking-[-0.06em] text-white sm:text-6xl lg:text-7xl">A clear mind.<br><span class="gradient-text">A wider horizon.</span></h1>
          <p class="mt-6 max-w-xl text-sm leading-7 text-slate-300/75 sm:text-base">Welcome to your space. Take a breath, find your focus, and make today count.</p>
          <div class="mt-9 flex flex-wrap gap-3"><a href="#overview" class="primary-btn inline-flex items-center gap-3 rounded-xl px-5 py-3.5 text-sm font-semibold text-white no-underline transition hover:-translate-y-0.5">Explore your space <svg viewBox="0 0 20 20" class="h-4 w-4" fill="none" aria-hidden="true"><path d="M10 3.5v13m-5-5 5 5 5-5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></a><span class="inline-flex items-center rounded-xl border border-white/10 bg-white/[0.04] px-4 py-3.5 text-xs text-slate-400">Built for your next big idea</span></div>
        </div>
        <div class="hero-orbit pointer-events-none absolute" aria-hidden="true"><div class="orbit-ring orbit-ring-one"></div><div class="orbit-ring orbit-ring-two"></div><div class="orbit-core"></div><span class="orbit-dot orbit-dot-one"></span><span class="orbit-dot orbit-dot-two"></span></div>
        <span class="absolute bottom-5 right-6 hidden text-[10px] tracking-[0.22em] text-slate-600 sm:block">N / 001</span>
      </section>

      <section id="overview" class="mt-8 grid gap-4 md:grid-cols-3">
        <article class="dash-card rounded-2xl border border-white/10 bg-white/[0.035] p-6"><div class="mb-6 flex items-center justify-between"><span class="text-xs font-medium text-slate-400">Your focus</span><span class="card-icon flex h-9 w-9 items-center justify-center rounded-xl bg-violet-300/10 text-violet-200"><svg viewBox="0 0 20 20" class="h-5 w-5" fill="none" aria-hidden="true"><circle cx="10" cy="10" r="6.5" stroke="currentColor" stroke-width="1.4"/><circle cx="10" cy="10" r="2" fill="currentColor"/></svg></span></div><p class="text-2xl font-semibold tracking-tight text-white">One thing</p><p class="mt-2 text-xs leading-5 text-slate-500">Give your best energy to what matters.</p></article>
        <article class="dash-card rounded-2xl border border-white/10 bg-white/[0.035] p-6"><div class="mb-6 flex items-center justify-between"><span class="text-xs font-medium text-slate-400">Your momentum</span><span class="card-icon flex h-9 w-9 items-center justify-center rounded-xl bg-fuchsia-300/10 text-fuchsia-200"><svg viewBox="0 0 20 20" class="h-5 w-5" fill="none" aria-hidden="true"><path d="m3 13 4-4 3 2 6-7m-4 0h4v4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></span></div><p class="text-2xl font-semibold tracking-tight text-white">Keep going</p><p class="mt-2 text-xs leading-5 text-slate-500">Small steps have a way of adding up.</p></article>
        <article class="dash-card rounded-2xl border border-white/10 bg-white/[0.035] p-6"><div class="mb-6 flex items-center justify-between"><span class="text-xs font-medium text-slate-400">Your reminder</span><span class="card-icon flex h-9 w-9 items-center justify-center rounded-xl bg-orange-300/10 text-orange-200"><svg viewBox="0 0 20 20" class="h-5 w-5" fill="none" aria-hidden="true"><path d="M10 3.5v13m-6.5-6.5h13" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg></span></div><p class="text-2xl font-semibold tracking-tight text-white">Make it yours</p><p class="mt-2 text-xs leading-5 text-slate-500">There’s no one right way to move forward.</p></article>
      </section>
    </main>

    <footer class="flex flex-col gap-2 border-t border-white/10 pt-5 text-[11px] text-slate-600 sm:flex-row sm:items-center sm:justify-between"><span>© NOVA — A little more space to think.</span><span>Stay curious. Keep creating.</span></footer>
  </div>
</body>
</html>
