import './bootstrap';

// const userId = document.querySelector('meta[name="user-id"]')?.getAttribute('content') || window.userId;

if (userId) {
    window.Echo.private(`App.Models.User.${userId}`)
        .notification((data) => {
            console.log('Notification received:', data);
        });
}

const userId = document.querySelector('meta[name="user-id"]')?.content;

if (userId) {
    Echo.private(`App.Models.User.${userId}`)
        .notification((notification) => {
            console.log('إشعار جديد:', notification);

            // 1. زيادة العداد فوق الجرس
            const countEl = document.getElementById('notifications-count');
            if (countEl) {
                let currentCount = parseInt(countEl.innerText) || 0;
                countEl.innerText = currentCount + 1;
            }

            // 2. إضافة عنصر الإشعار الجديد في أول القائمة
            const listEl = document.getElementById('notifications-list');
            if (listEl) {
                const readUrl = `/read-notification/${notification.id}`;
                const newNotificationHtml = `
                    <a class="dropdown-item d-flex align-items-center bg-light" href="${readUrl}">
                        <div class="mr-3">
                            <div class="icon-circle bg-primary">
                                <i class="fas fa-comment text-white"></i>
                            </div>
                        </div>
                        <div>
                            <div class="small text-gray-500">الآن</div>
                            <span class="font-weight-bold">
                                ${notification.user_name || 'عميل'} تعليق على: ${notification.product_name || ''}
                            </span>
                        </div>
                    </a>
                `;
                listEl.insertAdjacentHTML('afterbegin', newNotificationHtml);
            }
        });
}

