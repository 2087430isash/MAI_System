/* JScript for System User Login */

    // Query selector
    document.querySelectorAll('.form-floating-custom input').forEach(input => {
        input.addEventListener('input', () => {
            if (input.value.trim() !== "") input.classList.add('has-text');
            else input.classList.remove('has-text');
        });
    });

    // Passkey toggle
    const togglePasskey = document.querySelector("#togglePasskey");
    const passkeyInput = document.querySelector("#passkey");

    togglePasskey.addEventListener("click", function () {
        const type = passkeyInput.getAttribute("type") === "password" ? "text" : "password";
        passkeyInput.setAttribute("type", type);
        this.classList.toggle("fa-eye-slash");
    });

    // Login form
    const loginForm = document.querySelector("#loginForm");
    const spinner = document.querySelector("#loginSpinner");
    let redirectAfterPasskey = null;

    loginForm.addEventListener("submit", (e) => {
        e.preventDefault();
        spinner.classList.remove("d-none");

        const user_id = document.getElementById('user_id').value.trim();
        const passkeyVal = document.getElementById('passkey').value.trim();

        fetch("/MAI_System/legacy/auth/login_process.php", {
            method: "POST",
            body: new URLSearchParams({
                user_id: user_id,
                passkey: passkeyVal
            }),
            credentials: "same-origin"
        })
        .then(response => response.json())
        .then(data => {
            spinner.classList.add("d-none");

            if(data.status === "success"){
                if(typeof data.redirect !== "string" || !data.redirect.startsWith("/")){
                    showMaiToast("Unable to open the dashboard.", "error");
                    return;
                }
                showMaiToast(data.message, "success");
                setTimeout(() => {
                    window.location.assign(data.redirect);
                }, 500);
            } else if(data.status === "change_password"){
                if(typeof data.redirect !== "string" || !data.redirect.startsWith("/")){
                    showMaiToast("Unable to open the dashboard.", "error");
                    return;
                }
                redirectAfterPasskey = data.redirect;
                showMaiToast(data.message, "success");
                const changePassModal = new bootstrap.Modal(document.getElementById('changePasskeyModal'));
                changePassModal.show();
            } else {
                showMaiToast(data.message, "error");
            }
        })
        .catch(err => {
            spinner.classList.add("d-none");
            showMaiToast("Server Error", "error");
            console.error(err);
        });
    });

    // Change Passkey Modal AJAX
    document.getElementById('changePasskeyForm').addEventListener('submit', function(e){
        e.preventDefault();

        let newPass = document.getElementById('new_passkey').value.trim();
        let confirmPass = document.getElementById('confirm_passkey').value.trim();

        if(newPass !== confirmPass){
            showMaiToast("Passkeys do not match.", "error");
            return;
        }

        if(spinner) spinner.classList.remove("d-none");

        fetch("/MAI_System/legacy/auth/change_passkey.php", {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: `new_passkey=${encodeURIComponent(newPass)}&confirm_passkey=${encodeURIComponent(confirmPass)}`,
            credentials: "same-origin"
        })
        .then(res => res.json())
        .then(data => {
            if(spinner) spinner.classList.add("d-none");
            if(data.status === "success"){
                showMaiToast(data.message, "success");
                const changePassModal = bootstrap.Modal.getInstance(document.getElementById('changePasskeyModal'));
                changePassModal.hide();
                setTimeout(() => {
                    window.location.assign(redirectAfterPasskey || "/MAI_System/legacy/maisys/index.php");
                }, 500);
            } else {
                showMaiToast(data.message, "error");
            }
        })
        .catch(err => {
            if(spinner) spinner.classList.add("d-none");
            showMaiToast("Server Error", "error");
            console.error(err);
        });
    });