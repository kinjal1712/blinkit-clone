import './bootstrap';

import * as bootstrap from 'bootstrap';
window.bootstrap = bootstrap;

const livesearchInput =
document.getElementById('liveSearchInput');

const searchsuggestions =
document.getElementById('searchSuggestions');

if (livesearchInput)
{
    // REDIRECT TO SEARCH PAGE
    livesearchInput.addEventListener('focus', function ()
    {
        if(window.location.pathname !== '/search')
        {
            window.location.href='/search';
        }
    });

    // LIVE SEARCH ONLY ON SEARCH PAGE
    if(window.location.pathname === '/search')
    {
        livesearchInput.addEventListener('keyup', async function()
        {
            let search = this.value;

            if(!searchsuggestions) return;

            if(search.length < 2)
            {
                searchsuggestions.innerHTML = '';
                return;
            }

            const response =
            await fetch(`/search-suggestions?search=${search}`);

            const products =
            await response.json();

            let html = '';

            products.forEach(product => {

                html += `
                <a href="/product/${product.slug}"
                class="search-item">

                    <img src="/products/${product.image}">

                    <div class="search-item-content">

                        <div class="search-item-name">
                            ${product.name}
                        </div>

                        <div class="search-item-weight">
                            ${product.variants?.[0]?.label ?? ''}
                        </div>

                        <div class="search-item-bottom">

                            <div class="search-item-price">
                                ₹${product.variants?.[0]?.price ?? 0}
                            </div>

                            <button class="search-add-btn">
                                ADD
                            </button>

                        </div>

                    </div>

                </a>`;
            });

            searchsuggestions.innerHTML = html;
        });
    }
}
    document.addEventListener('click', function(e)
    {
        if(e.target.classList.contains('recent-search-item'))
        {
            const value = e.target.dataset.search;

            const searchInput = document.getElementById('liveSearchInput');

            if(searchInput)
            {
                searchInput.value = value;

                searchInput.dispatchEvent(new Event('keyup'));
            }
        }
    });
    // ============================================================
    // VARIANT ROWS (admin panel add/remove)
    // ============================================================
    const addVariantBtn = document.getElementById('addVariantBtn');
    if (addVariantBtn) {
        addVariantBtn.addEventListener('click', function () {
            const html = `
            <div class="row g-3 variant-row mb-3">
                <div class="col-md-4">
                    <input type="text" name="variant_label[]" class="form-control" placeholder="Variant (500ml,1kg)">
                </div>
                <div class="col-md-3">
                    <input type="number" name="variant_price[]" class="form-control" placeholder="Price">
                </div>
                <div class="col-md-3">
                    <input type="number" name="variant_stock[]" class="form-control" placeholder="Stock">
                </div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-danger w-100 removeVariantBtn">Remove</button>
                </div>
            </div>`;
            document.getElementById('variantWrapper').insertAdjacentHTML('beforeend', html);
        });
    }

    document.addEventListener('click', function (e) {
        if (e.target.classList.contains('removeVariantBtn')) {
            e.target.closest('.variant-row').remove();
        }
    });

    // ============================================================
    // DETECT LOCATION
    // ============================================================
    const detectBtn = document.getElementById('detectLocationBtn');
    if (detectBtn) {
        detectBtn.addEventListener('click', function () {
            if (!navigator.geolocation) {
                alert('Geolocation is not supported by your browser.');
                return;
            }
            detectBtn.disabled = true;
            detectBtn.innerHTML = `<span class="spinner-border spinner-border-sm me-2"></span> Detecting...`;

            navigator.geolocation.getCurrentPosition(
                async (position) => {
                    const lat = position.coords.latitude;
                    const lon = position.coords.longitude;
                    try {
                        const res  = await fetch(
                            `https://nominatim.openstreetmap.org/reverse?lat=${lat}&lon=${lon}&format=json`,
                            { headers: { 'Accept-Language': 'en' } }
                        );
                        const data = await res.json();
                        const addr = data.address || {};

                        fillIfEmpty('cityInput',    addr.city || addr.town || addr.village || '');
                        fillIfEmpty('stateInput',   addr.state || '');
                        fillIfEmpty('pincodeInput', addr.postcode || '');

                        const street = [addr.road, addr.neighbourhood || addr.suburb, addr.county]
                            .filter(Boolean).join(', ');
                        const addressTextarea = document.querySelector('textarea[name="address"]');
                        if (addressTextarea && !addressTextarea.value.trim()) {
                            addressTextarea.value = street;
                        }

                        detectBtn.innerHTML = `<i class="bi bi-check-circle-fill text-success me-2"></i> Location detected!`;
                        detectBtn.classList.add('btn-success', 'text-white');
                        detectBtn.classList.remove('btn-light');
                    } catch (err) {
                        console.error(err);
                        detectBtn.innerHTML = `<i class="bi bi-crosshair me-2"></i> Detect My Location`;
                        alert('Could not fetch address. Please fill manually.');
                    } finally {
                        detectBtn.disabled = false;
                    }
                },
                (error) => {
                    detectBtn.disabled = false;
                    detectBtn.innerHTML = `<i class="bi bi-crosshair me-2"></i> Detect My Location`;
                    const messages = {
                        1: 'Location permission denied.',
                        2: 'Location unavailable.',
                        3: 'Location request timed out.',
                    };
                    alert(messages[error.code] || 'Could not detect location.');
                },
                { timeout: 10000, maximumAge: 60000 }
            );
        });
    }

    function fillIfEmpty(id, value) {
        const el = document.getElementById(id);
        if (el && !el.value.trim() && value) {
            el.value = value;
            el.classList.add('border-success');
        }
    }

    // ============================================================
    // CART UTILITY FUNCTIONS  (used by both pages)
    // ============================================================

    function updateCartUI(data) {

        const cartCount=document.getElementById('cart-count');
        if(cartCount)
        {
            cartCount.innerText= data.cartCount;
        }
        const cartWrapper=document.getElementById('cartDrawerContent');

        if(cartWrapper)
        {
            cartWrapper.innerHTML=data.cartHtml;
        }
    }

    /**
     * Update the small qty badge on a variant card.
     * Called with (variantId, qty) — variantId is a string/number.
     */
    function updateProductCard(productId,variantId,cartItemId,qty,stock=0) {
        const card=document.querySelector(`.product-card[data-product="${productId}"][data-variant="${variantId}"]`);
        if(!card) return;
        const cartAction=card.querySelector('.cart-action');
        if(qty<=0)
        {
            cartAction.innerHTML=`
            <button type="button" class="blinkit-add-btn add-btn-main" 
            data-product="${productId}" data-variant=${variantId}">ADD</button> `;
            return;
        }
        cartAction.innerHTML=`
            <div class="blinkit-stepper small-qty-box"
                data-cart-item="${cartItemId}"
                data-product="${productId}"
                data-variant="${variantId}"
                data-stock="${stock}">

                <button type="button"
                        class="qty-btn qty-decrease">
                    -
                </button>

                <span class="qty-count">
                    ${qty}
                </span>

                <button type="button"
                        class="qty-btn qty-increase">
                    +
                </button>
            </div>
        `;
    }

    function updateVariantQtyBadge(variantId, qty)
    {
        const variantInput = document.querySelector(
            `input[name="product_variant_id"][value="${variantId}"]`
        );

        if(!variantInput) return;

        const variantBox =
        variantInput.closest('.variant-option')
        .querySelector('.variant-box');

        let badge =
        variantBox.querySelector('.variant-badge');

        // REMOVE BADGE
        if(qty <= 0)
        {
            if(badge)
            {
                badge.remove();
            }

            variantInput.dataset.qty = 0;
            return;
        }

        // CREATE BADGE
        if(!badge)
        {
            badge = document.createElement('div');

            badge.className =
            'variant-badge';

            variantBox.appendChild(badge);
        }

        badge.innerText = qty;

        // IMPORTANT
        variantInput.dataset.qty = qty;
    }


    /**
     * Render ADD button inside #detailsCartArea (product detail page only).
     */
    function renderAddBtn(variantId) {
        const cartArea = document.getElementById('detailsCartArea');
        if (!cartArea) return;
        const productId = cartArea.dataset.product;
        cartArea.innerHTML = `
            <button type="button"
                    class="blinkit-add-btn details-add-btn"
                    data-product="${productId}"
                    data-variant="${variantId}">
                ADD
            </button>`;
    }

    /**
     * Render stepper inside #detailsCartArea (product detail page only).
     */
    function renderStepper(cartItemId, qty, variantId,stock=0) {
        const cartArea = document.getElementById('detailsCartArea');
        if (!cartArea) return;
        cartArea.innerHTML = `
            <div class="blinkit-stepper details-stepper"
                data-cart-item="${cartItemId}"
                data-variant-id="${variantId}"
                data-stock="${stock}">
                <button type="button" class="qty-btn qty-decrease">
                    <i class="bi bi-dash"></i>
                </button>
                <span class="qty-count">${qty}</span>
                <button type="button" class="qty-btn qty-increase">
                    <i class="bi bi-plus"></i>
                </button>
            </div>`;
    }

    // ============================================================
    // SINGLE CART CLICK HANDLER  ← only ONE, no duplicates
    // ============================================================
    document.addEventListener('click', async function (e) {
        // ── ADD TO CART ──
        const addBtn = e.target.closest('.blinkit-add-btn');
        if (addBtn) {
            if (addBtn.disabled) return;
            addBtn.disabled = true;

            const isAuth = document.querySelector('meta[name="auth"]')?.content === 'true';
            if (!isAuth) {
                window.location.href = '/login';
                addBtn.disabled = false;
                return;
            }

            const productId = addBtn.dataset.product;
            const variantId = addBtn.dataset.variant;

            try {
                const res  = await fetch(`/cart/add/${productId}`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept':       'application/json',
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ quantity: 1, product_variant_id: variantId })
                });
                const data = await res.json();

                if (data.success) {
                    // Update radio data attrs
                    const radio = document.querySelector(
                        `input[name="product_variant_id"][value="${variantId}"]`
                    );
                    if (radio) {
                        radio.dataset.cartItemId = data.cartItemId;
                        radio.dataset.qty= 1;
                    }

                    // Swap ADD → stepper if this is the selected variant
                    const checked = document.querySelector('input[name="product_variant_id"]:checked');
                    if (checked?.value == variantId) {
                        const stock=parseInt(radio?.dataset.stock || 0);
                        renderStepper(data.cartItemId, 1, variantId,stock);
                    }   

                    updateProductCard(productId,variantId,data.cartItemId,1,data.stock);    
                    updateVariantQtyBadge(variantId, 1);                
                    updateCartUI(data);
                }
                else
                {
                    alert(data.message);
                }
            } catch (err) { console.error(err); }
            finally { addBtn.disabled = false; }
            return; // ← stop, don't fall through to other handlers
        }

        // ── INCREASE ──
        const incBtn = e.target.closest('.qty-increase');
        if (incBtn) {
            if (incBtn.disabled) return;
            incBtn.disabled = true;

            const stepper    = incBtn.closest('.blinkit-stepper');
            const cartItemId = stepper.dataset.cartItem;
            const variantId  = stepper.dataset.variantId;

            try {

                const stock=parseInt(stepper.dataset.stock || 0);
                const currentQty=parseInt(stepper.querySelector('.qty-count').innerText);
                if(stock>0 && currentQty>=stock)
                {
                    alert('Only ' + stock + ' items available' );
                    incBtn.disabled=false;
                    return;
                }
                const res  = await fetch(`/cart/increase/${cartItemId}`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept':'application/json'
                    }
                });
                const data = await res.json();

                if (data.success) {
                    stepper.querySelector('.qty-count').innerText = data.quantity;

                    const radio = document.querySelector(
                        `input[name="product_variant_id"][value="${variantId}"]`
                    );
                    if (radio) radio.dataset.qty = data.quantity;

                    updateProductCard(stepper.dataset.product,variantId,cartItemId,data.quantity,stepper.dataset.stock);   
                    updateVariantQtyBadge(variantId,data.quantity);
                    updateCartUI(data);
                }
                else
                {
                    alert(data.message);
                }
            } catch (err) { console.error(err); }
            finally { incBtn.disabled = false; }
            return; // ← stop
        }
        // ── DECREASE ──
        const decBtn = e.target.closest('.qty-decrease');
        if (decBtn) {
            if (decBtn.disabled) return;
            decBtn.disabled = true;

            const stepper    = decBtn.closest('.blinkit-stepper');
            const cartItemId = stepper.dataset.cartItem;
            const variantId  = stepper.dataset.variantId;

            try {
                const res  = await fetch(`/cart/decrease/${cartItemId}`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    }
                });
                const data = await res.json();

                if (data.success) {
                    const radio = document.querySelector(
                        `input[name="product_variant_id"][value="${variantId}"]`
                    );

                    if (data.quantity <= 0) {
                        if (radio) {
                            radio.dataset.qty= 0;
                            radio.dataset.cartItemId = '';
                        }
                        updateProductCard(stepper.dataset.product,variantId,cartItemId,0,stepper.dataset.stock);
                        updateVariantQtyBadge(variantId, 0);
                        const checked = document.querySelector('input[name="product_variant_id"]:checked');
                        if (checked?.value == variantId) {
                            renderAddBtn(variantId);
                        }
                    } else {
                        stepper.querySelector('.qty-count').innerText = data.quantity;
                        if (radio) radio.dataset.qty = data.quantity;
                            updateProductCard(stepper.dataset.product,variantId,cartItemId,data.quantity,stepper.dataset.stock); 
                            updateVariantQtyBadge(variantId,data.quantity);                   
                        }

                    updateCartUI(data);
                }
            } catch (err) { console.error(err); }
            finally { decBtn.disabled = false; }
            return; // ← stop
        }

    });

    // At the BOTTOM of frontend.js, expose functions globally
    window.renderAddBtn      = renderAddBtn;
    window.renderStepper     = renderStepper;
    window.updateProductCard = updateProductCard;    
    window.updateCartUI      = updateCartUI;

    // ============================================================
    // CART SIDEBAR AJAX
    // ============================================================

    document.addEventListener('submit', async function(e){

        const form =
        e.target.closest('.cart-update-form');

        if(!form) return;

        e.preventDefault();

        const url = form.dataset.url;

        let method = 'POST';

        if(form.querySelector(
            'input[name="_method"]'
        )){
            method =
            form.querySelector(
                'input[name="_method"]'
            ).value;
        }

        try{

            const response = await fetch(url,{

                method: method,

                headers:{
                    'X-CSRF-TOKEN':
                    document.querySelector(
                        'meta[name="csrf-token"]'
                    ).content,

                    'Accept':'application/json'
                }

            });

            const data =
            await response.json();

            if(data.success){

                updateCartUI(data);

                // KEEP SIDEBAR OPEN
                const cartDrawer =
                document.getElementById(
                    'cartDrawer'
                );

                const bsOffcanvas =
                bootstrap.Offcanvas.getOrCreateInstance(
                    cartDrawer
                );

                bsOffcanvas.show();
            }

        }catch(error){

            console.error(error);
        }

    });

    // ============================================================
// APPLY COUPON AJAX
// ============================================================

$(document).on('submit','#applyCouponForm',function(e){

    e.preventDefault();

    let form=$(this);

    $.ajax({

        url:form.attr('action'),

        method:'POST',

        data:form.serialize(),

        success:function(res)
        {
            $('#couponMessage').html(
                `<div class="text-success mt-2">
                    ${res.message}
                </div>`
            );

            refreshCartSidebar();
        },

        error:function(xhr)
        {
            $('#couponMessage').html(
                `<div class="text-danger mt-2">
                    ${xhr.responseJSON.message}
                </div>`
            );
        }
    });

});

// ============================================================
// REFRESH CART SIDEBAR
// ============================================================

async function refreshCartSidebar()
{
    try{

        const response =
        await fetch('/cart/sidebar-content');

        const html =
        await response.text();

        document.getElementById(
            'cartDrawerContent'
        ).innerHTML = html;

        const cartDrawer =
        document.getElementById('cartDrawer');

        const bsOffcanvas =
        bootstrap.Offcanvas.getOrCreateInstance(
            cartDrawer
        );

        bsOffcanvas.show();

    }catch(error){

        console.error(error);
    }
}
