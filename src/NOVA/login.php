<?php
session_start();
require __DIR__ . "/../config/database.php";
$try_again = 2;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $password = $_POST["password"];

    $pdo->beginTransaction();
    try {
        $email_query = $pdo->prepare("SELECT email, password FROM users");
        $email_query->execute();
        $result_queen = $email_query->fetchAll(PDO::FETCH_ASSOC);

        $red = array_filter(
            $result_queen,
            fn($res) => $email === $res["email"] &&
                password_verify($password, $res["password"]),
        );
        if (!empty($red)) {
            $try_again = 1;
            $_SESSION["email"] = $email;
            header("Location: index.php");
            print_r($_SESSION);
        } else {
            $try_again = 0;
        }
        $pdo->commit();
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
  <title>Log in — NOVA</title>
  <link rel="stylesheet" href="assets/styles.css">
</head>
<body class="ambient-bg min-h-screen bg-slate-950 text-slate-100 antialiased selection:bg-violet-400/30">
  <main class="flex min-h-screen items-center justify-center p-4 sm:p-6 lg:p-8">
    <div class="auth-frame grid w-full max-w-6xl overflow-hidden rounded-3xl border border-white/10 bg-slate-900/70 shadow-2xl shadow-black/50 lg:min-h-[760px] lg:grid-cols-2">
      <section class="visual-panel relative hidden flex-col justify-between overflow-hidden p-10 lg:flex xl:p-14">
        <div class="grid-overlay pointer-events-none absolute inset-0"></div>
        <div class="orb orb-one pointer-events-none absolute"></div>
        <div class="orb orb-two pointer-events-none absolute"></div>
        <a href="index.php" class="relative z-10 inline-flex w-fit items-center gap-3 text-sm font-semibold tracking-[0.22em] text-white no-underline">
          <span class="brand-mark inline-flex h-10 w-10 items-center justify-center rounded-2xl border border-white/15 bg-white/10">
            <svg viewBox="0 0 32 32" class="h-6 w-6" fill="none" aria-hidden="true"><path d="M16 3.5 19.8 12.2 28.5 16l-8.7 3.8L16 28.5l-3.8-8.7L3.5 16l8.7-3.8L16 3.5Z" fill="url(#brandA)"/><defs><linearGradient id="brandA" x1="4" y1="4" x2="28" y2="28" gradientUnits="userSpaceOnUse"><stop stop-color="#C4B5FD"/><stop offset=".55" stop-color="#E879F9"/><stop offset="1" stop-color="#FDBA74"/></linearGradient></defs></svg>
          </span>
          NOVA<span class="text-violet-300">.</span>
        </a>

        <div class="relative z-10 max-w-lg pb-8">
          <p class="mb-6 inline-flex items-center gap-2 rounded-full border border-violet-300/20 bg-violet-300/10 px-3 py-1.5 text-[10px] font-semibold uppercase tracking-[0.22em] text-violet-200">
            <span class="h-1.5 w-1.5 rounded-full bg-emerald-300 shadow-[0_0_12px_#6ee7b7]"></span>
            Your space starts here
          </p>
          <h1 class="max-w-md text-5xl font-semibold leading-[1.04] tracking-[-0.055em] text-white xl:text-6xl">Make room for what’s <span class="gradient-text">next.</span></h1>
          <p class="mt-6 max-w-sm text-base leading-7 text-slate-300/75">A quieter corner of the internet for your ideas, your work, and everything you’re becoming.</p>
        </div>

        <div class="relative z-10 flex items-end justify-between gap-6">
          <div class="flex -space-x-3" aria-label="A community of creators">
            <span class="avatar avatar-a">A</span><span class="avatar avatar-b">M</span><span class="avatar avatar-c">J</span><span class="avatar avatar-d">+</span>
          </div>
          <p class="max-w-[170px] text-right text-xs leading-5 text-slate-400">Less noise.<br><span class="text-slate-200">More signal.</span></p>
        </div>
        <div class="floating-note absolute right-10 top-[37%] z-10 w-44 rounded-2xl border border-white/10 bg-white/[0.07] p-4 shadow-2xl backdrop-blur-xl xl:right-14">
          <div class="mb-3 flex items-center justify-between"><span class="text-[10px] uppercase tracking-[0.18em] text-slate-400">Today’s focus</span><span class="h-2 w-2 rounded-full bg-fuchsia-300"></span></div>
          <div class="mb-2 h-2 w-24 rounded-full bg-white/75"></div><div class="h-2 w-16 rounded-full bg-white/25"></div>
          <div class="mt-4 flex items-center gap-2"><span class="h-1.5 flex-1 rounded-full bg-violet-300"></span><span class="text-[10px] text-slate-300">82%</span></div>
        </div>
      </section>

      <section class="flex items-center justify-center px-6 py-12 sm:px-10 lg:px-12 xl:px-16">
        <div class="w-full max-w-md">
          <div class="mb-10 flex items-center justify-between lg:hidden">
            <a href="index.php" class="inline-flex items-center gap-2 text-sm font-semibold tracking-[0.2em] text-white no-underline"><span class="brand-mark inline-flex h-9 w-9 items-center justify-center rounded-xl border border-white/15 bg-white/10"><svg viewBox="0 0 32 32" class="h-5 w-5" fill="none" aria-hidden="true"><path d="M16 3.5 19.8 12.2 28.5 16l-8.7 3.8L16 28.5l-3.8-8.7L3.5 16l8.7-3.8L16 3.5Z" fill="#C4B5FD"/></svg></span>NOVA<span class="text-violet-300">.</span></a>
            <span class="text-xs text-slate-500">01 / 03</span>
          </div>
          <div class="mb-9">
            <p class="mb-3 text-xs font-semibold uppercase tracking-[0.24em] text-violet-300">Welcome back</p>
            <h2 class="text-3xl font-semibold tracking-[-0.04em] text-white sm:text-4xl">Pick up where<br class="hidden sm:block"> you left off.</h2>
            <p class="mt-3 text-sm leading-6 text-slate-400">Enter your details to step back into your space.</p>
          </div>

          <form action="#" method="post" class="space-y-5">
            <div>
              <label for="email" class="mb-2 block text-xs font-medium tracking-wide text-slate-300">Email address</label>
              <input id="email" name="email" type="email" autocomplete="email" placeholder="you@example.com" required class="field w-full rounded-xl border border-white/10 bg-white/[0.045] px-4 py-3.5 text-sm text-white outline-none transition placeholder:text-slate-600 focus:border-violet-400/70 focus:bg-white/[0.07] focus:ring-4 focus:ring-violet-500/10">
            </div>
            <div>
              <div class="mb-2 flex items-center justify-between"><label for="password" class="block text-xs font-medium tracking-wide text-slate-300">Password</label><span class="text-[11px] text-slate-500">Keep it secret</span></div>
              <input id="password" name="password" type="password" autocomplete="current-password" placeholder="Enter your password" required class="field w-full rounded-xl border border-white/10 bg-white/[0.045] px-4 py-3.5 text-sm text-white outline-none transition placeholder:text-slate-600 focus:border-violet-400/70 focus:bg-white/[0.07] focus:ring-4 focus:ring-violet-500/10">
            </div>
            <div class="flex items-center justify-between pt-1">
              <label class="inline-flex items-center gap-2.5 text-xs text-slate-400"><input type="checkbox" name="remember" class="h-4 w-4 rounded border-white/20 bg-white/10 accent-violet-400"> Remember me</label>
              <span class="text-[11px] text-slate-500">Secure sign in</span>
            </div>
            <?php if ($try_again == 0) {
                echo '<div class="flex items-center gap-3 rounded-xl border border-red-500/30 bg-red-500/10 px-4 py-3 text-red-400">
    <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M12 9v4m0 4h.01M10.3 3.86L1.82 18a2 2 0 001.7 3h16.96a2 2 0 001.7-3L13.7 3.86a2 2 0 00-3.4 0z"/>
    </svg>
    <div>
        <p class="font-semibold">Something went wrong!</p>
        <p class="text-sm text-red-400/80">Invalid email or password. Please try again.</p>
    </div>
</div>';
            } ?>
            
            <button type="submit" methode='POST' class="primary-btn group flex w-full items-center justify-center gap-3 rounded-xl px-5 py-4 text-sm font-semibold text-white shadow-lg shadow-violet-950/30 transition hover:-translate-y-0.5 focus:outline-none focus:ring-4 focus:ring-violet-400/30">Log in <svg viewBox="0 0 20 20" class="h-4 w-4 transition-transform group-hover:translate-x-1" fill="none" aria-hidden="true"><path d="M3.5 10h12m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
          </form>

          <p class="mt-8 text-center text-sm text-slate-400">New around here? <a href="signup.php" class="font-semibold text-violet-300 underline decoration-violet-300/40 underline-offset-4 transition hover:text-white">Create an account</a></p>
          <div class="mt-12 flex items-center justify-center gap-2 text-[10px] uppercase tracking-[0.18em] text-slate-600"><span class="h-px w-8 bg-white/10"></span> A little more space to think <span class="h-px w-8 bg-white/10"></span></div>
        </div>
      </section>
    </div>
  </main>
</body>
</html>
