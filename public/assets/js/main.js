// Validación del lado del cliente
document.addEventListener('DOMContentLoaded', function() {
    
    // Validación para formulario de registro
    const registroForm = document.getElementById('registroForm');
    if (registroForm) {
        registroForm.addEventListener('submit', function(e) {
            const nombre = document.getElementById('nombre').value.trim();
            const email = document.getElementById('email').value.trim();
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirm_password').value;
            
            let errores = [];
            
            // Validar nombre
            if (nombre.length < 3) {
                errores.push('El nombre debe tener al menos 3 caracteres');
            }
            
            // Validar email
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                errores.push('Ingresa un email válido');
            }
            
            // Validar contraseña
            const passwordRegex = /^(?=.*[A-Z])(?=.*\d).{6,}$/;
            if (!passwordRegex.test(password)) {
                errores.push('La contraseña debe tener al menos 6 caracteres, una mayúscula y un número');
            }
            
            // Validar confirmación
            if (password !== confirmPassword) {
                errores.push('Las contraseñas no coinciden');
            }
            
            if (errores.length > 0) {
                e.preventDefault();
                mostrarErrores(errores);
            }
        });
    }
    
    // Validación para formulario de login
    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            const email = document.getElementById('email').value.trim();
            const password = document.getElementById('password').value;
            
            let errores = [];
            
            // Validar email
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                errores.push('Ingresa un email válido');
            }
            
            // Validar contraseña
            if (password.length < 1) {
                errores.push('Ingresa tu contraseña');
            }
            
            if (errores.length > 0) {
                e.preventDefault();
                mostrarErrores(errores);
            }
        });
    }
    
    // Función para mostrar errores
    function mostrarErrores(errores) {
        // Crear contenedor de alerta si no existe
        let alertContainer = document.querySelector('.alert');
        if (!alertContainer) {
            alertContainer = document.createElement('div');
            alertContainer.className = 'alert alert-error';
            
            const form = document.querySelector('form');
            form.parentNode.insertBefore(alertContainer, form);
        }
        
        // Mostrar errores
        alertContainer.innerHTML = '<ul>' + 
            errores.map(error => `<li>${error}</li>`).join('') + 
            '</ul>';
        
        // Scroll al mensaje de error
        alertContainer.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
    
    // Auto-ocultar mensajes de éxito después de 5 segundos
    const successAlert = document.querySelector('.alert-success');
    if (successAlert) {
        setTimeout(() => {
            successAlert.style.transition = 'opacity 0.5s';
            successAlert.style.opacity = '0';
            setTimeout(() => {
                successAlert.remove();
            }, 500);
        }, 5000);
    }
    
    // Validación en tiempo real para campos
    const inputs = document.querySelectorAll('input');
    inputs.forEach(input => {
        input.addEventListener('blur', function() {
            validarCampo(this);
        });
        
        input.addEventListener('input', function() {
            if (this.classList.contains('error-input')) {
                validarCampo(this);
            }
        });
    });
    
    function validarCampo(input) {
        const valor = input.value.trim();
        const nombre = input.name;
        
        // Remover error anterior
        const errorExistente = input.parentNode.querySelector('.error-message');
        if (errorExistente) {
            errorExistente.remove();
        }
        input.classList.remove('error-input');
        
        // Validaciones específicas
        if (nombre === 'nombre' && valor.length < 3 && valor.length > 0) {
            mostrarErrorCampo(input, 'El nombre debe tener al menos 3 caracteres');
        }
        
        if (nombre === 'email' && valor.length > 0) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(valor)) {
                mostrarErrorCampo(input, 'Ingresa un email válido');
            }
        }
        
        if (nombre === 'password' && valor.length > 0) {
            const passwordRegex = /^(?=.*[A-Z])(?=.*\d).{6,}$/;
            if (!passwordRegex.test(valor)) {
                mostrarErrorCampo(input, 'Mínimo 6 caracteres, una mayúscula y un número');
            }
        }
    }
    
    function mostrarErrorCampo(input, mensaje) {
        input.classList.add('error-input');
        const errorSpan = document.createElement('span');
        errorSpan.className = 'error-message';
        errorSpan.textContent = mensaje;
        input.parentNode.appendChild(errorSpan);
    }
});