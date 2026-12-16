!(function () {
  // Datos del producto
  const productPrice = parseFloat($(".price").text().replace(" EUR", "")) || 0,
    productName = $(".subname").data("itemname");

  // Botones y valor para cantidad de productos a comprar
  const buttonSubtract = $(".btn-subtract");
  const buttonSum = $(".btn-sum");
  const quantity = $(".quantity");

  var QUANTITY_PRODUCTS_PAY = Number(quantity.text()) || 1;

  buttonSubtract.on("click", () => addProduct(-1));
  buttonSum.on("click", () => addProduct(1));

  function addProduct(number) {
    if (number > 0) {
      if (QUANTITY_PRODUCTS_PAY < 25) {
        QUANTITY_PRODUCTS_PAY++;
      }
    } else {
      if (QUANTITY_PRODUCTS_PAY > 1) {
        QUANTITY_PRODUCTS_PAY--;
      }
    }

    $("#valueIVA").text(
      `${(productPrice * 0.21 * QUANTITY_PRODUCTS_PAY).toFixed(2)} EUR`
    );

    $(".cant-products").text(
      `Cant. ${QUANTITY_PRODUCTS_PAY} - ${productPrice.toFixed(2)} EUR c/u`
    );

    $(".subtotal-pay").text(
      `${(productPrice * QUANTITY_PRODUCTS_PAY).toFixed(2)} EUR`
    );

    $(".total-pay").text(
      `${(productPrice * 1.21 * QUANTITY_PRODUCTS_PAY).toFixed(2)} EUR`
    );

    quantity.text(String(QUANTITY_PRODUCTS_PAY));
  }

  const form = $("#payment-form");
  const buttonInitial = $("[data-buy]");
  const buttonBack = $("#form-back"),
    buttonBackText = buttonBack.query("span");

  const buttonPay = createButtonPay();
  const buttonNext = createButtonNext();
  const buttonFillDemo = $("#fill-demo-data");

  const containerInputs = $("#container-inputs");
  const itemsInputs = $("div#container-inputs :is(input,select)");

  const paymentMessage = form.query("#payment-message");
  const sectionElem = $("#section");
  const sectionDataset = sectionElem.data();

  const [formTypeInformation, formTypeContact, formTypePay] = [
    "information",
    "contact",
    "pay",
  ];

  const [backServices, backInformation, backContact] = [
    "Volver a servicios",
    "Volver a información del producto",
    "Volver a información de contacto",
  ];

  var SUCCESS_FORM_CONTACT = false;
  var DEMO_STATE = null;

  // Volver atrás
  buttonBack.on("click", function () {
    const dataset = sectionDataset.formType;

    if (dataset === formTypeInformation) {
      $.href("/planes");
    } else if (dataset === formTypeContact) {
      changeDatasetFormType(backServices, formTypeInformation);
    } else if (dataset === formTypePay) {
      changeDatasetFormType(backInformation, formTypeContact);
      accessPay(false);
    }
  });

  // Botón inicial: "Contratar Ahora"
  buttonInitial.on("click", function () {
    quantity.text(String(QUANTITY_PRODUCTS_PAY));
    changeDatasetFormType(backInformation, formTypeContact);
    if (!document.getElementById("next")) {
      paymentMessage.appendBefore(buttonNext.get());
    }
    evaluateAllFields();
  });

  // Pasar al paso de pago demo
  buttonNext.on("click", () => {
    evaluateAllFields();
    if (!SUCCESS_FORM_CONTACT) {
      itemsInputs.each(function () {
        verifyInput(this);
      });
      return;
    }
    accessPay(true);
    changeDatasetFormType(backContact, formTypePay);
    initializeDemoPayment();
  });

  // Botón de autocompletado demo para portafolio
  if (buttonFillDemo && buttonFillDemo.get()) {
    buttonFillDemo.on("click", function () {
      const demoValues = {
        name: "Carlos Mendoza",
        company: "Agencia Demo SEO",
        email: "demo.cliente@miproyectoseo.com",
        phone: "34612345678",
        dni: "12345678Z",
        country: "ES",
        city: "Madrid",
        address: "Calle Gran Via 42, Piso 3",
        postalcode: "28013",
        details: "https://miweb-demo.com",
        message: "Pedido de prueba en modo demo para portafolio.",
      };

      Object.keys(demoValues).forEach((id) => {
        const el = document.getElementById(id);
        if (el) {
          el.value = demoValues[id];
          verifyInput(el);
        }
      });

      evaluateAllFields();
    });
  }

  // Eventos de validación
  itemsInputs
    .on("keyup", eventValidationInputs)
    .on("input", eventValidationInputs)
    .on("blur", eventValidationInputs)
    .on("change", eventValidationInputs);

  function changeDatasetFormType(buttonText, datasetText) {
    const infoTitle = $("#info-title");
    sectionDataset.formType = datasetText;

    if (datasetText === formTypePay) {
      infoTitle.text("Pago Simulado (Demo)");
    } else if (datasetText === formTypeContact) {
      infoTitle.text("Información de Contacto");
    }

    buttonBackText.text(buttonText);
  }

  function createButtonPay() {
    const childs = [
      $.elem("div", {
        id: "spinner",
        className: "spinner hidden",
      }),
      $.elem("span", {
        id: "button-text",
        innerText: "Confirmar Pago Demo",
      }),
    ];
    const button = $.elem("button", {
      id: "submit",
      className: "fitContent purple",
      type: "button",
      children: childs,
    });
    button.data("formbuy", "");
    button.data("link", "");
    button.get().disabled = true;
    return button;
  }

  function createButtonNext() {
    const button = $.elem("button", {
      id: "next",
      className: "fitContent purple",
      innerText: "Siguiente",
      type: "button",
    });
    button.get().disabled = true;
    button.data("link", "");
    return button;
  }

  function accessPay(bool) {
    $("#payment-element").html("");
    hideMessage();
    if (bool) {
      containerInputs.add("hidden");
      const nextEl = document.getElementById("next");
      if (nextEl && nextEl.parentNode) {
        nextEl.parentNode.removeChild(nextEl);
      }
      buttonPay.get().disabled = true;
      if (!document.getElementById("submit")) {
        paymentMessage.appendBefore(buttonPay.get());
      }
    } else {
      containerInputs.remove("hidden");
      const submitEl = document.getElementById("submit");
      if (submitEl && submitEl.parentNode) {
        submitEl.parentNode.removeChild(submitEl);
      }
      if (!document.getElementById("next")) {
        paymentMessage.appendBefore(buttonNext.get());
      }
    }
  }

  const inputTypeRegExp = {
    name: {
      validation: /^([a-zA-ZÑñÁáÉéÍíÓóÚúÜü\s]{3,60})+$/,
      error: "Nombre ingresado inválido. Ejemplo: Jorge Vera",
    },
    email: {
      validation: /^\w+([.-_+]?\w+)*@\w+([.-]?\w+)*(\.\w{2,10})+$/,
      error: "Correo electrónico ingresado inválido.",
    },
    company: {
      validation: function (value, empty) {
        if (!empty) {
          return /^[a-zA-Z0-9ÑñÁáÉéÍíÓóÚúÜü._\s-]+$/.test(value);
        }
        return true;
      },
      error: "Solo se admite letras, números, espacios, puntos y guiones.",
    },
    phone: {
      validation: /^([0-9]{5,14})$/,
      error: "Número de Teléfono inválido. Ejemplo: 34612345678",
    },
    country: {
      validation: /^[a-zA-ZÑñÁáÉéÍíÓóÚúÜü()\s,.-]+$/,
      error: "País ingresado inválido.",
    },
    details: {
      validation: /^(https?:\/\/)[^\s\/$.?#].[^\s]*$/i,
      error: "Ingresa una URL válida (ej: https://tudominio.com).",
    },
    dni: {
      validation: function (dni, empty) {
        if (empty) {
          return false;
        }
        return /^[A-Za-z0-9\-]{5,20}$/.test(dni.trim());
      },
      error: "DNI / NIF inválido (5 a 20 caracteres alfanuméricos).",
    },
    city: {
      validation: /^[a-zA-ZÑñÁáÉéÍíÓóÚúÜü\s.-]{2,60}$/,
      error: "Ingrese una región o provincia válida.",
    },
    address: {
      validation: /^[a-zA-Z0-9ÑñÁáÉéÍíÓóÚúÜü\s.,#ºª\-\/]{3,120}$/,
      error: "Ingrese una dirección válida.",
    },
    postalcode: {
      validation: /^[A-Za-z0-9\-\s]{3,20}$/,
      error: "Ingrese un código postal válido.",
    },
    message: {
      validation: () => true,
      error: "",
    },
  };

  function getFieldValue(elem) {
    if (elem.id === "country") {
      const opt = elem.options && elem.options[elem.selectedIndex];
      return opt ? opt.textContent.trim() : elem.value;
    }
    return (elem.value || "").trim();
  }

  function isFieldValueValid(elem) {
    const type = elem.id;
    const rule = inputTypeRegExp[type];
    if (!rule) return true;

    if (type === "message") return true;

    const value = getFieldValue(elem);
    const isEmpty = value.replace(/\s/g, "") === "";

    if (type === "company") {
      return rule.validation(value, isEmpty);
    }
    if (isEmpty) return false;

    if (Object.prototype.toString.call(rule.validation) === "[object RegExp]") {
      return rule.validation.test(value);
    }
    return Boolean(rule.validation(value, isEmpty));
  }

  function eventValidationInputs() {
    if (this.id === "phone") {
      this.value = this.value.replace(/[^0-9]/g, "");
    }
    verifyInput(this);
    evaluateAllFields();
  }

  function evaluateAllFields() {
    let allValid = true;
    itemsInputs.each(function () {
      if (!isFieldValueValid(this)) {
        allValid = false;
      }
    });
    SUCCESS_FORM_CONTACT = allValid;
    buttonNext.get().disabled = !allValid;
  }

  function verifyInput(elem) {
    const type = elem.id;
    const rule = inputTypeRegExp[type];
    if (!rule) return { success: true };

    const value = getFieldValue(elem);
    const isEmpty = value.replace(/\s/g, "") === "";
    const valid = isFieldValueValid(elem);

    const parent = $(elem).osp();
    const getSpan = () => parent.query(`#${type} ~ .input-error`);

    if (type === "company" && isEmpty) {
      $(elem).remove("error").add("check");
      if (getSpan()) parent.removeChild(getSpan());
      return { success: true };
    }

    if (type === "message") {
      $(elem).remove("error").add("check");
      return { success: true };
    }

    if (valid) {
      $(elem).remove("error").add("check");
      if (getSpan()) {
        parent.removeChild(getSpan());
      }
      return { success: true };
    }

    const errorMsg = isEmpty ? "¡Completa el campo vacío!" : rule.error;
    $(elem).add("error").remove("check");

    if (getSpan()) {
      parent.removeChild(getSpan());
    }

    const span = $.elem("span", {
      className: "input-error",
      innerText: errorMsg,
    });
    $(elem).appendAfter(span);

    return { success: false };
  }

  function initializeDemoPayment() {
    if (!SUCCESS_FORM_CONTACT) {
      changeDatasetFormType(backInformation, formTypeContact);
      accessPay(false);
      return;
    }

    const elemPreLoad = $.elem("div", {
      className: "form-preload",
      children: [
        $.elem("div", { className: "preload-text" }),
        $.elem("div"),
        $.elem("div", { className: "preload-text" }),
        $.elem("div"),
      ],
    });

    $("#payment-element").html("").child(elemPreLoad);
    buttonPay.on("click", handleDemoSubmit);

    initDemoSession();
  }

  async function initDemoSession() {
    try {
      const itemsForSaveUser = {};
      const inputsForGetValue = $("form :is(input, select)");

      inputsForGetValue.each(function () {
        var name = this.id;
        var value = this.value;
        value = name === "country" ? getFieldValue(this) : value.trim();
        if (name === "phone") value = Number(value);
        itemsForSaveUser[name] = value;
      });

      const items = [
        { id: productName, quantity: QUANTITY_PRODUCTS_PAY },
        itemsForSaveUser,
      ];

      const resp = await fetch("/use/pay", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ items }),
      });

      const response = await resp.json();

      if (response.error != null && response.error.msg === "ERROR_INPUT") {
        const key = response.error.input;
        accessPay(false);
        changeDatasetFormType(backInformation, formTypeContact);
        const badInput = document.getElementById(key);
        if (badInput) {
          verifyInput(badInput);
          badInput.focus();
        }
        showMessage(
          (inputTypeRegExp[key] && inputTypeRegExp[key].error) ||
            "Revisa los campos del formulario."
        );
        return;
      }

      if (!resp.ok || response.error || !response.demoToken) {
        showMessage(
          (response && response.error) ||
            "No se pudo inicializar el pago demo. Inténtalo de nuevo."
        );
        return;
      }

      DEMO_STATE = {
        paymentId: response.paymentId,
        demoToken: response.demoToken,
        summary: response.summary || {},
        method: "card",
      };

      renderDemoPaymentUI(DEMO_STATE);
      buttonPay.get().disabled = false;
    } catch (err) {
      showMessage("Error de conexión al preparar el pago demo.");
    }
  }

  function renderDemoPaymentUI(state) {
    const totalText = state.summary.total ? `${state.summary.total} EUR` : $(".total-pay").text();
    const productTitle = state.summary.name || $(".product-title").text();

    const container = $("#payment-element");
    container.html(`
      <div class="demo-payment-card">
        <div class="demo-payment-top">
          <span class="demo-badge">MODO DEMO · Sin cobro real</span>
          <span class="demo-ref">Ref: ${state.paymentId}</span>
        </div>
        <p class="demo-notice">
          Esta pasarela simula el flujo completo de pago sin conectar con Stripe ni realizar cargos reales.
          Al confirmar, el pedido quedará registrado en tu historial de cliente.
        </p>
        <div>
          <span class="demo-section-label">Método de pago simulado</span>
          <div class="demo-methods">
            <button type="button" class="demo-method-btn active" data-demo-method="card">
              Tarjeta de prueba (Visa 4242)
            </button>
            <button type="button" class="demo-method-btn" data-demo-method="transfer">
              Transferencia bancaria (SEPA Demo)
            </button>
          </div>
        </div>
        <div class="demo-card-preview" id="demo-method-details">
          <div class="demo-card-row"><span>Tarjeta</span><span>4242 •••• •••• 4242</span></div>
          <div class="demo-card-row"><span>Vencimiento / CVC</span><span>12/28 · 123</span></div>
          <div class="demo-card-row"><span>Servicio</span><span>${productTitle}</span></div>
          <div class="demo-card-row"><span>Total a confirmar</span><strong>${totalText}</strong></div>
        </div>
        <div>
          <label class="demo-section-label" for="demo-outcome">Resultado a simular</label>
          <select id="demo-outcome" class="demo-outcome-select">
            <option value="succeeded" selected>Pago exitoso (completar compra)</option>
            <option value="processing">Pago en procesamiento</option>
            <option value="requires_payment_method">Pago rechazado (probar error)</option>
          </select>
        </div>
      </div>
    `);

    const methodButtons = container.get().querySelectorAll("[data-demo-method]");
    const detailsBox = document.getElementById("demo-method-details");

    methodButtons.forEach((btn) => {
      btn.addEventListener("click", () => {
        methodButtons.forEach((b) => b.classList.remove("active"));
        btn.classList.add("active");
        const method = btn.getAttribute("data-demo-method");
        DEMO_STATE.method = method;

        if (method === "transfer") {
          detailsBox.innerHTML = `
            <div class="demo-card-row"><span>Banco Demo</span><span>Banco Ficticio Europe</span></div>
            <div class="demo-card-row"><span>IBAN Demo</span><span>ES91 2100 0418 4502 0005 1332</span></div>
            <div class="demo-card-row"><span>Servicio</span><span>${productTitle}</span></div>
            <div class="demo-card-row"><span>Total a confirmar</span><strong>${totalText}</strong></div>
          `;
        } else {
          detailsBox.innerHTML = `
            <div class="demo-card-row"><span>Tarjeta</span><span>4242 •••• •••• 4242</span></div>
            <div class="demo-card-row"><span>Vencimiento / CVC</span><span>12/28 · 123</span></div>
            <div class="demo-card-row"><span>Servicio</span><span>${productTitle}</span></div>
            <div class="demo-card-row"><span>Total a confirmar</span><strong>${totalText}</strong></div>
          `;
        }
      });
    });
  }

  async function handleDemoSubmit(e) {
    e.preventDefault();
    if (!DEMO_STATE || !DEMO_STATE.demoToken) {
      showMessage("La sesión demo no está lista. Vuelve atrás e inténtalo de nuevo.");
      return;
    }

    setLoading(true);
    hideMessage();

    try {
      const outcomeEl = document.getElementById("demo-outcome");
      const outcome = outcomeEl ? outcomeEl.value : "succeeded";

      await new Promise((resolve) => setTimeout(resolve, 450));

      const resp = await fetch("/use/pay", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
          action: "confirm_demo",
          demoToken: DEMO_STATE.demoToken,
          method: DEMO_STATE.method || "card",
          outcome,
        }),
      });

      const data = await resp.json();

      if (data.error) {
        showMessage(data.error.message || data.error);
        setLoading(false);
        return;
      }

      if (data.redirectUrl) {
        window.location.href = data.redirectUrl;
        return;
      }

      showMessage("Respuesta inesperada del servidor.");
      setLoading(false);
    } catch (err) {
      showMessage("Ocurrió un error al confirmar el pago demo.");
      setLoading(false);
    }
  }

  function showMessage(messageText) {
    const messageContainer = document.querySelector("#payment-message");
    if (!messageContainer) return;

    messageContainer.classList.remove("hidden");
    messageContainer.textContent = messageText;
  }

  function hideMessage() {
    const messageContainer = document.querySelector("#payment-message");
    if (!messageContainer) return;
    messageContainer.classList.add("hidden");
    messageContainer.textContent = "";
  }

  function setLoading(isLoading) {
    const submitBtn = document.querySelector("#submit");
    const spinner = document.querySelector("#spinner");
    const btnText = document.querySelector("#button-text");
    if (!submitBtn || !spinner || !btnText) return;

    if (isLoading) {
      submitBtn.disabled = true;
      spinner.classList.remove("hidden");
      btnText.classList.add("hidden");
    } else {
      submitBtn.disabled = false;
      spinner.classList.add("hidden");
      btnText.classList.remove("hidden");
    }
  }
})();
