<?php
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

$pageTitle = 'SENS — Admin Dashboard';
require_once __DIR__ . '/../includes/header.php';
?>

<!-- Navigation -->
<nav class="bg-white shadow-sm border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">
            <div class="flex items-center space-x-3">
                <div class="w-9 h-9 bg-primary-600 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                </div>
                <span class="text-xl font-bold text-gray-800">SENS <span class="text-sm font-normal text-gray-500">Admin</span></span>
            </div>
            <div class="flex items-center space-x-4">
                <span class="text-sm text-gray-600">Welcome, <strong><?= htmlspecialchars($_SESSION['user_name'] ?? 'Admin') ?></strong></span>
                <a href="../logout.php" class="inline-flex items-center px-4 py-2 bg-red-50 text-red-600 text-sm font-medium rounded-lg hover:bg-red-100 transition">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    Logout
                </a>
            </div>
        </div>
    </div>
</nav>

<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Total Events</p>
                    <p id="stat-events" class="text-3xl font-bold text-gray-900 mt-1">—</p>
                </div>
                <div class="w-12 h-12 bg-primary-100 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Registered Students</p>
                    <p id="stat-students" class="text-3xl font-bold text-gray-900 mt-1">—</p>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Total RSVPs</p>
                    <p id="stat-rsvps" class="text-3xl font-bold text-gray-900 mt-1">—</p>
                </div>
                <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        <!-- Create Event Form -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h2 class="text-lg font-bold text-gray-900 mb-5">Create New Event</h2>
                <form id="createEventForm" class="space-y-4" enctype="multipart/form-data">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Title *</label>
                        <input type="text" name="title" required class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Venue *</label>
                        <input type="text" name="venue" required class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Date & Time *</label>
                        <input type="datetime-local" name="event_date" required class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                        <select name="category" class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition bg-white">
                            <option value="general">General</option>
                            <option value="sports">Sports</option>
                            <option value="seminars">Seminars</option>
                            <option value="workshops">Workshops</option>
                            <option value="cultural">Cultural</option>
                            <option value="exams">Exams</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                        <textarea name="description" rows="3" class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition resize-none"></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Poster (optional)</label>
                        <input type="file" name="poster" accept="image/*" class="w-full text-sm text-gray-500 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100">
                    </div>
                    <button type="submit" class="w-full py-2.5 bg-primary-600 text-white font-semibold rounded-xl hover:bg-primary-700 transition text-sm">Publish Event</button>
                </form>
            </div>
        </div>

        <!-- Events List -->
        <div class="lg:col-span-2 space-y-8">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h2 class="text-lg font-bold text-gray-900 mb-4">All Events</h2>
                <div id="events-list" class="space-y-3">
                    <p class="text-gray-400 text-sm text-center py-8">Loading events...</p>
                </div>
            </div>

            <!-- Analytics -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h2 class="text-lg font-bold text-gray-900 mb-4">RSVP Analytics</h2>
                <div id="analytics-section">
                    <p class="text-gray-400 text-sm text-center py-4">Loading analytics...</p>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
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

async function loadStats() {
    try {
        const res = await fetch('../api/stats.php');
        const data = await res.json();
        if (data.success) {
            document.getElementById('stat-events').textContent = data.stats.total_events;
            document.getElementById('stat-students').textContent = data.stats.total_students;
            let total = 0;
            for (const eid in data.stats.rsvp_counts) total += data.stats.rsvp_counts[eid].total || 0;
            document.getElementById('stat-rsvps').textContent = total;
        }
    } catch (e) { console.error(e); }
}

