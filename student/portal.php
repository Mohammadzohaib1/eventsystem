<?php
require_once __DIR__ . '/../includes/auth.php';
requireStudent();

$pageTitle = 'SENS — Student Portal';
require_once __DIR__ . '/../includes/header.php';
?>

<!-- Navigation -->
<nav class="bg-white shadow-sm border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">
            <div class="flex items-center space-x-3">
                <div class="w-9 h-9 bg-accent-600 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                </div>
                <span class="text-xl font-bold text-gray-800">SENS <span class="text-sm font-normal text-gray-500">Student Portal</span></span>
            </div>
            <div class="flex items-center space-x-4">
                <button onclick="checkNotifications()" class="relative p-2 text-gray-500 hover:text-primary-600 transition" title="Check Notifications">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                    <span id="notif-badge" class="hidden absolute -top-1 -right-1 w-5 h-5 bg-red-500 text-white text-xs rounded-full flex items-center justify-center">0</span>
                </button>
                <span class="text-sm text-gray-600">Hi, <strong><?= htmlspecialchars($_SESSION['user_name'] ?? 'Student') ?></strong></span>
                <a href="../logout.php" class="inline-flex items-center px-4 py-2 bg-red-50 text-red-600 text-sm font-medium rounded-lg hover:bg-red-100 transition">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    Logout
                </a>
            </div>
        </div>
    </div>
</nav>

<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <!-- Category Filter -->
    <div class="mb-8">
        <div class="flex flex-wrap items-center gap-2">
            <span class="text-sm font-medium text-gray-500 mr-2">Filter:</span>
            <button onclick="filterCategory('all')" class="cat-btn active px-4 py-2 rounded-full text-sm font-medium transition" data-cat="all">All Events</button>
            <button onclick="filterCategory('sports')" class="cat-btn px-4 py-2 rounded-full text-sm font-medium transition" data-cat="sports">Sports</button>
            <button onclick="filterCategory('seminars')" class="cat-btn px-4 py-2 rounded-full text-sm font-medium transition" data-cat="seminars">Seminars</button>
            <button onclick="filterCategory('workshops')" class="cat-btn px-4 py-2 rounded-full text-sm font-medium transition" data-cat="workshops">Workshops</button>
            <button onclick="filterCategory('cultural')" class="cat-btn px-4 py-2 rounded-full text-sm font-medium transition" data-cat="cultural">Cultural</button>
            <button onclick="filterCategory('exams')" class="cat-btn px-4 py-2 rounded-full text-sm font-medium transition" data-cat="exams">Exams</button>
            <button onclick="filterCategory('general')" class="cat-btn px-4 py-2 rounded-full text-sm font-medium transition" data-cat="general">General</button>
        </div>
    </div>

    <!-- Events Feed -->
    <div id="events-feed" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <div class="col-span-full text-center py-12 text-gray-400">Loading events...</div>
    </div>

    <!-- Notification History -->
    <div class="mt-10">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h2 class="text-lg font-bold text-gray-900 mb-4">Notification History</h2>
            <div id="notif-history" class="space-y-3 max-h-64 overflow-y-auto">
                <p class="text-gray-400 text-sm text-center py-4">Loading...</p>
            </div>
        </div>
    </div>
</main>

