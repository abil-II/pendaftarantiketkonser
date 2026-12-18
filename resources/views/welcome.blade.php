<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#f7f6f2">
        <title>Daftar Tiket — Senja di Kota</title>
        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body>
        <header class="site-header">
            <a class="brand" href="/" aria-label="Nada, beranda">
                <span class="brand-mark" aria-hidden="true">n</span>
                <span>nada<span class="brand-period">.</span></span>
            </a>
            <div class="header-nav">
                <a class="header-link" href="#daftar">Pesan tiket <span aria-hidden="true">↗</span></a>
                <div id="auth-status" class="auth-nav">
                    <button id="open-auth-btn" class="auth-button">Masuk / Daftar</button>
                </div>
            </div>
        </header>

        <main class="page-shell">
            <div class="page-intro">
                <span class="eyebrow"><span class="live-dot"></span> PENDAFTARAN TELAH DIBUKA</span>
                <h1>Musik yang dekat,<br><span>cerita yang melekat.</span></h1>
                <p>Satu malam, banyak cerita. Amankan tempatmu di konser berikutnya.</p>
            </div>

            <div class="booking-layout">
                <section class="event-card" aria-labelledby="event-title">
                    <div class="event-art" aria-hidden="true">
                        <span class="art-sun"></span>
                        <span class="art-ring art-ring-one"></span>
                        <span class="art-ring art-ring-two"></span>
                        <span class="art-star art-star-one">✳</span>
                        <span class="art-star art-star-two">✳</span>
                        <span class="art-word">LIVE<br>TOGETHER</span>
                        <span class="art-index">N° 026</span>
                    </div>

                    <div class="event-content">
                        <span class="event-category">LIVE MUSIC · JAKARTA</span>
                        <h2 id="event-title">Senja<br>di Kota</h2>
                        <p class="event-description">Malam penuh musik dan momen yang ingin kamu ulang lagi.</p>

                        <div class="event-details">
                            <div class="detail-row">
                                <span class="detail-icon" aria-hidden="true">◷</span>
                                <span><strong>Sabtu, 28 November 2026</strong><small>17.00 WIB — selesai</small></span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-icon" aria-hidden="true">⌖</span>
                                <span><strong>Barata Jaya</strong><small>Surabaya</small></span>
                            </div>
                        </div>

                        <div class="event-footer">
                            <span id="ticket-status"><span class="availability-dot"></span> Memuat stok...</span>
                            <span>Usia 18+</span>
                        </div>
                    </div>
                </section>

                <section class="form-card" id="daftar" aria-labelledby="form-title">
                    <div class="form-heading">
                        <span class="step-label">SATU LANGKAH LAGI</span>
                        <h2 id="form-title">Amankan tiketmu?</h2>
                        <p id="form-lock-msg">Isi data diri dan kami siapkan pengalaman terbaikmu.</p>
                        <div id="auth-warning" class="auth-warning-box" hidden>
                            <p>Silakan masuk atau daftar terlebih dahulu untuk membeli tiket.</p>
                        </div>
                    </div>

                    <form id="registration-form" method="POST" action="{{ route('registrations.store') }}">
                        @csrf

                        <div class="field">
                            <label for="full-name">Nama lengkap</label>
                            <input id="full-name" name="full_name" type="text" placeholder="Nama sesuai identitas" autocomplete="name" value="{{ old('full_name') }}" required disabled>
                        </div>

                        <div class="field">
                            <label for="email">Email</label>
                            <input id="email" name="email" type="email" placeholder="nama@email.com" autocomplete="email" value="{{ old('email') }}" required disabled>
                        </div>

                        <div class="field">
                            <label for="phone">Nomor WhatsApp</label>
                            <input id="phone" name="phone" type="tel" placeholder="08xx xxxx xxxx" autocomplete="tel" value="{{ old('phone') }}" required disabled>
                        </div>

                        <div class="field">
                            <label for="quantity">Jumlah tiket</label>
                            <div class="select-wrap">
                                <select id="quantity" name="quantity" aria-label="Jumlah tiket" disabled>
                                    <option value="1" @selected(old('quantity', '1') === '1')>1 tiket</option>
                                    <option value="2" @selected(old('quantity') === '2')>2 tiket</option>
                                    <option value="3" @selected(old('quantity') === '3')>3 tiket</option>
                                    <option value="4" @selected(old('quantity') === '4')>4 tiket</option>
                                </select>
                                <span aria-hidden="true">⌄</span>
                            </div>
                        </div>

                        <div class="order-summary">
                            <div>
                                <span class="ticket-name">General Admission</span>
                                <span class="ticket-price">Rp 250.000 <span>/ tiket</span></span>
                            </div>
                            <div class="summary-total">
                                <span>Total pembayaran</span>
                                <strong id="total-price">Rp 250.000</strong>
                            </div>
                        </div>

                        <button id="submit-btn" class="submit-button" type="submit">Beli sekarang <span aria-hidden="true">→</span></button>
                        <p class="form-note">Dengan mendaftar, kamu menyetujui syarat dan ketentuan acara.</p>
                        @if (session('success'))
                            <p class="form-message" role="status" aria-live="polite">{{ session('success') }}</p>
                        @endif
                        @if ($errors->any())
                            <p class="form-message" role="alert">{{ $errors->first() }}</p>
                        @endif
                    </form>

                    @if (session('success'))
                        <dialog class="success-dialog" id="registration-success" aria-labelledby="registration-success-title">
                            <div class="success-dialog-content">
                                <span class="success-dialog-icon" aria-hidden="true">✓</span>
                                <h2 id="registration-success-title">Pendaftaran berhasil!</h2>
                                <p>Detail tiket telah dikirim ke emailmu.</p>
                                <form method="dialog">
                                    <button class="success-dialog-button" type="submit">Mengerti</button>
                                </form>
                            </div>
                        </dialog>
                    @endif
                </section>
            </div>

            <footer class="page-footer">
                <span>© 2026 nada. Dibuat untuk momen yang berarti.</span>
                <a href="mailto:halo@nada.id">Butuh bantuan?</a>
            </footer>
        </main>

        <div id="toast-container" class="toast-container"></div>

        <!-- Auth Modal -->
        <dialog id="auth-modal" class="auth-dialog">
            <div class="auth-dialog-content">
                <div class="auth-tabs">
                    <button id="tab-login" class="auth-tab active">Masuk</button>
                    <button id="tab-register" class="auth-tab">Daftar</button>
                </div>

                <!-- Login Form -->
                <form id="login-form" class="auth-form">
                    <div class="field">
                        <label for="login-email">Email</label>
                        <input id="login-email" type="email" placeholder="nama@email.com" required>
                    </div>
                    <div class="field">
                        <label for="login-password">Password</label>
                        <input id="login-password" type="password" placeholder="••••••••" required>
                    </div>
                    <button type="submit" class="submit-button">Masuk</button>
                    <p id="login-error" class="auth-error" hidden></p>
                </form>

                <!-- Register Form -->
                <form id="register-form" class="auth-form" hidden>
                    <div class="field">
                        <label for="reg-name">Nama Lengkap</label>
                        <input id="reg-name" type="text" placeholder="Nama lengkap" required>
                    </div>
                    <div class="field">
                        <label for="reg-email">Email</label>
                        <input id="reg-email" type="email" placeholder="nama@email.com" required>
                    </div>
                    <div class="field">
                        <label for="reg-phone">No. WhatsApp</label>
                        <input id="reg-phone" type="tel" placeholder="08xx..." required>
                    </div>
                    <div class="field">
                        <label for="reg-password">Password (min. 6 karakter)</label>
                        <input id="reg-password" type="password" placeholder="••••••••" required minlength="6">
                    </div>
                    <button type="submit" class="submit-button">Daftar</button>
                    <p id="reg-error" class="auth-error" hidden></p>
                    <p id="reg-success" class="auth-success" hidden>Cek email untuk verifikasi!</p>
                </form>

                <button id="close-auth-modal" class="close-link">Tutup</button>
            </div>
        </dialog>
    </body>
</html>
