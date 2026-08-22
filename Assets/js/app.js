var myModal = new bootstrap.Modal(document.getElementById("myModal"));
//accedemos a nuestro formulario
let frm = document.getElementById("formulario");
let eliminar = document.getElementById("btnEliminar");

document.addEventListener("DOMContentLoaded", function () {
  //agregamos para desplegar cuando el user haga click en recordatorio
  //datos del paticipantte
  const participante = document.getElementById("participante");
  const datosParticipante = document.getElementById("datosParticipante");
  const listaParticipantes = document.getElementById("listaParticipantes");
  const btnAgregarParticipante = document.getElementById(
    "btnAgregarParticipante",
  );

  console.log("participante:", participante);
  console.log("datosParticipante:", datosParticipante);
  // Recordatorio
  const recordatorio = document.getElementById("recordatorio");
  const opcionesRecordatorio = document.getElementById("opcionesRecordatorio");
  const tiempoRecordatorio = document.getElementById("tiempoRecordatorio");
  const recordatorioPersonalizado = document.getElementById(
    "recordatorioPersonalizado",
  );
  const fechaRecordatorio = document.getElementById("fechaRecordatorio");
  const horaRecordatorio = document.getElementById("horaRecordatorio");
  const opcionesTiempoRecordatorio = document.getElementById(
    "opcionesTiempoRecordatorio",
  );
  // Correo
  const notificarCorreo = document.getElementById("notificarCorreo");
  const campoCorreo = document.getElementById("campoCorreo");

  // WhatsApp
  const notificarWhatsapp = document.getElementById("notificarWhatsapp");
  const campoWhatsapp = document.getElementById("campoWhatsapp");

  //funcion para el participante
  participante.addEventListener("change", function () {
    if (this.checked) {
      datosParticipante.classList.remove("d-none");
    } else {
      datosParticipante.classList.add("d-none");
      listaParticipantes.innerHTML = "";
      contadorParticipantes = 1;

      listaParticipantes.innerHTML = `
      <div class="participante-item border rounded p-3 mb-3">

        <div class="d-flex justify-content-between align-items-center mb-3">
          <strong>Participante 1</strong>
        </div>

        <div class="form-floating mb-3">
          <input
            type="email"
            class="form-control"
            name="correoParticipante[]"
            placeholder="Correo"
          >
          <label>Correo del participante</label>
        </div>

        <div class="form-floating">
          <input
            type="tel"
            class="form-control"
            name="telefonoParticipante[]"
            placeholder="Teléfono"
          >
          <label>Teléfono del participante</label>
        </div>

      </div>
    `;
    }
  });
  //diseño para para agregar mas participantes
  let contadorParticipantes = 1;

  btnAgregarParticipante.addEventListener("click", function () {
    contadorParticipantes++;

    const participanteHTML = `
    <div class="participante-item border rounded p-3 mb-3">

      <div class="d-flex justify-content-between align-items-center mb-3">
        <strong>Participante ${contadorParticipantes}</strong>

        <button
          type="button"
          class="btn btn-danger btn-sm btnEliminarParticipante">
          Eliminar
        </button>
      </div>

      <div class="form-floating mb-3">
        <input
          type="email"
          class="form-control"
          name="correoParticipante[]"
          placeholder="Correo"
        >
        <label>Correo del participante</label>
      </div>

      <div class="form-floating">
        <input
          type="tel"
          class="form-control"
          name="telefonoParticipante[]"
          placeholder="Teléfono"
        >
        <label>Teléfono del participante</label>
      </div>

    </div>
  `;

    listaParticipantes.insertAdjacentHTML("beforeend", participanteHTML);
  });

  //metodo para eliiminar participante en interfaz
  listaParticipantes.addEventListener("click", function (e) {
    if (e.target.classList.contains("btnEliminarParticipante")) {
      e.target.closest(".participante-item").remove();
    }
  });

  // Mostrar / ocultar Recordatorio
  recordatorio.addEventListener("change", function () {
    if (this.checked) {
      opcionesRecordatorio.classList.remove("d-none");
    } else {
      opcionesRecordatorio.classList.add("d-none");
    }
  });
  //mostramos a que hora quiere recordar
  function mostrarTiempoRecordatorio() {
    if (notificarCorreo.checked || notificarWhatsapp.checked) {
      opcionesTiempoRecordatorio.classList.remove("d-none");
    } else {
      opcionesTiempoRecordatorio.classList.add("d-none");
      tiempoRecordatorio.value = "";
    }
  }

  //personalizamos horario a recordar
  tiempoRecordatorio.addEventListener("change", function () {
    if (this.value === "personalizado") {
      recordatorioPersonalizado.classList.remove("d-none");
    } else {
      recordatorioPersonalizado.classList.add("d-none");

      fechaRecordatorio.value = "";
      horaRecordatorio.value = "";
    }
  });

  // Mostrar / ocultar WhatsApp
  notificarWhatsapp.addEventListener("change", function () {
    if (this.checked) {
      campoWhatsapp.classList.remove("d-none");
    } else {
      campoWhatsapp.classList.add("d-none");
      document.getElementById("telefono").value = "";
    }
    mostrarTiempoRecordatorio();
  });

  // Mostrar / ocultar Correo
  notificarCorreo.addEventListener("change", function () {
    if (this.checked) {
      campoCorreo.classList.remove("d-none");
    } else {
      campoCorreo.classList.add("d-none");
      document.getElementById("correo").value = "";
    }
    mostrarTiempoRecordatorio();
  });
  //aca termina recordatorioo
  var calendarEl = document.getElementById("calendar");

  var calendar = new FullCalendar.Calendar(calendarEl, {
    //aca agregamos botones en la parte superior del calendar
    locale: "es",
    initialView: "dayGridMonth",

    headerToolbar: {
      left: "prev next today",
      center: "title",
      right: "dayGridMonth,timeGridWeek,timeGridDay",
    },
  

    events: base_url + "Home/listar",
    editable: true, // para que funcione el eventDROP
    dateClick: function (info) {
      //aca estiramos o seleccionamos la fecha y hora por esta funcion
      //console.log(info);
      frm.reset(); //reseteamos
      document.getElementById("id").value = ""; //sin id
      participante.checked = false;
      listaParticipantes.innerHTML = "";
      contadorParticipantes = 1;
      datosParticipante.classList.add("d-none");
      document.getElementById("btnAccion").textContent = "Registrar";

      opcionesRecordatorio.classList.add("d-none");
      campoCorreo.classList.add("d-none");
      campoWhatsapp.classList.add("d-none");
      opcionesTiempoRecordatorio.classList.add("d-none");
      recordatorioPersonalizado.classList.add("d-none");
      eliminar.classList.add("d-none"); // que se vea el btn eliminar
      document.getElementById("fecha").value = info.dateStr;
      document.getElementById("myModaltitle").textContent = "Registrar Evento";
      myModal.show();
    },
    eventClick: function (info) {
      console.log(info);
      eliminar.classList.remove("d-none"); //se quita el btn elimiar
      document.getElementById("myModaltitle").textContent = "Modificar Evento";
      document.getElementById("btnAccion").textContent = "Modificar"; // el boton registrar pasa a ser modificar
      document.getElementById("id").value = info.event.id;
      document.getElementById("title").value = info.event.title;
      document.getElementById("fecha").value = info.event.startStr;
      document.getElementById("color").value = info.event.color;

      // DATOS DEL RECORDATORIO

      const datos = info.event.extendedProps;

      // Primero limpiamos el estado anterior
      const eventoId = info.event.id;
      recordatorio.checked = false;
      opcionesRecordatorio.classList.add("d-none");
      notificarCorreo.checked = false;
      campoCorreo.classList.add("d-none");
      notificarWhatsapp.checked = false;
      campoWhatsapp.classList.add("d-none");
      opcionesTiempoRecordatorio.classList.add("d-none");
      recordatorioPersonalizado.classList.add("d-none");

      participante.checked = false;
      datosParticipante.classList.add("d-none");

      document.getElementById("correo").value = "";
      document.getElementById("telefono").value = "";
      tiempoRecordatorio.value = "";
      fechaRecordatorio.value = "";
      horaRecordatorio.value = "";

      //para participantes
      // PARTICIPANTES

      listaParticipantes.innerHTML = "";
      contadorParticipantes = 0;

      const urlParticipantes =
        base_url + "Home/listarParticipantes/" + eventoId;

      const httpParticipantes = new XMLHttpRequest();

      httpParticipantes.open("GET", urlParticipantes, true);

      httpParticipantes.send();

      httpParticipantes.onreadystatechange = function () {
        if (this.readyState == 4 && this.status == 200) {
          const participantes = JSON.parse(this.responseText);

          // Si tiene participantes
          if (participantes.length > 0) {
            participante.checked = true;
            datosParticipante.classList.remove("d-none");

            participantes.forEach(function (p) {
              contadorParticipantes++;

              const participanteHTML = `
          <div class="participante-item border rounded p-3 mb-3">

            <div class="d-flex justify-content-between align-items-center mb-3">

              <strong>
                Participante ${contadorParticipantes}
              </strong>

              <button
                type="button"
                class="btn btn-danger btn-sm btnEliminarParticipante">
                Eliminar
              </button>

            </div>

            <div class="form-floating mb-3">

              <input
                type="email"
                class="form-control"
                name="correoParticipante[]"
                value="${p.correo || ""}"
                placeholder="Correo">

              <label>
                Correo del participante
              </label>

            </div>

            <div class="form-floating">

              <input
                type="tel"
                class="form-control"
                name="telefonoParticipante[]"
                value="${p.telefono || ""}"
                placeholder="Teléfono">

              <label>
                Teléfono del participante
              </label>

            </div>

          </div>
        `;

              listaParticipantes.insertAdjacentHTML(
                "beforeend",
                participanteHTML,
              );
            });
          } else {
            // No tiene participantes
            participante.checked = false;
            datosParticipante.classList.add("d-none");
          }
        }
      };

      // CORREO

      if (datos.notificar_correo == 1) {
        recordatorio.checked = true;
        opcionesRecordatorio.classList.remove("d-none");
        notificarCorreo.checked = true;
        campoCorreo.classList.remove("d-none");
        document.getElementById("correo").value = datos.correo || "";
      }

      // WHATSAPP

      if (datos.notificar_whatsapp == 1) {
        recordatorio.checked = true;
        opcionesRecordatorio.classList.remove("d-none");
        notificarWhatsapp.checked = true;
        campoWhatsapp.classList.remove("d-none");
        document.getElementById("telefono").value = datos.telefono || "";
      }

      // TIEMPO DEL RECORDATORIO

      if (datos.notificar_correo == 1 || datos.notificar_whatsapp == 1) {
        opcionesTiempoRecordatorio.classList.remove("d-none");
        tiempoRecordatorio.value = datos.tiempo_recordatorio || "";
      }
      // PERSONALIZADO
      if (datos.tiempo_recordatorio === "personalizado") {
        recordatorioPersonalizado.classList.remove("d-none");
        fechaRecordatorio.value = datos.fecha_recordatorio || "";
        horaRecordatorio.value = datos.hora_recordatorio || "";
      }
      myModal.show();
    },
    // metodo para moover por el calendar un evento
    eventDrop: function (info) {
      const id = info.event.id;
      const fecha = info.event.startStr;
      const url = base_url + "Home/drop";
      const http = new XMLHttpRequest();
      const data = new FormData();
      data.append("id", id);
      data.append("fecha", fecha);
      http.open("POST", url, true);
      http.send(data);
      http.onreadystatechange = function () {
        if (this.readyState == 4 && this.status == 200) {
          console.log(this.responseText);
          const respuesta = JSON.parse(this.responseText);
          if (respuesta.estado) {
            calendar.refetchEvents();
          }
          Swal.fire("Aviso", respuesta.msg, respuesta.tipo);
        }
      };
    },
  });

  calendar.render();

  //agregamos una function al boton registrar por el type submit para alojar los datos y luego dirigir a nuestra fuction Home/registrar
  frm.addEventListener("submit", function (e) {
    e.preventDefault();
    const title = document.getElementById("title").value;
    const fecha = document.getElementById("fecha").value;
    const color = document.getElementById("color").value;

    // Datos del recordatorio
    const recordatorioActivo = document.getElementById("recordatorio").checked;
    const correoActivo = document.getElementById("notificarCorreo").checked;
    const whatsappActivo = document.getElementById("notificarWhatsapp").checked;

    const correo = document.getElementById("correo").value;
    const telefono = document.getElementById("telefono").value;

    const tiempoRecordatorio =
      document.getElementById("tiempoRecordatorio").value;
    const fechaRecordatorio =
      document.getElementById("fechaRecordatorio").value;
    const horaRecordatorio = document.getElementById("horaRecordatorio").value;

    // VALIDAR RECORDATORIO

    if (recordatorioActivo) {
      // Debe seleccionar al menos un medio
      if (!correoActivo && !whatsappActivo) {
        Swal.fire(
          "Aviso",
          "Selecciona al menos un medio de notificación",
          "warning",
        );

        return;
      }

      // VALIDAR CORREO

      if (correoActivo && correo === "") {
        Swal.fire("Aviso", "Ingresa el correo electrónico", "warning");

        return;
      }

      // Validación básica del formato del correo
      if (correoActivo) {
        const formatoCorreo = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        if (!formatoCorreo.test(correo)) {
          Swal.fire("Aviso", "Ingresa un correo electrónico válido", "warning");

          return;
        }
      }
      // VALIDAR WHATSAPP

      if (whatsappActivo && telefono === "") {
        Swal.fire("Aviso", "Ingresa el número de WhatsApp", "warning");

        return;
      }
      // VALIDAR TIEMPO DEL RECORDATORIO
      if (tiempoRecordatorio === "") {
        Swal.fire(
          "Aviso",
          "Selecciona cuándo quieres recibir el recordatorio",
          "warning",
        );

        return;
      }
      // VALIDAR RECORDATORIO PERSONALIZADO
      if (tiempoRecordatorio === "personalizado") {
        if (fechaRecordatorio === "" || horaRecordatorio === "") {
          Swal.fire(
            "Aviso",
            "Ingresa la fecha y hora del recordatorio",
            "warning",
          );

          return;
        }
      }
    }

    if (title == "" || fecha == "" || color == "") {
      Swal.fire("Aviso", "Todos los campos son requeridos", "warning");
    } else {
      const url = base_url + "Home/registrar";
      const http = new XMLHttpRequest();
      http.open("POST", url, true);
      http.send(new FormData(frm));
      http.onreadystatechange = function () {
        if (this.readyState == 4 && this.status == 200) {
          // console.log(this.responseText);
          const respuesta = JSON.parse(this.responseText);
          console.log(respuesta);
          if (respuesta.estado) {
            calendar.refetchEvents();
          }
          myModal.hide();
          Swal.fire("Aviso", respuesta.msg, respuesta.tipo);
        }
      };
    }
  });
  eliminar.addEventListener("click", function () {
    myModal.hide();

    Swal.fire({
      title: "Advertencia",
      text: "¿Estás seguro de eliminar este evento?",
      icon: "warning",
      showCancelButton: true,
      confirmButtonColor: "#3085d6",
      cancelButtonColor: "#d33",
      confirmButtonText: "Sí, eliminar",
      cancelButtonText: "Cancelar",
    }).then((result) => {
      if (result.isConfirmed) {
        const id = document.getElementById("id").value;
        const url = base_url + "Home/eliminar/" + id;

        const http = new XMLHttpRequest();

        http.open("GET", url, true);

        http.send();

        http.onreadystatechange = function () {
          if (this.readyState == 4 && this.status == 200) {
            console.log(this.responseText);

            const respuesta = JSON.parse(this.responseText);

            if (respuesta.estado) {
              calendar.refetchEvents();
            }

            Swal.fire("Aviso", respuesta.msg, respuesta.tipo);
          }
        };
      }
    });
  });
});
