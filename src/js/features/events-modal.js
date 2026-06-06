function renderEventModal(item) {
    const registration = item.registration || {};
    const permissions = item.permissions || {};

    const guestOptions = Array.from({ length: registration.maxPlusOnesPerAttendee || 0 }, (_, index) => {
        const value = index + 1;
        return `<option value="${value}">${value}</option>`;
    }).join("");

    let registrationHtml = "";

    if (registration.enabled && permissions.canRsvp) {
        if (registration.isFull && !registration.alreadyRegistered) {
            registrationHtml = `
                <div class="border-t pt-4 mt-4">
                    <p class="text-red-600 font-semibold">This event is full.</p>
                </div>
            `;
        } else if (registration.alreadyRegistered) {
            registrationHtml = `
                <div class="border-t pt-4 mt-4">
                    <p class="text-green-700 font-semibold mb-3">You are registered for this event.</p>
                    <button
                        id="cancel-rsvp-button"
                        data-event-id="${item.id}"
                        class="bg-red-600 text-white px-4 py-2 rounded">
                        Cancel RSVP
                    </button>
                    <div id="unrsvp-response" class="text-sm mt-2"></div>
                </div>
            `;
        } else {
            registrationHtml = `
                <div class="border-t pt-4 mt-4">
                    <h3 class="text-xl font-semibold mb-2">Register for this event</h3>

                    <form id="event-registration-form">
                        <input type="hidden" name="event_id" value="${item.id}">

                        ${
                            registration.allowPlusOnes
                                ? `
                                    <div id="plus-ones-wrapper" class="mb-4">
                                        <label class="block mb-2">How many guests?
                                            <select id="guest-count" name="guest_count" class="w-full border p-2 rounded">
                                                <option value="">0</option>
                                                ${guestOptions}
                                            </select>
                                        </label>

                                        <div id="guest-names" class="mt-2 space-y-2"></div>
                                    </div>
                                `
                                : ""
                        }

                        <button type="submit" class="bg-main_green text-white px-4 py-2 rounded mt-2">
                            Submit RSVP
                        </button>

                        <div id="registration-response" class="text-sm mt-2"></div>
                    </form>
                </div>
            `;
        }
    }

    return `
        <h2 class="text-2xl font-bold text-darker_green mb-2">${item.title}</h2>

        <p class="text-sm text-gray-600 mb-4">
            ${item.displayDate || ""}
            ${item.displayTime ? `@ ${item.displayTime}` : ""}
        </p>

        ${item.eventType ? `<p class="text-sm text-white bg-main_green inline-block px-2 py-1 rounded mb-3">${item.eventType}</p>` : ""}

        <div class="prose max-w-none mb-4">
            ${item.description || ""}
        </div>

        ${item.eventUrl ? `<a href="${item.eventUrl}" target="_blank" class="text-blue-600 hover:underline">Event Details</a>` : ""}

        ${registrationHtml}
    `;
}

function initEventModalFeature() {
    const modal = document.getElementById("event-modal");
    const modalContent = document.getElementById("event-modal-content");
    const closeBtn = document.getElementById("close-event-modal");

    if (!modal || !modalContent || !closeBtn) {
        return;
    }

    document.addEventListener("click", async function (e) {
        const trigger = e.target.closest(".open-event-modal");

        if (!trigger) {
            return;
        }

        e.preventDefault();

        const eventId = trigger.dataset.eventId;

        if (!eventId) {
            return;
        }

        modal.classList.remove("hidden");
        modalContent.innerHTML = "Loading...";

        try {
            const res = await fetch(`/wp-json/custom/v1/events/${eventId}`, {
                credentials: "include",
                headers: {
                    "X-WP-Nonce": window.eventData?.nonce,
                },
            });

            const json = await res.json();

            if (!res.ok || !json.item) {
                throw new Error(json.message || "Unable to load event.");
            }

            modalContent.innerHTML = renderEventModal(json.item);
        } catch (err) {
            modalContent.innerHTML = '<p class="text-red-600">Error loading event details.</p>';
            console.error("Error fetching event modal:", err);
        }
    });

    closeBtn.addEventListener("click", () => {
        modal.classList.add("hidden");
        modalContent.innerHTML = "";
    });

    document.addEventListener("change", function (e) {
        if (e.target.id !== "guest-count") {
            return;
        }

        const count = parseInt(e.target.value, 10) || 0;
        const container = document.getElementById("guest-names");

        if (!container) {
            return;
        }

        container.innerHTML = "";

        for (let i = 1; i <= count; i++) {
            const input = document.createElement("input");
            input.type = "text";
            input.name = "guest_" + i;
            input.placeholder = "Guest " + i + " name";
            input.className = "w-full border p-2 rounded";
            container.appendChild(input);
        }
    });
}

if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", initEventModalFeature);
} else {
    initEventModalFeature();
}
