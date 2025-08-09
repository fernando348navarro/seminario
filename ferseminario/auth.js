function iniciarSesion() {
    const correo = document.getElementById("correoLogin").value;
    const clave = document.getElementById("claveLogin").value;
    const errorP = document.getElementById("error");

    
    if (!correo || !clave) {
        errorP.textContent = "Todos los campos son obligatorios";
        return false;
    }

    
    fetch("login.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded",
        },
        body: `correo=${encodeURIComponent(correo)}&clave=${encodeURIComponent(clave)}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            
            localStorage.setItem("logueado", "true");
            localStorage.setItem("usuarioActivo", JSON.stringify({
                nombre: data.nombre,
                correo: correo
            }));
            
            window.location.href = "index.html"; 
        } else {
            errorP.textContent = data.message;
        }
    })
    .catch(() => {
        errorP.textContent = "Error al conectar con el servidor";
    });

    return false; 
}