async function loadEvents() {
    try {
        const res = await fetch('../api/events.php?action=list');
        const data = await res.json();
        const container = document.getElementById('events-list');
        if (!data.success || !data.events.length) {
            container.innerHTML = '<p class="text-gray-400 text-sm text-center py-8">No events yet. Create one!</p>';
            return;
        }
        container.innerHTML = data.events.map(ev => `
            <div class="border border-gray-100 rounded-xl p-4 hover:shadow-md transition">
                <div class="flex items-start justify-between">
                    <div class="flex-1">
                        <div class="flex items-center gap-2 mb-1">
                            <h3 class="font-semibold text-gray-900">${escHtml(ev.title)}</h3>
                            <span class="inline-block px-2 py-0.5 text-xs font-medium rounded-full ${categoryColors[ev.category] || categoryColors.general}">${ev.category}</span>
                        </div>
                        <p class="text-sm text-gray-500 mb-1">${escHtml(ev.venue)} &middot; ${formatDate(ev.event_date)}</p>
                        <p class="text-sm text-gray-600 line-clamp-2">${escHtml(ev.description || '')}</p>
                    </div>
                    <button onclick="deleteEvent(${ev.id})" class="ml-3 p-2 text-gray-400 hover:text-red-500 transition" title="Delete">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    </button>
                </div>
            </div>
        `).join('');
    } catch (e) { console.error(e); }
}

async function loadAnalytics() {
    try {
        const [evRes, rsvpRes] = await Promise.all([
            fetch('../api/events.php?action=list'),
            fetch('../api/rsvp.php?action=all-counts')
        ]);
        const evData = await evRes.json();
        const rsvpData = await rsvpRes.json();
        const container = document.getElementById('analytics-section');
        if (!evData.success || !evData.events.length) {
            container.innerHTML = '<p class="text-gray-400 text-sm text-center py-4">No event data available.</p>';
            return;
        }
        const counts = rsvpData.success ? rsvpData.counts : {};
        container.innerHTML = `
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead><tr class="border-b border-gray-200">
                        <th class="text-left py-3 px-2 font-semibold text-gray-700">Event</th>
                        <th class="text-center py-3 px-2 font-semibold text-green-600">Going</th>
                        <th class="text-center py-3 px-2 font-semibold text-blue-600">Interested</th>
                        <th class="text-center py-3 px-2 font-semibold text-gray-500">Not Going</th>
                        <th class="text-center py-3 px-2 font-semibold text-gray-700">Total</th>
                    </tr></thead>
                    <tbody>${evData.events.map(ev => {
                        const c = counts[ev.id] || { going:0, interested:0, not_going:0, total:0 };
                        return `<tr class="border-b border-gray-50 hover:bg-gray-50">
                            <td class="py-3 px-2 font-medium text-gray-900">${escHtml(ev.title)}</td>
                            <td class="py-3 px-2 text-center text-green-600 font-semibold">${c.going}</td>
                            <td class="py-3 px-2 text-center text-blue-600 font-semibold">${c.interested}</td>
                            <td class="py-3 px-2 text-center text-gray-500">${c.not_going}</td>
                            <td class="py-3 px-2 text-center font-bold text-gray-900">${c.total}</td>
                        </tr>`;
                    }).join('')}</tbody>
                </table>
            </div>`;
    } catch (e) { console.error(e); }
}

async function deleteEvent(id) {
    if (!confirm('Are you sure you want to delete this event?')) return;
    try {
        const fd = new FormData();
        fd.append('event_id', id);
        const res = await fetch('../api/events.php?action=delete', { method: 'POST', body: fd });
        const data = await res.json();
        if (data.success) { showToast('Event deleted.', 'success'); loadEvents(); loadStats(); loadAnalytics(); }
        else showToast(data.message, 'error');
    } catch (e) { showToast('Failed to delete event.', 'error'); }
}

document.getElementById('createEventForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    const fd = new FormData(this);
    try {
        const res = await fetch('../api/events.php?action=create', { method: 'POST', body: fd });
        const data = await res.json();
        if (data.success) {
            showToast(data.notification || 'Event created!', 'success', 5000);
            this.reset();
            loadEvents(); loadStats(); loadAnalytics();
        } else showToast(data.message, 'error');
    } catch (err) { showToast('Network error.', 'error'); }
});

loadStats(); loadEvents(); loadAnalytics();
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
