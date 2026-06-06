console.log("attendees-modal.js loaded");

async function renderAttendeesList(eventId) {
    const list = document.getElementById("attendees-list");

    if (!list) {
        return;
    }

    list.innerHTML = "<li>Loading...</li>";

    try {
        const res = await fetch(`/wp-json/custom/v1/events/${eventId}/attendees`);
        const json = await res.json();

        if (Array.isArray(json.attendees) && json.attendees.length > 0) {
            list.innerHTML = "";

            json.attendees.forEach((attendee) => {
                const li = document.createElement("li");
                li.classList.add("flex", "justify-between", "items-center");

                const nameSpan = document.createElement("span");
                nameSpan.textContent = attendee.name;
                li.appendChild(nameSpan);

                if (window.eventData?.isAdmin) {
                    const removeBtn = document.createElement("button");
                    removeBtn.textContent = "×";
                    removeBtn.classList.add(
                        "ml-2",
                        "text-red-500",
                        "hover:text-red-700",
                        "font-bold",
                        "remove-attendee",
                    );
                    removeBtn.dataset.userId = attendee.user_id;
                    removeBtn.dataset.eventId = attendee.event_id;
                    li.appendChild(removeBtn);
                }

                list.appendChild(li);

                if (Array.isArray(attendee.guests) && attendee.guests.length > 0) {
                    attendee.guests.forEach((guestName) => {
                        const guestLi = document.createElement("li");
                        guestLi.classList.add("pl-4", "text-sm", "text-gray-600");
                        guestLi.textContent = `${guestName} (guest of ${attendee.name})`;
                        list.appendChild(guestLi);
                    });
                }
            });
        } else {
            list.innerHTML = "<li>No attendees found.</li>";
        }
    } catch (err) {
        console.error("Error loading attendees:", err);
        list.innerHTML = "<li>Error loading attendees.</li>";
    }
}

document.addEventListener("click", async function (e) {
    if (e.target.classList.contains("open-attendees-modal")) {
        const eventId = e.target.dataset.eventId;
        const modal = document.getElementById("attendees-modal");
        const eventTitle = e.target.dataset.eventTitle || "Event";
        const modalTitle = document.getElementById("modal-event-title");

        if (!modal || !modalTitle) {
            return;
        }

        modal.classList.remove("hidden");
        modalTitle.textContent = eventTitle;

        await renderAttendeesList(eventId);
    }

    if (e.target.id === "close-attendees-modal") {
        const modal = document.getElementById("attendees-modal");
        if (modal) {
            modal.classList.add("hidden");
        }
    }

    if (e.target.classList.contains("remove-attendee")) {
        const userId = e.target.dataset.userId;
        const eventId = e.target.dataset.eventId;

        if (!confirm("Remove this RSVP and all guests?")) {
            return;
        }

        try {
            const res = await fetch(`/wp-json/custom/v1/events/${eventId}/attendees/${userId}`, {
                method: "DELETE",
                headers: {
                    "Content-Type": "application/json",
                    "X-WP-Nonce": window.eventData?.nonce,
                },

                body: JSON.stringify({
                    user_id: userId,
                    event_id: eventId,
                }),
            });

            const json = await res.json();
            alert(json.message || "RSVP removed.");

            await renderAttendeesList(eventId);
        } catch (err) {
            console.error("Error removing RSVP:", err);
            alert("There was a problem removing this RSVP.");
        }
    }
});
