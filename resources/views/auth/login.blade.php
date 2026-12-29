@extends('layouts.app')

@section('title', 'Masuk · Adhijasa Rental')

@section('content')
<style>
.adh-login{min-height:100vh;background:#f5f1ee;display:flex;align-items:center;justify-content:center;padding:38px 22px;font-family:'DM Sans',sans-serif;color:#25263a}
.adh-login *{box-sizing:border-box}.adh-login .frame{width:min(1120px,100%);min-height:650px;display:grid;grid-template-columns:1fr .92fr;background:white;box-shadow:0 24px 80px #1b1b3515;border:1px solid #eee5e5}
.adh-login .story{position:relative;overflow:hidden;padding:55px 52px;background:#0b1b5e;color:white;display:flex;flex-direction:column;justify-content:space-between}.adh-login .story:before{content:"";position:absolute;inset:0;background:radial-gradient(circle at 15% 80%,#950341 0,transparent 48%),linear-gradient(145deg,#0b1b5e,#111c4c 65%,#5a163f);opacity:.98}.adh-login .story:after{content:"";position:absolute;left:-80px;bottom:-190px;width:480px;height:480px;border:1px solid #ffffff26;border-radius:50%;box-shadow:0 0 0 35px #ffffff0b,0 0 0 75px #ffffff08}
.adh-login .story>*{position:relative;z-index:1}.adh-login .brand{display:flex;align-items:center;gap:15px}.adh-login .brand img{width:65px;height:65px;object-fit:contain;background:#ffffff10;padding:7px}.adh-login .brand strong{display:block;font:700 22px Georgia,serif;letter-spacing:.13em}.adh-login .brand small{display:block;color:#e6c5d1;font-size:9px;letter-spacing:.19em;font-weight:700}.adh-login .story-copy{margin:70px 0}.adh-login .eyebrow{font-size:10px;letter-spacing:.24em;color:#e9b3c7;font-weight:800}.adh-login .story h2{font:700 clamp(38px,4vw,55px) Georgia,serif;line-height:1.08;margin:18px 0}.adh-login .story p{color:#e5dfe9;line-height:1.85;max-width:420px;font-size:14px}.adh-login .story-foot{font:italic 13px Georgia,serif;color:#d8b8c7;letter-spacing:.04em}
.adh-login .form-side{padding:60px clamp(30px,5vw,68px);display:flex;align-items:center}.adh-login .form-inner{width:100%;max-width:390px;margin:auto}.adh-login .form-kicker{font-size:10px;letter-spacing:.2em;color:#950341;font-weight:800}.adh-login h1{font:700 34px Georgia,serif;color:#0b1b5e;margin:12px 0}.adh-login .intro{color:#8b8188;font-size:13px;line-height:1.7;margin-bottom:34px}.adh-login label{font-size:11px;text-transform:uppercase;letter-spacing:.08em;font-weight:800;color:#555064;margin-bottom:9px}.adh-login .form-control{border:0;border-bottom:1px solid #ded4da;border-radius:0;padding:12px 2px;background:transparent;font-size:13px}.adh-login .form-control:focus{box-shadow:none;border-color:#950341}.adh-login .auth-link{font-size:11px;color:#950341;text-decoration:none;font-weight:700}.adh-login .remember-row{display:flex;align-items:center;gap:8px;margin-top:18px;font-size:11px;color:#827782}.adh-login .auth-submit{width:100%;margin-top:28px;padding:15px 18px;border:0;border-radius:2px;background:linear-gradient(100deg,#0b1b5e,#34234e 65%,#950341);color:#fff;font-weight:800;letter-spacing:.04em;box-shadow:0 9px 22px #95034120}.adh-login .secure{font-size:10px;color:#a3989f;margin-top:26px;text-align:center}
@media(max-width:850px){.adh-login .frame{grid-template-columns:1fr;max-width:520px}.adh-login .story{min-height:280px;padding:30px}.adh-login .story-copy{margin:38px 0 20px}.adh-login .story h2{font-size:34px}.adh-login .story p{display:none}.adh-login .story-foot{display:none}.adh-login .form-side{padding:40px 30px}}
</style>
<div class="adh-login"><div class="frame">
 <section class="story">
  <div class="brand"><img src="{{ asset('logo/logo-adhijasa.png') }}" alt="Adhijasa"><span><strong>ADHIJASA</strong><small>RENTAL MANAGEMENT</small></span></div>
  <div class="story-copy"><div class="eyebrow">A MORE CONSIDERED WAY TO RENT</div><h2>Kepercayaan<br>dibangun dari<br>ketelitian.</h2><p>Adhijasa menyatukan layanan rental, pencatatan inventaris, dan koordinasi operasional dalam alur kerja yang tertib.</p></div>
  <div class="story-foot">“Reliable service. Accountable operations.”</div>
 </section>
 <section class="form-side"><div class="form-inner">
  <div class="form-kicker">MEMBER ACCESS</div><h1>Masuk ke akun</h1><p class="intro">Gunakan akun terdaftar untuk melanjutkan ke ruang kerja Adhijasa.</p>
  <form method="POST" action="{{ route('login') }}">@csrf
   <div class="mb-4"><label for="email">Alamat email</label><input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus placeholder="nama@perusahaan.com">@error('email')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror</div>
   <div class="mb-2"><div class="d-flex justify-content-between"><label for="password">Password</label>@if(Route::has('password.request'))<a class="auth-link" href="{{ route('password.request') }}">Lupa password?</a>@endif</div><input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password" placeholder="Masukkan password">@error('password')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror</div>
   <label class="remember-row"><input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}> Ingat saya di perangkat ini</label>
   <button type="submit" class="auth-submit">MASUK KE DASHBOARD <i class="bi bi-arrow-right ms-2"></i></button>
  </form>
  <div class="secure"><i class="bi bi-shield-lock me-1"></i> Sesi Anda dilindungi sistem autentikasi Adhijasa.</div>
 </div></section>
</div></div>
@endsection
