const loginForm = document.querySelector(".login-form");

if (loginForm instanceof HTMLFormElement) {
    const loginMessage = document.querySelector(".login-message");
    const submitButton = loginForm.querySelector('button[type="submit"]');

    loginForm.addEventListener("submit", async (event) => {
        event.preventDefault();

        if (loginMessage) {
            loginMessage.textContent = "";
        }

        if (submitButton) {
            submitButton.disabled = true;
        }

        try {
            const formData = new FormData(loginForm);
            const response = await fetch(loginForm.action, {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({
                    student_id: formData.get("student_id"),
                    password: formData.get("password"),
                }),
                credentials: "same-origin",
            });
            const result = await response.json();

            if (!response.ok) {
                if (loginMessage) {
                    loginMessage.textContent = result.message || "تعذر تسجيل الدخول.";
                }
                return;
            }

            window.location.assign("dashboard.php");
        } catch (error) {
            console.error("Login request failed.", error);
            if (loginMessage) {
                loginMessage.textContent = "تعذر الاتصال بالخادم. تأكد من تشغيل PHP وMySQL.";
            }
        } finally {
            if (submitButton) {
                submitButton.disabled = false;
            }
        }
    });
}
