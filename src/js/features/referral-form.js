console.log("refjs loaded");

document.addEventListener("DOMContentLoaded", function () {
    function initReferralFields() {
        const referralType = document.querySelector('[name="acf[field_6807ca142bd9d]"]');
        const referralName = document.querySelector('[name="acf[field_6807caa02bd9e]"]');

        if (!referralType || !referralName) {
            console.warn("One or both fields not found, retrying...");
            setTimeout(initReferralFields, 250); // retry in 250ms
            return;
        }

        const currentUserName = WPData.currentUserName; // or PHP-echoed value if inline
        console.log("Referral Type:", referralType);
        console.log("Referral Name:", referralName);
        console.log("Current user name:", currentUserName);

        referralType.addEventListener("change", function () {
            console.log("Referral type changed to:", referralType.value);
            if (referralType.value === "myself") {
                referralName.value = currentUserName;
                referralName.setAttribute("readonly", true);
            } else {
                referralName.value = "";
                referralName.removeAttribute("readonly");
            }
        });

        referralType.dispatchEvent(new Event("change"));
    }

    initReferralFields();
});
