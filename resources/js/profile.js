document.addEventListener("DOMContentLoaded", () => {
    const form = document.querySelector("[data-profile-form]");
    const phoneInput = form?.querySelector('[name="phone_number"]');
    const phoneError = form?.querySelector("[data-phone-error]");

    if (!form || !phoneInput || !phoneError) return;

    const formatPhone = (value) => {
        const digits = value.replace(/\D/g, "").slice(0, 10);

        if (digits.length <= 3) return digits;
        if (digits.length <= 6) return `${digits.slice(0, 3)} ${digits.slice(3)}`;

        return `${digits.slice(0, 3)} ${digits.slice(3, 6)} ${digits.slice(6)}`;
    };

    const formatPhoneInput = () => {
        const selectionStart = phoneInput.selectionStart ?? phoneInput.value.length;
        const digitsBeforeCursor = phoneInput.value.slice(0, selectionStart).replace(/\D/g, "").length;
        const formatted = formatPhone(phoneInput.value);
        const cursorPosition = formatted
            .slice(0, formatted.length)
            .split("")
            .reduce((position, character, index) => {
                const digitsAtPosition = formatted.slice(0, index + 1).replace(/\D/g, "").length;
                return digitsAtPosition <= digitsBeforeCursor ? index + 1 : position;
            }, 0);

        phoneInput.value = formatted;
        phoneInput.setSelectionRange(cursorPosition, cursorPosition);
    };

    phoneInput.addEventListener("input", () => {
        formatPhoneInput();
        phoneError.hidden = true;
        phoneInput.classList.remove("border-red-500", "focus:ring-red-500", "focus:border-red-500");
    });

    phoneInput.addEventListener("keydown", (event) => {
        if (event.key !== "Backspace") return;

        const cursor = phoneInput.selectionStart ?? 0;
        if (cursor > 0 && phoneInput.value[cursor - 1] === " ") {
            event.preventDefault();
            phoneInput.setSelectionRange(cursor - 1, cursor - 1);
        }
    });

    form.addEventListener("submit", (event) => {
        const digits = phoneInput.value.replace(/\D/g, "").slice(0, 10);
        const valid = !digits || /^0[1-9]\d{7,8}$/.test(digits);

        if (!valid) {
            event.preventDefault();
            phoneError.textContent = "Please enter a valid Cambodian phone number (for example, 012 345 678).";
            phoneError.hidden = false;
            phoneInput.classList.add("border-red-500", "focus:ring-red-500", "focus:border-red-500");
            phoneInput.focus();
            return;
        }

        phoneInput.value = digits;
    });
});

window.ieOpen = function (field) {
    const row = document.querySelector(`[data-inline-field="${field}"]`);
    if (!row) return;

    // Hide the display slots (value text + Edit button)
    row.querySelectorAll(".ie-display").forEach(
        (el) => (el.style.display = "none"),
    );

    // Show the editor
    const editor = document.getElementById(`ie-editor-${field}`);
    if (editor) {
        editor.style.display = "block";
        // Focus the first focusable input inside
        const firstInput = editor.querySelector('input:not([type="hidden"])');
        if (firstInput) firstInput.focus();
    }
};

/**
 * Close the inline editor for a given field key, reverting to display mode.
 *
 * @param {string} field  e.g. 'name' | 'email'
 */
window.ieClose = function (field) {
    const row = document.querySelector(`[data-inline-field="${field}"]`);
    if (!row) return;

    // Hide the editor
    const editor = document.getElementById(`ie-editor-${field}`);
    if (editor) editor.style.display = "none";

    // Show the display slots again
    row.querySelectorAll(".ie-display").forEach(
        (el) => (el.style.display = ""),
    );
};



/*
 * Modal Helpers (unchanged — still used by Address Book,
 * Payment Methods, Login & Security, and Logout)
 *  */

window.openModal = function (id) {
    const overlay = document.getElementById(id);
    if (!overlay) return;
    overlay.classList.add("active");
    document.body.style.overflow = "hidden";
};

window.closeModal = function (id) {
    const overlay = document.getElementById(id);
    if (!overlay) return;
    overlay.classList.remove("active");
    document.body.style.overflow = "";
};

// Close on backdrop click
document.querySelectorAll('[role="dialog"]').forEach((overlay) => {
    overlay.addEventListener("click", function (e) {
        if (e.target === this) {
            closeModal(this.id);
        }
    });
});

// Close on Escape key
document.addEventListener("keydown", function (e) {
    if (e.key === "Escape") {
        // Close any open modals
        document
            .querySelectorAll('[role="dialog"].active')
            .forEach((overlay) => {
                closeModal(overlay.id);
            });
    }
});
