!(function () {
    const sendMessage = $("#sendMessage");
    const itemsInputs = $(".contact .content :is(input, textarea)");
    const detailsCounter = document.getElementById("details-counter");

    let isSending = false;
    let feedbackTimer = null;
    const touchedFields = new Set();

    const fieldRules = {
        name: {
            validate: (val) => {
                const normalized = val.replace(/\s+/g, " ").trim();
                return (
                    normalized.length >= 3 &&
                    normalized.length <= 60 &&
                    /^[a-zA-ZÑñÁáÉéÍíÓóÚúÜü]+(?:[\s'-][a-zA-ZÑñÁáÉéÍíÓóÚúÜü]+)*$/.test(normalized)
                );
            },
            error: "Nombre inválido (3 a 60 letras). Ejemplo: Jorge Vera",
        },
        email: {
            validate: (val) => {
                const normalized = val.trim();
                return (
                    normalized.length <= 254 &&
                    /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/.test(normalized)
                );
            },
            error: "Ingresa un correo electrónico válido.",
        },
        phone: {
            validate: (val) => {
                const normalized = val.trim();
                if (!/^\+?[0-9\s-]+$/.test(normalized)) {
                    return false;
                }
                const digits = normalized.replace(/\D/g, "");
                return digits.length >= 7 && digits.length <= 15;
            },
            error: "Teléfono inválido (7 a 15 dígitos). Ejemplo: +34 612 345 678",
        },
        details: {
            validate: (val) => {
                const normalized = val.trim();
                return (
                    normalized.length >= 10 &&
                    normalized.length <= 2000 &&
                    /[a-zA-Z0-9ÑñÁáÉéÍíÓóÚúÜü]/.test(normalized)
                );
            },
            error: "El mensaje debe tener entre 10 y 2000 caracteres.",
        },
    };

    function getFieldValue(id) {
        const el = document.getElementById(id);
        return el ? el.value : "";
    }

    function updateDetailsCounter() {
        if (!detailsCounter) return;
        const len = getFieldValue("details").length;
        detailsCounter.textContent = `${len} / 2000`;
    }

    function isFieldValid(elem) {
        const rule = fieldRules[elem.id];
        if (!rule) return true;
        return rule.validate(elem.value);
    }

    function evaluateAllFields() {
        let allValid = true;
        itemsInputs.each(function () {
            if (!isFieldValid(this)) {
                allValid = false;
            }
        });
        sendMessage.get().disabled = isSending || !allValid;
        return allValid;
    }

    function clearFeedback() {
        if (feedbackTimer) {
            clearTimeout(feedbackTimer);
            feedbackTimer = null;
        }
        const existing = document.querySelector(".contact-feedback");
        if (existing && existing.parentNode) {
            existing.parentNode.removeChild(existing);
        }
    }

    function showFeedback(text, kind) {
        clearFeedback();
        const box = $.elem("p", {
            className: `contact-feedback ${kind}`,
            innerText: text,
        });
        box.attr("role", "status").attr("aria-live", "polite");
        sendMessage.appendAfter(box);

        feedbackTimer = setTimeout(() => {
            const current = box.get();
            if (current && current.parentNode) {
                current.parentNode.removeChild(current);
            }
            feedbackTimer = null;
        }, 6000);
    }

    function setFieldError(elem, message) {
        const type = elem.id;
        const parent = $(elem).osp();
        const errorId = `${type}-error`;
        const existing = parent.query(`#${errorId}`);

        $(elem).add("error").remove("check");
        elem.setAttribute("aria-invalid", "true");
        elem.setAttribute("aria-describedby", errorId);

        if (existing) {
            existing.text(message);
        } else {
            const span = $.elem("span", {
                id: errorId,
                className: "input-error",
                innerText: message,
            });
            $(elem).appendAfter(span);
        }
    }

    function clearFieldError(elem) {
        const type = elem.id;
        const parent = $(elem).osp();
        const existing = parent.query(`#${type}-error`);
        if (existing) {
            parent.removeChild(existing.get());
        }
        elem.removeAttribute("aria-invalid");
        elem.removeAttribute("aria-describedby");
    }

    function verifyInput(elem, forceShow) {
        const rule = fieldRules[elem.id];
        if (!rule) return true;

        const trimmed = elem.value.trim();
        const isEmpty = trimmed === "";

        if (!forceShow && !touchedFields.has(elem.id) && isEmpty) {
            $(elem).remove("error").remove("check");
            clearFieldError(elem);
            return false;
        }

        if (isEmpty) {
            setFieldError(elem, "¡Completa el campo vacío!");
            return false;
        }

        if (rule.validate(elem.value)) {
            $(elem).remove("error").add("check");
            clearFieldError(elem);
            return true;
        }

        setFieldError(elem, rule.error);
        return false;
    }

    function setSendingState(sending) {
        isSending = sending;
        const btn = sendMessage.get();
        const svg = btn.querySelector("svg");
        const label = sending ? "Enviando..." : "Enviar";

        btn.disabled = sending || !evaluateAllFields();
        btn.textContent = label;
        if (svg) {
            btn.appendChild(svg);
        }
    }

    itemsInputs.on("input", function () {
        if (this.id === "phone") {
            const cleaned = this.value.replace(/[^0-9+\-\s]/g, "");
            if (cleaned !== this.value) {
                this.value = cleaned;
            }
        }
        if (this.id === "details") {
            updateDetailsCounter();
        }
        if (this.value.trim() !== "") {
            touchedFields.add(this.id);
        }
        if (touchedFields.has(this.id)) {
            verifyInput(this, false);
        }
        evaluateAllFields();
    });

    itemsInputs.on("blur change", function () {
        touchedFields.add(this.id);
        verifyInput(this, true);
        evaluateAllFields();
    });

    itemsInputs.on("keydown", function (e) {
        if (e.key === "Enter" && this.tagName !== "TEXTAREA") {
            e.preventDefault();
            sendMessage.get().click();
        }
    });

    sendMessage.on("click", async function () {
        if (isSending) return;

        let firstInvalid = null;
        itemsInputs.each(function () {
            touchedFields.add(this.id);
            const ok = verifyInput(this, true);
            if (!ok && !firstInvalid) {
                firstInvalid = this;
            }
        });

        if (!evaluateAllFields() || firstInvalid) {
            if (firstInvalid) firstInvalid.focus();
            return;
        }

        const payload = {
            name: getFieldValue("name").replace(/\s+/g, " ").trim(),
            email: getFieldValue("email").trim(),
            phone: getFieldValue("phone").trim(),
            details: getFieldValue("details").trim(),
            type: "MESSAGE_CLIENT",
        };

        clearFeedback();
        setSendingState(true);

        try {
            const response = await fetch("/use/email", {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify(payload),
            });

            const rawText = (await response.text()).trim();
            let data = null;
            try {
                data = JSON.parse(rawText);
            } catch (_) {}

            const isSuccess = data ? Boolean(data.ok) : response.ok && rawText === "success";

            if (isSuccess) {
                showFeedback("¡Mensaje enviado exitosamente! Te responderemos pronto.", "success");
                itemsInputs.each(function () {
                    this.value = "";
                    $(this).clearClass();
                    clearFieldError(this);
                });
                touchedFields.clear();
                updateDetailsCounter();
            } else {
                if (data && data.field) {
                    const badField = document.getElementById(data.field);
                    if (badField) {
                        touchedFields.add(badField.id);
                        setFieldError(badField, data.error || fieldRules[badField.id]?.error || "Dato inválido.");
                        badField.focus();
                    }
                }
                showFeedback(
                    (data && data.error) || "¡Ha ocurrido un error al enviar el mensaje! Vuelve a intentarlo.",
                    "error"
                );
            }
        } catch (_) {
            showFeedback("Error de conexión. Verifica tu red e inténtalo de nuevo.", "error");
        } finally {
            setSendingState(false);
        }
    });

    updateDetailsCounter();
    evaluateAllFields();
})();