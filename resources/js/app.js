import { createClient } from '@supabase/supabase-js'

const supabaseUrl = import.meta.env.VITE_SUPABASE_URL
const supabaseAnonKey = import.meta.env.VITE_SUPABASE_ANON_KEY
const supabase = createClient(supabaseUrl, supabaseAnonKey)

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
