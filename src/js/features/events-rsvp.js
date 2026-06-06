console.log("events-rsvp.js loaded");

document.addEventListener("submit", async function (e) {
    if (!e.target || e.target.id !== "event-registration-form") {
        return;
    }

    e.preventDefault();

    const form = e.target;
    const formData = new FormData(form);
    const data = {};

    for (let [key, value] of formData.entries()) {
        data[key] = value;
    }

    const guestNames = Object.entries(data)
        .filter(([key, value]) => key.startsWith("guest_") && value.trim() !== "" && isNaN(value))
        .map(([, value]) => value.trim());

    const msgDiv = form.querySelector("#registration-response");
    if (msgDiv) {
        msgDiv.textContent = "Submitting...";
    }

    try {
        const res = await fetch(`/wp-json/custom/v1/events/${data.event_id}/rsvp`, {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-WP-Nonce": window.eventData?.nonce,
            },
            body: JSON.stringify({
                event_id: data.event_id,
                guest_count: guestNames.length,
                guest_names: guestNames,
            }),
        });

        const json = await res.json();

        if (res.ok) {
            const successMessage = json.message || "RSVP submitted successfully!";
            form.innerHTML = `<p class="text-green-600 font-semibold">${successMessage}</p>`;
        } else if (msgDiv) {
            msgDiv.textContent = json.message || "An error occurred.";
        }
    } catch (err) {
        console.error("RSVP error:", err);
        if (msgDiv) {
            msgDiv.textContent = "Something went wrong while submitting your RSVP.";
        }
    }
});

document.addEventListener("click", async function (e) {
    if (!e.target || e.target.id !== "cancel-rsvp-button") {
        return;
    }

    const eventId = e.target.dataset.eventId;
    const msgDiv = document.getElementById("unrsvp-response");

    if (msgDiv) {
        msgDiv.textContent = "Cancelling RSVP...";
    }

    try {
        const res = await fetch(`/wp-json/custom/v1/events/${eventId}/rsvp`, {
            method: "DELETE",
            headers: {
                "Content-Type": "application/json",
                "X-WP-Nonce": window.eventData?.nonce,
            },
            body: JSON.stringify({ event_id: eventId }),
        });

        const json = await res.json();

        if (res.ok) {
            await new Promise((resolve) => setTimeout(resolve, 300));

            const htmlRes = await fetch(`/wp-json/custom/v1/event/${eventId}`, {
                credentials: "same-origin",
                headers: {
                    "Cache-Control": "no-cache",
                    "X-WP-Nonce": window.eventData?.nonce,
                },
            });

            const newHtml = await htmlRes.text();
            const modalContent = document.getElementById("event-modal-content");
            if (modalContent) {
                modalContent.innerHTML = newHtml;
            }
        } else if (msgDiv) {
            msgDiv.textContent = json.message || "Failed to cancel RSVP.";
        }
    } catch (err) {
        console.error("Cancel RSVP error:", err);
        if (msgDiv) {
            msgDiv.textContent = "Something went wrong.";
        }
    }
});
