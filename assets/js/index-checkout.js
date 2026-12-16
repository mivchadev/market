!(function () {
  const messages = {
    succeeded: {
      svg: '<svg width="70" height="70" viewBox="0 0 24 24" fill="#34A87B"><path d="M12 2C6.486 2 2 6.486 2 12s4.486 10 10 10 10-4.486 10-10S17.514 2 12 2zm0 18c-4.411 0-8-3.589-8-8s3.589-8 8-8 8 3.589 8 8-3.589 8-8 8z"></path><path d="M9.999 13.587 7.7 11.292l-1.412 1.416 3.713 3.705 6.706-6.706-1.414-1.414z"></path></svg>',
      msg: "Compra demo completada (sin cobro real).",
      title: "¡Servicio contratado exitosamente!",
      content: `<p>Tu pedido demo ha sido registrado. Puedes revisar tus servicios contratados en el Área de Clientes o regresar al catálogo.</p>
        <div id="demo-order-summary"></div>
        <a id="getInvoice" href="/area-clientes">
            <span>Ir al Área de Clientes</span>
        </a>`,
    },
    processing: {
      svg: '<svg width="100" height="100" viewBox="0 0 24 24" fill="#D49A42"><path d="M13 3h4v2h-4zM3 8h4v2H3zm0 8h4v2H3zm-1-4h3.99v2H2zm19.707-5.293-1.414-1.414L18.586 7A6.937 6.937 0 0 0 15 6c-3.859 0-7 3.141-7 7s3.141 7 7 7 7-3.141 7-7a6.968 6.968 0 0 0-1.855-4.73l1.562-1.563zM16 14h-2V8.958h2V14z"></path></svg>',
      msg: "Simulación en estado pendiente / procesando.",
      title: "Su pago demo se está procesando.",
      content: `<p>Hemos registrado tu solicitud en modo demo. Puedes consultar tu panel o comunicarte con soporte.</p>
        <div id="demo-order-summary"></div>
        <a id="getInvoice" href="/area-clientes">
            <span>Ir al Área de Clientes</span>
        </a>`,
    },
    requires_payment_method: {
      svg: '<svg width="100" height="100" viewBox="0 0 24 24" fill="#D49A42"><path d="M16.707 2.293A.996.996 0 0 0 16 2H8a.996.996 0 0 0-.707.293l-5 5A.996.996 0 0 0 2 8v8c0 .266.105.52.293.707l5 5A.996.996 0 0 0 8 22h8c.266 0 .52-.105.707-.293l5-5A.996.996 0 0 0 22 16V8a.996.996 0 0 0-.293-.707l-5-5zM13 17h-2v-2h2v2zm0-4h-2V7h2v6z"></path></svg>',
      msg: "",
      title: "Su pago no se ha realizado correctamente, ¡inténtelo de nuevo!",
      content: `<p>Puedes volver a intentar la compra demo o comunicarte con nuestro equipo de soporte.</p>
        <a id="getInvoice" href="/planes">
            <span>Volver a Planes</span>
        </a>`,
    },
    default: {
      svg: '<svg width="100" height="100" viewBox="0 0 24 24" fill="#DC5B5B"><path d="M16.707 2.293A.996.996 0 0 0 16 2H8a.996.996 0 0 0-.707.293l-5 5A.996.996 0 0 0 2 8v8c0 .266.105.52.293.707l5 5A.996.996 0 0 0 8 22h8c.266 0 .52-.105.707-.293l5-5A.996.996 0 0 0 22 16V8a.996.996 0 0 0-.293-.707l-5-5zM13 17h-2v-2h2v2zm0-4h-2V7h2v6z"></path></svg>',
      msg: "",
      title: "No hay una compra activa para mostrar.",
      content: `<p>Selecciona uno de nuestros planes SEO para iniciar una compra demo.</p>
        <a id="getInvoice" href="/planes">
            <span>Ver Servicios</span>
        </a>`,
    },
  };

  function renderView(status, order) {
    const svg = $("#svg"),
      msg = $("#msg"),
      title = $("#title"),
      content = $("#content");

    const resp = messages[status] || messages.default;
    svg.html(resp.svg);
    msg.text(resp.msg);
    title.text(resp.title);
    content.html(resp.content);

    const summaryBox = document.getElementById("demo-order-summary");
    if (summaryBox && order) {
      const esc = (s) =>
        String(s ?? "")
          .replace(/&/g, "&amp;")
          .replace(/</g, "&lt;")
          .replace(/>/g, "&gt;");
      summaryBox.innerHTML = `
        <div class="demo-receipt">
          <div><span>Referencia:</span><strong>${esc(order.payment_id)}</strong></div>
          <div><span>Servicio:</span><strong>${esc(order.name)}</strong></div>
          <div><span>Cantidad:</span><strong>${esc(order.quantity)}</strong></div>
          <div><span>Total (IVA inc.):</span><strong>${esc(order.total)} EUR</strong></div>
          <div><span>Cliente:</span><strong>${esc(order.client_email)}</strong></div>
        </div>
      `;
    }
  }

  async function checkStatus() {
    const params = new URLSearchParams(window.location.search);
    const demoPayment = params.get("demo_payment");
    const statusParam = params.get("status");

    if (!demoPayment && !statusParam) {
      renderView("default", null);
      return;
    }

    const status = statusParam || "succeeded";

    if (status === "succeeded" || status === "processing") {
      try {
        const res = await fetch("/use/checkout", { method: "GET" });
        const data = await res.json();
        if (res.ok && data && data.ok) {
          renderView(data.status || status, data.order || null);
          return;
        }
      } catch (e) {
        // fallback a vista estándar
      }
    }

    renderView(status, null);
  }

  checkStatus();
})();
