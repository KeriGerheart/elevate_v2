async function fetchEvents(scope = "upcoming", page = 1) {
    const res = await fetch(`/wp-json/custom/v1/events?scope=${scope}&page=${page}`, {
        credentials: "include",
        headers: {
            "X-WP-Nonce": window.eventData?.nonce,
        },
    });

    if (!res.ok) {
        throw new Error("Failed to load events");
    }

    return res.json();
}

function renderEventsList(target, payload) {
    const items = payload?.items || [];
    const activeScope = payload?.filters?.scope || "upcoming";

    if (!target) return;

    const filtersHtml = `
        <div class="mb-6">
            <button class="events-scope-toggle mr-4 text-blue-600 hover:underline ${activeScope === "upcoming" ? "font-bold" : ""}" data-scope="upcoming">
                Upcoming
            </button>
            <button class="events-scope-toggle text-blue-600 hover:underline ${activeScope === "past" ? "font-bold" : ""}" data-scope="past">
                Past
            </button>
        </div>
    `;

    if (!items.length) {
        target.innerHTML = `
            ${filtersHtml}
            <p class="text-gray-600">No events found.</p>
        `;
        return;
    }

    const rowsHtml = items
        .map((item) => {
            return `
                <tr class="border-b">
                    <td class="p-3">${item.displayDate || ""}</td>
                    <td class="p-3">${item.displayTime || ""}</td>
                    <td class="p-3">
                        <button class="text-blue-600 hover:underline open-event-modal" data-event-id="${item.id}">
                            ${item.title}
                        </button>
                    </td>
                    <td class="p-3">${item.author?.name || ""}</td>
                    <td class="p-3">
                        ${item.registration?.enabled ? `<button class="text-blue-600 hover:underline open-event-modal" data-event-id="${item.id}">Register</button>` : ""}
                        <button class="ml-3 text-blue-600 hover:underline open-attendees-modal" data-event-id="${item.id}" data-event-title="${item.title}">
                            Attendees
                        </button>
                    </td>
                </tr>
            `;
        })
        .join("");

    target.innerHTML = `
        ${filtersHtml}
        <div class="overflow-x-auto">
            <table class="min-w-full bg-white border border-gray-200 rounded-lg">
                <thead class="bg-main_green text-white">
                    <tr>
                        <th class="p-3 text-left">Date</th>
                        <th class="p-3 text-left">Start Time</th>
                        <th class="p-3 text-left">Event</th>
                        <th class="p-3 text-left">Member</th>
                        <th class="p-3 text-left">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    ${rowsHtml}
                </tbody>
            </table>
        </div>
    `;
}

async function initEventsListFeature() {
    const app = document.getElementById("events-app");

    if (!app) return;

    let currentScope = "upcoming";

    async function load(scope = "upcoming") {
        app.innerHTML = `<p class="text-gray-600">Loading events...</p>`;

        try {
            const payload = await fetchEvents(scope);
            currentScope = scope;
            renderEventsList(app, payload);
        } catch (err) {
            console.error("Error loading events list:", err);
            app.innerHTML = `<p class="text-red-600">Error loading events.</p>`;
        }
    }

    app.addEventListener("click", async (e) => {
        const scopeBtn = e.target.closest(".events-scope-toggle");

        if (scopeBtn) {
            const scope = scopeBtn.dataset.scope || "upcoming";
            if (scope !== currentScope) {
                await load(scope);
            }
        }
    });

    await load("upcoming");
}

if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", initEventsListFeature);
} else {
    initEventsListFeature();
}