<style>
.cat-btn { background: #f3f4f6; color: #6b7280; }
.cat-btn:hover { background: #e5e7eb; }
.cat-btn.active { background: #2563eb; color: #fff; }
.rsvp-btn { padding: 0.4rem 0.85rem; border-radius: 0.5rem; font-size: 0.75rem; font-weight: 600; border: 2px solid transparent; cursor: pointer; transition: all .2s; }
.rsvp-btn.selected-going      { background: #dcfce7; color: #15803d; border-color: #22c55e; }
.rsvp-btn.selected-interested { background: #dbeafe; color: #1d4ed8; border-color: #3b82f6; }
.rsvp-btn.selected-not_going  { background: #f3f4f6; color: #6b7280; border-color: #9ca3af; }
</style>

<script>
let currentCategory = 'all';
let userRsvps = {};

const categoryIcons = { sports:'&#127941;', seminars:'&#127891;', workshops:'&#128736;', cultural:'&#127917;', exams:'&#128221;', general:'&#128276;' };
const categoryColors = {
    sports: 'bg-green-100 text-green-700', seminars: 'bg-blue-100 text-blue-700',
    workshops: 'bg-yellow-100 text-yellow-700', cultural: 'bg-pink-100 text-pink-700',
    exams: 'bg-red-100 text-red-700', general: 'bg-gray-100 text-gray-700',
};

function formatDate(d) {
    const date = new Date(d);
    return date.toLocaleDateString('en-US', { weekday:'short', year:'numeric', month:'short', day:'numeric' })
         + ' at ' + date.toLocaleTimeString('en-US', { hour:'2-digit', minute:'2-digit' });
}

function filterCategory(cat) {
    currentCategory = cat;
    document.querySelectorAll('.cat-btn').forEach(btn => btn.classList.toggle('active', btn.dataset.cat === cat));
    loadEvents();
}

async function loadEvents() {
    try {
        const url = currentCategory === 'all'
            ? '../api/events.php?action=upcoming'
            : '../api/events.php?action=upcoming&category=' + currentCategory;

        const [evRes, rsvpRes] = await Promise.all([
            fetch(url),
            fetch('../api/rsvp.php?action=all-counts')
        ]);
        const evData = await evRes.json();
        const rsvpData = await rsvpRes.json();
        const allCounts = rsvpData.success ? rsvpData.counts : {};
        const container = document.getElementById('events-feed');

        if (!evData.success || !evData.events.length) {
            container.innerHTML = '<div class="col-span-full text-center py-12 text-gray-400">No upcoming events in this category.</div>';
            return;
        }

        container.innerHTML = evData.events.map(ev => {
            const c = allCounts[ev.id] || { going:0, interested:0, not_going:0 };
            const myRsvp = userRsvps[ev.id] || null;
            return `
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg transition group">
                <div class="p-5">
                    <div class="flex items-center gap-2 mb-3">
                        <span class="text-lg">${categoryIcons[ev.category] || categoryIcons.general}</span>
                        <span class="inline-block px-2.5 py-0.5 text-xs font-semibold rounded-full ${categoryColors[ev.category] || categoryColors.general}">${ev.category}</span>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2 group-hover:text-primary-600 transition">${escHtml(ev.title)}</h3>
                    <div class="flex items-center text-sm text-gray-500 mb-1">
                        <svg class="w-4 h-4 mr-1.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        ${escHtml(ev.venue)}
                    </div>
                    <div class="flex items-center text-sm text-gray-500 mb-3">
                        <svg class="w-4 h-4 mr-1.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        ${formatDate(ev.event_date)}
                    </div>
                    <p class="text-sm text-gray-600 mb-4 line-clamp-3">${escHtml(ev.description || 'No description provided.')}</p>

                    <div class="flex items-center gap-3 text-xs text-gray-500 mb-4">
                        <span class="flex items-center gap-1"><span class="w-2 h-2 bg-green-500 rounded-full"></span> ${c.going} Going</span>
                        <span class="flex items-center gap-1"><span class="w-2 h-2 bg-blue-500 rounded-full"></span> ${c.interested} Interested</span>
                    </div>

                    <div class="flex gap-2">
                        <button onclick="setRsvp(${ev.id}, 'going')"
                                class="rsvp-btn ${myRsvp === 'going' ? 'selected-going' : 'bg-gray-50 text-gray-600 hover:bg-green-50 hover:text-green-700'}">Going</button>
                        <button onclick="setRsvp(${ev.id}, 'interested')"
                                class="rsvp-btn ${myRsvp === 'interested' ? 'selected-interested' : 'bg-gray-50 text-gray-600 hover:bg-blue-50 hover:text-blue-700'}">Interested</button>
                        <button onclick="setRsvp(${ev.id}, 'not_going')"
                                class="rsvp-btn ${myRsvp === 'not_going' ? 'selected-not_going' : 'bg-gray-50 text-gray-600 hover:bg-gray-100'}">Not Going</button>
                    </div>
                </div>
            </div>`;
        }).join('');
    } catch (e) { console.error(e); }
}

async function setRsvp(eventId, status) {
    try {
        const res = await fetch('../api/rsvp.php?action=update', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ event_id: eventId, status: status })
        });
        const data = await res.json();
        if (data.success) {
            userRsvps[eventId] = status;
            const label = status.replace('_', ' ');
            showToast('RSVP updated: ' + label.charAt(0).toUpperCase() + label.slice(1), 'success');
            loadEvents();
        } else showToast(data.message, 'error');
    } catch (e) { showToast('Failed to update RSVP.', 'error'); }
}

async function loadNotificationHistory() {
    try {
        const res = await fetch('../api/notifications.php');
        const data = await res.json();
        const container = document.getElementById('notif-history');
        if (!data.success || !data.notifications.length) {
            container.innerHTML = '<p class="text-gray-400 text-sm text-center py-4">No notifications yet.</p>';
            return;
        }
        container.innerHTML = data.notifications.map(n => `
            <div class="flex items-start gap-3 p-3 bg-gray-50 rounded-xl">
                <div class="w-8 h-8 bg-primary-100 rounded-lg flex items-center justify-center flex-shrink-0 mt-0.5">
                    <svg class="w-4 h-4 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-800">${escHtml(n.message)}</p>
                    <p class="text-xs text-gray-400 mt-0.5">${new Date(n.created_at).toLocaleString()}</p>
                </div>
            </div>
        `).join('');
    } catch (e) { console.error(e); }
}

function checkNotifications() {
    showToast('Checking for new notifications...', 'info', 2000);
    loadNotificationHistory();
    setTimeout(() => showToast('All caught up! No new alerts.', 'success', 3000), 1500);
}

window.addEventListener('load', () => {
    setTimeout(() => showToast('New events are available! Check your feed.', 'info', 5000), 1500);
});

loadEvents();
loadNotificationHistory();
setInterval(() => loadNotificationHistory(), 30000);
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
