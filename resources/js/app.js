import { createClient } from '@supabase/supabase-js'

const supabaseUrl = import.meta.env.VITE_SUPABASE_URL
const supabaseAnonKey = import.meta.env.VITE_SUPABASE_KEY
const supabase = createClient(supabaseUrl, supabaseAnonKey)

// DOM Elements
const authStatus = document.querySelector('#auth-status');
const authModal = document.querySelector('#auth-modal');
const closeAuthModal = document.querySelector('#close-auth-modal');
const tabLogin = document.querySelector('#tab-login');
const tabRegister = document.querySelector('#tab-register');
const loginForm = document.querySelector('#login-form');
const registerForm = document.querySelector('#register-form');
const registrationForm = document.querySelector('#registration-form');
const submitBtn = document.querySelector('#submit-btn');
const authWarning = document.querySelector('#auth-warning');
const toastContainer = document.querySelector('#toast-container');

// Form Inputs (Registration)
const fullNameInput = document.querySelector('#full-name');
const emailInput = document.querySelector('#email');
const phoneInput = document.querySelector('#phone');

// Toast Helper
const showToast = (message, type = 'success') => {
    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    toast.textContent = message;
    toastContainer.appendChild(toast);
    setTimeout(() => toast.remove(), 5000);
};

// Handle Supabase Redirect/Hash
const handleAuthHash = () => {
    const hash = window.location.hash.substring(1);
    const params = new URLSearchParams(hash);
    
    if (params.has('error_description')) {
        showToast(params.get('error_description'), 'error');
        window.history.replaceState(null, null, window.location.pathname);
    } else if (params.has('access_token')) {
        const type = params.get('type');
        if (type === 'signup' || type === 'recovery') {
            showToast('Verifikasi berhasil! Akun kamu sudah aktif dan otomatis masuk.', 'success');
            window.history.replaceState(null, null, window.location.pathname);
        }
    }
};

handleAuthHash();

// Modal Navigation
tabLogin?.addEventListener('click', () => {
    tabLogin.classList.add('active');
    tabRegister.classList.remove('active');
    loginForm.hidden = false;
    registerForm.hidden = true;
});

tabRegister?.addEventListener('click', () => {
    tabRegister.classList.add('active');
    tabLogin.classList.remove('active');
    registerForm.hidden = false;
    loginForm.hidden = true;
});

closeAuthModal?.addEventListener('click', () => authModal?.close());

// Auth UI Update
const updateUI = async (session) => {
    const user = session?.user;
    if (user) {
        authStatus.innerHTML = `
            <div class="auth-user">
                <span>Halo, ${user.user_metadata.full_name || user.email.split('@')[0]}</span>
                <span id="logout-btn" class="logout-link">Keluar</span>
            </div>
        `;
        document.querySelector('#logout-btn')?.addEventListener('click', () => supabase.auth.signOut());
        
        // Unlock & Auto-fill
        if (fullNameInput) {
            fullNameInput.value = user.user_metadata.full_name || '';
            fullNameInput.disabled = false;
            fullNameInput.readOnly = true;
        }
        if (emailInput) {
            emailInput.value = user.email || '';
            emailInput.disabled = false;
            emailInput.readOnly = true;
        }
        if (phoneInput) {
            phoneInput.value = user.user_metadata.phone || '';
            phoneInput.disabled = false;
            phoneInput.readOnly = true;
        }
        if (quantitySelect) quantitySelect.disabled = false;
        if (submitBtn) {
            submitBtn.innerHTML = 'Beli sekarang <span aria-hidden="true">→</span>';
        }
        authWarning.hidden = true;
        authModal?.close();
    } else {
        authStatus.innerHTML = `<button id="open-auth-btn" class="auth-button">Masuk / Daftar</button>`;
        document.querySelector('#open-auth-btn')?.addEventListener('click', () => authModal?.showModal());
        
        // Lock & Clear
        if (fullNameInput) { fullNameInput.value = ''; fullNameInput.disabled = true; }
        if (emailInput) { emailInput.value = ''; emailInput.disabled = true; }
        if (phoneInput) { phoneInput.value = ''; phoneInput.disabled = true; }
        if (quantitySelect) quantitySelect.disabled = true;
        if (submitBtn) {
            submitBtn.textContent = 'Masuk untuk Membeli Tiket';
        }
        authWarning.hidden = false;
    }
};

// Login Action
loginForm?.addEventListener('submit', async (e) => {
    e.preventDefault();
    const email = document.querySelector('#login-email').value;
    const password = document.querySelector('#login-password').value;
    const errorEl = document.querySelector('#login-error');
    
    const { error } = await supabase.auth.signInWithPassword({ email, password });
    if (error) {
        errorEl.textContent = error.message;
        errorEl.hidden = false;
    } else {
        errorEl.hidden = true;
    }
});

// Register Action
registerForm?.addEventListener('submit', async (e) => {
    e.preventDefault();
    const email = document.querySelector('#reg-email').value;
    const password = document.querySelector('#reg-password').value;
    const full_name = document.querySelector('#reg-name').value;
    const phone = document.querySelector('#reg-phone').value;
    const errorEl = document.querySelector('#reg-error');
    const successEl = document.querySelector('#reg-success');
    
    const { error } = await supabase.auth.signUp({
        email,
        password,
        options: { data: { full_name, phone } }
    });
    
    if (error) {
        errorEl.textContent = error.message;
        errorEl.hidden = false;
        successEl.hidden = true;
    } else {
        errorEl.hidden = true;
        successEl.hidden = false;
    }
});

// Intercept form submission
registrationForm?.addEventListener('submit', async (e) => {
    const { data: { session } } = await supabase.auth.getSession();
    if (!session) {
        e.preventDefault();
        authModal?.showModal();
    }
});

// Sync Auth State
supabase.auth.onAuthStateChange((_event, session) => updateUI(session));
supabase.auth.getSession().then(({ data: { session } }) => updateUI(session));

const ticketPrice = 250000;
const quantitySelect = document.querySelector('#quantity');
const totalPrice = document.querySelector('#total-price');
const ticketStatus = document.querySelector('#ticket-status');

// Realtime Stock
const updateStockUI = (stock) => {
    if (stock <= 0) {
        ticketStatus.innerHTML = '<span class="availability-dot" style="background: #ef4444"></span> Habis Terjual'
    } else {
        ticketStatus.innerHTML = `<span class="availability-dot"></span> Sisa ${stock} tiket`
    }
}

const fetchStock = async () => {
    const { data, error } = await supabase
        .from('concert_tickets')
        .select('stock')
        .eq('id', 1)
        .single()
    
    if (data) updateStockUI(data.stock)
}

supabase
    .channel('public:concert_tickets')
    .on('postgres_changes', { event: 'UPDATE', schema: 'public', table: 'concert_tickets' }, (payload) => {
        if (payload.new.id === 1) updateStockUI(payload.new.stock)
    })
    .subscribe()

fetchStock()

const formatRupiah = (amount) => new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    maximumFractionDigits: 0,
}).format(amount);

const updateTotal = () => {
    totalPrice.textContent = formatRupiah(ticketPrice * Number(quantitySelect.value));
};

quantitySelect.addEventListener('change', updateTotal);

const registrationSuccessDialog = document.querySelector('#registration-success');

if (registrationSuccessDialog instanceof HTMLDialogElement) {
    registrationSuccessDialog.showModal();
}
