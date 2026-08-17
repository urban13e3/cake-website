// Cart drawer elements
const cartIconBtn = document.getElementById('cartIconBtn');
const cartDrawer = document.getElementById('cartDrawer');
const closeCartBtn = document.getElementById('closeCart');
const overlay = document.getElementById('overlay');
const cartEmptyState = document.getElementById('cartEmptyState');
const cartDrawerFooter = document.getElementById('cartDrawerFooter');

// Checkout elements
const checkoutBtn = document.getElementById('checkoutBtn');
const checkoutModal = document.getElementById('checkoutModalOverlay');
const closeCheckoutBtn = document.getElementById('closeCheckout');
const checkoutForm = document.getElementById('checkoutForm');
const phoneInput = document.querySelector('#custPhone');
const menuToggle = document.getElementById('menuToggle');
const mainNavigation = document.getElementById('mainNavigation');

// check if user is logged in using a meta tag or window global
const isAuthenticated = document.querySelector('meta[name="user-authenticated"]')?.getAttribute('content') === 'true';

// 1. Initialize intl-tel-input
let iti = null;
if (phoneInput && window.intlTelInput) {
    iti = window.intlTelInput(phoneInput, {
        initialCountry: "auto",
        geoIpLookup: function (callback) {
            fetch("https://ipapi.co/json")

                .then((res) => res.json())
                .then((data) => callback(data.country_code))
                .catch(() => callback("ng"));
        },
        utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@23.0.10/build/js/utils.js",
    });
}

// 2. Open and Close Drawer / Modal Handlers
function openCart() {
    if (cartDrawer) cartDrawer.classList.add('active');
    if (overlay) overlay.classList.add('active');
}

function closeCart() {
    if (cartDrawer) cartDrawer.classList.remove('active');
    if (overlay) overlay.classList.remove('active');
}

function openCheckout() {
    if (!isAuthenticated) {
        alert("Please log in or register an account to complete your checkout.");
        window.location.href = "/login";
        return;
    }

    closeCart();
    if (checkoutModal) {
        checkoutModal.classList.add('active');
        checkoutModal.style.display = 'flex';
    }
    if (overlay) overlay.classList.add('active');
}

function closeCheckout() {
    if (checkoutModal) {
        checkoutModal.classList.remove('active');
        checkoutModal.style.display = 'none';
    }
    if (overlay) overlay.classList.remove('active');
}

// 3. Event Listeners
if (cartIconBtn) cartIconBtn.addEventListener('click', openCart);
if (closeCartBtn) closeCartBtn.addEventListener('click', closeCart);
if (overlay) overlay.addEventListener('click', () => { closeCart(); closeCheckout(); });
if (checkoutBtn) checkoutBtn.addEventListener('click', openCheckout);
if (closeCheckoutBtn) closeCheckoutBtn.addEventListener('click', closeCheckout);

// Mobile navigation
if (menuToggle && mainNavigation) {
    menuToggle.addEventListener('click', () => {
        const isOpen = mainNavigation.classList.toggle('active');
        menuToggle.classList.toggle('active', isOpen);
        menuToggle.setAttribute('aria-expanded', String(isOpen));
        menuToggle.setAttribute('aria-label', isOpen ? 'Close navigation menu' : 'Open navigation menu');
    });

    mainNavigation.querySelectorAll('a, button').forEach((item) => {
        item.addEventListener('click', () => {
            mainNavigation.classList.remove('active');
            menuToggle.classList.remove('active');
            menuToggle.setAttribute('aria-expanded', 'false');
            menuToggle.setAttribute('aria-label', 'Open navigation menu');
        });
    });
}

// 4. Form Submission & AJAX Processing
if (checkoutForm) {
    checkoutForm.addEventListener('submit', function (e) {
        e.preventDefault();

        // Validate Phone Number with intl-tel-input
        if (iti) {
            if (!iti.isValidNumber()) {
                phoneInput.classList.add("border-red-500", "ring-2", "ring-red-300");
                alert("Please enter a valid phone number.");
                return; // Stop submission right here
            }
            phoneInput.classList.remove("border-red-500", "ring-2", "ring-red-300");
        }

        const name = document.getElementById('custName')?.value || '';
        const email = document.getElementById('custEmail')?.value || '';
        const phone = iti ? iti.getNumber() : (phoneInput?.value || ''); // Formatted international number
        const address = document.getElementById('custAddress')?.value || '';

        const payBtnText = document.getElementById('payBtnText');
        if (payBtnText) payBtnText.innerText = "Processing Order...";

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

        fetch('/checkout/order', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({
                name: name,
                email: email,
                phone: phone,
                address: address
            })
        })
            .then(response => {
                if (response.status === 401) {
                    return response.json().then(data => {
                        alert(data.message);
                        window.location.href = data.redirect || '/login';
                        throw new Error('Unauthenticated');
                    });
                }
                return response.json();
            })

            .then(data => {
                if (data && data.success) {
                    alert(`Thank you, ${name}! Your cake order has been stored successfully. Order ID: #${data.order_id}`);
                    if (payBtnText) payBtnText.innerText = "Order Placed!";

                    closeCheckout();
                    checkoutForm.reset();
                    window.location.reload();
                } else {
                    alert("Oops: " + data.message);
                    if (payBtnText) payBtnText.innerText = "Place Order (Cash / Transfer)";
                }
            })
            .catch(error => {
                console.error("Pipeline failure:", error);
                alert("Something went wrong handling the server pipeline.");
                if (payBtnText) payBtnText.innerText = "Place Order (Cash / Transfer)";
            });
    });
}
