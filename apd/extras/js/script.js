document.addEventListener("DOMContentLoaded", () => {

    const btn = document.getElementById("theme-toggle");
    const body = document.body;

    // cargar tema guardado
    const tema = sessionStorage.getItem("theme");

    if (tema === "dark") {
        body.classList.add("dark-mode");
        btn.textContent = "☀️";
    }

    // cambiar tema
    btn.addEventListener("click", () => {

        body.classList.toggle("dark-mode");

        if (body.classList.contains("dark-mode")) {
            sessionStorage.setItem("theme", "dark");
            btn.textContent = "☀️";
        } else {
            sessionStorage.setItem("theme", "light");
            btn.textContent = "🌙";
        }

    });

 

    const form = document.getElementById("formContacto");

    if (form) {

        form.addEventListener("submit", function(e) {
            e.preventDefault();

            const nombre = document.getElementById("nombre").value.trim();
            const cedula = document.getElementById("cedula").value.trim();
            const telefono = document.getElementById("telefono").value.trim();
            const correo = document.getElementById("correo").value.trim();
            const mensaje = document.getElementById("mensaje").value.trim(); 

            // CAMPOS OBLIGATORIOS 
            if (!nombre || !cedula || !telefono || !correo || !mensaje) {
                alert(" Nombre, cédula, teléfono, correo y mensaje son obligatorios");
                return;
            }

            // VALIDAR CÉDULA ECUADOR
            function validarCedula(cedula) {
                if (cedula.length !== 10) return false;
                if (isNaN(cedula)) return false;

                let total = 0;
                let par = 0;
                let impar = 0;

                for (let i = 0; i < 9; i++) {
                    if (i % 2 === 0) {
                        let aux = parseInt(cedula[i]) * 2;
                        if (aux > 9) aux -= 9;
                        impar += aux;
                    } else {
                        par += parseInt(cedula[i]);
                    }
                }

                total = impar + par;
                let decena = Math.ceil(total / 10) * 10;
                let digito = decena - total;
                if (digito === 10) digito = 0;

                return digito == parseInt(cedula[9]);
            }

            // VALIDAR TELÉFONO
            function validarTelefono(tel) {
                return /^\d{10}$/.test(tel);
            }

            // VALIDAR CORREO
            function validarCorreo(email) {
                return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
            }

            if (!validarCedula(cedula)) {
                alert(" Cédula ecuatoriana inválida");
                return;
            }

            if (!validarTelefono(telefono)) {
                alert(" El teléfono debe tener exactamente 10 dígitos");
                return;
            }

            if (!validarCorreo(correo)) {
                alert(" Correo electrónico inválido");
                return;
            }

            
            alert(`FORMULARIO ENVIADO

📝 DATOS REGISTRADOS:
━━━━━━━━━━━━━━━━━━━━━━
Nombre: ${nombre}
Cédula: ${cedula}
Teléfono: ${telefono}
Correo: ${correo}
Mensaje: ${mensaje}
━━━━━━━━━━━━━━━━━━━━━━`);

            
            const formData = new FormData();
            formData.append('nombre', nombre);
            formData.append('email', correo);
            formData.append('cedula', cedula);
            formData.append('telefono', telefono);
            formData.append('mensaje', mensaje);

            // La ruta correcta desde index.php
            fetch('contenido/guardar_contacto.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(data => {
                console.log('Respuesta del servidor:', data);
                if (data === 'success') {
                    console.log('Datos guardados correctamente');
                } else {
                    console.log('Error al guardar: ' + data);
                }
            })
            .catch(error => {
                console.error('Error de conexión:', error);
                alert(' Error al conectar con el servidor');
            });
            
            form.reset();
        });

    }

});