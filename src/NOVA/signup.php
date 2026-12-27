<?php
session_start();
require __DIR__ . "/../config/database.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["name"];
    $email = $_POST["email"];
    $passhash = $_POST["password"];
    $password = password_hash($passhash, PASSWORD_DEFAULT);

    $pdo->beginTransaction();
    try {
        $users_query =
            "INSERT INTO users (username, email, password) VALUES (:name, :email, :password);";
        $stmp = $pdo->prepare($users_query);
        $stmp->execute([
            "name" => $username,
            "email" => $email,
            "password" => $password,
        ]);
        $pdo->commit();
        // header("Location: login.php");
        echo $password;
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }
}
?>


<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#080a14">
  <title>Create account — NOVA</title>
  <link rel="stylesheet" href="assets/styles.css">
</head>
<body class="ambient-bg min-h-screen bg-slate-950 text-slate-100 antialiased selection:bg-violet-400/30">
  <main class="flex min-h-screen items-center justify-center p-4 sm:p-6 lg:p-8">
    <div class="auth-frame grid w-full max-w-6xl overflow-hidden rounded-3xl border border-white/10 bg-slate-900/70 shadow-2xl shadow-black/50 lg:min-h-[760px] lg:grid-cols-2">
      <section class="visual-panel signup-visual relative hidden flex-col justify-between overflow-hidden p-10 lg:flex xl:p-14">
        <div class="grid-overlay pointer-events-none absolute inset-0"></div>
        <div class="orb orb-one pointer-events-none absolute"></div>
        <div class="orb orb-three pointer-events-none absolute"></div>
        <a href="index.php" class="relative z-10 inline-flex w-fit items-center gap-3 text-sm font-semibold tracking-[0.22em] text-white no-underline">
          <span class="brand-mark inline-flex h-10 w-10 items-center justify-center rounded-2xl border border-white/15 bg-white/10"><svg viewBox="0 0 32 32" class="h-6 w-6" fill="none" aria-hidden="true"><path d="M16 3.5 19.8 12.2 28.5 16l-8.7 3.8L16 28.5l-3.8-8.7L3.5 16l8.7-3.8L16 3.5Z" fill="url(#brandB)"/><defs><linearGradient id="brandB" x1="4" y1="4" x2="28" y2="28" gradientUnits="userSpaceOnUse"><stop stop-color="#C4B5FD"/><stop offset=".55" stop-color="#E879F9"/><stop offset="1" stop-color="#FDBA74"/></linearGradient></defs></svg></span>
          NOVA<span class="text-violet-300">.</span>
        </a>
        <div class="relative z-10 max-w-lg pb-8">
          <p class="mb-6 inline-flex items-center gap-2 rounded-full border border-fuchsia-300/20 bg-fuchsia-300/10 px-3 py-1.5 text-[10px] font-semibold uppercase tracking-[0.22em] text-fuchsia-200"><span class="h-1.5 w-1.5 rounded-full bg-fuchsia-300 shadow-[0_0_12px_#f0abfc]"></span> Start something good</p>
          <h1 class="max-w-md text-5xl font-semibold leading-[1.04] tracking-[-0.055em] text-white xl:text-6xl">Your next chapter looks <span class="gradient-text">good.</span></h1>
          <p class="mt-6 max-w-sm text-base leading-7 text-slate-300/75">Create a home for your momentum. Bring your plans, your curiosity, and your next big thing.</p>
        </div>
        <div class="relative z-10 rounded-2xl border border-white/10 bg-white/[0.06] p-5 backdrop-blur-xl">
          <div class="mb-4 flex items-center justify-between"><span class="text-xs font-medium text-slate-200">A fresh start</span><span class="rounded-full bg-emerald-300/10 px-2.5 py-1 text-[10px] text-emerald-200">Your pace</span></div>
          <div class="flex gap-2"><span class="h-1.5 flex-1 rounded-full bg-violet-300"></span><span class="h-1.5 flex-1 rounded-full bg-fuchsia-300/70"></span><span class="h-1.5 flex-1 rounded-full bg-orange-300/40"></span><span class="h-1.5 flex-1 rounded-full bg-white/10"></span></div>
          <p class="mt-3 text-[11px] text-slate-400">One step at a time. All yours.</p>
        </div>
      </section>

      <section class="flex items-center justify-center px-6 py-12 sm:px-10 lg:px-12 xl:px-16">
        <div class="w-full max-w-md">
          <div class="mb-9 flex items-center justify-between lg:hidden">
            <a href="index.php" class="inline-flex items-center gap-2 text-sm font-semibold tracking-[0.2em] text-white no-underline"><span class="brand-mark inline-flex h-9 w-9 items-center justify-center rounded-xl border border-white/15 bg-white/10"><svg viewBox="0 0 32 32" class="h-5 w-5" fill="none" aria-hidden="true"><path d="M16 3.5 19.8 12.2 28.5 16l-8.7 3.8L16 28.5l-3.8-8.7L3.5 16l8.7-3.8L16 3.5Z" fill="#C4B5FD"/></svg></span>NOVA<span class="text-violet-300">.</span></a>
            <span class="text-xs text-slate-500">02 / 03</span>
          </div>
          <div class="mb-8">
            <p class="mb-3 text-xs font-semibold uppercase tracking-[0.24em] text-fuchsia-300">Join the space</p>
            <h2 class="text-3xl font-semibold tracking-[-0.04em] text-white sm:text-4xl">Make it yours.</h2>
            <p class="mt-3 text-sm leading-6 text-slate-400">A few details and you’re on your way.</p>
          </div>

          <form action="#" method="post" class="space-y-4">
            <div>
              <label for="name" class="mb-2 block text-xs font-medium tracking-wide text-slate-300">Your name</label>
              <input id="name" name="name" type="text" autocomplete="name" placeholder="Alex Morgan" required class="field w-full rounded-xl border border-white/10 bg-white/[0.045] px-4 py-3.5 text-sm text-white outline-none transition placeholder:text-slate-600 focus:border-violet-400/70 focus:bg-white/[0.07] focus:ring-4 focus:ring-violet-500/10">
            </div>
            <div>
              <label for="email" class="mb-2 block text-xs font-medium tracking-wide text-slate-300">Email address</label>
              <input id="email" name="email" type="email" autocomplete="email" placeholder="you@example.com" required class="field w-full rounded-xl border border-white/10 bg-white/[0.045] px-4 py-3.5 text-sm text-white outline-none transition placeholder:text-slate-600 focus:border-violet-400/70 focus:bg-white/[0.07] focus:ring-4 focus:ring-violet-500/10">
            </div>
            <div>
              <div class="mb-2 flex items-center justify-between"><label for="password" class="block text-xs font-medium tracking-wide text-slate-300">Create password</label><span class="text-[11px] text-slate-500">8+ characters</span></div>
              <input id="password" name="password" type="password" autocomplete="new-password" minlength="8" placeholder="At least 8 characters" required class="field w-full rounded-xl border border-white/10 bg-white/[0.045] px-4 py-3.5 text-sm text-white outline-none transition placeholder:text-slate-600 focus:border-violet-400/70 focus:bg-white/[0.07] focus:ring-4 focus:ring-violet-500/10">
            </div>
            <label class="flex items-start gap-2.5 pt-1 text-xs leading-5 text-slate-400"><input type="checkbox" name="terms" required class="mt-0.5 h-4 w-4 shrink-0 rounded border-white/20 bg-white/10 accent-violet-400"><span>I agree to the <a href="#terms" class="text-violet-300 underline decoration-violet-300/40 underline-offset-4">terms</a> and <a href="#privacy" class="text-violet-300 underline decoration-violet-300/40 underline-offset-4">privacy policy</a>.</span></label>
            <button type="submit" class="primary-btn group flex w-full items-center justify-center gap-3 rounded-xl px-5 py-4 text-sm font-semibold text-white shadow-lg shadow-violet-950/30 transition hover:-translate-y-0.5 focus:outline-none focus:ring-4 focus:ring-violet-400/30">Create account <svg viewBox="0 0 20 20" class="h-4 w-4 transition-transform group-hover:translate-x-1" fill="none" aria-hidden="true"><path d="M3.5 10h12m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
          </form>

          <p class="mt-7 text-center text-sm text-slate-400">Already have an account? <a href="login.php" class="font-semibold text-violet-300 underline decoration-violet-300/40 underline-offset-4 transition hover:text-white">Log in</a></p>
          <div class="mt-10 flex items-center justify-center gap-2 text-[10px] uppercase tracking-[0.18em] text-slate-600"><span class="h-px w-8 bg-white/10"></span> Your space, your rules <span class="h-px w-8 bg-white/10"></span></div>
        </div>
      </section>
    </div>
  </main>
</body>
</html>
