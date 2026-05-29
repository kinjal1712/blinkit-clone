import Echo from 'laravel-echo';
import Pusher from 'pusher-js';
import axios from 'axios';

window.Pusher = Pusher;
window.Pusher.logToConsole=true;

window.Echo = new Echo({
    broadcaster: 'pusher',
    key: import.meta.env.VITE_PUSHER_APP_KEY,
    cluster:import.meta.env.VITE_PUSHER_APP_CLUSTER,
    forceTLS: true,
    authEndpoint: '/broadcasting/auth',
    auth: {

        headers: {

            'X-CSRF-TOKEN':
            document.querySelector(
                'meta[name="csrf-token"]'
            ).content
        }
    }
});
window.axios = axios;

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';


const userId=document.querySelector('meta[name="user-id"]')?.content;

if(userId)
{
    window.Echo.private(
        `orders.${userId}`
    ).listen('.App\\Events\\OrderStatusUpdated',(e)=>{
        console.log('Realtime Order Update:',e);

        const statusElements= document.querySelectorAll(`[data-order-status="${e.order.id}"]`);
        
        statusElements.forEach(el=>{
            el.innerText=e.order.status.replaceAll('_',' ');
            el.className=`order-status-badge status-${e.order.status}`;
        });
    });
}

window.Echo.private(`notifications.${userId}`).listen('.App\\Events\\NewNotificationEvent',(e)=>{
    console.log('new notification',e);

    const badge=document.getElementById('notificationBadge');
    if(badge)
    {
        let count=parseInt(badge.innerText || 0);
        badge.innerText=count+1;
    }
    const notificationlist=document.getElementById('notificationList');
    if(notificationlist)
    {
        const item=`
        <a href="/my-orders/${e.notification.data.order_id}"
        class="notification-item dropdown-item">
            <div class="notification-icon">
                <i class="bi bi-bag-check"></i>
            </div>
            <div>
                <div class="notification-text">
                    ${e.notification.data.message}
                </div>
                <small class="notification-time">
                    just now
                </small>
            </div>
        </a>
        `;
        notificationlist.insertAdjacentHTML('beforeend',item);
    }
});

const notificationBtn=document.getElementById('notificationDropdownBtn');
    if(notificationBtn)
    {
        notificationBtn.addEventListener('click',()=>{
            fetch('/notifications/read',{
                method:'POST',
                headers:{
                    'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content,
                    'Accept':'Application/json'
                }
            });
 
            const badge=document.getElementById('notificationBadge');
            if(badge)
            {
                badge.style.display='none';
            }
        });
    }

window.Echo.private(`tracking.${userId}`).listen(
    `.App\\Events\\DeliveryLocationUpdated`,(e)=>{
        console.log('Tracking Updated',e);

        if(window.riderMarker)
        {
            const lat=parseFloat(e.tracking.latitude);
            const lng=parseFloat(e.tracking.longitude);

            window.riderMarker.setLatLng([
                lat,lng
            ]);

            window.deliveryMap.panTo([
                lat,lng
            ]);
        }
    }
);
